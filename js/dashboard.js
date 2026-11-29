
// Dashboard JavaScript - Uses real analysis from run_analysis.py via API

let datasetFile = null;
let analysisInProgress = false;
let lastDatasetFileName = '';
let analysisResult = null;
let performanceChart = null;
let predictionPieChart = null;
let predictionBarChart = null;

document.addEventListener('DOMContentLoaded', function() {
    initializeUpload();
    initializeButtons();
});

function initializeUpload() {
    const uploadArea = document.getElementById('uploadAreaDataset');
    const fileInput = document.getElementById('fileInputDataset');
    const fileInfo = document.getElementById('fileInfoDataset');
    const removeFile = document.getElementById('removeFileDataset');
    const runAnalysisBtn = document.getElementById('runAnalysis');

    if (!uploadArea || !fileInput || !fileInfo || !removeFile || !runAnalysisBtn) {
        return;
    }

    function setDatasetFile(file) {
        if (analysisInProgress) return;

        if (!file) {
            datasetFile = null;
            fileInfo.style.display = 'none';
            fileInput.value = '';
        } else {
            datasetFile = file;
            document.getElementById('fileNameDataset').textContent = file.name;
            document.getElementById('fileSizeDataset').textContent = formatFileSize(file.size);
            fileInfo.style.display = 'block';
        }

        runAnalysisBtn.disabled = analysisInProgress || !datasetFile;
    }

    uploadArea.addEventListener('click', (e) => {
        if (
            !analysisInProgress &&
            e.target !== fileInput &&
            !e.target.closest('label')
        ) {
            fileInput.click();
        }
    });

    fileInput.addEventListener('change', function(e) {
        const file = e.target.files[0];

        if (file && file.name.toLowerCase().endsWith('.csv')) {
            setDatasetFile(file);
        } else if (file) {
            alert('Please upload a CSV file.');
        }
    });

    removeFile.addEventListener('click', function(e) {
        e.preventDefault();
        setDatasetFile(null);
    });

    ['dragover', 'dragleave', 'drop'].forEach(eventName => {
        uploadArea.addEventListener(eventName, (e) => {
            e.preventDefault();

            if (eventName === 'dragover') {
                uploadArea.classList.add('dragover');
            } else {
                uploadArea.classList.remove('dragover');
            }

            if (eventName === 'drop' && e.dataTransfer.files.length > 0) {
                const f = e.dataTransfer.files[0];

                if (f.name.toLowerCase().endsWith('.csv')) {
                    setDatasetFile(f);
                }
            }
        });
    });
}

function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';

    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));

    return (
        Math.round(bytes / Math.pow(k, i) * 100) / 100
    ).toFixed(2) + ' ' + sizes[i];
}

function initializeButtons() {
    const runBtn = document.getElementById('runAnalysis');
    const viewMetricsBtn = document.getElementById('viewMetrics');
    const viewPredBtn = document.getElementById('viewPredictions');
    const downloadBtn = document.getElementById('downloadReport');

    if (runBtn) {
        runBtn.addEventListener('click', runAnalysis);
    }

    if (viewMetricsBtn) {
        viewMetricsBtn.addEventListener('click', () => {
            const el = document.getElementById('metricsSection');

            if (el) {
                el.scrollIntoView({ behavior: 'smooth' });
            }
        });
    }

    if (viewPredBtn) {
        viewPredBtn.addEventListener('click', () => {
            const el = document.getElementById('predictionsSection');

            if (el) {
                el.scrollIntoView({ behavior: 'smooth' });
            }
        });
    }

    if (downloadBtn) {
        downloadBtn.addEventListener('click', downloadReport);
    }
}

