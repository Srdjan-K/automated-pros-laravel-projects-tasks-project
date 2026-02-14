# Project Management System API

Backend mini project for project/task management with role-based access control.

## Requirements
- PHP 8.2+
- Composer
- MySQL (for app database)

## Setup
1) Install dependencies:
   - `composer install`

2) Copy environment file:
   - `copy .env.example .env`

3) Set database in `.env`:
   - `DB_DATABASE=automated_pros_laravel_db`
   - `DB_USERNAME=root`
   - `DB_PASSWORD=`

4) Generate app key:
   - `php artisan key:generate`

5) Run migrations and seed:
   - `php artisan migrate --seed`

6) Run the server:
   - `php artisan serve`

## Auth
- Token-based auth using Laravel Sanctum.
- Protected routes require `Authorization: Bearer <token>`.

## Roles and Access
- Admin: project CRUD, task update
- Manager: task CRUD, task update
- User: comments, and assigned task update

## API Endpoints
### Auth
- `POST /api/register`
- `POST /api/login`
- `POST /api/logout`
- `GET /api/me`

### Projects
- `GET /api/projects`
- `GET /api/projects/{id}`
- `POST /api/projects` (admin)
- `PUT /api/projects/{id}` (admin)
- `DELETE /api/projects/{id}` (admin)

### Tasks
- `GET /api/projects/{project_id}/tasks`
- `GET /api/tasks/{id}`
- `POST /api/projects/{project_id}/tasks` (manager)
- `PUT /api/tasks/{id}` (manager/admin/assignee)
- `DELETE /api/tasks/{id}` (manager)

### Comments
- `GET /api/tasks/{task_id}/comments`
- `POST /api/tasks/{task_id}/comments`

## Caching
- Project listing cached for 5 minutes.
- Cache invalidated on project create/update/delete.

## Notifications and Queues
- Task assignment sends an email notification (queued).
- To process queued jobs locally:
  - `php artisan queue:work`
- For local testing, use the log mailer (`MAIL_MAILER=log`).

## Seeded Data
- 3 admins, 3 managers, 5 users
- 5 projects, 10 tasks, 10 comments

## Tests
### SQLite (default, in-memory)
- `php artisan test`

### MySQL test database
1) Create MySQL test DB: `automated_pros_laravel_test_db`
2) Run tests:
   - `vendor\bin\phpunit --configuration=phpunit.mysql.xml`

MySQL test config is in `phpunit.mysql.xml` and `.env.testing.mysql`.

## Postman
- Import the collection: `AutomatedPros.postman_collection.json`
- Set variables:
  - `base_url` (default: http://127.0.0.1:8000)
  - `token` (set from login response)
