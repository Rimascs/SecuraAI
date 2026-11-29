<?php
session_start();
$currentPage = 'home';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SecuraAI - AI-Powered Intrusion Detection System</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navigation -->
    <?php include __DIR__ . '/includes/nav.php'; ?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-background">
            <div class="hero-overlay"></div>
        </div>
        <div class="container hero-content">
            <div class="hero-text">
                <div class="hero-badge">
                    <span class="btn btn-secondary" style="pointer-events: none; border-radius: 999px;">
                        <i class="fas fa-sparkles"></i>
                        Academic Cybersecurity Project
                    </span>
                </div>
                <h1 class="hero-title">AI-Powered Intrusion Detection System</h1>
                <p class="hero-subtitle">Analyze uploaded network traffic datasets offline using machine learning to identify potential intrusions and compare model performance.</p>
              
         
          
            </div>
            <div class="hero-image">
                <img src="photo.jpeg" alt="AI Security">
              
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <h2 class="section-title">Key Features</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-brain"></i>
                    </div>
                    <h3>Machine Learning Models</h3>
                    <p>Advanced ML algorithms including Decision Tree, Random Forest, and Logistic Regression for accurate threat detection.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3>Offline Analysis</h3>
                    <p>Process network traffic datasets offline and generate classification results with detailed performance metrics.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-bug"></i>
                    </div>
                    <h3>Attack Classification</h3>
                    <p>Identify and classify different types of attacks including DoS, Probe (Reconnaissance), and Exploits with high precision.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <h3>Performance Metrics</h3>
                    <p>Comprehensive evaluation using Accuracy, Precision, Recall, and F1-Score with visual comparisons.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-table"></i>
                    </div>
                    <h3>Confusion Matrix</h3>
                    <p>Detailed confusion matrices for each model showing TP, FP, TN, and FN values for transparency.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-file-download"></i>
                    </div>
                    <h3>Report Generation</h3>
                    <p>Download comprehensive PDF reports with all analysis results and visualizations for documentation.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Attack Types Section -->
    <section class="attack-types">
        <div class="container">
            <h2 class="section-title">Detected Attack Types</h2>
            <div class="attack-grid">
                <div class="attack-card">
                    <img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=400&q=80" alt="DoS Attack">
                    <div class="attack-content">
                        <h3>DoS Attack</h3>
                        <p>Denial of Service attacks designed to overwhelm network resources and make services unavailable.</p>
                    </div>
                </div>
                <div class="attack-card">
                    <img src="https://images.unsplash.com/photo-1563013544-824ae1b704d3?w=400&q=80" alt="Probe Attack">
                    <div class="attack-content">
                        <h3>Probe (Reconnaissance)</h3>
                        <p>Information gathering attacks used to scan and explore network vulnerabilities before actual exploitation.</p>
                    </div>
                </div>
                <div class="attack-card">
                    <img src="https://images.unsplash.com/photo-1555949963-aa79dcee981c?w=400&q=80" alt="Exploits">
                    <div class="attack-content">
                        <h3>Exploits</h3>
                        <p>Attacks that take advantage of vulnerabilities in software or systems to gain unauthorized access.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Footer -->
    <?php include __DIR__ . '/includes/footer.php'; ?>

    <script src="js/script.js"></script>
</body>
</html>
