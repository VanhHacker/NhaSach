<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | BookStore Admin</title>

    <!-- Google Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 250px;
            --primary-gradient: linear-gradient(180deg, #4f46e5, #0ea5e9);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f5f6fa;
            color: #333;
            margin: 0;
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--primary-gradient);
            color: #fff;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            top: 0;
            left: 0;
            box-shadow: 4px 0 12px rgba(0, 0, 0, 0.15);
            transition: width 0.3s ease;
        }

        .sidebar-header {
            font-weight: 700;
            font-size: 1.4rem;
            text-align: center;
            padding: 1.5rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }

        .sidebar-header i {
            font-size: 1.5rem;
            margin-right: 6px;
        }

        .sidebar .nav-link {
            color: #d1d5db;
            padding: 0.85rem 1.2rem;
            display: flex;
            align-items: center;
            border-radius: 10px;
            margin: 4px 12px;
            font-weight: 500;
            transition: all 0.25s ease;
        }

        .sidebar .nav-link i {
            font-size: 1.2rem;
            margin-right: 10px;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255,255,255,0.15);
            color: #fff;
            transform: translateX(4px);
        }

        .sidebar-footer {
            margin-top: auto;
            padding: 1rem;
            border-top: 1px solid rgba(255,255,255,0.2);
            text-align: center;
            font-size: 0.9rem;
            color: #d1d5db;
        }

        /* Main content */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Top Navbar */
        .top-navbar {
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            padding: 0.8rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .top-navbar .username {
            font-weight: 600;
            color: #374151;
        }

        /* Content Area */
        .content-wrapper {
            flex: 1;
            padding: 2rem;
        }

        /* Cards + Buttons + Tables */
        .card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.07);
            transition: 0.25s;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 18px rgba(0,0,0,0.1);
        }

        .btn {
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .btn-primary {
            background: var(--primary-gradient);
            border: none;
        }

        .btn-primary:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 1rem 0;
            border-top: 1px solid #e5e7eb;
            font-size: 0.9rem;
            color: #6b7280;
            background: #fff;
        }

        /* Responsive: thu nhỏ sidebar */
        @media (max-width: 992px) {
            .sidebar {
                width: 70px;
            }

            .sidebar .nav-link span {
                display: none;
            }

            .main-content {
                margin-left: 70px;
            }

            .sidebar-header {
                font-size: 1rem;
                padding: 1rem 0;
            }
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<aside class="sidebar">
    <div class="sidebar-header">
        <i class="bi bi-book-half"></i> BookStore
    </div>
    <nav class="flex-grow-1">
        <a href="{{ url('/admin/dashboard') }}" class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> <span>Bảng điều khiển</span>
        </a>
        <a href="{{ url('/admin/books') }}" class="nav-link {{ request()->is('admin/books*') ? 'active' : '' }}">
            <i class="bi bi-book"></i> <span>Sách</span>
        </a>
        <a href="{{ url('/admin/categories') }}" class="nav-link {{ request()->is('admin/categories*') ? 'active' : '' }}">
            <i class="bi bi-tags"></i> <span>Thể loại</span>
        </a>
        <a href="{{ url('/admin/orders') }}" class="nav-link {{ request()->is('admin/orders*') ? 'active' : '' }}">
            <i class="bi bi-bag-check"></i> <span>Đơn hàng</span>
        </a>
    </nav>

    @auth
    <div class="sidebar-footer">
        <div class="mb-2">
            <i class="bi bi-person-circle"></i>
            <div>{{ Auth::user()->name }}</div>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-sm btn-light text-danger w-100">
                <i class="bi bi-box-arrow-right me-1"></i> Đăng xuất
            </button>
        </form>
    </div>
    @endauth
</aside>

<!-- Main -->
<div class="main-content">
    <!-- Top Navbar -->
    <div class="top-navbar">
        <h5 class="mb-0 fw-semibold">@yield('title', 'Trang quản trị')</h5>
        <div class="username">
            @auth
            Xin chào, <span class="text-primary">{{ Auth::user()->name }}</span>
            @endauth
        </div>
    </div>

    <!-- Content -->
    <div class="content-wrapper">
        @yield('content')
    </div>

    <!-- Footer -->
    <footer>
        © 2025 <strong>BookStore Admin</strong> — Laravel + Bootstrap Sidebar
    </footer>
</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

