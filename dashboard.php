<?php
session_start();

require_once __DIR__ . '/includes/user_session.php';
if (!current_user_session()) {
    unset($_SESSION['logged_in']);
    header("Location: login.php");
    exit;
}

$userName = $_SESSION['full_name'] ?? $_SESSION['username'] ?? 'User';
$userEmail = $_SESSION['email'] ?? 'user@example.com';
$currentPage = 'dashboard';
$_SESSION['analysis_csrf'] ??= bin2hex(random_bytes(32));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="analysis-csrf" content="<?php echo htmlspecialchars($_SESSION['analysis_csrf'], ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SecuraAI</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <!-- Navigation -->
    <?php include __DIR__ . '/includes/nav.php'; ?>

    <!-- Dashboard -->
    <div class="dashboard">
        <div class="dashboard-header">
            <div class="container">
                <div class="dashboard-header-content">
                    <div class="dashboard-hero">
                        <div class="hero-badge">
                            <i class="fas fa-chart-line"></i>
                            <span>Analytics Dashboard</span>
                        </div>
                        <h1 class="dashboard-title">AI-Powered Analysis</h1>
                        <p class="hero-subtitle">Upload your dataset and generate insights with machine learning models</p>
                        <div class="hero-points">
                            <div class="hero-point">
                                <i class="fas fa-check-circle"></i>
                                <span>Offline Processing</span>
                            </div>
                            <div class="hero-point">
                                <i class="fas fa-check-circle"></i>
                                <span>Multi-Model Comparison</span>
                            </div>
                            <div class="hero-point">
                                <i class="fas fa-check-circle"></i>
                                <span>Detailed Reports</span>
                            </div>
                        </div>
                    </div>
                    <div class="user-info">
                        <div class="user-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <div class="user-name" id="userName"><?php echo htmlspecialchars($userName); ?></div>
                            <div class="user-email" id="userEmail"><?php echo htmlspecialchars($userEmail); ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <!-- Upload Section -->
            <div class="card upload-section">
                <div class="card-header">
                    <h2 class="card-title">
                        <i class="fas fa-upload"></i> Upload Dataset
                    </h2>
                </div>
                
                
                <div class="upload-row" style="margin-bottom: 1rem;">
                    <div class="upload-area" id="uploadAreaDataset" data-type="dataset">
                        <i class="fas fa-database upload-icon"></i>
                        <h3>Upload Dataset (CSV)</h3>
                        <p>One file — train/test split is done in Python</p>
                        <label for="fileInputDataset" class="btn btn-primary">
                            <i class="fas fa-folder-open"></i> Browse
                        </label>
                        <input type="file" id="fileInputDataset" accept=".csv" style="display: none;">
                    </div>
                </div>
                <div id="fileInfoDataset" class="file-info" style="display: none;">
                    <div class="file-details">
                        <i class="fas fa-file-csv"></i>
                        <div>
                            <strong id="fileNameDataset"></strong>
                            <span id="fileSizeDataset"></span>
                        </div>
                        <button type="button" class="btn btn-danger" id="removeFileDataset">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                <div class="controls">
                    <button class="btn btn-primary" id="runAnalysis" disabled>
                        <i class="fas fa-play"></i> Run Analysis
                    </button>
                    <button class="btn btn-secondary" id="viewMetrics" disabled>
                        <i class="fas fa-chart-bar"></i> View Metrics
                    </button>
                    <button class="btn btn-secondary" id="viewPredictions" disabled>
                        <i class="fas fa-chart-pie"></i> View Predictions
                    </button>
                    <button class="btn btn-secondary" id="downloadReport" disabled>
                        <i class="fas fa-download"></i> Download PDF Report
                    </button>
                </div>
            </div>

            <!-- Loading Indicator -->
            <div id="loadingIndicator" class="loading-indicator" style="display: none;">
                <div class="spinner"></div>
                <p>Analyzing dataset and training models... This may take a few minutes.</p>
            </div>

            <!-- Model Performance Comparison -->
            <div class="card" id="metricsSection" style="display: none;">
                <div class="card-header">
                    <h2 class="card-title">
                        <i class="fas fa-chart-line"></i> Model Performance Comparison
                    </h2>
                </div>

                <!-- Metrics Cards -->
                <div class="metrics-grid" id="metricsGrid">
                    <!-- Metrics will be generated dynamically -->
                </div>

                <!-- Performance Chart -->
                <div class="chart-container">
                    <canvas id="performanceChart"></canvas>
                </div>

                <!-- Model Comparison Table -->
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Model</th>
                                <th>Accuracy</th>
                                <th>Precision</th>
                                <th>Recall</th>
                                <th>F1-Score</th>
                            </tr>
                        </thead>
                        <tbody id="metricsTableBody">
                            <!-- Data will be generated dynamically -->
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Confusion Matrices -->
            <div class="card" id="confusionSection" style="display: none;">
                <div class="card-header">
                    <h2 class="card-title">
                        <i class="fas fa-table"></i> Confusion Matrices
                    </h2>
                </div>
                <div class="model-comparison">
                    <div class="model-card">
                        <h4>Decision Tree</h4>
                        <div class="confusion-matrix" id="dtConfusion">
                            <!-- Will be generated dynamically -->
                        </div>
                    </div>
                    <div class="model-card">
                        <h4>Random Forest</h4>
                        <div class="confusion-matrix" id="rfConfusion">
                            <!-- Will be generated dynamically -->
                        </div>
                    </div>
                    <div class="model-card">
                        <h4>Logistic Regression</h4>
                        <div class="confusion-matrix" id="lrConfusion">
                            <!-- Will be generated dynamically -->
                        </div>
                    </div>
                </div>
            </div>

            <!-- Prediction Results -->
            <div class="card" id="predictionsSection" style="display: none;">
                <div class="card-header">
                    <h2 class="card-title">
                        <i class="fas fa-search"></i> Traffic Classification Results
                    </h2>
                </div>
                
                <!-- Prediction Summary Cards -->
                <div class="prediction-summary" id="predictionSummary">
                    <!-- Will be generated dynamically -->
                </div>

                <!-- Prediction Charts -->
                <div class="charts-row">
                    <div class="chart-container">
                        <h3>Traffic Distribution (Pie Chart)</h3>
                        <canvas id="predictionPieChart"></canvas>
                    </div>
                    <div class="chart-container">
                        <h3>Traffic Classification (Bar Chart)</h3>
                        <canvas id="predictionBarChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include __DIR__ . '/includes/footer.php'; ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="js/script.js"></script>
    <script src="js/dashboard.js"></script>
</body>
</html>
