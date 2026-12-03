# MetroGlide Transit – Batch 11: Testing and Peer Feedback

## Purpose
This folder contains the testing plan, functional test cases, defect report template, peer feedback form, and test execution report for the MetroGlide Transit Management System.

## Project environment
- Framework: Laravel 12
- Language: PHP 8.3
- Database: MySQL
- Local development environment: XAMPP / Laravel Artisan server
- Project URL used during local testing: `http://127.0.0.1:8000`

Update the environment details if the project configuration changes.

## Files
| File | Purpose |
|---|---|
| `test_plan.md` | Scope, approach, environment and entry/exit criteria |
| `test_cases.md` | Functional test scenarios and expected results |
| `bug_report_template.md` | Template for recording defects |
| `peer_feedback.md` | Template for collecting peer observations |
| `test_execution_report.md` | Record actual test outcomes and evidence |

## How to use
1. Review the test plan and test cases.
2. Run each test against the current application.
3. Record the actual result and mark each test as Pass, Fail, Blocked or Not Run.
4. For failures, create a defect entry using `bug_report_template.md`.
5. Ask a peer reviewer to complete `peer_feedback.md`.
6. Summarise the genuine results in `test_execution_report.md`.
7. Commit the completed evidence to version control.

**Important:** The supplied documents are templates. Do not mark a test as passed until it has actually been executed and verified. Do not invent peer comments, test results, screenshots or defect resolutions.
