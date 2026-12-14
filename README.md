# Job Tracker

A small Laravel app for keeping track of the jobs you've applied to: where, for what role, when, and how it's going.

## Features

- Add, edit and delete job applications
- Track each one's status: **Applied**, **Interview**, **Offer** or **Rejected**
- Filter the list by status, 10 applications per page
- Store the location, a link to the job posting, the date you applied and free-form notes
- Light and dark mode. It follows your system setting, with a toggle in the top bar

## Built with

- [Laravel 13](https://laravel.com) (PHP 8.3+)
- Blade views styled with [Tailwind CSS v4](https://tailwindcss.com), bundled by [Vite](https://vite.dev)
- [Pest](https://pestphp.com) for tests

## Getting started

You'll need PHP 8.3+, [Composer](https://getcomposer.org) and Node.js (20.19+ or 22.12+).

```bash
git clone <your-repo-url> job-tracker
cd job-tracker
composer setup
```

`composer setup` installs the PHP and JavaScript dependencies, creates your `.env` file and app key, sets up a SQLite database and builds the front end.

Then start the app:

```bash
composer dev
```

Open the URL it prints, usually http://localhost:8000. If you use [Laravel Herd](https://herd.laravel.com), the app is also at http://job-tracker.test.

### Sample data

To fill the app with 15 made-up applications:

```bash
php artisan migrate:fresh --seed
```

> ⚠️ `migrate:fresh` deletes everything in the database first. Only run it on a fresh install.

### Using MySQL instead of SQLite

Edit `.env`, then run `php artisan migrate`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=job_tracker
DB_USERNAME=root
DB_PASSWORD=
```

### Time zone

The app's time zone is set to `Asia/Singapore` in `config/app.php`. It decides what "today" means when the app checks that an applied date isn't in the future. Change it to [your own time zone](https://www.php.net/manual/en/timezones.php).

## Running the tests

```bash
composer test
```

Tests run against an in-memory SQLite database, so they never touch your real data.

## A note on security

This app has **no login**. It's built for personal use on your own computer, where only you can reach it. Don't put it on a public server without adding authentication first. [Laravel's starter kits](https://laravel.com/docs/starter-kits) are the quickest way to do that.
