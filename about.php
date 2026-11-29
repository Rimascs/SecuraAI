<?php
session_start();
$currentPage = 'about';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - SecuraAI</title>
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
                        <i class="fas fa-info-circle"></i>
                        About Our Platform
                    </span>
                </div>
                <h1 class="hero-title">About SecuraAI</h1>
                <p class="hero-subtitle">Advanced AI-powered intrusion detection system that leverages machine learning to protect networks from cyber threats. Our cutting-edge technology analyzes network traffic to identify and classify potential attacks before they cause damage.</p>
                <div class="hero-buttons">
                    <a href="<?php echo (isset($_SESSION['logged_in']) && $_SESSION['logged_in']) ? 'dashboard.php' : 'register.php'; ?>" class="btn btn-primary">
                        <i class="fas fa-rocket"></i>
                        Get Started
                    </a>
                    <a href="contact.php" class="btn btn-secondary">
                        <i class="fas fa-envelope"></i>
                        Contact Us
                    </a>
                </div>
            </div>
            <div class="hero-image">
                <img src="photo.jpeg" alt="Network Security">
              
            </div>
        </div>
    </section>

    <!-- Mission Section -->
    <section class="features">
        <div class="container">
            <h2 class="section-title">Our Mission</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h3>Mission Statement</h3>
                    <p>SecuraAI is a cutting-edge Intrusion Detection System that leverages artificial intelligence and machine learning to protect networks from cyber threats. Our system analyzes network traffic datasets to identify and classify potential attacks before they can cause damage.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-brain"></i>
                    </div>
                    <h3>AI-Powered Intelligence</h3>
                    <p>We use advanced machine learning algorithms to continuously learn and adapt to new threat patterns, ensuring your network stays protected against evolving cyber attacks.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shield-virus"></i>
                    </div>
                    <h3>Proactive Defense</h3>
                    <p>Our predictive analytics approach identifies threats before they impact your infrastructure, enabling proactive security measures and minimizing downtime.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="how-it-works">
        <div class="container">
            <h2 class="section-title">How It Works</h2>
            <p class="section-lead" style="text-align: center; color: var(--text-secondary); max-width: 720px; margin: 0 auto 3rem;">Our system uses three powerful supervised machine learning algorithms to analyze network traffic data:</p>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-sitemap"></i>
                    </div>
                    <h3>Decision Tree (DT)</h3>
                    <p>A tree-based model that makes decisions by splitting data based on feature values, providing clear interpretability and fast classification.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-project-diagram"></i>
                    </div>
                    <h3>Random Forest (RF)</h3>
                    <p>An ensemble method that combines multiple decision trees for improved accuracy and robustness against overfitting.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3>Logistic Regression (LR)</h3>
                    <p>A statistical model that predicts the probability of binary classification, offering fast training and reliable performance metrics.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="how-it-works">
        <div class="container">
            
            <div class="steps">
                <div class="step">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <h3>Upload Dataset</h3>
                        <p>Upload your network traffic dataset in a supported format.</p>
                    </div>
                </div>
                <div class="step-arrow">
                    <i class="fas fa-arrow-right"></i>
                </div>
                <div class="step">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <h3>Data Preprocessing</h3>
                        <p>Automatic data cleaning, feature selection, and encoding.</p>
                    </div>
                </div>
                <div class="step-arrow">
                    <i class="fas fa-arrow-right"></i>
                </div>
                <div class="step">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <h3>Model Training</h3>
                        <p>Train three ML models simultaneously on your data.</p>
                    </div>
                </div>
                <div class="step-arrow">
                    <i class="fas fa-arrow-right"></i>
                </div>
                <div class="step">
                    <div class="step-number">4</div>
                    <div class="step-content">
                        <h3>Get Results</h3>
                        <p>View predictions, performance metrics, and detailed analysis.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Attack Classification Section -->
    <section class="attack-types">
        <div class="container">
            <h2 class="section-title">Attack Classification</h2>
            <p class="section-lead" style="text-align: center; color: var(--text-secondary); max-width: 720px; margin: 0 auto 3rem;">Our system can detect and classify network traffic into the following categories:</p>
            <div class="attack-grid">
          
                <div class="attack-card">
                    <img src="dos-attack.jpg" alt="DoS Attack">
                    <div class="attack-content">
                        <h3>DoS Attack</h3>
                        <p>Denial of Service attacks designed to overwhelm network resources and make services unavailable.</p>
                    </div>
                </div>
                <div class="attack-card">
                    <img src="Probe.jpeg" alt="Probe Attack">
                    <div class="attack-content">
                        <h3>Probe (Reconnaissance)</h3>
                        <p>Information gathering attacks that scan and explore network vulnerabilities before actual exploitation.</p>
                    </div>
                </div>
                <div class="attack-card">
                    <img src="Exploits.jpeg" alt="Exploits">
                    <div class="attack-content">
                        <h3>Exploits</h3>
                        <p>Attacks that exploit vulnerabilities in software or systems to gain unauthorized access.</p>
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
