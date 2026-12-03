# MetroGlide Transit – User Guide

## 1. Introduction
MetroGlide Transit is a web-based transit management demonstration application. It provides separate access for Transit Operations Managers and Commuters.

## 2. Accessing the application
1. Start the configured MySQL service.
2. Start the Laravel application using the project's configured local server method.
3. Open the application URL supplied by the administrator.
4. Sign in using the account provided for your role.

For local development, the application may be started from the project directory with:

```bash
php artisan serve
```

The default local URL is commonly `http://127.0.0.1:8000`.

## 3. Transit Operations Manager

### 3.1 Sign in
Open the login page and enter the manager email and password. A manager account should be redirected to the manager dashboard.

### 3.2 Dashboard
The dashboard provides access to management modules and summary figures, according to the installed version.

### 3.3 Manage passengers
Open Passenger Management to view, search, create, edit or delete commuter records. Deletion may be prevented when the passenger has existing bookings.

### 3.4 Manage drivers
Open Driver Management to add, view, search and update driver records and their availability status.

### 3.5 Manage vehicles
Open Vehicle Management to maintain registration number, vehicle type, capacity and status. The application may prevent capacity changes that conflict with existing schedule allocations.

### 3.6 Manage routes
Open Route Management to create and maintain route codes, origins, destinations, distance, fare and status.

### 3.7 Manage schedules
Open Schedule Management to assign a route, vehicle and driver, and enter departure and arrival details. Use valid future departure times when creating a new schedule.

### 3.8 Manage subscription plans
Open Subscription Plans to create, update and manage available plans. A plan with existing subscriptions may not be deletable.

### 3.9 View feedback
Open Feedback to review commuter feedback submitted for eligible completed journeys.

### 3.10 Reports
Open Reports to review booking summaries, confirmed booking revenue, passenger, vehicle, route and subscription summaries, and recent bookings. The date filter applies to booking statistics and recent bookings; other summary figures are current overall totals.

## 4. Commuter

### 4.1 Sign in
Enter the commuter email and password. A commuter account should be redirected to the commuter dashboard.

### 4.2 Search journeys
Open Find Journeys. Search the available future schedules and review route, departure, arrival, fare and seat availability where displayed.

### 4.3 Book a journey
Choose an available schedule, enter the required number of seats and submit the booking. Keep the booking reference for future reference.

### 4.4 View bookings
Open My Bookings to review bookings associated with the signed-in commuter account.

### 4.5 Cancel a booking
Use the cancellation action for an eligible confirmed booking before departure. Check the displayed result after submitting the request.

### 4.6 Subscriptions
Open Subscriptions to view available active plans and subscribe. Open My Subscriptions to review subscription records.

**Payment limitation:** The current demonstration activates a subscription without integrating a payment gateway. Subscription activation must not be interpreted as proof that a payment was collected.

### 4.7 Submit feedback
Open Feedback and submit a rating and optional comments for an eligible completed journey.

## 5. Signing out
Use the Logout option to end the authenticated session.

## 6. Troubleshooting
- If login fails, check the email, password and assigned role.
- If a page shows a route or view error, report the exact URL and error message to the developer.
- If a journey is not listed, check its schedule status, departure time and available seats.
- If a manager cannot delete a record, check whether related bookings, schedules or subscriptions exist.
- If a page cannot connect to the database, check the local database service and environment configuration.

## 7. Current limitations
Live vehicle tracking, live ETA, multimodal planning, digital receipts, downloadable ride reports, driver compliance documents, maintenance document uploads, alerts and secure messaging are not included in the current implemented version unless subsequently added and verified.
