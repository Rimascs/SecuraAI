
<?php
/**
 * SecuraAI - Analysis API
 *
 * Accepts a single CSV dataset through POST.
 * Executes the Python machine learning engine.
 * Returns JSON analysis results.
 */

ini_set('display_errors', '0');
ini_set('log_errors', '1');

error_reporting(E_ALL);
set_time_limit(0);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

ob_start();

session_start();

// Analysis configuration.
const MAX_FILE_SIZE = 64 * 1024 * 1024;
const ANALYSIS_TIMEOUT = 300;

/**
 * Return a JSON response.
 */
function json_response(
    array $payload,
    int $statusCode = 200
): void {
    if (ob_get_length() !== false) {
        ob_clean();
    }

    http_response_code($statusCode);

    echo json_encode(
        $payload,
        JSON_UNESCAPED_UNICODE |
        JSON_INVALID_UTF8_SUBSTITUTE
    );

    exit;
}

/**
 * Handle unexpected exceptions without exposing
 * internal system information.
 */
set_exception_handler(function (Throwable $e): void {
    error_log('SecuraAI API: ' . $e->getMessage());

    json_response([
        'error' => 'An internal server error occurred.'
    ], 500);
});

// Allow POST requests only.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');

    json_response([
        'error' => 'Method not allowed.'
    ], 405);
}

// Verify user authentication.
require_once dirname(__DIR__) . '/includes/user_session.php';
if (!current_user_session()) {
    json_response([
        'error' => 'Unauthorized.'
    ], 401);
}

if (!is_string($_POST['csrf_token'] ?? null) || !is_string($_SESSION['analysis_csrf'] ?? null) || !hash_equals($_SESSION['analysis_csrf'], $_POST['csrf_token'])) {
    json_response(['error' => 'Invalid request.'], 403);
}

// Release the session lock during analysis.
session_write_close();

// Resolve project paths.
$projectRoot = dirname(__DIR__);

$uploadDir = $projectRoot
    . DIRECTORY_SEPARATOR . 'uploads';

$pythonScript = $projectRoot
    . DIRECTORY_SEPARATOR . 'run_analysis.py';

if (!is_file($pythonScript)) {
    error_log('SecuraAI: Analysis script not found.');

    json_response([
        'error' => 'Analysis engine is unavailable.'
    ], 500);
}

// Validate the uploaded dataset.
$datasetFile = $_FILES['dataset_file'] ?? null;

if (
    !is_array($datasetFile) ||
    !isset(
        $datasetFile['error'],
        $datasetFile['name'],
        $datasetFile['tmp_name'],
        $datasetFile['size']
    ) ||
    !is_string($datasetFile['name']) ||
    !is_string($datasetFile['tmp_name']) ||
    !is_int($datasetFile['size']) ||
    $datasetFile['error'] !== UPLOAD_ERR_OK
) {
    json_response([
        'error' => 'Please upload a valid CSV dataset.'
    ], 400);
}

// Validate file extension.
$extension = strtolower(
    pathinfo(
        $datasetFile['name'],
        PATHINFO_EXTENSION
    )
);

if ($extension !== 'csv') {
    json_response([
        'error' => 'Only CSV files are supported.'
    ], 400);
}

// Validate file size.
if ($datasetFile['size'] <= 0) {
    json_response([
        'error' => 'The uploaded file is empty.'
    ], 400);
}

if ($datasetFile['size'] > MAX_FILE_SIZE) {
    json_response([
        'error' => 'Maximum file size is 64 MB.'
    ], 413);
}

// Verify that the file was uploaded through HTTP POST.
if (!is_uploaded_file($datasetFile['tmp_name'])) {
    json_response([
        'error' => 'Invalid file upload.'
    ], 400);
}

// Perform a basic CSV content check.
$fileHandle = fopen($datasetFile['tmp_name'], 'rb');

if ($fileHandle === false) {
    json_response([
        'error' => 'Unable to read the uploaded file.'
    ], 400);
}

$sample = fread($fileHandle, 8192);

fclose($fileHandle);

if (
    $sample === false ||
    $sample === '' ||
    strpos($sample, "\0") !== false ||
    strpos($sample, ',') === false
) {
    json_response([
        'error' => 'The uploaded file is not a valid CSV.'
    ], 400);
}

// Create the upload directory if required.
if (
    !is_dir($uploadDir) &&
    !mkdir($uploadDir, 0700, true) &&
    !is_dir($uploadDir)
) {
    json_response([
        'error' => 'Unable to prepare analysis storage.'
    ], 500);
}

// Generate a secure random directory name.
$uniqueId = 'run_' . bin2hex(random_bytes(16));

$runDir = $uploadDir
    . DIRECTORY_SEPARATOR . $uniqueId;

$datasetPath = $runDir
    . DIRECTORY_SEPARATOR . 'dataset.csv';

