# 6CS056 · Bebin Jung Thapa

A Laravel register for students and courses. The interface uses Blade and Tailwind CSS.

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

## Workshop 5

The authenticated endpoints /courses/search and /students/data accept a search parameter. Students can be filtered by name, email or phone and use ten results per page.

The browser uses Fetch to refresh results as you type. Without JavaScript, ordinary links still navigate between student pages.

Use Delete in either table to load a confirmation form and remove the record with Fetch. The compiled stylesheet is in public/css/app.css. To rebuild it while editing, run npm ci and then npm run tailwind:dev in another terminal.
