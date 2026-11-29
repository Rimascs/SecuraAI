
<div align="center">

<img src="SecuraAI.png" alt="SecuraAI Banner" width="100%">

# SecuraAI

### AI-Powered Predictive Cyber Defense

**Machine Learning · Cybersecurity · Secure Web Development**

![Python](https://img.shields.io/badge/Python-0B192B?style=for-the-badge&logo=python&logoColor=5EEAD4)
![PHP](https://img.shields.io/badge/PHP-0B192B?style=for-the-badge&logo=php&logoColor=5EEAD4)
![MySQL](https://img.shields.io/badge/MySQL-0B192B?style=for-the-badge&logo=mysql&logoColor=5EEAD4)
![Scikit-learn](https://img.shields.io/badge/Scikit_Learn-0B192B?style=for-the-badge&logo=scikitlearn&logoColor=5EEAD4)
![Chart.js](https://img.shields.io/badge/Chart.js-0B192B?style=for-the-badge&logo=chartdotjs&logoColor=5EEAD4)

![Project](https://img.shields.io/badge/Project-Graduation-0D9488)
![Year](https://img.shields.io/badge/Year-2026-0B192B)
![Status](https://img.shields.io/badge/Status-Academic_Prototype-0B192B)
![Copyright](https://img.shields.io/badge/Copyright-All_Rights_Reserved-0B192B?style=flat&logo=git&logoColor=5EEAD4)

[Professional Portfolio](https://rimas-alqahtani.vercel.app/) · [LinkedIn](https://www.linkedin.com/in/rimascs/)

</div>

---

## Project Overview

SecuraAI is an AI-powered intrusion detection prototype developed as a Computer Science graduation project at King Khalid University, Cybersecurity Track.

The system combines supervised machine learning, network traffic classification, secure web application development, and interactive data visualization to identify malicious network traffic patterns.

The project bridges the gap between machine learning models and a practical, user-facing cybersecurity application.

## Project Objectives

- Detect malicious network traffic using supervised machine learning.
- Compare the performance of multiple classification algorithms.
- Integrate Python-based machine learning with a web application.
- Implement authentication and administrative access controls.
- Present classification results through interactive visualizations.
- Support data-driven cybersecurity analysis.

## Key Features

- User registration and authentication.
- Administrative account approval.
- User management through an administrative dashboard.
- Contact message management.
- Network traffic dataset upload.
- CSV input validation.
- Automated data preprocessing and machine learning analysis.
- Multi-model performance comparison.
- Interactive traffic classification charts.
- Confusion matrix visualization.
- Accuracy, precision, recall, and F1-score evaluation.
- PDF analysis report generation.

## My Contribution

As a member of a five-person graduation project team, I contributed to:

- Web interface and dashboard development.
- Integration of the PHP backend with the Python machine learning engine.
- Authentication and session-based access controls.
- Secure database interactions and input validation.
- Presentation and visualization of machine learning results.
- System integration, testing, and project demonstration.

## System Architecture

```text
User Interface
      |
      v
PHP Application Layer
      |
      +------ MySQL Database
      |
      v
CSV Validation and Processing
      |
      v
Python Machine Learning Engine
      |
      +------ Decision Tree
      +------ Random Forest
      +------ Logistic Regression
      |
      v
JSON Analysis Results
      |
      v
Interactive Dashboard and Visualizations
      |
      v
PDF Report Generation
```

## Dataset

The project uses the UNSW-NB15 cybersecurity dataset for offline network traffic classification and machine learning evaluation.

The displayed prototype results include binary classification of normal and malicious network traffic.

The system also presents attack-related traffic information associated with:

- Denial of Service (DoS)
- Probe (Reconnaissance)
- Exploits

The original dataset files are not distributed through this repository.

Dataset source:

[UNSW-NB15 — Official Dataset Information](https://research.unsw.edu.au/projects/unsw-nb15-dataset)

Users are responsible for obtaining and using datasets in accordance with their applicable terms and conditions.

## Machine Learning Models

| Model | Purpose |
|---|---|
| Decision Tree | Rule-based supervised classification |
| Random Forest | Ensemble-based classification |
| Logistic Regression | Baseline statistical classification |

## Model Performance

The following results represent the reported offline evaluation of the implemented models.

| Model | Accuracy | Precision | Recall | F1-score |
|---|---:|---:|---:|---:|
| Decision Tree | 92.35% | 84.00% | 95.42% | 89.34% |
| **Random Forest** | **95.97%** | **91.07%** | **97.56%** | **94.20%** |
| Logistic Regression | 59.90% | 44.86% | 84.52% | 58.61% |

### Best Performing Model — Random Forest

| Metric | Result |
|---|---:|
| Accuracy | 95.97% |
| Precision | 91.07% |
| Recall | 97.56% |
| F1-score | 94.20% |

Random Forest achieved the highest reported performance across the evaluated metrics.

> **Performance Note:** These values represent a specific reference experiment. Since SecuraAI trains and evaluates its machine learning models using uploaded datasets, performance metrics may vary depending on the dataset size, quality, feature distribution, class balance, and training and testing configuration. The reported values are not guaranteed for every analysis.

## Security Implementation

The application incorporates several secure development practices.

| Security Control | Implementation |
|---|---|
| Authentication | Password hashing and verification |
| Session Management | Session-based authentication and session ID regeneration |
| Database Security | Prepared SQL statements |
| Access Control | Administrative account approval and protected pages |
| CSRF Protection | Token-based protection for selected sensitive forms |
| Input Validation | Server-side validation of user inputs and identifiers |
| File Upload Security | CSV validation, file size restrictions, and temporary storage |
| Upload Directory Protection | Apache access restriction configuration |
| Output Handling | HTML escaping and safe rendering of user-provided content |
| Error Handling | Generic client-facing error messages |
| Process Management | Analysis timeout handling and temporary file cleanup |
| Configuration Protection | Separation of local database configuration from repository files |
| Administrator Setup | CLI-based administrator creation with hashed credentials |

These controls represent implemented security measures and do not constitute a comprehensive security audit.

Repository preparation includes additional security hardening and removal of sensitive configuration and database records. Full regression testing of these changes is pending.

## Technology Stack

| Layer | Technologies |
|---|---|
| Frontend | HTML5, CSS3, JavaScript |
| Backend | PHP |
| Database | MySQL / MariaDB |
| Machine Learning | Python, Scikit-learn |
| Data Processing | Pandas, NumPy |
| Visualization | Chart.js, Matplotlib, Seaborn |
| Report Generation | jsPDF, jsPDF-AutoTable |
| Data Exchange | JSON, CSV |
| Research Environment | Jupyter Notebook, Google Colab |
| Local Development | Apache, XAMPP |
| Version Control | Git, GitHub |

## Repository Structure

The prepared source code follows this structure:

```text
SecuraAI/
|
|-- Admin/
|   |-- includes/
|   |-- config.php
|   |-- dashboard.php
|   |-- index.php
|   |-- logout.php
|   |-- messages.php
|   |-- setup_admin.php
|   `-- users.php
|
|-- api/
|   `-- run_analysis.php
|
|-- config/
|   `-- database.example.php
|
|-- css/
|   |-- dashboard.css
|   `-- style.css
|
|-- includes/
|   |-- footer.php
|   `-- nav.php
|
|-- js/
|   |-- dashboard.js
|   `-- script.js
|
|-- uploads/
|   |-- .gitignore
|   `-- .htaccess
|
|-- screenshots/
|
|-- index.php
|-- about.php
|-- contact.php
|-- dashboard.php
|-- faq.php
|-- login.php
|-- logout.php
|-- register.php
|-- forgot-password.php
|-- terms.php
|
|-- run_analysis.py
|-- filter_and_analyze_dataset.py
|-- predictive_ids_web_integration.py
|-- Predictive_IDS.ipynb
|
|-- dos-attack.jpg
|-- Exploits.jpeg
|-- Probe.jpeg
|-- photo.jpeg
|-- SecuraAI.png
|
|-- schema.sql
|-- requirements.txt
|-- .gitignore
`-- README.md
```

## Local Installation and Setup

> SecuraAI is an academic prototype intended for controlled local development and educational experimentation. Do not deploy this version to a public-facing production environment.

### 1. Prerequisites

The following software is required:

- XAMPP or an equivalent Apache/PHP/MySQL environment.
- PHP 7.4 or later, with PDO and MySQL support.
- Python 3.
- pip.
- Git.
- A modern web browser.
- Internet access for externally hosted frontend libraries and assets.

### 2. Clone the Repository

Once the prepared source code is available in the repository, clone it into your local web server directory.

```bash
git clone https://github.com/Rimascs/SecuraAI.git
```

Repository access is required while the repository remains private.

For a default Windows XAMPP installation, the project directory can be placed at:

```text
C:\xampp\htdocs\SecuraAI
```

### 3. Install Python Dependencies

Open a terminal in the project directory and run:

```bash
python -m pip install -r requirements.txt
```

The project uses the following Python packages:

- pandas
- numpy
- scikit-learn
- matplotlib
- seaborn
- ipython

Python dependency versions are not currently pinned.

### 4. Configure the Database

Start Apache and MySQL using the XAMPP Control Panel.

Open phpMyAdmin:

```text
http://localhost/phpmyadmin
```

Import the provided `schema.sql` into a new, dedicated development database.

If another SecuraAI database already exists, use a separate database name and update the schema accordingly before importing.

The provided schema defines the required database structure without distributing original user accounts, administrator credentials, or contact messages.

### 5. Configure the Database Connection

Copy:

```text
config/database.example.php
```

To:

```text
config/database.php
```

Update the configuration with your local database connection details:

- Database host
- Database name
- Database username
- Database password

Use credentials appropriate for your local development environment.

The local `database.php` file must not be committed to the repository.

### 6. Create an Administrator Account

Run the administrator setup script from the command line.

For Windows with XAMPP:

```bash
C:\xampp\php\php.exe Admin\setup_admin.php
```

Alternatively, if PHP is available in your system PATH:

```bash
php Admin/setup_admin.php
```

Follow the prompts to create the initial administrator account and securely store the generated password.

### Local Password Recovery

For existing installations, select the intended database in phpMyAdmin and import `migrations/password_recovery.sql` once. Fresh installations include the table in `schema.sql`.

A trusted local operator must independently verify the account owner's identity, then run `php Admin/issue_recovery_code.php` from the project directory and privately deliver the generated code. The code expires after 15 minutes, replaces any previous code, and is consumed on successful reset. No email service is configured. The user enters their email and code through Forgot Password. Existing user sessions are rejected after a password change at protected dashboard/API entry points.

This operator-assisted workflow is for controlled local use, not public deployment.

Administrator creation is intended to run through the command line rather than a public web endpoint.

### 7. Configure the Analysis Environment

Ensure that Apache/PHP can access the Python interpreter and that the required Python packages are installed.

If necessary, configure the `SECURAAI_PYTHON` environment variable to point to the appropriate Python executable.

PHP upload limits, execution settings, and available system resources must also be compatible with the selected dataset size.

### 8. Run the Application

Open the user interface:

```text
http://localhost/SecuraAI/
```

Open the administrative interface:

```text
http://localhost/SecuraAI/Admin/
```

## Application Workflow

1. Register a user account.
2. Sign in to the administrative dashboard.
3. Review and approve the registration request.
4. Sign in using the approved user account.
5. Upload a compatible network traffic CSV dataset.
6. Run the machine learning analysis.
7. Review model performance and traffic classification results.
8. Explore confusion matrices and interactive charts.
9. Export the analysis report as a PDF.

The uploaded dataset must contain compatible features and classification labels required by the machine learning pipeline.

## Research and Experimentation

The repository includes the original research notebook and supporting Python scripts:

| File | Purpose |
|---|---|
| `Predictive_IDS.ipynb` | Machine learning experiments and saved evaluation results |
| `filter_and_analyze_dataset.py` | Dataset filtering and exploratory data analysis |
| `predictive_ids_web_integration.py` | Research experiments and machine learning evaluation |
| `run_analysis.py` | Machine learning engine integrated with the web application |

The research notebook preserves the academic experiments and their original outputs.

Some research scripts were originally developed in Google Colab and may require an interactive notebook environment or additional configuration to run independently.

## Data Privacy and Repository Safety

The repository is prepared to exclude:

- Local database credentials.
- Original database dumps.
- Registered user information.
- Administrator credentials.
- Contact messages.
- Uploaded datasets.
- Original CSV dataset files.
- Locally generated analysis reports.
- Temporary files and application logs.
- Local development environment files.

The `.gitignore` configuration is designed to prevent accidental tracking of these files during normal Git operations.

The provided database schema contains database definitions rather than original application records.

## Project Demonstration

Selected system screenshots, technical explanations, and interactive model comparisons are available through my professional portfolio.

[View Project Showcase](https://rimas-alqahtani.vercel.app/#work)

## Application Screenshots

The following screenshots demonstrate SecuraAI's user interface, machine learning analysis, administrative features, and automated reporting capabilities.

All screenshots were captured in a local testing environment using demonstration accounts and the UNSW-NB15 dataset.

### 1. Home Page

![SecuraAI Home Page](screenshots/01-home.png)

### 2. User Authentication

![Login Interface](screenshots/02-login.png)

### 3. Dataset Upload and Analysis Dashboard

![Analysis Dashboard](screenshots/03-dashboard.png)

### 4. Machine Learning Model Performance

Comparison of Decision Tree, Random Forest, and Logistic Regression using Accuracy, Precision, Recall, and F1-score.

![Model Performance Metrics](screenshots/04-model-performance.png)

#### Performance Visualization and Comparison Table

![Model Performance Chart](screenshots/14-model-performance.png)

#### Confusion Matrices

![Confusion Matrices](screenshots/24-model-performance.png)

### 5. Network Traffic Classification

Binary classification results and attack-category breakdown based on the dataset labels.

![Traffic Classification Results](screenshots/34-model-performance.png)

#### Interactive Traffic Visualizations

![Traffic Distribution Charts](screenshots/44-model-performance.png)

### 6. Administrator Dashboard

![Administrator Dashboard](screenshots/05-admin-dashboard.png)

### 7. User Management

![User Management Interface](screenshots/06-user-management.png)

### 8. Automated PDF Report

![Generated ML Analysis Report](screenshots/07-pdf-report.png)

> **Note:** SecuraAI is an academic prototype. The screenshots demonstrate offline analysis in a controlled local environment. The displayed metrics represent a specific validation run and may differ from the original academic experiment results.

---

## Scope and Limitations

- Developed as an academic proof of concept.
- Designed for offline dataset analysis.
- Not a production-ready SOC platform.
- Not intended to provide real-time attack prevention.
- Reported results are specific to the evaluated dataset and experimental configuration.
- Performance varies according to uploaded datasets.
- The application currently accepts CSV datasets.
- PDF report export is included in the prepared application version.
- Model training time depends on dataset size and system resources.
- Complete security and regression testing is pending.
- Password recovery uses a local operator-issued random, expiring, single-use code. No automatic email delivery is configured; production identity verification and abuse prevention remain out of scope.
- The application must be used only in an isolated, controlled development environment.

## Future Improvements

- Real-time network traffic monitoring.
- Broader dataset validation.
- Multi-class attack classification evaluation.
- Automated email delivery and production-grade account recovery and abuse prevention.
- Expanded security testing.
- Improved scalability and deployment architecture.
- Enhanced report generation.
- Integration with security monitoring platforms.

## Skills Demonstrated

- Cybersecurity and intrusion detection
- Network traffic analysis
- Machine learning
- Secure application development
- Backend integration
- Database management
- Data preprocessing
- Data visualization
- System testing
- Technical problem-solving
- Team collaboration
- Technical documentation
- Version control

## Academic Information

| Information | Details |
|---|---|
| Project | SecuraAI — AI-Powered Predictive Cyber Defense |
| Institution | King Khalid University |
| Degree | B.Sc. Computer Science |
| Specialization | Cybersecurity Track |
| Year | 2026 |
| Project Type | Team-based Graduation Project |

## Repository Purpose and Ownership

This repository serves as a professional project showcase highlighting my individual contributions to a collaborative academic project.

A prepared version of the project source code is intended to accompany the showcase for technical reference and academic demonstration.

The original database records, database credentials, private datasets, and internal project documentation are not included in the prepared repository.

Ownership and intellectual property rights remain with the respective contributors and applicable rights holders.

Third-party datasets, libraries, and visual assets remain subject to their respective licenses and terms.

Publication of collaborative source code and third-party assets is subject to the applicable permissions and rights of their owners.

No open-source license is granted for the team's original source code through this repository.

---

## Copyright & Intellectual Property

<div align="center">

![Copyright](https://img.shields.io/badge/Copyright-2026-0B192B?style=for-the-badge)
![Rights](https://img.shields.io/badge/All_Rights-Reserved-0D9488?style=for-the-badge)

**© 2026 SecuraAI Development Team. All rights reserved.**

</div>

> [!IMPORTANT]
> **SecuraAI** was developed as a **Computer Science graduation project** at **King Khalid University**.
>
> This repository is published **solely for academic demonstration, educational reference, and professional portfolio review**.
>
> No part of this project may be copied, redistributed, republished, commercially used, or submitted as original work by others **without prior written permission from the copyright holders**, subject to **GitHub's Terms of Service** and applicable law.

Any third-party assets, libraries, or materials included in this repository remain the property of their respective owners and are subject to their own licenses.

---

## Contributor

**Rimas Alqahtani**

Computer Science Graduate — Cybersecurity Track

- [Professional Portfolio](https://rimas-alqahtani.vercel.app/)
- [LinkedIn](https://www.linkedin.com/in/rimascs/)
- [GitHub](https://github.com/Rimascs)

---

<div align="center">

**SecuraAI · Cybersecurity Through Machine Learning**

King Khalid University · 2026

**© 2026 SecuraAI Development Team. All rights reserved.**

</div>
