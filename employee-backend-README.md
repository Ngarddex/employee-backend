# Employee Management System — Backend
Laravel REST API for the Employee Management System.

## Requirements
- PHP 8.1+
- Composer
- MySQL (via XAMPP or any MySQL server)
- Laravel 11+

## Setup Instructions

### 1. Clone the repository
```bash
git clone https://github.com/YOURUSERNAME/employee-backend.git
cd employee-backend
```

### 2. Install dependencies
```bash
composer install
```

### 3. Configure environment
```bash
cp .env.example .env
php artisan key:generate
```

Then open `.env` and update the database settings:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=employee_db
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Create the database
- Open XAMPP and start Apache and MySQL
- Go to http://localhost/phpmyadmin
- Create a new database named `employee_db`

### 5. Run migrations
```bash
php artisan migrate
```

### 6. Start the server
```bash
php artisan serve
```

Backend runs at: http://127.0.0.1:8000

## API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | /api/employees | Get all employees |
| GET | /api/employees/{id} | Get single employee |
| POST | /api/employees | Create new employee |
| PUT | /api/employees/{id} | Update employee |
| DELETE | /api/employees/{id} | Delete employee |

## Request Body (POST/PUT)
```json
{
    "name": "Juan Dela Cruz",
    "position": "Software Engineer",
    "department": "Engineering",
    "salary": 25000
}
```

## Notes
- `employee_id` is auto-generated (e.g. EMP-0001)
- Valid departments: Engineering, Human Resources, Finance, Marketing, Operations, Legal, IT

## Tech Stack
- Laravel 11
- MySQL
- PHP
