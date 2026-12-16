# Healthy Meal Planner — Phase 2 (Database-Backed Laravel Application)

**Course:** Web Applications Development II (902452) — Final Project (Phase 2)  
**Institution:** Al al-Bayt University | Prince Al Hussein bin Abdullah II Faculty of Information Technology  
**Instructor:** Dr. Manar Abduljabbar Mizher  
**Group:** Group 13  
**Repository:** [https://github.com/Maya-Abed2/healthy-meal-planner-laravel](https://github.com/Maya-Abed2/healthy-meal-planner-laravel)

---

## 1. Project Overview & Phase 2 Extensions

**Healthy Meal Planner** is a database-backed web application built with Laravel that extends the Phase 1 shared Blade layout, navigation bar, and static meal views into a fully dynamic, persistent system.

### Key Features Implemented in Phase 2
- **Asset Bundling via Vite:** Integrated CSS and JavaScript assets through `@vite(['resources/css/app.css', 'resources/js/app.js'])` in the shared `<x-layout>` component with verified production builds (`npm run build`).
- **Database Schema & Migrations:** Configured relational tables (`meals` and `users` with role support) using Laravel migrations with primary keys, data types, nullable fields, and default constraints.
- **Eloquent ORM & Model Configuration:** Configured mass-assignable attributes (`$fillable`), type casting (`$casts`), and helper methods (`isAdmin()`) across Eloquent models.
- **Faker Factories & Database Seeding:** Built `MealFactory` to generate realistic nutritional meal records and configured `DatabaseSeeder` to populate **18 fictional meals** alongside pre-configured demo user accounts.
- **Full CRUD Workflow (`Route::resource`):** Implemented complete Create, Read, Update, and Delete functionality via `MealController` using implicit route model binding (`Meal $meal`), CSRF protection (`@csrf`), and HTTP method spoofing (`@method('PUT')`, `@method('DELETE')`).
- **Server-Side Validation & Error Handling:** Validated all create and update submissions, preserving user input (`old()`) and displaying field-level validation messages on failure, as well as returning `404 Not Found` responses for non-existent meal IDs.
- **Authentication & Role-Based Access Control (RBAC):** Added user registration (`/register`), login/logout (`/login`, `/logout`), and role enforcement (`admin` vs. `user`) so only administrators can create, edit, or delete meals while regular users and guests have read-only access.

---

## 2. Technology Stack

- **Backend Framework:** Laravel 12+ (PHP 8.2+)
- **Database:** MySQL / SQLite
- **Frontend Templating & Styling:** Blade Components, Custom CSS, Google Fonts (`Inter`, `Tajawal`), Vite
- **Dependency Managers:** Composer & npm

---

## 3. Clean Setup & Installation Guide

Follow these steps on a clean development environment to install, configure, seed, and run the application from scratch:

### Step 1: Clone the Repository
```bash
git clone [https://github.com/Maya-Abed2/healthy-meal-planner-laravel.git](https://github.com/Maya-Abed2/healthy-meal-planner-laravel.git)
cd healthy-meal-planner-laravel
```

### Step 2: Install PHP & JavaScript Dependencies
```bash
composer install
npm install
```

### Step 3: Environment & Database Configuration
1. Copy the example environment file:
   ```bash
   cp .env.example .env
   ```
   *(On Windows PowerShell: `Copy-Item .env.example .env`)*

2. Generate the application encryption key:
   ```bash
   php artisan key:generate
   ```

3. Configure your database connection inside `.env`:
   - **Option A: MySQL Configuration**
     ```env
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=healthy_meal_planner
     DB_USERNAME=root
     DB_PASSWORD=
     ```
     *(Ensure an empty database named `healthy_meal_planner` exists in your MySQL server before migrating.)*

   - **Option B: SQLite Configuration**
     ```env
     DB_CONNECTION=sqlite
     # DB_DATABASE=/absolute/path/to/database/database.sqlite
     ```
     *(Create an empty `database/database.sqlite` file before running migrations.)*

### Step 4: Run Migrations & Seed Database
Run a clean migration and populate the database with demo users and **18 seeded meal records**:
```bash
php artisan migrate:fresh --seed
```

### Step 5: Build Frontend Assets with Vite
Compile the CSS and JavaScript bundles:
```bash
npm run build
```

### Step 6: Start the Local Server
If you are not using Laravel Herd or a local virtual host (e.g., `http://healthy-meal-planner.test`), start the built-in server:
```bash
php artisan serve
```
Then visit `http://127.0.0.1:8000` in your browser.

---

## 4. Database Schema Summary

### `meals` Table
| Column | Type | Constraints / Attributes | Description |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | Primary Key, Auto-Increment | Unique meal identifier |
| `name` | `VARCHAR(120)` | Required, Not Null | Title of the healthy meal |
| `category` | `VARCHAR(50)` | Required, Not Null | Meal category (`Breakfast`, `Lunch`, `Dinner`, `Snack`) |
| `calories` | `INTEGER UNSIGNED` | Required, Not Null | Total energy content in kcal |
| `protein` | `INTEGER UNSIGNED` | Nullable | Protein content in grams (`g`) |
| `description` | `TEXT` | Nullable | Ingredients and preparation notes |
| `image` | `VARCHAR(255)` | Nullable | Image URL or path for the meal card |
| `created_at` | `TIMESTAMP` | Nullable | Record creation timestamp |
| `updated_at` | `TIMESTAMP` | Nullable | Record last update timestamp |

### `users` Table
| Column | Type | Constraints / Attributes | Description |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | Primary Key, Auto-Increment | Unique user identifier |
| `name` | `VARCHAR(255)` | Required, Not Null | Full name of the user |
| `email` | `VARCHAR(255)` | Required, Unique | User login email address |
| `password` | `VARCHAR(255)` | Required, Hashed | Bcrypt-hashed password |
| `role` | `VARCHAR(20)` | Default: `'user'` | Authorization role (`admin` or `user`) |
| `created_at` / `updated_at` | `TIMESTAMP` | Nullable | Timestamps |

---

## 5. Seeded Accounts & Demo Credentials

Running `php artisan migrate:fresh --seed` creates **18 fictional meals** via `MealFactory` along with two ready-to-test accounts:

| Role | Email | Password | Permissions |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@mealplanner.test` | `password` | View menu & details + **Create, Edit, and Delete** meals |
| **User** | `user@mealplanner.test` | `password` | **View-only** access to meals menu and meal details |

> **Note:** Visitors can also create new accounts via `/register`. All self-registered accounts are automatically assigned the `user` role upon creation.

---

## 6. Routes Summary

### Meal Resource Routes (`MealController`)
| Method | URI | Route Name | Access | Action |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/meals` | `meals.index` | Public | Display full list of meals |
| `GET` | `/meals/create` | `meals.create` | Admin Only | Show form to create a new meal |
| `POST` | `/meals` | `meals.store` | Admin Only | Validate and store a new meal |
| `GET` | `/meals/{meal}` | `meals.show` | Public | Show details of a single meal (404 if missing) |
| `GET` | `/meals/{meal}/edit` | `meals.edit` | Admin Only | Show pre-filled edit form for a meal |
| `PUT/PATCH` | `/meals/{meal}` | `meals.update` | Admin Only | Validate and update an existing meal |
| `DELETE` | `/meals/{meal}` | `meals.destroy` | Admin Only | Delete a meal from the database |

### Authentication & Static Routes
| Method | URI | Route Name | Action |
| :--- | :--- | :--- | :--- |
| `GET` / `POST` | `/login` | `login` / `login.submit` | Display login form and authenticate user |
| `GET` / `POST` | `/register` | `register` / `register.submit` | Display registration form and create `user` account |
| `POST` | `/logout` | `logout` | Terminate authenticated session |
| `GET` | `/`, `/about`, `/contact` | — | Phase 1 informational pages |

---

## 7. Project Structure (Key Files)

```text
├── app/
│   ├── Http/Controllers/
│   │   ├── AuthController.php          # Login, registration, and logout logic
│   │   └── MealController.php          # Resource CRUD controller & admin guard
│   └── Models/
│       ├── Meal.php                    # Eloquent model with $fillable & $casts
│       └── User.php                    # User model with role & isAdmin() helper
├── database/
│   ├── factories/
│   │   └── MealFactory.php             # Faker definitions for healthy meals
│   ├── migrations/
│   │   ├── *_create_meals_table.php    # Meals table schema
│   │   └── *_add_role_to_users_table.php
│   └── seeders/
│       └── DatabaseSeeder.php          # Seeds admin/user accounts & 18 meals
├── resources/
│   ├── css/app.css                     # Application stylesheet bundled via Vite
│   ├── js/app.js                       # Application JS bundled via Vite
│   └── views/
│       ├── auth/
│       │   ├── login.blade.php
│       │   └── register.blade.php
│       ├── components/
│       │   ├── layout.blade.php        # Shared layout with @vite & role-aware nav
│       │   └── nav-link.blade.php
│       └── meals/
│           ├── index.blade.php         # Database-backed meal grid
│           ├── show.blade.php          # Meal details view
│           ├── create.blade.php        # Create meal form with validation feedback
│           └── edit.blade.php          # Edit meal form with PUT method & old input
└── routes/
    └── web.php                         # Application web and resource routes
```

---

## 8. Pre-Submission Verification Checklist

1. **Clean Setup & Seeding:** Run `php artisan migrate:fresh --seed` and verify via Tinker (`\App\Models\Meal::count()`) or `/meals` that **18 meals** are present, and confirm `npm run build` exits cleanly.
2. **Full CRUD Cycle (as Admin):** Log in as `admin@mealplanner.test`, create a new meal, confirm it appears on `/meals`, edit its calories/description, reload to verify persistence, and delete it with confirmation.
3. **Validation & Old Input Preservation:** Submit `/meals/create` or `/meals/{id}/edit` with invalid values (e.g., empty name or negative calories) and confirm error messages are displayed, previously entered values remain in the inputs, and no invalid record is saved.
4. **404 Handling:** Request a non-existent meal URL such as `/meals/999999` and verify that Laravel returns a `404 Not Found` response.
5. **Role Restriction Check:** Log in as `user@mealplanner.test` (or a newly registered account) and confirm that Create, Edit, and Delete buttons are hidden and direct requests to `/meals/create` return `403 Forbidden`.
