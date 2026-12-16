<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Healthy Meal Planner' }}</title>

    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --primary: #fff;
            --primary-light: #004424;
            --accent: #ffb703;
            --bg-color: #f4f6f5;
            --text-color: #005618;
            --white: #ffffff;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        body {
            font-family: 'Inter', 'Tajawal', sans-serif;
            margin: 0;
            background: #fff;
            color: var(--text-color);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Modern Navigation Bar */
        nav {
            background: var(--primary);
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        /* Brand / Logo Section */
        .nav-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--primary-light);
            font-weight: 700;
            font-size: 18px;
        }

        .nav-brand img {
            height: 40px;
            width: 40px;
            border-radius: 50%;
            object-fit: cover;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .nav-links {
            display: flex;
            gap: 25px;
            align-items: center;
        }

        nav a {
            text-decoration: none;
            font-size: 15px;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .nav-link {
            color: #00560d;
        }

        .nav-link:hover {
            color: var(--accent);
        }

        .active-link {
            color: var(--accent) !important;
            font-weight: 700;
            border-bottom: 2px solid var(--accent);
            padding-bottom: 3px;
        }

        .auth-btn {
            background: var(--primary-light);
            color: var(--white) !important;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 600;
            transition: background 0.2s ease;
        }

        .auth-btn:hover {
            background: #40916c;
        }

        /* Hero Header */
        header {
            background: linear-gradient(135deg, #00560d, var(--primary-light));
            color: white;
            padding: 32px 20px;
            text-align: center;
            box-shadow: inset 0 -3px 0 rgba(0, 0, 0, 0.05);
        }

        header h1 {
            margin: 0;
            font-size: 2rem;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        /* Main Content Box */
        main {
            padding: 24px 40px;
            width: 100%;
            margin: 0;
            background: var(--white);
            box-sizing: border-box;
            flex: 1;
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 20px;
            color: #6c757d;
            background: #e9ecef;
            font-size: 14px;
            margin-top: auto;
        }

        /* Reusable Card Styles for Meals */
        .meals-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .meal-card {
            background: var(--white);
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: transform 0.2s ease;
            display: flex;
            flex-direction: column;
        }

        .meal-card:hover {
            transform: translateY(-5px);
        }

        .meal-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .meal-info {
            padding: 15px;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .meal-info h3 {
            margin: 0 0 8px 0;
            color: var(--primary-light);
            font-size: 18px;
        }

        .btn-primary {
            display: inline-block;
            background: var(--primary-light);
            color: #fff;
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            border: none;
            cursor: pointer;
        }

        .btn-primary:hover {
            background: #005618;
        }

        .btn-secondary {
            display: inline-block;
            background: #f1f3f5;
            color: #1f2937;
            padding: 7px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            border: 1px solid #d1d5db;
            cursor: pointer;
        }

        .btn-danger {
            display: inline-block;
            background: #dc2626;
            color: #fff;
            padding: 7px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            border: none;
            cursor: pointer;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 16px;
            font-weight: 500;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 16px;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            max-width: 520px;
            padding: 9px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-family: inherit;
            box-sizing: border-box;
        }

        .field-error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 4px;
            display: block;
        }
    </style>
</head>

<body>
    <nav>
        <a href="/" class="nav-brand">
            <img src="{{ asset('/logo.png') }}" alt="Logo">
            <span>Meal Planner</span>
        </a>

        <div class="nav-right">
            <div class="nav-links">
                <x-nav-link href="/" :active="request()->is('/')">Home</x-nav-link>
                <x-nav-link href="/meals" :active="request()->is('meals*')">Meals Menu</x-nav-link>
                <x-nav-link href="/about" :active="request()->is('about')">About Us</x-nav-link>
                <x-nav-link href="/contact" :active="request()->is('contact')">Contact</x-nav-link>
            </div>
            <div style="display: flex; align-items: center; gap: 12px;">
                @auth
                    <span style="font-size: 14px; font-weight: 600; color: #004424;">
                        {{ auth()->user()->name }} ({{ auth()->user()->role }})
                    </span>
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="auth-btn" style="border: none; cursor: pointer;">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="auth-btn">Login</a>
                    <a href="{{ route('register') }}" class="nav-link">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    @isset($heading)
        <header>
            <h1>{{ $heading }}</h1>
        </header>
    @endisset

    <main>
        {{ $slot }}
    </main>

    <footer>
        <p>&copy; 2026 Healthy Meal Planner App | Group 13 — Al al-Bayt University</p>
    </footer>
</body>

</html>