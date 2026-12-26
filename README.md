# Real Estate Management System

A PHP and MySQL web application for exploring property listings and managing property information through an admin area.

## Features

- Browse properties for purchase, rent, and projects.
- Manage listings through an admin dashboard.
- Submit contact inquiries and review messages in the admin area.

## Technology

PHP · MySQL · JavaScript · CSS · Bootstrap

## Project structure

The application is in [real-estate-website](real-estate-website/). Public pages include `index.php`, `buy_properties.php`, `rent_properties.php`, and `project_properties.php`. The `admin/` directory contains listing and message management pages.

## Running locally

1. Install PHP, MySQL and a local web server, for example through XAMPP.
2. Clone the repository into your web server's document directory.
3. Create a local MySQL database and configure the connection in `real-estate-website/db.php`.
4. Set up the tables required by the PHP queries. A database schema or seed file is not currently included in the repository.
5. Open the `real-estate-website/` directory through the local web server.

## Status and limitations

This is a learning project. Database setup is incomplete without a schema, and the current admin login and input handling need a security review before deployment. Use a local test environment and non-sensitive data.

## Possible next steps

Add a database migration or SQL schema, screenshots, automated tests, and stronger authentication and input validation.
