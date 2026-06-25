# URL Shortener Application

A Laravel 12 based URL Shortener application with Role Based Access Control.

## Features

- Super Admin Login
- Company (Client) Management
- Team Member Management
- URL Shortener
- URL Hit Counter
- Dashboard Statistics
- Period Wise Filtering
- CSV Download
- Authentication & Authorization

---

## Installation

### Clone Repository

```bash
git clone <repository-url>
cd url-shortner
Install Dependencies
composer install
Environment Setup
cp .env.example .env

Update database credentials in .env

Generate Application Key
php artisan key:generate
Run Migration
php artisan migrate
Run Seeder
php artisan db:seed

or

php artisan migrate:fresh --seed
Start Application
php artisan serve
Development Process
1. Database Seeder

Created User Seeder for Super Admin user.

Commands used:

php artisan make:seeder UserSeeder

Reference:

https://laravel.com/docs/12.x/seeding

Implementation:

Updated UserFactory.
Added Super Admin role data.
Registered UserSeeder in DatabaseSeeder.
Seeded initial Super Admin account.
2. Common Layout

Created a common layout file:

resources/views/layouts/app.blade.php

Purpose:

Common Header
Common Footer
Bootstrap CSS & JS included once
Reusable across all pages

Bootstrap HTML structure generated using VS Code Emmet shortcut.

3. Authentication

Implemented:

Login Form
Login Validation
Authentication
Logout
Session Handling

Login UI reference:

https://mdbootstrap.com/docs/standard/extended/login/

4. Dashboard

Created:

Dashboard Controller
Dashboard Route
Dashboard View

Dashboard displays:

Generated Short URLs
Companies
Team Members
Statistics
5. CRUD Modules

Implemented CRUD operations for:

Clients (Companies)
Create
List
View
Team Members
Create
List
Role Assignment
Short URLs
Generate Short URL
List URLs
Track URL Hits
6. Form Validation

Created dedicated Request classes for validation.

Examples:

php artisan make:request StoreClientRequest
php artisan make:request StoreUserRequest
php artisan make:request StoreShortUrlRequest

Benefits:

Clean Controllers
Reusable Validation Logic
7. Reusable Views

Created reusable Blade partials:

partials/

Examples:

Table Layouts
Footer Components
Filters

This reduced duplicate code and improved maintainability.

8. URL Hit Tracking

Implemented URL redirection route:

/s/{code}

Process:

Find Short URL by code
Increment hit count
Redirect to original URL
9. Filtering

Implemented period based filtering:

Today
This Week
This Month
All

Used query parameters for filtering data on dashboard and listing pages.

10. CSV Export

Implemented CSV download functionality for generated Short URLs.

Features:

Filtered data export
Dynamic file generation
Downloadable CSV format
Third Party References
Laravel Documentation

https://laravel.com/docs/12.x

MDBootstrap Login UI

https://mdbootstrap.com/docs/standard/extended/login/

AI Assistance

ChatGPT was used as a learning and debugging assistant during development.

Used mainly for:

CSV Download implementation
Query Parameter Filtering
Laravel Debugging
Route and Authentication issues
General Laravel guidance

All functionality was implemented, tested, and understood before integration into the project.

Tech Stack
PHP 8.2
Laravel 12
MySQL
Bootstrap 5
Blade Templates
Author

Vijay Chauhan