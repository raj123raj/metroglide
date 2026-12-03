# MetroGlide Transit – System Test Plan

## 1. Purpose
The purpose of this test plan is to verify the implemented MetroGlide Transit Management System functions, identify defects, assess usability and record areas for improvement.

## 2. System under test
The current Laravel application provides role-based access for Transit Operations Managers and Commuters. Implemented modules include authentication, passenger management, driver management, vehicle management, route management, schedule management, journey booking and cancellation, subscription plans and subscriptions, feedback, and management reports.

## 3. Testing scope

### In scope
- Login, logout and role-based access.
- Manager passenger, driver, vehicle and route CRUD operations.
- Schedule creation and assignment of route, vehicle and driver.
- Commuter journey search, booking, viewing bookings and cancellation.
- Subscription plan management and commuter subscription actions.
- Commuter feedback submission and manager feedback viewing.
- Manager dashboard and reports, including date filters.
- Basic input validation, access restrictions and database consistency.

### Not currently implemented / outside this test cycle
The project brief also describes live vehicle tracking, live ETA and journey progress, multimodal journey planning, driver compliance and insurance document management, maintenance document management, secure alerts and announcements, support-advisor messaging, and downloadable digital receipts or travel reports. These features are not part of the current implemented scope and must be recorded as future requirements, not as passed tests.

## 4. Test approach
- **Functional testing:** Check that each implemented feature behaves according to its intended purpose.
- **Validation testing:** Submit missing, invalid, duplicate or out-of-range values.
- **Role/access testing:** Confirm managers and commuters can access only their permitted areas.
- **Integration testing:** Check related workflows, such as schedule availability changing after a booking or cancellation.
- **Regression testing:** Recheck existing functions after a defect is fixed.
- **Peer review:** Ask another learner or reviewer to assess clarity, navigation and ease of use.

## 5. Test environment
| Item | Configuration |
|---|---|
| Application | MetroGlide Transit |
| Framework | Laravel 12 |
| PHP | PHP 8.3 |
| Database | MySQL |
| Local server | XAMPP or `php artisan serve` |
| Browser | Record browser and version used |
| Test database | Use test/demo data; avoid real personal data |

## 6. Test data
Use dedicated demo accounts and fictional records. Example accounts previously configured for the local demonstration:
- Manager: `manager@metroglide.test`
- Commuter: `commuter@metroglide.test`

Use the passwords configured in the local environment. Do not include passwords in test evidence or commit credentials to the repository.

Create test passengers, drivers, vehicles, routes, schedules, bookings and subscription plans as needed. Avoid using real personal information.

## 7. Entry criteria
- Application starts without a blocking error.
- Database connection is available.
- Required migrations have been run.
- Test accounts exist and can be used.
- The tester has the test cases and suitable demo data.

## 8. Exit criteria
- All planned tests have an execution status.
- Failed and blocked tests are explained.
- Defects are recorded with reproducible steps.
- Critical defects are fixed and retested, or clearly documented as outstanding.
- Peer feedback is recorded.
- Known limitations and future enhancements are documented.

## 9. Severity guidance
| Severity | Meaning |
|---|---|
| Critical | Core application unavailable, data loss or serious security/access failure |
| High | Major function unusable or incorrect data/booking outcome |
| Medium | Function works partially or has a significant usability/validation issue |
| Low | Minor display, wording or cosmetic issue |

## 10. Deliverables
- Completed test case results.
- Defect reports.
- Peer feedback records.
- Test execution summary.
- List of outstanding issues and recommended improvements.
