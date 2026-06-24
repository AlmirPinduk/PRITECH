# PRITECH Mini Issue Tracker

Mini Issue Tracker is a Laravel 12 application for managing projects, issues, tags, comments, issue members, and user access.

The project is ready to run locally and includes demo data.

## What You Need

Before starting, make sure these are installed:

- PHP 8.2 or newer
- Composer
- SQLite PHP extension

If you use XAMPP, make sure PHP is available from the terminal:

```bash
php -v
composer -V
```

## Quick Start

Open a terminal inside the project folder:

```text
pritech-ready
```

Then run:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

Open the app in your browser:

```text
http://127.0.0.1:8000
```

## Windows PowerShell Setup

If you are using PowerShell and `cp` does not work, use:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

## Demo Login Accounts

All demo accounts use this password:

```text
password
```

| Role | Email | What it can do |
| --- | --- | --- |
| Admin | `admin@example.com` | Manage all users, roles, passwords, access, and all projects |
| Owner | `alice@example.com` | Owns projects and can edit/delete only own projects |
| Owner | `bob@example.com` | Owns projects and can edit/delete only own projects |
| Member | seeded random users | Can be assigned to issues |

## Main Features

- Projects list, create, edit, delete, and detail page
- Issues list, create, edit, delete, and detail page
- Filters for issues by status, priority, and tag
- Debounced AJAX search for issues
- Tags create/list
- Attach/detach tags to issues with AJAX
- Comments loaded with AJAX pagination
- Add comments with AJAX and inline validation
- Assign/detach members to issues with AJAX
- Basic login/register/logout
- Owner authorization for projects
- Admin user management
- Clean responsive UI/UX

## Admin User Management

Login as:

```text
admin@example.com / password
```

Then open `Users` from the sidebar.

Admin can:

- see all users in one table
- search users by name or email
- filter users by role or status
- change a user's role: `admin`, `owner`, `member`
- activate or deactivate users
- change a user's password
- delete users

Protection rules:

- Admin cannot delete their own account
- Admin cannot remove their own admin role
- Admin cannot deactivate their own account
- Inactive users cannot login

## Database

The project uses SQLite by default.

The database file is:

```text
database/database.sqlite
```

To reset the database and reload demo data:

```bash
php artisan migrate:fresh --seed
```

## Run Tests

```bash
php artisan test
```

Expected result:

```text
Tests: 6 passed (15 assertions)
```

## Common Problems

### Could not open input file: artisan

You are not inside the Laravel project folder.

Go into the correct folder first:

```bash
cd pritech-ready
php artisan serve
```

### bash: copy: command not found

You are using bash. Use `cp`:

```bash
cp .env.example .env
```

If you are using PowerShell, use:

```powershell
Copy-Item .env.example .env
```

### Composer blocks Laravel 11 because of security advisories

This project uses Laravel 12, so run:

```bash
composer install
```

Do not downgrade the framework to Laravel 11.

### APP_KEY is missing

Run:

```bash
php artisan key:generate
```

### Database errors

Reset and seed the database:

```bash
php artisan migrate:fresh --seed
```

## Technical Notes

- Laravel version: 12.x
- PHP version: 8.2+
- Database: SQLite
- UI: Blade, Bootstrap 5, custom CSS
- AJAX: vanilla JavaScript Fetch API

The original PDF mentions Laravel 13 as preferred. Laravel 13 is not available as a stable release, so this project targets Laravel 12.x.
