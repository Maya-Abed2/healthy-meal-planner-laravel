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
