
# SecuraAI — Testing and Validation

## 1. Testing Overview

This document records the functional and security validation performed on SecuraAI following the repository preparation and security improvements.

The testing process was conducted manually in an isolated local environment to verify application functionality, system integration, error handling, and selected security controls without modifying the original graduation project or its database.

| Item | Details |
|---|---|
| Project | SecuraAI — AI-Powered Predictive Cyber Defense |
| Testing Date | November 29, 2026 |
| Tester | Rimas Alqahtani |
| Testing Type | Manual Functional and Security Testing |
| Environment | Windows, XAMPP, Apache, PHP, MySQL, Python |
| Browser | Microsoft Edge |
| Test Application | SecuraAI_Test |
| Test Database | securaai_test |
| Project Status | Academic Prototype |

## 2. Testing Objectives

- Verify application functionality following security improvements.
- Validate authentication and administrative workflows.
- Confirm PHP and Python integration.
- Verify machine learning analysis and result visualization.
- Validate PDF report generation.
- Evaluate frontend and backend file validation.
- Verify temporary file cleanup.
- Confirm appropriate error handling.
- Prevent accidental exposure of local and sensitive files.

## 3. Functional Testing

| Test ID | Test Case | Observed Result | Status |
|---|---|---|---|
| FT-01 | Database schema import | Database structure imported successfully | PASS |
| FT-02 | Administrator account creation | Administrator created through CLI setup | PASS |
| FT-03 | Administrator authentication | Admin dashboard accessed successfully | PASS |
| FT-04 | User registration | New account registered successfully | PASS |
| FT-05 | Default account status | New account remained pending approval | PASS |
| FT-06 | User approval | Administrator approved the account | PASS |
| FT-07 | User authentication | Approved user accessed the dashboard | PASS |
| FT-08 | CSV dataset selection | Valid dataset accepted | PASS |
| FT-09 | Machine learning execution | Analysis completed successfully | PASS |
| FT-10 | Model performance display | Evaluation metrics displayed | PASS |
| FT-11 | Traffic predictions | Classification results displayed | PASS |
| FT-12 | Interactive visualizations | Results and charts displayed | PASS |
| FT-13 | PDF report generation | Analysis report downloaded successfully | PASS |
| FT-14 | Contact form submission | Test message submitted successfully | PASS |
| FT-15 | Administrator message retrieval | Submitted message displayed correctly | PASS |
| FT-16 | Contact message deletion | Message deleted successfully | PASS |
| FT-17 | User rejection | Account status changed to rejected | PASS |
| FT-18 | User information update | Updated user information saved | PASS |
| FT-19 | User deletion | Selected test account deleted | PASS |
| FT-20 | User logout | User session ended and login page displayed | PASS |
| FT-21 | Administrator logout | Admin session ended and login page displayed | PASS |

## 4. Security Testing

| Test ID | Security Test | Observed Result | Status |
|---|---|---|---|
| ST-01 | Incorrect password | Authentication rejected | PASS |
| ST-02 | Pending account authentication | Access denied until approval | PASS |
| ST-03 | Rejected account authentication | Access denied and rejection reason displayed | PASS |
| ST-04 | User dashboard access after logout | Redirected to login page | PASS |
| ST-05 | Admin dashboard access after logout | Redirected to admin login page | PASS |
| ST-06 | Direct access to uploads directory | HTTP 403 Forbidden returned | PASS |
| ST-07 | Frontend file extension filtering | File selection restricted to CSV by default | PASS |
| ST-08 | Non-CSV file selection | Image rejected by frontend validation | PASS |
| ST-09 | Backend file extension validation | Direct TXT upload rejected with HTTP 400 | PASS |
| ST-10 | Invalid dataset analysis | Incompatible CSV analysis rejected | PASS |
| ST-11 | Analysis error information disclosure | Generic error displayed without internal details | PASS |
| ST-12 | Cleanup after successful analysis | No temporary analysis files remained | PASS |
| ST-13 | Cleanup after failed analysis | No temporary analysis files remained | PASS |
| ST-14 | Interface recovery after failure | Loading indicator removed and analysis button restored | PASS |

## 5. Machine Learning Integration Test

### Test Dataset

- Dataset: UNSW-NB15
- File: `UNSW_NB15_test_filtered_dataset.csv`
- File Size: Approximately 10.83 MB
- Processing Mode: Offline
- Training and Testing: Internal Python-based dataset split

### Observed Model Performance

