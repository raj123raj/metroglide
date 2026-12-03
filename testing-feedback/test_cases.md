# MetroGlide Transit – Functional Test Cases

## Instructions
Execute each test using the current application. Record the actual result, status and evidence reference. Status values: **Pass**, **Fail**, **Blocked**, **Not Run**.

| ID | Module | Test scenario / steps | Expected result | Actual result | Status | Evidence / notes |
|---|---|---|---|---|---|---|
| TC-001 | Authentication | Open the login page. | Login page loads without an error. | | Not Run | |
| TC-002 | Authentication | Log in with valid manager credentials. | Manager is authenticated and redirected to the manager dashboard. | | Not Run | |
| TC-003 | Authentication | Log in with valid commuter credentials. | Commuter is authenticated and redirected to the commuter dashboard. | | Not Run | |
| TC-004 | Authentication | Submit an incorrect password. | Login is rejected and an appropriate validation message is shown. | | Not Run | |
| TC-005 | Authentication | Log out from an authenticated account. | Session ends and the user is redirected to login. | | Not Run | |
| TC-006 | Role access | While logged in as a commuter, attempt to open a manager-only URL. | Access is denied; manager data is not displayed. | | Not Run | |
| TC-007 | Role access | While logged in as a manager, attempt to open a commuter-only URL. | Access is denied unless that route is intentionally shared. | | Not Run | |
| TC-008 | Passengers | Create a commuter with valid details from manager passenger management. | Passenger record is saved and appears in the list. | | Not Run | |
| TC-009 | Passengers | Submit a duplicate email address. | Duplicate email is rejected with validation feedback. | | Not Run | |
| TC-010 | Passengers | Edit an existing passenger. | Updated details are saved and displayed. | | Not Run | |
| TC-011 | Passengers | Attempt to delete a passenger who has bookings. | Deletion is prevented and a suitable message is displayed. | | Not Run | |
| TC-012 | Drivers | Create a driver with valid details. | Driver record is saved and listed. | | Not Run | |
| TC-013 | Drivers | Submit a duplicate phone number or licence number. | Duplicate value is rejected. | | Not Run | |
| TC-014 | Drivers | Edit a driver record. | Changes are saved and displayed. | | Not Run | |
| TC-015 | Vehicles | Create a vehicle with valid registration, type and capacity. | Vehicle is saved and listed. | | Not Run | |
| TC-016 | Vehicles | Submit a duplicate registration number. | Duplicate registration is rejected. | | Not Run | |
| TC-017 | Vehicles | Attempt to reduce capacity below seats already allocated to a schedule. | Update is rejected. | | Not Run | |
| TC-018 | Routes | Create a route with a unique route code and different origin and destination. | Route is saved and listed. | | Not Run | |
| TC-019 | Routes | Enter the same origin and destination. | Validation rejects the route. | | Not Run | |
| TC-020 | Schedules | Create a schedule using an active route, active vehicle and available driver, with valid future departure and later arrival. | Schedule is saved with seat capacity based on the selected vehicle. | | Not Run | |
| TC-021 | Schedules | Attempt to create a schedule with arrival earlier than departure. | Validation rejects the schedule. | | Not Run | |
| TC-022 | Schedules | Attempt to delete a schedule that has bookings. | Deletion is prevented. | | Not Run | |
| TC-023 | Journey search | As a commuter, open journey search. | Eligible future scheduled journeys with available seats are displayed. | | Not Run | |
| TC-024 | Booking | Book a journey with a valid number of seats. | Booking is created, reference is generated and available seats decrease. | | Not Run | |
| TC-025 | Booking | Attempt to book more seats than are available. | Booking is rejected and no seats are deducted. | | Not Run | |
| TC-026 | Booking | Open My Bookings. | The logged-in commuter sees their own bookings. | | Not Run | |
| TC-027 | Cancellation | Cancel an eligible confirmed booking before departure. | Booking status changes to cancelled and seats are restored. | | Not Run | |
| TC-028 | Cancellation | Attempt to cancel another commuter's booking. | Request is rejected; another user's booking is unchanged. | | Not Run | |
| TC-029 | Subscription plans | As manager, create an active subscription plan. | Plan is saved and displayed. | | Not Run | |
| TC-030 | Subscription plans | Attempt to delete a plan that has subscriptions. | Deletion is prevented. | | Not Run | |
| TC-031 | Subscription | As commuter, subscribe to an active plan. | Subscription is created with start and end dates. | | Not Run | |
| TC-032 | Subscription | Attempt to subscribe again while an active, unexpired subscription exists, according to the implemented rule. | Duplicate active subscription is prevented. | | Not Run | |
| TC-033 | Feedback | Submit feedback for an eligible completed journey. | Rating and comments are saved against the commuter and booking. | | Not Run | |
| TC-034 | Feedback | Submit a rating outside the permitted 1–5 range. | Validation rejects the rating. | | Not Run | |
| TC-035 | Feedback | As manager, open the feedback list. | Manager can view submitted feedback and use available filters. | | Not Run | |
| TC-036 | Reports | Open the manager reports page. | Summary figures and recent bookings are displayed. | | Not Run | |
| TC-037 | Reports | Apply a valid start and end date filter. | Booking totals and recent bookings reflect the selected date range. | | Not Run | |
| TC-038 | Reports | Enter an end date earlier than the start date. | Date validation rejects the filter. | | Not Run | |
| TC-039 | Dashboard | Open manager dashboard. | Dashboard summary figures are displayed without errors. | | Not Run | |
| TC-040 | Regression | After fixing a reported issue, repeat the original failing test and relevant related tests. | The defect is resolved and related functionality still works. | | Not Run | |

## Test completion summary
- Total test cases: 40
- Passed: To be completed after execution
- Failed: To be completed after execution
- Blocked: To be completed after execution
- Not Run: To be completed after execution

Do not treat the expected result as the actual result. Fill in the final columns only after executing each test.
