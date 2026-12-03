# MetroGlide Transit – Technical Documentation

## 1. Project overview
MetroGlide Transit is a Laravel-based web application demonstration intended to support transit operations and commuter booking workflows through role-based access.

## 2. Technology stack
| Component | Technology |
|---|---|
| Backend framework | Laravel 12 |
| Programming language | PHP 8.3 |
| Database | MySQL |
| Front-end views | Blade templates |
| UI framework | Bootstrap 5 |
| Local development | XAMPP / Laravel Artisan server |
| Source control | Git and GitHub |

Confirm these versions against the actual environment before final submission.

## 3. Application architecture
The application follows Laravel's Model–View–Controller (MVC) pattern.

- **Routes:** Define URL endpoints and connect requests to controller actions.
- **Middleware:** Protect authenticated routes and enforce manager/commuter roles.
- **Controllers:** Validate requests, apply business rules and coordinate model operations.
- **Models:** Represent database entities and define relationships.
- **Views:** Blade templates render the user interface.
- **Database:** MySQL stores users, fleet, route, schedule, booking, subscription and feedback records.

## 4. Main modules

### Authentication and access control
Login and logout are handled through Laravel authentication. Role middleware separates manager and commuter routes.

### Manager modules
- Passenger management.
- Driver management.
- Vehicle management.
- Transit route management.
- Schedule management and vehicle/driver assignment.
- Subscription plan management.
- Feedback review.
- Dashboard and reports.

### Commuter modules
- Journey search.
- Journey booking and cancellation.
- Booking history.
- Subscription browsing and subscription history.
- Feedback submission.

## 5. Data model overview
The current database includes the following principal entities:

| Entity / table | Purpose |
|---|---|
| users | Manager and commuter accounts |
| drivers | Driver profiles and availability |
| vehicles | Vehicle registration, type, capacity and status |
| transit_routes | Route code, origin, destination, distance and fare |
| schedules | Route, vehicle, driver, times and seat availability |
| bookings | Passenger journey bookings and booking status |
| subscription_plans | Available subscription plan details |
| user_subscriptions | User subscription records and validity |
| feedback | Ratings and comments associated with a commuter booking |

The `users` table stores both manager and commuter accounts, distinguished by role. The exact foreign-key rules and field definitions should be checked against the project's migrations.

## 6. Key workflow descriptions

### Booking workflow
1. A commuter searches eligible future schedules.
2. The commuter selects a schedule and number of seats.
3. The application validates availability.
4. The booking is created and available seats are reduced.
5. The commuter can view the booking and may cancel an eligible booking before departure.
6. On cancellation, the application restores the seats.

### Schedule workflow
1. A manager selects a route, vehicle and driver.
2. The manager enters departure and arrival details.
3. The application validates the schedule data and resource status.
4. The schedule is stored with seat capacity based on the vehicle.

### Feedback workflow
1. A commuter opens feedback for an eligible completed journey.
2. The commuter submits a rating and optional comments.
3. The manager can review submitted feedback.

## 7. Security and validation
The implemented application uses authentication, role middleware, request validation, password hashing through the User model configuration, and ownership checks for commuter booking actions. Review the current source code and configuration before making any production security claims.

## 8. Reports
The manager report page summarises bookings, confirmed booking revenue, passengers, vehicles, routes and active subscriptions. The booking date filter applies to booking statistics and recent bookings. The active subscription plan value is an estimate, not actual collected payment.

## 9. Known limitations and future enhancements
The original requirements include capabilities not implemented in the current version:
- Live vehicle GPS tracking, live ETA, delay and occupancy monitoring.
- Multimodal route planning.
- Digital fare receipts and downloadable ride/travel reports.
- Driver compliance, insurance and permit document verification.
- Vehicle maintenance document management and maintenance reporting.
- Secure driver/commuter communication, alerts and service announcements.
- Support-advisor messaging.
- Payment gateway integration.

These should be treated as future enhancements unless developed and tested separately.

## 10. Maintenance
- Keep dependencies updated through a controlled development process.
- Back up the database before schema changes.
- Store credentials in environment configuration, not in source control.
- Run migrations and regression tests after relevant changes.
- Review application logs when investigating errors.