function runAnalysis() {
    if (analysisInProgress) return;

    if (!datasetFile) {
        alert('Please upload a dataset file (CSV).');
        return;
    }

    const loadingIndicator = document.getElementById('loadingIndicator');
    const runAnalysisBtn = document.getElementById('runAnalysis');

    const submittedFile = datasetFile;

    analysisInProgress = true;

    const fileInput = document.getElementById('fileInputDataset');
    const removeFile = document.getElementById('removeFileDataset');

    fileInput.disabled = true;
    removeFile.disabled = true;
    runAnalysisBtn.disabled = true;

    loadingIndicator.style.display = 'block';

    const formData = new FormData();
    formData.append('dataset_file', submittedFile);
    formData.append('csrf_token', document.querySelector('meta[name="analysis-csrf"]').content);

    fetch('api/run_analysis.php', {
        method: 'POST',
        body: formData
    })
    .then(async response => {
        const raw = await response.text();

        let data;

        try {
            data = raw ? JSON.parse(raw) : null;
        } catch (e) {
            throw new Error('Invalid JSON response from server.');
        }

        if (!data || typeof data !== 'object') {
            throw new Error('Empty or invalid response from server.');
        }

        if (!response.ok) {
            throw new Error(
                data.error ||
                ('Server error (' + response.status + ').')
            );
        }

        return data;
    })
    .then(data => {

        if (data.error) {
            alert('Analysis failed: ' + data.error);
            return;
        }

        if (!data.metrics || !data.predictions) {
            throw new Error('Incomplete analysis response.');
        }

        displayMetrics(data.metrics);

        displayConfusionMatrices(data.metrics);

        displayPredictions(
            data.predictions,
            data.predictions_meta
        );

        analysisResult = data;

        lastDatasetFileName = submittedFile.name;

        document.getElementById('viewMetrics').disabled = false;

        document.getElementById('viewPredictions').disabled = false;

        document.getElementById('downloadReport').disabled = false;

        alert('Analysis complete! Scroll down to view results.');

    })
    .catch(err => {

        alert(
            'Request failed: ' +
            (err.message || 'Network error.')
        );

    })
    .finally(() => {

        analysisInProgress = false;

        fileInput.disabled = false;

        removeFile.disabled = false;

        loadingIndicator.style.display = 'none';

        runAnalysisBtn.disabled = !datasetFile;

    });
}

// Escape dynamic HTML values.
function escapeHTML(value) {
    const entities = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;'
    };

    return String(value).replace(
        /[&<>"']/g,
        char => entities[char]
    );
}

function displayMetrics(metrics) {

    const metricsSection =
        document.getElementById('metricsSection');

    const metricsGrid =
        document.getElementById('metricsGrid');

    const metricsTableBody =
        document.getElementById('metricsTableBody');

    metricsSection.style.display = 'block';

    metricsGrid.innerHTML = '';

    metricsTableBody.innerHTML = '';

    const modelNames = Object.keys(metrics);

    modelNames.forEach(modelName => {

        const m = metrics[modelName];

        ['accuracy', 'precision', 'recall', 'f1Score'].forEach(metric => {

            const card = document.createElement('div');

            card.className = 'metric-card';

            const value =
                typeof m[metric] === 'number'
                    ? m[metric]
                    : parseFloat(m[metric]);

            card.innerHTML = `
                <div class="metric-label">
                    ${escapeHTML(modelName)} - ${metric.charAt(0).toUpperCase() + metric.slice(1).replace(/([A-Z])/g, ' $1').trim()}
                </div>

                <div class="metric-value">
                    ${(value * 100).toFixed(2)}%
                </div>
            `;

            metricsGrid.appendChild(card);
        });

        const row = document.createElement('tr');

        row.innerHTML = `
            <td><strong>${escapeHTML(modelName)}</strong></td>
            <td>${(m.accuracy * 100).toFixed(2)}%</td>
            <td>${(m.precision * 100).toFixed(2)}%</td>
            <td>${(m.recall * 100).toFixed(2)}%</td>
            <td>${(m.f1Score * 100).toFixed(2)}%</td>
        `;

        metricsTableBody.appendChild(row);

    });

    createPerformanceChart(metrics);
}

function createPerformanceChart(metrics) {

    const ctx = document.getElementById('performanceChart');

    if (!ctx) return;

    const context = ctx.getContext('2d');

    if (performanceChart) {
        performanceChart.destroy();
    }

    const models = Object.keys(metrics);

    const metricKeys = [
        'accuracy',
        'precision',
        'recall',
        'f1Score'
    ];

    const metricLabels = [
        'Accuracy',
        'Precision',
        'Recall',
        'F1-Score'
    ];

    const colors = [
        '#2563eb',
        '#10b981',
        '#f59e0b',
        '#8b5cf6'
    ];

    performanceChart = new Chart(context, {

        type: 'bar',

        data: {

            labels: models,

            datasets: metricKeys.map((key, index) => ({

                label: metricLabels[index],

                data: models.map(
                    model => (metrics[model][key] || 0) * 100
                ),

                backgroundColor: colors[index],

                borderColor: colors[index],

                borderWidth: 1

            }))

        },

        options: {

            responsive: true,

            maintainAspectRatio: true,

            scales: {

                y: {

                    beginAtZero: true,

                    max: 100,

                    ticks: {

                        callback: function(value) {
                            return value + '%';
                        }

                    }

                }

            },

            plugins: {

                legend: {
                    position: 'top'
                },

                title: {
                    display: true,
                    text: 'Model Performance Comparison'
                }

            }

        }

    });
}

