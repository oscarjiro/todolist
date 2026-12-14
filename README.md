# Todo List

A small PHP and MySQL task-management application, preserved as an early web-development project.

## Features

- Account registration, login, and password reset.
- Create, edit, and delete tasks with due dates, progress states, and task dependencies.
- JavaScript-driven task interactions and a Tailwind CSS interface.

## Technology

PHP, MySQL via PDO, JavaScript, Tailwind CSS, and PHPMailer. Composer and npm dependency manifests are included.

## Local development

Use a local PHP environment with PDO MySQL support and a compatible MySQL database. Install dependencies with Composer and npm. Database configuration is in `config.php`; supply your own local settings. The original database schema is not included, so a fresh installation requires reconstructing it from the application queries. Supply SMTP_USER and SMTP_PASSWORD through environment variables for the relevant integrations. Do not commit real credentials.

## Project status

This repository is retained for historical reference. It is not actively maintained or intended for production deployment. The original dependencies and implementation have not been validated against current runtimes.
