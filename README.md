# 6CS056 · Bebin Jung Thapa

A Laravel register for students and courses. The interface uses Blade and plain CSS.

## Local setup

Run these commands in the application directory with PHP 8.3+, Composer and SQLite available. Skip the copy step if you already have a local environment file.

```sh
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan test
php artisan serve
```

Open /students or /courses. Use a separate development database for each branch. The test suite uses in-memory SQLite.

## Workshop 1

Create, inspect, update and remove student and course records using route closures. Course durations are measured in weeks. Student email addresses must be unique.

## Workshop 2

Resource controllers handle the seven web actions for each register. Route model binding resolves records and returns 404 for missing IDs.

## Workshop 4

This branch continues Workshop 2. Register an account to use the shared student directory. Courses are private to their creator. Administrators can manage all courses. Only trusted database operators should assign the admin role.

Sign in to open /dashboard. Administrators can also open /admin. For the API, POST to /api/register or /api/login and send the returned token as a Bearer token for GET /api/user, GET /api/admin/reports (admins only), and POST /api/logout. Registration requires name, email, password and password_confirmation.
