# MetroGlide Transit – Installation and Deployment Guide

## 1. Scope
This guide describes a local development setup using Windows, XAMPP, PHP, Composer, Laravel and MySQL. Production deployment requires environment-specific configuration and security review.

## 2. Prerequisites
- Windows development machine.
- XAMPP with MySQL service.
- PHP 8.3 compatible with the Laravel project.
- Composer.
- Git.
- A browser and Visual Studio Code or another editor.

## 3. Obtain the project
Clone the repository or open the existing project directory. Example:

```bash
git clone -b main <YOUR_REPOSITORY_URL> metroglide-transit
cd metroglide-transit
```

Replace the placeholder with the actual repository URL.

## 4. Install PHP dependencies
From the project root:

```bash
composer install
```

If Composer is not available on PATH, run it using the Composer executable or batch file configured on the development machine.

## 5. Configure environment
Create `.env` from `.env.example` if it does not exist:

```bash
copy .env.example .env
```

Configure the local application and database values. Example only:

```env
APP_NAME=MetroGlide
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=metroglide_transit
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=file
```

Use the actual database credentials configured on the machine. Do not commit `.env` to Git.

## 6. Create the database
Start MySQL through XAMPP and create a database named `metroglide_transit` using phpMyAdmin or a MySQL client.

## 7. Generate application key
Run:

```bash
php artisan key:generate
```

## 8. Run migrations
Run:

```bash
php artisan migrate
```

Only run seeders if they exist in the project and you have reviewed what data they create.

## 9. Clear cached configuration
Run:

```bash
php artisan optimize:clear
```

## 10. Start the application
Run:

```bash
php artisan serve
```

Open the URL shown in the terminal, commonly `http://127.0.0.1:8000`.

## 11. Verify installation
- Confirm the login page loads.
- Confirm the database connection works.
- Sign in using valid demo accounts configured for the local environment.
- Check the manager and commuter dashboards.
- Run selected smoke tests from `testing-feedback/test_cases.md`.

## 12. Production deployment considerations
Before public deployment:
- Set `APP_ENV=production` and `APP_DEBUG=false`.
- Use a secure application key and strong database credentials.
- Configure HTTPS and secure session/cookie settings.
- Do not use development demo passwords.
- Configure least-privilege database access.
- Review authorization, validation, file handling and rate limiting.
- Configure backups, logging, monitoring and recovery procedures.
- Run production dependency installation and Laravel optimisation commands according to the deployment environment.
- Perform security and regression testing.

Do not expose local XAMPP or development settings as a production deployment configuration.