| Model | Accuracy | Precision | Recall | F1-score |
|---|---:|---:|---:|---:|
| Decision Tree | 88.42% | 75.24% | 97.70% | 85.01% |
| Random Forest | 98.47% | 97.20% | 98.29% | 97.74% |

The application successfully executed Decision Tree, Random Forest, and Logistic Regression and displayed their evaluation results.

The table includes the numerical results verified from the recorded test screenshots. Logistic Regression values are not reproduced here because its complete numerical results were not visible in those screenshots.

These results represent a specific local validation run. They do not replace the original academic evaluation results documented in the README.

Model performance may vary depending on the uploaded dataset, data distribution, preprocessing, and experimental configuration.

## 6. Backend File Validation

### Test Objective

Verify that the backend independently rejects unsupported file extensions, even when frontend validation is bypassed.

### Test Method

A small TXT file was submitted directly to the analysis API using browser developer tools within the isolated local testing environment.

### Endpoint

`POST api/run_analysis.php`

### Observed Response

HTTP Status:

```text
400 Bad Request
```

Response Body:

```json
{
  "error": "Only CSV files are supported."
}
```

### Result

**PASS**

The backend rejected the unsupported file without initiating a successful analysis.

## 7. Invalid Dataset Handling

### Test Objective

Verify that a CSV file containing incompatible data is handled without exposing internal implementation details or disrupting the application interface.

### Test Input

File: `invalid_test.csv`

```csv
name,age,city
Ahmed,25,Riyadh
Sara,22,Abha
```

### Observed Response

```text
Request failed: Analysis failed. Please verify your dataset.
```

### Additional Observations

- No internal Python traceback was displayed.
- No server filesystem paths were exposed in the displayed error.
- The loading indicator disappeared after dismissing the error.
- The Run Analysis button became available again.
- Results and report generation remained unavailable.
- No temporary analysis files remained in the uploads directory.

### Result

**PASS**

## 8. Temporary File Management

The uploads directory was inspected following both successful and unsuccessful analysis requests.

Only the expected repository configuration files remained:

```text
uploads/
├── .gitignore
└── .htaccess
```

No uploaded datasets or temporary analysis directories remained after the tested requests.

### Result

**PASS**

## 9. Repository Privacy and Git Validation

The local Git configuration was checked before staging or uploading application files.

| File or Category | Observed Git Status |
|---|---|
| Local database configuration | Ignored |
| Original database dump | Ignored |
| Original CSV datasets | Ignored |
| Generated PDF report | Ignored |
| Database configuration example | Eligible for tracking |
| Clean database schema | Eligible for tracking |
| Python requirements | Eligible for tracking |
| Upload directory protection files | Eligible for tracking |

### Verification Commands

```bash
git status --short --ignored
git ls-files --others --exclude-standard
```

The expected exclusions were observed in the local Git output.

This verification confirms the observed ignore rules but does not replace a complete review of all tracked file contents or repository history.

## 10. Test Summary

| Testing Category | Passed | Failed |
|---|---:|---:|
| Functional Testing | 21 | 0 |
| Security Testing | 14 | 0 |
| Total | 35 | 0 |

All 35 documented manual test cases passed in the isolated local testing environment.

No application code changes were required in response to these observed test results.

## 11. Known Limitations

- Testing was performed in a local XAMPP environment.
- Tests were executed manually.
- Automated regression testing has not been implemented.
- Comprehensive penetration testing has not been performed.
- Production deployment security has not been validated.
- At the time of these original tests, password recovery was demonstration-only. A later patch introduced operator-assisted recovery; its end-to-end database tests are not covered by these 35 cases.
- Login rate limiting and broader abuse-prevention controls require additional evaluation.
- Large-scale performance and concurrent request handling require further testing.
- Model performance depends on the selected dataset and experimental configuration.
- Passing the documented tests does not establish that the application is free from vulnerabilities.

## 12. Conclusion

The documented testing process verified the selected functional workflows and security controls of SecuraAI following its security and repository preparation improvements.

The application successfully demonstrated authentication, administrative account management, machine learning integration, data visualization, PDF report generation, contact message management, file validation, and error recovery.

SecuraAI remains an academic cybersecurity and machine learning prototype intended for educational, research, and professional portfolio purposes.

It is not intended for production deployment without further security validation and development.

---

**Testing and Validation by Rimas Alqahtani**

Computer Science Graduate — Cybersecurity Track

King Khalid University | 2026

November 29, 2026