function displayConfusionMatrices(metrics) {

    const confusionSection =
        document.getElementById('confusionSection');

    confusionSection.style.display = 'block';

    const matrixIds = {

        'Decision Tree': 'dtConfusion',

        'Random Forest': 'rfConfusion',

        'Logistic Regression': 'lrConfusion'

    };

    Object.keys(metrics).forEach(modelName => {

        const confusion =
            metrics[modelName].confusion || {};

        const matrixId = matrixIds[modelName];

        if (!matrixId) return;

        const matrixDiv =
            document.getElementById(matrixId);

        if (!matrixDiv) return;

        matrixDiv.innerHTML = `

            <div class="confusion-cell tp" title="True Positive">
                TP: ${escapeHTML(confusion.TP ?? 0)}
            </div>

            <div class="confusion-cell fp" title="False Positive">
                FP: ${escapeHTML(confusion.FP ?? 0)}
            </div>

            <div class="confusion-cell tn" title="True Negative">
                TN: ${escapeHTML(confusion.TN ?? 0)}
            </div>

            <div class="confusion-cell fn" title="False Negative">
                FN: ${escapeHTML(confusion.FN ?? 0)}
            </div>

        `;

    });

}

function displayPredictions(predictions, predictionsMeta) {

    const predictionsSection =
        document.getElementById('predictionsSection');

    const predictionSummary =
        document.getElementById('predictionSummary');

    if (!predictionsSection || !predictionSummary) {
        return;
    }

    predictionsSection.style.display = 'block';

    predictionSummary.innerHTML = '';

    const p = predictions || {};

    const normal = Number(p.Normal) || 0;

    const attack = Number(p.Attack) || 0;

    const dos = Number(p.DoS) || 0;

    const exploits = Number(p.Exploits) || 0;

    const recon = Number(p.Reconnaissance) || 0;

    const nTest = normal + attack;

    const metaNote =
        predictionsMeta && predictionsMeta.attack_type_note
            ? predictionsMeta.attack_type_note
            : '';

    function addRowTitle(title) {

        const h = document.createElement('h3');

        h.className = 'prediction-subsection-title';

        h.textContent = title;

        predictionSummary.appendChild(h);
    }

    function addCard(label, count, pct, cssClass) {

        const card = document.createElement('div');

        card.className =
            'summary-card ' +
            (cssClass || label.toLowerCase().replace(/\s/g, '-'));

        card.innerHTML = `

            <div class="summary-label">
                ${escapeHTML(label)}
            </div>

            <div class="summary-value">
                ${escapeHTML(count)}
            </div>

            <div class="summary-percentage">
                ${escapeHTML(pct)}
            </div>

        `;

        predictionSummary.appendChild(card);
    }

    addRowTitle('Binary classification (test split)');

    addCard(
        'Normal',
        normal,
        nTest > 0
            ? ((normal / nTest) * 100).toFixed(2) + '% of test rows'
            : '0%',
        'normal'
    );

    addCard(
        'Attack',
        attack,
        nTest > 0
            ? ((attack / nTest) * 100).toFixed(2) + '% of test rows'
            : '0%',
        'attack'
    );

    addRowTitle(
        'Attack types (partition of predicted attacks)'
    );

    function pctOfPredictedAttacks(c) {

        if (attack <= 0) return '—';

        return (
            (Number(c) / attack) * 100
        ).toFixed(2) + '% of predicted attacks';
    }

    addCard(
        'DoS',
        dos,
        pctOfPredictedAttacks(dos),
        'dos'
    );

    addCard(
        'Exploits',
        exploits,
        pctOfPredictedAttacks(exploits),
        'exploits'
    );

    addCard(
        'Reconnaissance',
        recon,
        pctOfPredictedAttacks(recon),
        'reconnaissance'
    );

    if (metaNote) {

        const note = document.createElement('p');

        note.className = 'prediction-meta-note';

        note.textContent = metaNote;

        predictionSummary.appendChild(note);

    }

    const chartBreakdown = {

        Normal: normal,

        DoS: dos,

        Exploits: exploits,

        Reconnaissance: recon

    };

    createPredictionCharts(chartBreakdown);

}

