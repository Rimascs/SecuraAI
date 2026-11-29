<?php
session_start();
$currentPage = 'faq';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - SecuraAI</title>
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
                        <i class="fas fa-question-circle"></i>
                        AI Support Desk
                    </span>
                </div>
                <h1 class="hero-title">SecuraAI Knowledge Base</h1>
                <p class="hero-subtitle">Find fast, trusted answers about how our AI-powered intrusion detection system keeps your network safe.</p>
            </div>
            <div class="hero-image">
                <img src="photo.jpeg" alt="FAQ Illustration">
              
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="features" style="padding: 5rem 0;">
        <div class="container">

            <div class="faq-container" style="max-width: 900px; margin: 0 auto;">
                <div class="faq-item" style="background: rgba(15, 23, 42, 0.8); backdrop-filter: blur(20px); border: 1px solid rgba(0, 240, 255, 0.3); border-radius: 1.5rem; margin-bottom: 1.5rem; overflow: hidden; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.8), 0 0 20px rgba(0, 240, 255, 0.2); transition: all 0.3s;">
                    <div class="faq-question" style="padding: 1.5rem; cursor: pointer; display: flex; justify-content: space-between; align-items: center; transition: all 0.3s;">
                        <h3 style="margin: 0; color: var(--text-primary); font-size: 1.2rem; font-weight: 600;">What is SecuraAI?</h3>
                        <i class="fas fa-chevron-down" style="color: var(--primary-color); transition: transform 0.3s;"></i>
                    </div>
                    <div class="faq-answer" style="max-height: 0; overflow: hidden; transition: max-height 0.3s ease-out;">
                        <div style="padding: 0 1.5rem 1.5rem; color: var(--text-secondary); line-height: 1.6;">
                            <p>SecuraAI is an AI-powered Intrusion Detection System that uses machine learning algorithms to analyze network traffic datasets offline and classify them as Normal traffic or various types of attacks (DoS, Probe, Exploits).</p>
                        </div>
                    </div>
                </div>

                <div class="faq-item" style="background: rgba(15, 23, 42, 0.8); backdrop-filter: blur(20px); border: 1px solid rgba(0, 240, 255, 0.3); border-radius: 1.5rem; margin-bottom: 1.5rem; overflow: hidden; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.8), 0 0 20px rgba(0, 240, 255, 0.2); transition: all 0.3s;">
                    <div class="faq-question" style="padding: 1.5rem; cursor: pointer; display: flex; justify-content: space-between; align-items: center; transition: all 0.3s;">
                        <h3 style="margin: 0; color: var(--text-primary); font-size: 1.2rem; font-weight: 600;">Which machine learning algorithms does the system use?</h3>
                        <i class="fas fa-chevron-down" style="color: var(--primary-color); transition: transform 0.3s;"></i>
                    </div>
                    <div class="faq-answer" style="max-height: 0; overflow: hidden; transition: max-height 0.3s ease-out;">
                        <div style="padding: 0 1.5rem 1.5rem; color: var(--text-secondary); line-height: 1.6;">
                            <p>The system uses three supervised machine learning algorithms:</p>
                            <ul style="margin: 1rem 0; padding-left: 1.5rem;">
                                <li>Decision Tree (DT)</li>
                                <li>Random Forest (RF)</li>
                                <li>Logistic Regression (LR)</li>
                            </ul>
                            <p>All three models are trained simultaneously and their performance is compared to provide the best results.</p>
                        </div>
                    </div>
                </div>

                <div class="faq-item" style="background: rgba(15, 23, 42, 0.8); backdrop-filter: blur(20px); border: 1px solid rgba(0, 240, 255, 0.3); border-radius: 1.5rem; margin-bottom: 1.5rem; overflow: hidden; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.8), 0 0 20px rgba(0, 240, 255, 0.2); transition: all 0.3s;">
                    <div class="faq-question" style="padding: 1.5rem; cursor: pointer; display: flex; justify-content: space-between; align-items: center; transition: all 0.3s;">
                        <h3 style="margin: 0; color: var(--text-primary); font-size: 1.2rem; font-weight: 600;">What types of attacks can the system detect?</h3>
                        <i class="fas fa-chevron-down" style="color: var(--primary-color); transition: transform 0.3s;"></i>
                    </div>
                    <div class="faq-answer" style="max-height: 0; overflow: hidden; transition: max-height 0.3s ease-out;">
                        <div style="padding: 0 1.5rem 1.5rem; color: var(--text-secondary); line-height: 1.6;">
                            <p>The system can classify network traffic into:</p>
                            <ul style="margin: 1rem 0; padding-left: 1.5rem;">
                                <li><strong>Normal:</strong> Legitimate network traffic</li>
                                <li><strong>DoS Attack:</strong> Denial of Service attacks</li>
                                <li><strong>Probe (Reconnaissance):</strong> Information gathering attacks</li>
                                <li><strong>Exploits:</strong> Attacks exploiting vulnerabilities</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="faq-item" style="background: rgba(15, 23, 42, 0.8); backdrop-filter: blur(20px); border: 1px solid rgba(0, 240, 255, 0.3); border-radius: 1.5rem; margin-bottom: 1.5rem; overflow: hidden; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.8), 0 0 20px rgba(0, 240, 255, 0.2); transition: all 0.3s;">
                    <div class="faq-question" style="padding: 1.5rem; cursor: pointer; display: flex; justify-content: space-between; align-items: center; transition: all 0.3s;">
                        <h3 style="margin: 0; color: var(--text-primary); font-size: 1.2rem; font-weight: 600;">What file formats are supported for dataset upload?</h3>
                        <i class="fas fa-chevron-down" style="color: var(--primary-color); transition: transform 0.3s;"></i>
                    </div>
                    <div class="faq-answer" style="max-height: 0; overflow: hidden; transition: max-height 0.3s ease-out;">
                        <div style="padding: 0 1.5rem 1.5rem; color: var(--text-secondary); line-height: 1.6;">
                            <p>The system supports common dataset formats including CSV, JSON, and Excel files. Make sure your dataset contains network traffic features in a structured format.</p>
                        </div>
                    </div>
                </div>

                <div class="faq-item" style="background: rgba(15, 23, 42, 0.8); backdrop-filter: blur(20px); border: 1px solid rgba(0, 240, 255, 0.3); border-radius: 1.5rem; margin-bottom: 1.5rem; overflow: hidden; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.8), 0 0 20px rgba(0, 240, 255, 0.2); transition: all 0.3s;">
                    <div class="faq-question" style="padding: 1.5rem; cursor: pointer; display: flex; justify-content: space-between; align-items: center; transition: all 0.3s;">
                        <h3 style="margin: 0; color: var(--text-primary); font-size: 1.2rem; font-weight: 600;">How does the preprocessing work?</h3>
                        <i class="fas fa-chevron-down" style="color: var(--primary-color); transition: transform 0.3s;"></i>
                    </div>
                    <div class="faq-answer" style="max-height: 0; overflow: hidden; transition: max-height 0.3s ease-out;">
                        <div style="padding: 0 1.5rem 1.5rem; color: var(--text-secondary); line-height: 1.6;">
                            <p>The preprocessing stage includes:</p>
                            <ul style="margin: 1rem 0; padding-left: 1.5rem;">
                                <li>Data cleaning (handling missing values, outliers)</li>
                                <li>Feature selection (selecting relevant features for training)</li>
                                <li>Encoding (converting categorical data to numerical format)</li>
                            </ul>
                            <p>This process ensures the data is ready for machine learning model training.</p>
                        </div>
                    </div>
                </div>

                <div class="faq-item" style="background: rgba(15, 23, 42, 0.8); backdrop-filter: blur(20px); border: 1px solid rgba(0, 240, 255, 0.3); border-radius: 1.5rem; margin-bottom: 1.5rem; overflow: hidden; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.8), 0 0 20px rgba(0, 240, 255, 0.2); transition: all 0.3s;">
                    <div class="faq-question" style="padding: 1.5rem; cursor: pointer; display: flex; justify-content: space-between; align-items: center; transition: all 0.3s;">
                        <h3 style="margin: 0; color: var(--text-primary); font-size: 1.2rem; font-weight: 600;">What performance metrics are provided?</h3>
                        <i class="fas fa-chevron-down" style="color: var(--primary-color); transition: transform 0.3s;"></i>
                    </div>
                    <div class="faq-answer" style="max-height: 0; overflow: hidden; transition: max-height 0.3s ease-out;">
                        <div style="padding: 0 1.5rem 1.5rem; color: var(--text-secondary); line-height: 1.6;">
                            <p>For each machine learning model, the system calculates and displays:</p>
                            <ul style="margin: 1rem 0; padding-left: 1.5rem;">
                                <li><strong>Accuracy:</strong> Overall correctness of predictions</li>
                                <li><strong>Precision:</strong> True positive rate among positive predictions</li>
                                <li><strong>Recall:</strong> True positive rate among actual positives</li>
                                <li><strong>F1-Score:</strong> Harmonic mean of precision and recall</li>
                            </ul>
                            <p>Additionally, confusion matrices (TP, FP, TN, FN) are provided for detailed analysis.</p>
                        </div>
                    </div>
                </div>

                <div class="faq-item" style="background: rgba(15, 23, 42, 0.8); backdrop-filter: blur(20px); border: 1px solid rgba(0, 240, 255, 0.3); border-radius: 1.5rem; margin-bottom: 1.5rem; overflow: hidden; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.8), 0 0 20px rgba(0, 240, 255, 0.2); transition: all 0.3s;">
                    <div class="faq-question" style="padding: 1.5rem; cursor: pointer; display: flex; justify-content: space-between; align-items: center; transition: all 0.3s;">
                        <h3 style="margin: 0; color: var(--text-primary); font-size: 1.2rem; font-weight: 600;">Can I download the analysis results?</h3>
                        <i class="fas fa-chevron-down" style="color: var(--primary-color); transition: transform 0.3s;"></i>
                    </div>
                    <div class="faq-answer" style="max-height: 0; overflow: hidden; transition: max-height 0.3s ease-out;">
                        <div style="padding: 0 1.5rem 1.5rem; color: var(--text-secondary); line-height: 1.6;">
                            <p>Yes! The system allows you to download comprehensive PDF reports containing all analysis results, performance metrics, visualizations, and predictions for documentation and further analysis.</p>
                        </div>
                    </div>
                </div>

                <div class="faq-item" style="background: rgba(15, 23, 42, 0.8); backdrop-filter: blur(20px); border: 1px solid rgba(0, 240, 255, 0.3); border-radius: 1.5rem; margin-bottom: 1.5rem; overflow: hidden; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.8), 0 0 20px rgba(0, 240, 255, 0.2); transition: all 0.3s;">
                    <div class="faq-question" style="padding: 1.5rem; cursor: pointer; display: flex; justify-content: space-between; align-items: center; transition: all 0.3s;">
                        <h3 style="margin: 0; color: var(--text-primary); font-size: 1.2rem; font-weight: 600;">How long does the analysis take?</h3>
                        <i class="fas fa-chevron-down" style="color: var(--primary-color); transition: transform 0.3s;"></i>
                    </div>
                    <div class="faq-answer" style="max-height: 0; overflow: hidden; transition: max-height 0.3s ease-out;">
                        <div style="padding: 0 1.5rem 1.5rem; color: var(--text-secondary); line-height: 1.6;">
                            <p>The analysis time depends on the size of your dataset. Typically, for datasets with thousands of records, the complete process (preprocessing, training, and prediction) takes less than 5 minutes. Larger datasets may take longer.</p>
                        </div>
                    </div>
                </div>

                <div class="faq-item" style="background: rgba(15, 23, 42, 0.8); backdrop-filter: blur(20px); border: 1px solid rgba(0, 240, 255, 0.3); border-radius: 1.5rem; margin-bottom: 1.5rem; overflow: hidden; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.8), 0 0 20px rgba(0, 240, 255, 0.2); transition: all 0.3s;">
                    <div class="faq-question" style="padding: 1.5rem; cursor: pointer; display: flex; justify-content: space-between; align-items: center; transition: all 0.3s;">
                        <h3 style="margin: 0; color: var(--text-primary); font-size: 1.2rem; font-weight: 600;">Is my data secure?</h3>
                        <i class="fas fa-chevron-down" style="color: var(--primary-color); transition: transform 0.3s;"></i>
                    </div>
                    <div class="faq-answer" style="max-height: 0; overflow: hidden; transition: max-height 0.3s ease-out;">
                        <div style="padding: 0 1.5rem 1.5rem; color: var(--text-secondary); line-height: 1.6;">
                            <p>Yes, we take data security seriously. Your datasets are processed securely, and we follow best practices for data privacy and protection. All data processing is done offline, and sensitive information is handled with care.</p>
                        </div>
                    </div>
                </div>

                <div class="faq-item" style="background: rgba(15, 23, 42, 0.8); backdrop-filter: blur(20px); border: 1px solid rgba(0, 240, 255, 0.3); border-radius: 1.5rem; margin-bottom: 1.5rem; overflow: hidden; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.8), 0 0 20px rgba(0, 240, 255, 0.2); transition: all 0.3s;">
                    <div class="faq-question" style="padding: 1.5rem; cursor: pointer; display: flex; justify-content: space-between; align-items: center; transition: all 0.3s;">
                        <h3 style="margin: 0; color: var(--text-primary); font-size: 1.2rem; font-weight: 600;">Do I need to be a machine learning expert to use this system?</h3>
                        <i class="fas fa-chevron-down" style="color: var(--primary-color); transition: transform 0.3s;"></i>
                    </div>
                    <div class="faq-answer" style="max-height: 0; overflow: hidden; transition: max-height 0.3s ease-out;">
                        <div style="padding: 0 1.5rem 1.5rem; color: var(--text-secondary); line-height: 1.6;">
                            <p>No! The system is designed to be user-friendly. You only need to upload your dataset and click the analyze button. The system handles all the technical aspects including preprocessing, model training, and result visualization automatically.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include __DIR__ . '/includes/footer.php'; ?>

    <script src="js/script.js"></script>
    <script>
        (function () {
            const defaultBorder = 'rgba(0, 240, 255, 0.3)';
            const activeBorder = 'rgba(0, 240, 255, 0.6)';
            const defaultShadow = '0 8px 32px rgba(0, 0, 0, 0.8), 0 0 20px rgba(0, 240, 255, 0.2)';
            const activeShadow = '0 8px 32px rgba(0, 0, 0, 0.8), 0 0 30px rgba(0, 240, 255, 0.4)';
            const faqItems = document.querySelectorAll('.faq-item');

            if (!faqItems.length) return;

            const resetItem = (faqItem) => {
                const answerEl = faqItem.querySelector('.faq-answer');
                const iconEl = faqItem.querySelector('.faq-question i');
                faqItem.classList.remove('active');
                if (answerEl) answerEl.style.maxHeight = '0px';
                if (iconEl) iconEl.style.transform = 'rotate(0deg)';
                faqItem.style.borderColor = defaultBorder;
                faqItem.style.boxShadow = defaultShadow;
            };

            faqItems.forEach((item) => {
                const question = item.querySelector('.faq-question');
                const answer = item.querySelector('.faq-answer');
                const icon = question ? question.querySelector('i') : null;

                if (!question || !answer) return;

                question.addEventListener('click', () => {
                    const wasActive = item.classList.contains('active');
                    faqItems.forEach(resetItem);

                    if (!wasActive) {
                        item.classList.add('active');
                        const content = answer.querySelector('div');
                        const targetHeight = content ? content.scrollHeight : answer.scrollHeight;
                        answer.style.maxHeight = `${targetHeight}px`;
                        if (icon) icon.style.transform = 'rotate(180deg)';
                        item.style.borderColor = activeBorder;
                        item.style.boxShadow = activeShadow;
                    }
                });
            });
        })();
    </script>
</body>
</html>
