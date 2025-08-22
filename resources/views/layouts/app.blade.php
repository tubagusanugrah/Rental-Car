<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rent Cars</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #6366f1;
            --primary-dark: #4f46e5;
            --secondary-color: #10b981;
            --danger-color: #ef4444;
            --dark-color: #1e293b;
            --darker-color: #0f172a;
            --light-color: #f8fafc;
            --border-color: #e2e8f0;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            display: flex;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
        }

        /* Modern Sidebar Styling */
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, var(--darker-color) 0%, var(--dark-color) 100%);
            color: var(--light-color);
            min-height: 100vh;
            padding: 1.5rem 0;
            box-shadow: var(--shadow-lg);
            backdrop-filter: blur(10px);
            position: relative;
            overflow: hidden;
        }

        .sidebar::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.02)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.02)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            pointer-events: none;
        }

        .sidebar h4 {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 2rem;
            padding: 0 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 1.3rem;
        }

        .sidebar a {
            color: var(--light-color);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.875rem 1.5rem;
            text-decoration: none;
            font-weight: 500;
            border-radius: 12px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            margin: 0.25rem 1rem;
            position: relative;
            overflow: hidden;
            font-size: 0.95rem;
        }

        .sidebar a i {
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
            transition: transform 0.3s ease;
        }

        .sidebar a:hover {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.15), rgba(16, 185, 129, 0.1));
            color: var(--primary-color);
            transform: translateX(4px);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.2);
        }

        .sidebar a:hover i {
            transform: scale(1.1);
        }

        .sidebar a.active {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.4);
            transform: translateX(2px);
            border-left: 3px solid white;
        }

        /* Reports Submenu Styling */
        .reports-menu {
            margin: 0.5rem 0;
        }

        .reports-toggle {
            cursor: pointer;
            position: relative;
        }

        .submenu {
            margin-left: 0;
            margin-top: 0.5rem;
            display: none;
            animation: slideDown 0.3s ease;
        }

        .submenu.show {
            display: block;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .submenu a {
            font-size: 0.875rem;
            padding: 0.625rem 1.5rem 0.625rem 3rem;
            margin: 0.25rem 1rem;
            border-left: 2px solid rgba(255, 255, 255, 0.1);
            position: relative;
        }

        .submenu a:hover {
            border-left-color: var(--primary-color);
        }

        /* Logout special styling */
        .logout-btn {
            margin-top: 2rem;
            color: var(--danger-color) !important;
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .logout-btn:hover {
            background: var(--danger-color) !important;
            color: white !important;
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.4);
        }

        /* Modern Navbar Styling */
        .navbar {
            background: rgba(15, 23, 42, 0.95) !important;
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: var(--shadow);
            padding: 1rem 0;
        }

        .navbar-brand {
            font-weight: 700;
            color: var(--primary-color) !important;
            font-size: 1.4rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .navbar .nav-link {
            color: var(--light-color) !important;
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            border-radius: 8px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            position: relative;
        }

        .navbar .nav-link:hover,
        .navbar .nav-link.active {
            color: var(--primary-color) !important;
            background: rgba(99, 102, 241, 0.1);
        }

        /* User info styling for authenticated users */
        .user-info {
            background: rgba(99, 102, 241, 0.1) !important;
            border: 1px solid rgba(99, 102, 241, 0.2);
            border-radius: 25px;
            color: var(--primary-color) !important;
            font-weight: 600;
        }

        /* Content area adjustment */
        .content {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        /* Main content modern styling */
        main {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            margin: 1.5rem;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--border-color);
            position: relative;
            overflow: hidden;
        }

        main::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
        }

        /* Mobile toggle button */
        .mobile-toggle {
            position: fixed;
            top: 1rem;
            left: 1rem;
            z-index: 1100;
            background: var(--primary-color);
            border: none;
            border-radius: 8px;
            padding: 0.75rem;
            color: white;
            box-shadow: var(--shadow);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                min-height: auto;
                position: fixed;
                z-index: 1000;
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .content {
                margin-left: 0;
            }

            .mobile-toggle {
                display: block;
            }
        }

        @media (min-width: 769px) {
            .mobile-toggle {
                display: none;
            }
        }

        /* Custom Scrollbar */
        .sidebar::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 2px;
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.3);
        }
    </style>