function createPredictionCharts(predictions) {

    const pieCanvas =
        document.getElementById('predictionPieChart');

    const barCanvas =
        document.getElementById('predictionBarChart');

    if (!pieCanvas || !barCanvas) return;

    const pieCtx = pieCanvas.getContext('2d');

    const barCtx = barCanvas.getContext('2d');

    if (predictionPieChart) {
        predictionPieChart.destroy();
    }

    if (predictionBarChart) {
        predictionBarChart.destroy();
    }

    const labels = Object.keys(predictions);

    const data = labels.map(
        l => Number(predictions[l]) || 0
    );

    const colors = {

        'Normal': '#10b981',

        'Attack': '#ef4444',

        'DoS': '#dc2626',

        'Exploits': '#8b5cf6',

        'Reconnaissance': '#f59e0b',

        'Probe (Reconnaissance)': '#f59e0b'

    };

    const bgColors = labels.map(
        l => colors[l] || '#6b7280'
    );

    predictionPieChart = new Chart(pieCtx, {

        type: 'pie',

        data: {

            labels: labels,

            datasets: [{

                data: data,

                backgroundColor: bgColors,

                borderWidth: 2,

                borderColor: '#fff'

            }]

        },

        options: {

            responsive: true,

            maintainAspectRatio: true,

            plugins: {

                legend: {
                    position: 'right'
                },

                title: {

                    display: true,

                    text: 'Test rows: Normal and attack-type breakdown'

                }

            }

        }

    });

    predictionBarChart = new Chart(barCtx, {

        type: 'bar',

        data: {

            labels: labels,

            datasets: [{

                label: 'Row count',

                data: data,

                backgroundColor: bgColors,

                borderColor: bgColors,

                borderWidth: 1

            }]

        },

        options: {

            responsive: true,

            maintainAspectRatio: true,

            scales: {

                y: {
                    beginAtZero: true
                }

            },

            plugins: {

                legend: {
                    display: false
                },

                title: {

                    display: true,

                    text: 'Counts by category (same partition as pie)'

                }

            }

        }

    });

}

