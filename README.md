# Smart Delivery Management System

A web-based delivery management application built with **Laravel 12**,
**PHP**, and **MySQL**. It helps administrators manage customer orders
and delivery partners, assign deliveries, monitor delivery progress, and
track partner earnings.

## Features

### Admin

-   Admin dashboard with order and delivery statistics
-   Create, view, search, and paginate customer orders
-   Assign delivery partners manually
-   Automatically assign an available partner based on location distance
-   View order statuses and delivery information
-   Dashboard charts using Chart.js
-   Map view using Leaflet.js and OpenStreetMap
-   View order invoices (if enabled in the current project version)

### Delivery Partner

-   Separate delivery partner dashboard
-   Manage partner profile and vehicle details
-   View assigned orders
-   Update order status (picked up / delivered)
-   View delivery earnings
-   Update location through the location API

### Authentication and API

-   Login and registration using Laravel Breeze
-   Role-based access for Admin and Delivery Partner
-   REST API authentication using Laravel Sanctum
-   Protected API endpoints for authenticated users

## Technology Stack

-   **Backend:** PHP, Laravel 12
-   **Frontend:** Blade, HTML, CSS, Tailwind CSS, JavaScript
-   **Database:** MySQL
-   **Authentication:** Laravel Breeze, Laravel Sanctum
-   **Charts:** Chart.js
-   **Maps:** Leaflet.js, OpenStreetMap
-   **Development environment:** Laragon (Windows) or any compatible
    PHP/MySQL environment

## Requirements

Install the following before setting up the project:

-   PHP **8.2 or newer**
-   Composer
-   Node.js and npm
-   MySQL
-   Git (recommended)

For Windows, Laragon is a convenient option because it includes PHP and
MySQL. Make sure the PHP version selected in Laragon is compatible with
Laravel 12.

Check your installed versions:

``` bash
php -v
composer -V
node -v
npm -v
```

## Installation and Setup

### 1. Clone the repository

``` bash
git clone YOUR_REPOSITORY_URL
cd YOUR_PROJECT_FOLDER
```

Replace `YOUR_REPOSITORY_URL` with the GitHub repository URL and
`YOUR_PROJECT_FOLDER` with the cloned folder name.

If you already have the project files, open a terminal in the project
root instead.

### 2. Install PHP dependencies

``` bash
composer install
```

### 3. Install frontend dependencies

``` bash
npm install
```

### 4. Create the environment file

Copy `.env.example` and create a local `.env` file.

On Windows Command Prompt:

``` cmd
copy .env.example .env
```

On macOS/Linux:

``` bash
cp .env.example .env
```

### 5. Generate the application key

``` bash
php artisan key:generate
```

### 6. Create a MySQL database

Start MySQL using Laragon or your preferred MySQL server. Create an
empty database, for example:

``` sql
CREATE DATABASE smart_delivery;
```

### 7. Configure database settings

Open the `.env` file and update the database settings to match your
local MySQL configuration:

``` env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=smart_delivery
DB_USERNAME=root
DB_PASSWORD=
```

If your MySQL username or password is different, replace the example
values.

### 8. Run database migrations

``` bash
php artisan migrate
```

This creates the database tables defined by the project's migrations.

If the repository includes seeders and you have confirmed they are
suitable for your local database, you can also run:

``` bash
php artisan db:seed
```

Do not run seeders if you have not checked what data they insert. If no
seeders are included, skip this step.

### 9. Create the storage link

``` bash
php artisan storage:link
```

This is needed if the application stores publicly accessible uploaded
files.

### 10. Build frontend assets

For a production-style local build:

``` bash
npm run build
```

During development, you can instead run the Vite development server:

``` bash
npm run dev
```

Keep this terminal running while using the application if you use
`npm run dev`.

### 11. Start the Laravel server

Open another terminal in the project root and run:

``` bash
php artisan serve
```

Open the local URL shown in the terminal, usually:

``` text
http://127.0.0.1:8000
```

Make sure MySQL is running before opening the application.

## First Login and Roles

1.  Open the application in your browser.
2.  Register an account or use an account provided by the project owner.
3.  The application uses role-based access for Admin and Delivery
    Partner accounts.
4.  The role value stored for a user must match the role names checked
    by the application's middleware and routes.

**Important:** This repository may not create demo users automatically.
Check the user migrations, role middleware, and any included seeders to
confirm how roles are stored and how to create an admin or delivery
partner account. Do not assume a default email or password unless the
project owner has documented one.

## API Overview

The project includes API authentication with Laravel Sanctum. The routes
currently implemented include:

  -----------------------------------------------------------------------
  Method                  Endpoint                Purpose
  ----------------------- ----------------------- -----------------------
  POST                    `/api/login`            Authenticate and obtain
                                                  an API token

  GET                     `/api/user`             Get the authenticated
                                                  user

  GET                     `/api/orders`           Get orders
                                                  (authentication
                                                  required)

  GET                     `/api/orders/{id}`      Get a specific order
                                                  (authentication
                                                  required)
  -----------------------------------------------------------------------

The project also includes a delivery-partner location update API. Check
`routes/api.php` and the relevant API controller for its exact endpoint
and request fields.

For protected endpoints, send the token returned by the login API as a
Bearer token:

``` text
Authorization: Bearer YOUR_API_TOKEN
Accept: application/json
```

You can test the endpoints using Thunder Client, Postman, or another API
client.

## Useful Artisan Commands

``` bash
# List available routes
php artisan route:list

# Clear application caches
php artisan optimize:clear

# Run new migrations
php artisan migrate

# Check Laravel version
php artisan --version
```

## Common Setup Problems

### Composer reports a PHP version or extension error

-   Confirm that the terminal is using PHP 8.2 or newer.
-   Check that required PHP extensions are enabled in your PHP
    configuration.
-   In Laragon, confirm the selected PHP version and restart the
    terminal.

### Database connection error

-   Make sure MySQL is running.
-   Confirm the database exists.
-   Recheck `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env`.

### `APP_KEY` is missing

Run:

``` bash
php artisan key:generate
```

### Vite manifest or frontend asset error

Run:

``` bash
npm install
npm run build
```

Or, during development, run `npm run dev` and keep it running.

### Route or configuration changes are not appearing

Run:

``` bash
php artisan optimize:clear
```

## Project Structure

Some important Laravel folders:

``` text
app/
  Http/Controllers/    Application controllers
  Http/Middleware/     Role and other middleware
  Models/              Eloquent models

bootstrap/
  app.php              Laravel application and middleware configuration

database/
  migrations/          Database table definitions
  seeders/             Optional initial/demo data

resources/
  views/               Blade templates
  css/                 Frontend styles
  js/                  Frontend JavaScript

routes/
  web.php              Web routes
  api.php              API routes

public/                Public assets and entry point
```

## Security Notes

-   Never commit your real `.env` file.
-   Do not publish database passwords, API tokens, or other secrets.
-   Keep `.env.example` updated with placeholder values only.
-   Use strong passwords for real accounts.
-   For a public deployment, configure the production environment,
    HTTPS, database credentials, and application debugging settings
    appropriately.

## Notes for Contributors

-   Make changes on a separate Git branch when possible.
-   Run the application locally and test the affected features before
    submitting changes.
-   Review migrations and seeders before running them against any
    database containing important data.

## Author

Developed as a Laravel learning project to practise MVC architecture,
authentication, role-based access, database relationships, order
management, delivery-partner workflows, REST APIs, and dashboard
integrations.