</head>

<body>

    @auth
        <!-- Sidebar -->
        <div class="sidebar">
            @if (Auth::user()->role === 'admin')
                <h4 class="px-3">
                    <i class="bi bi-car-front-fill"></i>
                    Admin Panel
                </h4>
                <a href="{{ route('transaction.index') }}"
                    class="{{ request()->routeIs('transaction.index') ? 'active' : '' }}">
                    <i class="bi bi-receipt"></i>
                    Transactions
                </a>
                <a href="{{ route('cars.index') }}" class="{{ request()->routeIs('cars.index') ? 'active' : '' }}">
                    <i class="bi bi-car-front"></i>
                    Cars
                </a>
                <div class="reports-menu">
                    <a href="#"
                        class="reports-toggle {{ request()->routeIs('admin.monthly-income') || request()->routeIs('admin.mostRented') ? 'active' : '' }}"
                        onclick="event.preventDefault(); document.getElementById('reports-submenu').classList.toggle('show');">
                        <i class="bi bi-graph-up"></i>
                        Reports
                        <i class="bi bi-chevron-down ms-auto" style="font-size: 0.8rem;"></i>
                    </a>
                    <div id="reports-submenu"
                        class="submenu {{ request()->routeIs('admin.monthly-income') || request()->routeIs('admin.mostRented') ? 'show' : '' }}">
                        <a href="{{ route('admin.monthly-income') }}"
                            class="{{ request()->routeIs('admin.monthly-income') ? 'active' : '' }}">
                            <i class="bi bi-calendar-month"></i>
                            Monthly Income Report
                        </a>
                        <a href="{{ route('admin.mostRented') }}"
                            class="{{ request()->routeIs('admin.mostRented') ? 'active' : '' }}">
                            <i class="bi bi-trophy"></i>
                            Most Rented Cars
                        </a>
                        <a href="{{ route('admin.denda') }}"
                            class="{{ request()->routeIs('admin.denda') ? 'active' : '' }}">
                            <i class="bi bi-trophy"></i>
                            Fine Report
                        </a>
                    </div>
                </div>
            @else
                <h4 class="px-3">
                    <i class="bi bi-car-front-fill"></i>
                    My Menu
                </h4>
                <a href="{{ route('cars.index') }}" class="{{ request()->routeIs('cars.index') ? 'active' : '' }}">
                    <i class="bi bi-list-ul"></i>
                    Cars List
                </a>
                <a href="{{ route('transaction.detail', auth()->user()->transactions->last()->id ?? 1) }}"
                    class="{{ request()->is('transaction/*/detail') ? 'active' : '' }}">
                    <i class="bi bi-clock-history"></i>
                    My Transactions
                </a>
            @endif
            <a href="{{ route('logout') }}" class="logout-btn"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="bi bi-box-arrow-right"></i>
                Logout
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                @csrf
            </form>
        </div>
    @endauth

    <!-- Main Content -->
    <div class="content">
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg navbar-dark">
            <div class="container-fluid">
                <a class="navbar-brand" href="{{ url('/') }}">
                    <i class="bi bi-speedometer2"></i>
                    Rental Cars
                </a>
                <div class="collapse navbar-collapse">
                    <ul class="navbar-nav ms-auto">
                        @guest
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('login') ? 'active' : '' }}"
                                    href="{{ route('login') }}">
                                    <i class="bi bi-box-arrow-in-right"></i>
                                    Login
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('register') ? 'active' : '' }}"
                                    href="{{ route('register') }}">
                                    <i class="bi bi-person-plus"></i>
                                    Register
                                </a>
                            </li>
                        @else
                            <span class="nav-link user-info">
                                <i class="bi bi-person-circle"></i>
                                {{ Auth::user()->name }}
                            </span>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main>
            @yield('content')
        </main>
    </div>

    <!-- Mobile menu toggle -->
    <button class="btn mobile-toggle d-md-none" onclick="document.querySelector('.sidebar').classList.toggle('show')">
        <i class="bi bi-list"></i>
    </button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>
