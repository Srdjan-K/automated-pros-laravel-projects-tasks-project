# Project Management System API

A comprehensive **Laravel 12** backend application for project and task management with **role-based access control (RBAC)**, **Sanctum authentication**, **caching**, **queued notifications**, and **automated testing**.

## 📋 Table of Contents
- [Features](#features)
- [Tech Stack](#tech-stack)
- [Requirements](#requirements)
- [Installation](#installation)
- [Quick Start](#quick-start)
- [API Endpoints](#api-endpoints)
- [Testing](#testing)
- [Postman Collection](#postman-collection)

## ✨ Features

- ✅ **Authentication** - Laravel Sanctum token-based auth
- ✅ **RBAC** - Role-based access control (Admin, Manager, User)
- ✅ **REST API** - 20 endpoints with proper HTTP status codes
- ✅ **Caching** - Redis/file cache for project listings (5-min TTL)
- ✅ **Queued Jobs** - Email notifications for task assignments
- ✅ **Request Logging** - Custom middleware tracks all API requests
- ✅ **Automated Tests** - PHPUnit feature and unit tests (9 tests, 23 assertions)
- ✅ **Database Seeding** - Pre-populated test data with known credentials
- ✅ **Code Quality** - Service classes, traits, and Laravel best practices

## 🛠 Tech Stack

- **Framework:** Laravel 12.x
- **PHP:** 8.2+
- **Database:** MySQL 8+
- **Authentication:** Laravel Sanctum
- **Testing:** PHPUnit (SQLite in-memory)
- **Queue Driver:** Database (configurable)
- **Cache Driver:** File (configurable to Redis)

## 📦 Requirements

- PHP 8.2 or higher
- Composer 2.x
- MySQL 8.0+
- Git

## 🚀 Installation

### 1. Clone the repository
```bash
git clone https://github.com/YOUR-USERNAME/automated-pros-laravel-assessment.git
cd automated-pros-laravel-assessment
```

### 2. Install dependencies
```bash
composer install
```

### 3. Configure environment
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Configure database
Edit `.env` and set your MySQL credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=automated_pros_laravel_db
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Run migrations and seed database
```bash
php artisan migrate --seed
```

This will create:
- **3 test admins** (including admin@test.com)
- **3 test managers** (including manager@test.com)
- **5 test users** (including user@test.com)
- **5 projects** with random data
- **10 tasks** assigned to various users
- **10 comments** on tasks

### 6. Start the development server
```bash
php artisan serve
```

Server will be available at: `http://localhost:8000`

## 🎯 Quick Start

### Test User Credentials

After seeding, you can use these **test accounts**:

| Email | Password | Role | Description |
|-------|----------|------|-------------|
| `admin@test.com` | `password123` | **admin** | Full access to projects |
| `manager@test.com` | `password123` | **manager** | Can manage tasks |
| `user@test.com` | `password123` | **user** | Can comment and update assigned tasks |

### Get Authentication Token

**Login Request:**
```bash
POST http://localhost:8000/api/login
Content-Type: application/json

{
  "email": "admin@test.com",
  "password": "password123"
}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "token": "1|AbCdEf...",
    "user": { ... }
  }
}
```

Use the `token` in subsequent requests:
```
Authorization: Bearer 1|AbCdEf...
```

## 📡 API Endpoints

### Authentication
| Method | Endpoint | Access | Description |
|--------|----------|--------|-------------|
| `POST` | `/api/register` | Public | Register new user |
| `POST` | `/api/login` | Public | Login and get token |
| `POST` | `/api/logout` | Authenticated | Logout and revoke token |
| `GET` | `/api/me` | Authenticated | Get current user info |

### Projects
| Method | Endpoint | Access | Description |
|--------|----------|--------|-------------|
| `GET` | `/api/projects` | Authenticated | List all projects (cached) |
| `GET` | `/api/projects/{id}` | Authenticated | Get single project |
| `POST` | `/api/projects` | **Admin only** | Create new project |
| `PUT` | `/api/projects/{id}` | **Admin only** | Update project |
| `DELETE` | `/api/projects/{id}` | **Admin only** | Delete project |

### Tasks
| Method | Endpoint | Access | Description |
|--------|----------|--------|-------------|
| `GET` | `/api/projects/{project_id}/tasks` | Authenticated | List tasks for project |
| `GET` | `/api/tasks/{id}` | Authenticated | Get single task |
| `POST` | `/api/projects/{project_id}/tasks` | **Manager only** | Create new task |
| `PUT` | `/api/tasks/{id}` | Manager/Assignee | Update task |
| `DELETE` | `/api/tasks/{id}` | **Manager only** | Delete task |

**Task Query Parameters:**
- `?status=pending` - Filter by status (pending, in-progress, done)
- `?search=keyword` - Search in title/description

### Comments
| Method | Endpoint | Access | Description |
|--------|----------|--------|-------------|
| `GET` | `/api/tasks/{task_id}/comments` | Authenticated | List task comments |
| `POST` | `/api/tasks/{task_id}/comments` | Authenticated | Add comment to task |

### Example API Usage

**Create Project (Admin):**
```bash
POST http://localhost:8000/api/projects
Authorization: Bearer YOUR_ADMIN_TOKEN
Content-Type: application/json

{
  "title": "New Project",
  "description": "Project description",
  "start_date": "2026-02-14",
  "end_date": "2026-03-14"
}
```

**Filter Tasks:**
```bash
GET http://localhost:8000/api/projects/1/tasks?status=pending&search=urgent
Authorization: Bearer YOUR_TOKEN
```

## 🔐 Role-Based Access Control

| Role | Permissions |
|------|-------------|
| **Admin** | • Full CRUD on Projects<br>• Can update any task<br>• Full system access |
| **Manager** | • Full CRUD on Tasks<br>• Can assign tasks to users<br>• Cannot manage projects |
| **User** | • Can comment on tasks<br>• Can update **own assigned** tasks<br>• Read-only access to projects |

## ⚡ Caching & Performance

- **Project Listings** are cached for **5 minutes**
- Cache automatically invalidates on project create/update/delete
- To clear cache manually: `php artisan cache:clear`

## 📧 Notifications & Queues

### Email Notifications
When a task is assigned to a user, an email notification is **queued** and sent asynchronously.

### Process Queued Jobs
```bash
# Run queue worker
php artisan queue:work

# For development (processes one job at a time)
php artisan queue:listen
```

### Queue Configuration
Set in `.env`:
```env
QUEUE_CONNECTION=database  # or redis, sync
MAIL_MAILER=log           # For local testing (logs to storage/logs)
```

## 🗄️ Seeded Data

The database seeder creates:
- **3 Test Users** (admin, manager, user) with known credentials (see Quick Start)
- **11 Random Users** generated via Faker
- **5 Projects** with realistic data
- **10 Tasks** assigned to various users
- **10 Comments** on different tasks

**Reseed Database:**
```bash
php artisan migrate:fresh --seed
```

⚠️ **Note:** Reseeding will invalidate all existing API tokens. You'll need to login again to get new tokens.

## 🧪 Testing

### Run All Tests
```bash
php artisan test
```

**Test Coverage:**
- ✅ **9 tests** covering authentication, projects, tasks, comments
- ✅ **23 assertions** validating business logic
- ✅ Feature tests with SQLite in-memory database
- ✅ Unit tests for services and helpers

### Test Files
```
tests/
├── Feature/
│   ├── AuthTest.php (register, login)
│   ├── ProjectTest.php (admin CRUD)
│   ├── TaskTest.php (manager CRUD, assignee updates)
│   └── CommentTest.php (authenticated comments)
└── Unit/
    └── TaskAssignmentServiceTest.php (service logic)
```

### Expected Results
```
Tests:    9 passed (23 assertions)
Duration: ~1.5 seconds
```

### MySQL Testing (Optional)
For testing against MySQL instead of SQLite:
1. Create test database: `automated_pros_laravel_test_db`
2. Configure `.env.testing.mysql` with credentials
3. Run: `vendor\bin\phpunit --configuration=phpunit.mysql.xml`

## 📮 Postman Collection

### Import Collection
1. Open Postman Desktop
2. Click **Import** → Select `AutomatedPros.postman_collection.json`
3. Collection includes all 20 API endpoints with pre-configured examples

### Configure Variables
After importing, set these collection variables:
- `base_url` - API base URL (default: `http://127.0.0.1:8000`)
- `token_admin` - Login as admin@test.com to get token
- `token_manager` - Login as manager@test.com to get token
- `token_user` - Login as user@test.com to get token

### Testing Workflow
1. Run **Auth → Login** request with test credentials
2. Token is automatically saved to collection variable
3. All subsequent requests use `{{token_admin}}`, `{{token_manager}}`, or `{{token_user}}`
4. Test different roles by switching between token variables

## 📝 Additional Notes

**Project Structure:**
- **Controllers:** `app/Http/Controllers/API/` (AuthController, ProjectController, TaskController, CommentController)
- **Models:** `app/Models/` (User, Project, Task, Comment)
- **Middleware:** `app/Http/Middleware/` (RoleMiddleware, RequestLoggingMiddleware, Authenticate)
- **Services:** `app/Services/` (TaskAssignmentService)
- **Traits:** `app/Traits/` (CommonQueryScopes)
- **Tests:** `tests/Feature/` and `tests/Unit/`

**Future Enhancements:**
- Input validation with FormRequest classes
- Rate limiting for API endpoints
- API versioning (v1, v2)
- Pagination for large datasets
- File attachments for projects/tasks
- Advanced search and filtering

---

**Built with ❤️ using Laravel 12 for AutomatedPros Backend Assessment**