// Download analysis results as PDF.
function downloadReport() {

    if (!analysisResult) {

        alert('Please run analysis first.');

        return;
    }

    if (!window.jspdf || !window.jspdf.jsPDF) {

        alert(
            'PDF library failed to load. Check your network connection and refresh the page.'
        );

        return;
    }

    try {

        const { jsPDF } = window.jspdf;

        const doc = new jsPDF({
            unit: 'mm',
            format: 'a4'
        });

        const pageW = doc.internal.pageSize.getWidth();

        const margin = 14;

        let y = 16;

        doc.setFont('helvetica', 'bold');

        doc.setFontSize(16);

        doc.text(
            'SecuraAI — ML Analysis Report',
            margin,
            y
        );

        y += 8;

        doc.setFont('helvetica', 'normal');

        doc.setFontSize(10);

        doc.text(
            'Generated: ' + new Date().toLocaleString(),
            margin,
            y
        );

        y += 6;

        if (lastDatasetFileName) {

            doc.text(
                'Dataset file: ' + lastDatasetFileName,
                margin,
                y
            );

            y += 6;
        }

        doc.text(
            'Training uses 90% of rows; metrics reflect the held-out 10% test split.',
            margin,
            y
        );

        y += 10;

        const metrics = analysisResult.metrics || {};

        const perfHead = [[

            'Model',

            'Accuracy',

            'Precision',

            'Recall',

            'F1-Score'

        ]];

        const perfBody = Object.keys(metrics).map(function(name) {

            const m = metrics[name];

            function pct(v) {

                const n =
                    typeof v === 'number'
                        ? v
                        : parseFloat(v);

                return (
                    isFinite(n)
                        ? (n * 100).toFixed(2)
                        : '0.00'
                ) + '%';
            }

            return [

                name,

                pct(m.accuracy),

                pct(m.precision),

                pct(m.recall),

                pct(m.f1Score)

            ];

        });

        doc.setFont('helvetica', 'bold');

        doc.setFontSize(12);

        doc.text(
            'Model performance',
            margin,
            y
        );

        doc.autoTable({

            startY: y + 6,

            head: perfHead,

            body: perfBody,

            theme: 'striped',

            styles: {
                fontSize: 9,
                cellPadding: 2
            },

            headStyles: {
                fillColor: [15, 23, 42]
            },

            margin: {
                left: margin,
                right: margin
            }

        });

        y = doc.lastAutoTable.finalY + 14;

        doc.setFont('helvetica', 'bold');

        doc.setFontSize(12);

        doc.text(
            'Confusion matrix counts (test set)',
            margin,
            y
        );

        const cmHead = [[

            'Model',

            'TP',

            'FP',

            'TN',

            'FN'

        ]];

        const cmBody = Object.keys(metrics).map(function(name) {

            const c = metrics[name].confusion || {};

            return [

                name,

                String(c.TP ?? 0),

                String(c.FP ?? 0),

                String(c.TN ?? 0),

                String(c.FN ?? 0)

            ];

        });

        doc.autoTable({

            startY: y + 6,

            head: cmHead,

            body: cmBody,

            theme: 'striped',

            styles: {
                fontSize: 9,
                cellPadding: 2
            },

            headStyles: {
                fillColor: [15, 23, 42]
            },

            margin: {
                left: margin,
                right: margin
            }

        });

        y = doc.lastAutoTable.finalY + 14;

        const pred = analysisResult.predictions || {};

        const predHead = [[
            'Category',
            'Count'
        ]];

        const predBody = [];

        [

            'Normal',

            'Attack',

            'DoS',

            'Exploits',

            'Reconnaissance'

        ].forEach(function(key) {

            if (
                pred[key] !== undefined &&
                pred[key] !== null
            ) {

                predBody.push([
                    key,
                    String(pred[key])
                ]);

            }

        });

        if (predBody.length === 0) {

            predBody.push([
                '(no prediction summary)',
                '-'
            ]);

        }

        if (y > 230) {

            doc.addPage();

            y = 20;
        }

        doc.setFont('helvetica', 'bold');

        doc.setFontSize(12);

        doc.text(
            'Classification summary (test split)',
            margin,
            y
        );

        doc.autoTable({

            startY: y + 6,

            head: predHead,

            body: predBody,

            theme: 'striped',

            styles: {
                fontSize: 9,
                cellPadding: 2
            },

            headStyles: {
                fillColor: [15, 23, 42]
            },

            margin: {
                left: margin,
                right: margin
            }

        });

        y = doc.lastAutoTable.finalY + 10;

        const meta = analysisResult.predictions_meta;

        if (meta && meta.attack_type_note) {

            let note = String(meta.attack_type_note);

            if (note.length > 280) {

                note = note.slice(0, 277) + '...';

            }

            if (y > 250) {

                doc.addPage();

                y = 16;
            }

            doc.setFont('helvetica', 'italic');

            doc.setFontSize(8);

            const lines = doc.splitTextToSize(
                'Note: ' + note,
                pageW - 2 * margin
            );

            doc.text(
                lines,
                margin,
                y
            );

        }

        const safeName =
            'SecuraAI-report-' +
            new Date().toISOString().slice(0, 10) +
            '.pdf';

        doc.save(safeName);

    } catch (e) {

        alert(
            'Could not generate PDF: ' +
            (e && e.message ? e.message : String(e))
        );

    }

}

// Dashboard styles.
const style = document.createElement('style');

style.textContent = `

    .badge {
        padding: 0.25rem 0.75rem;
        border-radius: 1rem;
        font-size: 0.875rem;
        font-weight: 600;
        display: inline-block;
    }

    .badge-normal {
        background: #10b981;
        color: white;
    }

    .badge-attack {
        background: #ef4444;
        color: white;
    }

    .badge-dos {
        background: #ef4444;
        color: white;
    }

    .badge-probe {
        background: #f59e0b;
        color: white;
    }

    .badge-exploits {
        background: #8b5cf6;
        color: white;
    }

    #uploadAreaDataset {
        min-height: 160px;
    }

    .prediction-subsection-title {
        grid-column: 1 / -1;
        margin: 1.25rem 0 0.5rem 0;
        font-size: 1.05rem;
        color: var(--text-primary, #fff);
        font-weight: 600;
    }

    .prediction-meta-note {
        grid-column: 1 / -1;
        font-size: 0.85rem;
        color: var(--text-muted, #94a3b8);
        margin-top: 0.5rem;
        line-height: 1.5;
    }

    .summary-card.reconnaissance .summary-label {
        font-size: 0.9rem;
    }

`;

document.head.appendChild(style);
