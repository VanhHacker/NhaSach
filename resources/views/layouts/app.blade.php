<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Nhà Sách Kim Đồng</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        /* === PHẦN 1: CSS GỐC === */
        :root {
            --sidebar-width: 250px;
            --primary-gradient: linear-gradient(180deg, #4f46e5, #0ea5e9);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f5f6fa; /* Sẽ được ghi đè */
            color: #333; /* Sẽ được ghi đè */
            margin: 0;
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--primary-gradient); /* Sẽ được ghi đè */
            color: #fff;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            top: 0;
            left: 0;
            box-shadow: 4px 0 12px rgba(0, 0, 0, 0.15); /* Sẽ được ghi đè */
            transition: width 0.3s ease;
        }

        .sidebar-header {
            font-weight: 700;
            font-size: 1.4rem;
            text-align: center;
            padding: 1.5rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,0.2); /* Sẽ được ghi đè */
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
            background: rgba(255,255,255,0.15); /* Sẽ được ghi đè */
            color: #fff;
            transform: translateX(4px); /* Sẽ được ghi đè */
        }

        .sidebar-footer {
            margin-top: auto;
            padding: 1rem;
            border-top: 1px solid rgba(255,255,255,0.2); /* Sẽ được ghi đè */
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
            box-shadow: 0 2px 8px rgba(0,0,0,0.05); /* Sẽ được ghi đè */
        }

        .top-navbar .username {
            font-weight: 600;
            color: #374151; /* Sẽ được ghi đè */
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
            box-shadow: 0 4px 12px rgba(0,0,0,0.07); /* Sẽ được ghi đè */
            transition: 0.25s;
        }

        .card:hover {
            transform: translateY(-3px); /* Sẽ được ghi đè */
            box-shadow: 0 8px 18px rgba(0,0,0,0.1); /* Sẽ được ghi đè */
        }

        .btn {
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .btn-primary {
            background: var(--primary-gradient); /* Sẽ được ghi đè */
            border: none;
        }

        .btn-primary:hover {
            opacity: 0.9; /* Sẽ được ghi đè */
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

            .sidebar .nav-link.active {
                padding-left: 1.2rem; /* Reset padding */
            }
        }

        /* === PHẦN 2: CSS GHI ĐÈ HIỆN ĐẠI HÓA === */

        :root {
            --sidebar-width: 250px;
            --sidebar-bg: #111827;
            --sidebar-text: #d1d5db;
            --sidebar-text-active: #ffffff;
            --sidebar-hover-bg: #1f2937;
            --sidebar-active-bg: #374151;
            --primary-color: #4f46e5;
        }

        body {
            background-color: #f8fafc;
            color: #1f2937;
        }

        .sidebar {
            background: var(--sidebar-bg);
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.05);
        }

        .sidebar-header {
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar .nav-link {
            color: var(--sidebar-text);
            transition: all 0.2s ease-out;
        }

        .sidebar .nav-link:hover {
            background: var(--sidebar-hover-bg);
            color: var(--sidebar-text-active);
            transform: translateX(0);
        }

        .sidebar .nav-link.active {
            background: var(--sidebar-active-bg);
            color: var(--sidebar-text-active);
            border-left: 4px solid var(--primary-color);
            transform: translateX(0);
            margin-left: 0;
            margin-right: 0;
            border-radius: 0;
            padding-left: calc(1.2rem - 4px);
        }

        .top-navbar {
            box-shadow: none;
            border-bottom: 1px solid #e5e7eb;
            background: #ffffff;
        }

        .top-navbar .username {
            color: #475569;
        }

        .card {
            border-radius: 12px;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.07), 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            transition: 0.2s;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px 0 rgba(0, 0, 0, 0.07), 0 2px 4px 0 rgba(0, 0, 0, 0.06);
        }

        .btn-primary {
            background: var(--primary-color);
            border: none;
        }

        .btn-primary:hover {
            background: #4338ca;
            opacity: 1;
            transform: translateY(-1px);
        }

        .sidebar-footer {
            border-top: 1px solid rgba(255,255,255,0.1);
            color: var(--sidebar-text);
        }

        .sidebar-footer .btn-light {
            background: var(--sidebar-hover-bg);
            color: #ef4444 !important;
            border: none;
            transition: 0.2s;
        }
        .sidebar-footer .btn-light:hover {
            background: #ef4444;
            color: #ffffff !important;
        }

        /* === PHẦN 3: CSS HIỆU ỨNG TẢI TRANG (Staggered) === */

        /* 1. Ẩn các thành phần chính ban đầu */
        .sidebar {
            transform: translateX(-100%); /* Ẩn sidebar về bên trái */
            /* Thêm transition cho transform, giữ lại transition cho width */
            transition: transform 0.6s cubic-bezier(0.25, 0.8, 0.25, 1), width 0.3s ease;
        }

        .main-content {
            opacity: 0;
            transform: translateY(20px); /* Ẩn nội dung xuống dưới 1 chút */
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
        }

        /* 2. Tạo trạng thái "đã tải" (sẽ được JS thêm vào) */
        body.loaded .sidebar {
            transform: translateX(0); /* Đưa sidebar về vị trí 0 */
        }

        body.loaded .main-content {
            opacity: 1;
            transform: translateY(0); /* Đưa nội dung về vị trí 0 */
            transition-delay: 0.15s; /* Chờ sidebar 1 chút rồi mới hiện */
        }

    </style>
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-header">
        <i class="bi bi-book-half"></i> KimDong BookStore
    </div>
    <nav class="flex-grow-1">
        <a href="{{ url('/admin/dashboard') }}" class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> <span>Trang chủ</span>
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
        <a href="{{ url('/admin/inventories') }}" class="nav-link {{ request()->is('admin/inventories*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> <span>Kho hàng</span>
        </a>
        <a>href="{{ url('/') }}" class="nav-link">
            <i class="bi bi-house-door"></i> <span>Tác giả</span>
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

<div class="main-content">
    <div class="top-navbar">
        <h5 class="mb-0 fw-semibold">@yield('title', 'Trang quản trị')</h5>
        <div class="username">
            @auth
                Xin chào trở lại, <span class="text-primary">{{ Auth::user()->name }}</span>
            @endauth
        </div>
    </div>

    <div class="content-wrapper">
        @yield('content')
    </div>

    <footer>
        © 2025 <strong>KimDong BookStore Admin</strong> — Laravel + Bootstrap Sidebar. All rights reserved.
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Thêm class 'loaded' vào body khi trang đã sẵn sàng
    document.addEventListener('DOMContentLoaded', () => {
        document.body.classList.add('loaded');
    });
</script>
</body>
</html>
