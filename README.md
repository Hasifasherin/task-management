# Task Management System

A simple, role-based Task Management System built with **Laravel 12**, **MySQL**, and **Bootstrap 5**.

This project implements access control rules for Admins and regular Users, and incorporates custom business validation rules (such as blocking a task from being marked as Completed before its due date).

---

## 🚀 Tech Stack
* **Framework:** Laravel 12 (PHP 8.2+)
* **Database:** MySQL
* **Frontend:** Blade Templates + Bootstrap 5 (Custom Blue/White UI Theme)
* **Auth Scaffolding:** Laravel Breeze

---

## 📋 Features & Access Control

### Roles
1. **Admin**
   * Can view all tasks in the system.
   * Can delete any task.
   * *Restricted from creating/adding new tasks.*
2. **User**
   * Can create tasks for themselves (automatically assigned).
   * Can view only their own tasks.
   * Can update and edit the status of their own tasks.
   * *Cannot delete tasks.*

### Core Requirements Implemented
* **Task Assignment:** One-to-many relationship (User has many Tasks, Task belongs to one User).
* **Soft Deletes:** Tasks use Laravel's `SoftDeletes` trait. Deleted tasks remain in the database but are hidden from normal listings.
* **Business Rule:** A task cannot be marked as **Completed** if its due date is in the future. Validation checks this and returns a user-friendly error message.

---

## 🛠️ Installation & Setup Instructions

### 1. Prerequisites
Ensure you have the following installed on your machine:
* PHP 8.2 or higher
* Composer
* Node.js & NPM
* MySQL Server (e.g. XAMPP, WampServer, or local MySQL instance)

### 2. Clone the Repository
```bash
git clone <repository-link>
cd task-management
```

### 3. Install Dependencies
Run both Composer and NPM installs to install the packages:
```bash
composer install
npm install
```

### 4. Environment Configuration
Copy the `.env.example` file to `.env`:
```bash
cp .env.example .env
```
Open the `.env` file and configure your MySQL database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_management
DB_USERNAME=root
DB_PASSWORD=
```
*(Make sure to create an empty database named `task_management` in your MySQL server before proceeding).*

### 5. Generate Application Key
```bash
php artisan key:generate
```

### 6. Run Migrations & Seed Database
Execute the database migrations and seed the default user credentials (Admin and Regular User):
```bash
php artisan migrate:fresh --seed
```

### 7. Compile Assets
Build frontend assets using Vite:
```bash
npm run build
```

---

## 🏃 How to Run the Application

Start the local Laravel development server:
```bash
php artisan serve
```

Visit the application at: **[http://127.0.0.1:8000](http://127.0.0.1:8000)**

---

## 🔑 Seeder Login Credentials

The database seeder configures the following default accounts (password for both is `password`):

| Role | Email Address | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@example.com` | `password` |
| **Regular User** | `test@example.com` | `password` |

---

## 📁 Database Schema Details

### `users` table
* `id` (Primary Key)
* `name` (String)
* `email` (Unique String)
* `role` (Enum: `'admin'`, `'user'`, default: `'user'`)
* `password` (Hashed String)
* `timestamps`

### `tasks` table
* `id` (Primary Key)
* `title` (String)
* `description` (Text, Nullable)
* `status` (Enum: `'Pending'`, `'In Progress'`, `'Completed'`, default: `'Pending'`)
* `due_date` (Date)
* `user_id` (Foreign Key referencing `users.id` with cascade on delete)
* `deleted_at` (Soft Delete Timestamp)
* `timestamps`
