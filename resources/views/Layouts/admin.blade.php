<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - Quản Trị Hệ Thống | NhaTroTot')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 & Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Admin Custom CSS with Cache Busting -->
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ time() }}">
    <style>
        body.admin-page {
            background-color: #f8fafc !important;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            margin: 0;
            overflow-x: hidden;
        }
        .app-sidebar {
            width: 260px !important;
            background: #0b1329 !important;
            border-right: 1px solid rgba(255, 255, 255, 0.08) !important;
            box-shadow: 4px 0 24px rgba(0, 0, 0, 0.15) !important;
        }
        .app-main {
            margin-left: 260px !important;
            min-height: calc(100vh - 70px) !important;
            background: #f8fafc !important;
            padding: 32px 36px !important;
        }
        @media (max-width: 991.98px) {
            .app-sidebar {
                transform: translateX(-100%);
            }
            .app-main {
                margin-left: 0 !important;
                padding: 20px 16px !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="layout-fixed sidebar-expand-lg admin-page">
    <div class="app-wrapper">
        
        <!-- Header / Navbar Glassmorphism -->
        <nav class="app-header navbar navbar-expand">
            <div class="container-fluid px-0">
                <ul class="navbar-nav align-items-center">
                    <li class="nav-item me-2 d-lg-none">
                        <button class="btn btn-sm btn-light border p-2 rounded-3" id="adminSidebarToggle" type="button">
                            <i class="bi bi-list fs-5"></i>
                        </button>
                    </li>
                    <li class="nav-item d-none d-sm-flex align-items-center gap-2">
                        <div class="admin-breadcrumb">
                            <a href="{{ route('admin.dashboard') }}"><i class="bi bi-shield-lock me-1"></i>Admin</a>
                            <span class="text-muted">/</span>
                            <span class="current">@yield('title', 'Bảng điều khiển')</span>
                        </div>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-3 ms-auto">
                    <!-- Live Status Pill -->
                    <div class="live-pill d-none d-md-inline-flex">
                        <span class="pulse-dot"></span>
                        <span>Hệ thống trực tuyến</span>
                    </div>

                    <!-- Nút Xem Website Công Khai -->
                    <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-light border rounded-pill px-3 d-inline-flex align-items-center gap-2 text-secondary fw-semibold shadow-sm" style="font-size: 0.82rem;">
                        <i class="bi bi-box-arrow-up-right text-primary"></i>
                        <span>Xem trang chủ</span>
                    </a>

                    @auth
                        <!-- Admin Profile Pill -->
                        <div class="d-flex align-items-center gap-2 ps-2 border-start">
                            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white shadow-sm" style="width: 36px; height: 36px; background: linear-gradient(135deg, #0ea5e9 0%, #6366f1 100%); font-size: 0.9rem;">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <div class="d-none d-md-block text-start leading-tight">
                                <div class="fw-bold text-dark text-truncate" style="max-width: 140px; font-size: 0.85rem;">{{ Auth::user()->name }}</div>
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle py-0 px-1" style="font-size: 0.65rem;">Super Admin</span>
                            </div>
                        </div>

                        <!-- Nút Đăng Xuất -->
                        <form action="{{ route('logout') }}" method="POST" class="m-0" onsubmit="if(window.clearAllLocalFavorites) clearAllLocalFavorites(); return confirm('Bạn có chắc chắn muốn đăng xuất khỏi Bảng Quản Trị?');">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3 d-inline-flex align-items-center gap-1 shadow-sm" title="Đăng xuất">
                                <i class="bi bi-box-arrow-right"></i>
                                <span class="d-none d-sm-inline">Đăng xuất</span>
                            </button>
                        </form>
                    @endauth
                </div>
            </div>
        </nav>

        <!-- Sidebar Pro (Deep Obsidian) -->
        <aside class="app-sidebar position-fixed top-0 bottom-0 start-0 z-3" id="adminSidebar">
            <!-- Brand Logo -->
            <div class="sidebar-brand">
                <a href="{{ route('admin.dashboard') }}" class="brand-link">
                    <div class="brand-icon-box">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <div>
                        <div class="brand-title">NhaTro<span class="text-info">Tot</span></div>
                        <span class="brand-badge">ADMIN CORE</span>
                    </div>
                </a>
            </div>

            <!-- Sidebar Navigation Menu -->
            <div class="sidebar-wrapper overflow-y-auto" style="height: calc(100vh - 70px);">
                <nav class="sidebar-menu">
                    <div class="nav-header">Tổng Quan Hệ Thống</div>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                                <span class="nav-icon"><i class="bi bi-speedometer2"></i></span>
                                <span>Bảng điều khiển</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                                <span class="nav-icon"><i class="bi bi-people-fill"></i></span>
                                <span>Quản lý người dùng</span>
                            </a>
                        </li>
                    </ul>

                    <div class="nav-header">Quản Lý Phòng & Duyệt Tin</div>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a href="{{ route('admin.posts.index') }}" class="nav-link {{ (request()->routeIs('admin.posts.*') && !request()->routeIs('admin.moderation')) ? 'active' : '' }}">
                                <span class="nav-icon"><i class="bi bi-houses"></i></span>
                                <span>Tất cả phòng trọ</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            @php
                                $pendingCount = \App\Models\RoomPost::where('status', 'pending')->count();
                            @endphp
                            <a href="{{ route('admin.moderation') }}" class="nav-link {{ request()->routeIs('admin.moderation') ? 'active' : '' }}">
                                <span class="nav-icon"><i class="bi bi-shield-check"></i></span>
                                <span>Duyệt bài đăng</span>
                                @if($pendingCount > 0)
                                    <span class="sidebar-badge bg-warning text-dark">{{ $pendingCount }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                                <span class="nav-icon"><i class="bi bi-tags-fill"></i></span>
                                <span>Danh mục loại phòng</span>
                            </a>
                        </li>
                    </ul>

                    <div class="nav-header">An Toàn & Tài Chính</div>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            @php
                                $pendingReports = \App\Models\Report::where('status', 'pending')->count();
                            @endphp
                            <a href="{{ route('admin.reports.index') }}" class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                                <span class="nav-icon"><i class="bi bi-flag-fill text-danger"></i></span>
                                <span>Báo cáo vi phạm</span>
                                @if($pendingReports > 0)
                                    <span class="sidebar-badge bg-danger text-white">{{ $pendingReports }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.audit.index') }}" class="nav-link {{ request()->routeIs('admin.audit.*') ? 'active' : '' }}">
                                <span class="nav-icon"><i class="bi bi-eye-fill text-info"></i></span>
                                <span>Giám sát giao dịch ngoài</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.revenue.index') }}" class="nav-link {{ request()->routeIs('admin.revenue.*') ? 'active' : '' }}">
                                <span class="nav-icon"><i class="bi bi-wallet2 text-success"></i></span>
                                <span>Doanh thu & Ví VIP</span>
                            </a>
                        </li>
                    </ul>

                    <div class="nav-header">Lối Tắt</div>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a href="{{ route('home') }}" target="_blank" class="nav-link">
                                <span class="nav-icon"><i class="bi bi-box-arrow-up-right text-info"></i></span>
                                <span>Xem trang chủ khách</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" id="adminSidebarLogoutForm" class="d-none">
                                @csrf
                            </form>
                            <a href="#" class="nav-link text-danger" onclick="event.preventDefault(); if(confirm('Bạn có chắc chắn muốn đăng xuất khỏi hệ thống?')) { if(window.clearAllLocalFavorites) clearAllLocalFavorites(); document.getElementById('adminSidebarLogoutForm').submit(); }">
                                <span class="nav-icon"><i class="bi bi-box-arrow-right text-danger"></i></span>
                                <span>Đăng xuất an toàn</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>

        <!-- Main Content Wrapper -->
        <main class="app-main" style="margin-left: 260px; min-height: calc(100vh - 70px);">
            @if (session('success'))
                <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center gap-2">
                    <i class="bi bi-check-circle-fill text-success fs-5"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center gap-2">
                    <i class="bi bi-exclamation-octagon-fill text-danger fs-5"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if (isset($errors) && $errors->any())
                <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ $errors->first() }}
                </div>
            @endif

            @yield('content')
        </main>

    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Xóa sạch bộ nhớ tạm yêu thích trên máy khi đăng xuất
        function clearAllLocalFavorites() {
            try {
                localStorage.removeItem("nhatrotot-favs-user-guest");
                localStorage.removeItem("nhatrotot-favorite-rooms");
                for (let i = localStorage.length - 1; i >= 0; i--) {
                    const k = localStorage.key(i);
                    if (k && (k.startsWith("nhatrotot-favs-") || k === "nhatrotot-favorite-rooms")) {
                        localStorage.removeItem(k);
                    }
                }
            } catch(e) {}
        }
        window.clearAllLocalFavorites = clearAllLocalFavorites;

        // Mobile sidebar toggle
        document.getElementById('adminSidebarToggle')?.addEventListener('click', function() {
            const sidebar = document.getElementById('adminSidebar');
            if (sidebar) {
                sidebar.classList.toggle('d-none');
            }
        });
    </script>
    @stack('scripts')
</body>
</html>