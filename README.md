# Task Manager (Task Assignment App)

A Laravel 12 web application where an **admin** creates and assigns tasks to registered **users**, and users track their work through statuses, priorities and due dates — with optional file attachments.

## Features

- **Authentication** — register, login, logout (public registration always creates a regular `user`; admins are created through the seeder)
- **Role-based dashboards**
  - Admin: total users/tasks, pending / in-progress / completed / overdue counters, all tasks table
  - User: own tasks only, status counters, one-click status update
- **Task management (full CRUD)**
  - Title, description, assignee, priority (`low` / `medium` / `high`), due date, status (`pending` / `in_progress` / `completed`)
  - Optional attachment upload (PDF, JPG, PNG — max 2 MB), stored on the `public` disk
  - Task detail page (`show`)
  - Overdue highlighting when the due date has passed and the task is not completed
- **Search & filters** — by keyword, status, priority and (admin only) assignee, with pagination
- **Authorization** — a dedicated `TaskPolicy`:
  - Only admins can create and delete tasks
  - Admins can edit any task; assignees can edit/update the status of their own tasks
  - Regular users cannot reassign tasks to someone else

## Tech stack

- PHP 8.2+ / Laravel 12
- SQLite (default, configured in `.env.example`)
- Blade templates + Bootstrap 5 (CDN)

## Setup

```bash
git clone https://github.com/sheelgbtryk-cell/task-asignment-app.git
cd task-asignment-app

composer install
cp .env.example .env
php artisan key:generate

# SQLite database file
touch database/database.sqlite

php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Then open http://127.0.0.1:8000

### Demo accounts (from the seeder)

| Role  | Email              | Password   |
|-------|--------------------|------------|
| Admin | admin@example.com  | password   |
| User  | ahmed@example.com  | password   |
| User  | fatima@example.com | password   |
| User  | ali@example.com    | password   |

> Change these passwords after your first login in any real deployment.

## Running tests

```bash
php artisan test
```

## Project structure

```
app/
  Http/Controllers/   AuthController, DashboardController, TaskController
  Http/Requests/      StoreTaskRequest (admin only), UpdateTaskRequest (policy-based)
  Models/             User (tasks relation), Task (status/priority/due_date, isOverdue())
  Policies/           TaskPolicy — all task permissions in one place
database/
  migrations/         users, tasks + status/priority/due_date migration
  seeders/            admin + demo users + sample tasks
resources/views/
  layouts/app         sidebar layout with flash messages
  dashboard/          admin & user dashboards
  tasks/              index (search/filter/pagination), create, edit, show
  auth/               login & register
routes/web.php        guest/auth groups, resource routes, tasks.status route
```