$stdoutPath = $runDir
    . DIRECTORY_SEPARATOR . 'stdout.log';

$stderrPath = $runDir
    . DIRECTORY_SEPARATOR . 'stderr.log';

$process = null;

$response = [
    'error' => 'Analysis failed.'
];

$statusCode = 500;

try {
    // Create an isolated directory for this analysis.
    if (!mkdir($runDir, 0700)) {
        throw new RuntimeException(
            'Unable to create analysis directory.'
        );
    }

    // Save the dataset using a controlled filename.
    if (!move_uploaded_file(
        $datasetFile['tmp_name'],
        $datasetPath
    )) {
        throw new RuntimeException(
            'Unable to save uploaded dataset.'
        );
    }

    $datasetPathReal = realpath($datasetPath);

    if ($datasetPathReal === false) {
        throw new RuntimeException(
            'Unable to resolve dataset path.'
        );
    }

    // Select the Python executable.
    // SECURAAI_PYTHON may override the default.
    $pythonCmd = getenv('SECURAAI_PYTHON');

    if ($pythonCmd === false || $pythonCmd === '') {
        $pythonCmd = PHP_OS_FAMILY === 'Windows'
            ? 'py'
            : 'python3';
    }

    // Pass arguments directly without shell execution.
    $command = [
        $pythonCmd,
        $pythonScript,
        $datasetPathReal
    ];

    // Keep JSON output separate from Python errors.
    $descriptors = [
        0 => ['pipe', 'r'],
        1 => ['file', $stdoutPath, 'w'],
        2 => ['file', $stderrPath, 'w']
    ];

    $process = proc_open(
        $command,
        $descriptors,
        $pipes,
        $projectRoot,
        null,
        ['bypass_shell' => true]
    );

    if (!is_resource($process)) {
        throw new RuntimeException(
            'Unable to start analysis process.'
        );
    }

    fclose($pipes[0]);

    $startTime = microtime(true);
    $timedOut = false;
    $exitCode = -1;

    // Monitor execution and enforce a timeout.
    while (true) {
        $processStatus = proc_get_status($process);

        if (!$processStatus['running']) {
            $exitCode = $processStatus['exitcode'];
            break;
        }

        if (
            microtime(true) - $startTime
            >= ANALYSIS_TIMEOUT
        ) {
            $timedOut = true;

            proc_terminate($process);
            break;
        }

        usleep(200000);
    }

    $closeCode = proc_close($process);

    $process = null;

    if ($exitCode === -1) {
        $exitCode = $closeCode;
    }

    if ($timedOut) {
        $response = [
            'error' => 'Analysis exceeded the allowed execution time.'
        ];

        $statusCode = 504;

    } else {
        // Read Python output.
        $jsonStr = file_get_contents($stdoutPath);

        $stderr = is_file($stderrPath)
            ? file_get_contents($stderrPath)
            : '';

        if ($stderr !== false && trim($stderr) !== '') {
            error_log(
                'SecuraAI Python: '
                . substr($stderr, 0, 2000)
            );
        }

        if ($jsonStr === false) {
            throw new RuntimeException(
                'Unable to read analysis output.'
            );
        }

        $data = json_decode($jsonStr, true);

        if (
            json_last_error() !== JSON_ERROR_NONE ||
            !is_array($data)
        ) {
            throw new RuntimeException(
                'Invalid JSON from analysis engine.'
            );
        }

        if (isset($data['error'])) {
            error_log(
                'SecuraAI: Analysis engine reported an error.'
            );

            $response = [
                'error' => 'Analysis failed. Please verify your dataset.'
            ];

            $statusCode = 400;

        } elseif ($exitCode !== 0) {
            throw new RuntimeException(
                'Analysis process exited unsuccessfully.'
            );

        } elseif (
            !array_key_exists('metrics', $data) ||
            !array_key_exists('predictions', $data)
        ) {
            throw new RuntimeException(
                'Incomplete analysis results.'
            );

        } else {
            // Preserve the existing JSON response structure.
            $response = $data;
            $statusCode = 200;
        }
    }

} catch (Throwable $e) {
    error_log(
        'SecuraAI Analysis: ' . $e->getMessage()
    );

    $response = [
        'error' => 'Unable to complete the analysis.'
    ];

    $statusCode = 500;

} finally {
    // Terminate any remaining analysis process.
    if (is_resource($process)) {
        proc_terminate($process);
        proc_close($process);
    }

    // Remove temporary datasets and output files.
    foreach ([
        $datasetPath,
        $stdoutPath,
        $stderrPath
    ] as $temporaryFile) {
        if (is_file($temporaryFile)) {
            @unlink($temporaryFile);
        }
    }

    if (is_dir($runDir)) {
        @rmdir($runDir);
    }
}

// Return the final analysis response.
json_response($response, $statusCode);
