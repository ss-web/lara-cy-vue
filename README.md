# Task Scheduling & Notification Platform

A lightweight internal Task Scheduling Tool built with Laravel (PHP) and Vue.js (TypeScript) where managers can create, assign, and track tasks with strict user availability validation.

## Features

- **Task Management**
  - List all tasks with filtering and search
  - Create, update, and delete tasks
  - Reassign tasks to users (with availability validation)
  - Search tasks by title or description

- **User Availability**
  - Strict no-overlap rule: users cannot be assigned overlapping tasks
  - Automatic availability updates via background jobs
  - Real-time validation when creating or reassigning tasks

- **Admin Dashboard**
  - Kanban-style task board grouped by status
  - Filter by status and assignee
  - Responsive design with modern UI

## Tech Stack

- **Backend**: Laravel 10, PHP 8.2, MySQL 8.0
- **Frontend**: Vue.js 3, TypeScript, Vite
- **Testing**: Vitest (unit tests), Cypress (e2e tests)
- **Containerization**: Docker & Docker Compose

## Quick Start

### Option 1: Docker Compose (Recommended)

1. **Clone the repository**

   ```bash
   git clone <repository-url>
   cd tz-lara-vue
   ```

2. **Copy environment file**

   ```bash
   cp .env.example .env
   ```

3. **Update `.env` database settings** (optional, defaults work with Docker)

   ```env
   DB_CONNECTION=mysql
   DB_HOST=mysql
   DB_PORT=3306
   DB_DATABASE=laravel
   DB_USERNAME=laravel
   DB_PASSWORD=root
   ```

4. **Start containers**

   ```bash
   docker-compose up -d
   ```

5. **Run migrations and seeders**

   ```bash
   docker-compose exec app php artisan key:generate
   docker-compose exec app php artisan migrate:fresh --seed
   ```

6. **Access the application**
   - Frontend: http://localhost:8000
   - MySQL: localhost:3306 (user: `laravel`, password: `root`)

7. **Login credentials**
   - Email: `admin@example.com`
   - Password: `password`

### Option 2: Local Development

1. **Prerequisites**
   - PHP 8.2+ with extensions: pdo_mysql, mbstring, exif, pcntl, bcmath, gd
   - Composer
   - Node.js 20+ and npm
   - MySQL 8.0+

2. **Install dependencies**

   ```bash
   composer install
   npm install
   ```

3. **Environment setup**

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database configuration**
   Update `.env` with your MySQL credentials:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=your_database
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

5. **Run migrations and seeders**

   ```bash
   php artisan migrate:fresh --seed
   ```

6. **Start development servers**

   ```bash
   # Terminal 1: Laravel backend
   php artisan serve

   # Terminal 2: Vite frontend
   npm run dev
   ```

7. **Access the application**
   - Frontend: http://127.0.0.1:8000

## API Documentation

### Authentication

**POST** `/api/login`

```json
{
	"email": "admin@example.com",
	"password": "password"
}
```

Response:

```json
{
	"token": "1|...",
	"user": { "id": 1, "name": "Admin Manager", "email": "admin@example.com" }
}
```

All API endpoints (except `/api/login`) require authentication via Bearer token:

```
Authorization: Bearer <token>
```

### Endpoints

#### Users

- **GET** `/api/users` - List all users

#### Task Statuses

- **GET** `/api/statuses` - List all task statuses

#### Tasks

- **GET** `/api/tasks` - List tasks (query params: `status_id`, `assigned_user_id`, `q`)
- **POST** `/api/tasks` - Create a new task
- **GET** `/api/tasks/{id}` - Get task details
- **PUT** `/api/tasks/{id}` - Update task
- **PATCH** `/api/tasks/{id}/reassign` - Reassign task to another user
- **DELETE** `/api/tasks/{id}` - Delete task

#### Notifications

- **GET** `/api/notifications` - List user notifications (paginated)
- **GET** `/api/notifications/unread` - Get unread notifications count
- **POST** `/api/notifications/{id}/read` - Mark notification as read
- **POST** `/api/notifications/read-all` - Mark all notifications as read

#### Task Creation/Update Payload

```json
{
	"title": "Task title (required)",
	"description": "Optional description",
	"start_date": "2025-01-01",
	"end_date": "2025-01-10",
	"assigned_user_id": 1,
	"status_id": 1
}
```

## User Availability Rules

- **No Overlap**: A user cannot be assigned overlapping tasks (even partially, including same-day start/end)
- **Automatic Updates**: After task creation/update, a background job (`UpdateUserAvailability`) updates the `user_availability` table asynchronously
- **Validation**: The API returns a `422` error with code `USER_NOT_AVAILABLE` if assignment violates the no-overlap rule

## Notifications

- **Asynchronous Notifications**: When a task is created or reassigned, the assigned user receives a notification automatically
- **Notification Flow**:
  1. Task creation/reassignment triggers an event (`TaskCreated` or `TaskReassigned`)
  2. Event listener dispatches a background job (`SendTaskNotification`)
  3. Job sends notification to user via Laravel Notifications
  4. Notifications are stored in database (`notifications` table)
- **Queue Configuration**: Set `QUEUE_CONNECTION=database` in `.env` and run `php artisan queue:work` for async processing (default: sync mode)

## Testing

### Unit Tests (Vitest)

```bash
npm run test
npm run test:ui  # UI mode
```

### E2E Tests (Cypress)

```bash
# Make sure Laravel server is running
php artisan serve

# Open Cypress
npm run cy:open

# Run headless
npm run cy:run
```

## Docker Commands

```bash
# Start all services
docker-compose up -d

# Stop all services
docker-compose down

# View logs
docker-compose logs -f app
docker-compose logs -f nginx

# Execute commands in app container
docker-compose exec app php artisan migrate
docker-compose exec app composer install

# Rebuild containers
docker-compose build --no-cache
```

## Project Structure

```
├── app/
│   ├── Http/Controllers/Api/  # API controllers
│   ├── Jobs/                   # Background jobs
│   └── Models/                 # Eloquent models
├── database/
│   ├── migrations/            # Database migrations
│   └── seeders/               # Database seeders
├── resources/
│   ├── js/
│   │   ├── lib/               # Validation utilities
│   │   ├── modules/           # Vue components
│   │   ├── App.vue            # Root component
│   │   └── main.ts            # Entry point
│   └── css/
│       └── app.css            # BEM-styled CSS
├── routes/
│   └── api.php                # API routes
├── docker-compose.yml         # Docker services
├── Dockerfile                 # PHP app container
└── nginx/
    └── default.conf           # Nginx configuration
```

## Notes & Trade-offs

### Assumptions

- Tasks are assigned to a single user (one-to-one relationship)
- Date ranges are inclusive (start and end dates count as occupied)
- Availability is updated asynchronously via jobs (can be queued with `QUEUE_CONNECTION=database`)

### Performance Considerations

- Database indexes are added on `tasks` table for search and availability checks
- Virtualized rendering could be added for large task lists (similar to [react-masonry-tz](https://github.com/ss-web/react-masonry-tz))

### Security

- Authentication via Laravel Sanctum
- API tokens stored securely in database
- CSRF protection enabled for web routes

## License

MIT License
