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

Open /student-form to submit a name, age and email for display without saving a record.
