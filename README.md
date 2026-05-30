# Simple Student Management System

A Laravel-based web application for managing student records with Create, Read, and Delete operations.

---

## Setup Instructions

1. **Clone the repository**
```bash
   git clone <your-repo-url>
   cd student-management
```

2. **Install dependencies**
```bash
   composer install
```

3. **Copy the environment file**
```bash
   cp .env.example .env
   php artisan key:generate
```

4. **Run migrations**
```bash
   php artisan migrate
```

5. **Start the development server**
```bash
   php artisan serve
```

6. Visit `http://127.0.0.1:8000`

---

## Environment Configuration Checklist

This project uses **SQLite** by default (Laravel 11). No additional database setup is required.

Open `.env` and confirm the following:

| Variable        | Value                          |
|-----------------|--------------------------------|
| `DB_CONNECTION` | `sqlite`                       |
| `DB_DATABASE`   | `database/database.sqlite`     |

The SQLite file is already included at `database/database.sqlite`.

---

## Project Structure

| File/Folder | Description |
|---|---|
| `app/Models/Student.php` | Student Eloquent model |
| `app/Http/Controllers/StudentController.php` | Resource controller (CRUD) |
| `database/migrations/..._create_students_table.php` | Students table schema |
| `routes/web.php` | Application routes |
| `resources/views/students/` | Blade views (index, create) |
| `resources/views/layouts/app.blade.php` | Main layout template |