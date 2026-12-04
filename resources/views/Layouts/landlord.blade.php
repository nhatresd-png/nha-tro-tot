<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Kênh Chủ Trọ | NhaTroTot Studio')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Custom Landlord CSS with Cache Busting -->
    <link rel="stylesheet" href="{{ asset('css/landlord.css') }}?v={{ time() }}">
    @stack('styles')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
        window.__currentUserId = @json(auth()->id() ? (string)auth()->id() : 'guest');
        window.__isAuth = @json(auth()->check());
    </script>
    
    <style>
        /* Bulletproof layout fallbacks */
        body.landlord-shell {
            background-color: #f8fafc !important;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }
        .landlord-sidebar {
            position: fixed !important;
            top: 0 !important;
            bottom: 0 !important;
            left: 0 !important;
            width: 260px !important;
            background: #ffffff !important;
            border-right: 1px solid #e2e8f0 !important;
            z-index: 1040 !important;
            display: flex !important;
            flex-direction: column !important;
            padding: 20px 16px !important;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.03) !important;
        }
        .landlord-content {
            margin-left: 260px !important;
            min-height: 100vh !important;
            background: #f8fafc !important;
            display: flex !important;
            flex-direction: column !important;
        }
        .landlord-topbar {
            height: 70px !important;
            background: #ffffff !important;
            border-bottom: 1px solid #e2e8f0 !important;
            padding: 0 32px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            position: sticky !important;
            top: 0 !important;
            z-index: 1020 !important;
        }
        .post-grid-card {
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 20px !important;
            overflow: hidden !important;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05) !important;
            transition: all 0.25s ease !important;
        }
        .post-grid-card:hover {
            transform: translateY(-4px) !important;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.09) !important;
        }
        .post-grid-image-wrap {
            height: 200px !important;
            max-height: 200px !important;
            width: 100% !important;
            position: relative !important;
            overflow: hidden !important;
            background: #f1f5f9 !important;
        }
        .post-grid-image-wrap img {
            width: 100% !important;
            height: 200px !important;
            max-height: 200px !important;
            object-fit: cover !important;
            display: block !important;
        }
        @media (max-width: 991.98px) {
            .landlord-sidebar {
                transform: translateX(-100%) !important;
                transition: transform 0.25s ease !important;
            }
            body.sidebar-open .landlord-sidebar {
                transform: translateX(0) !important;
            }
            .landlord-content {
                margin-left: 0 !important;
            }
            .landlord-topbar {
                padding: 0 16px !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="landlord-shell">
    <!-- Sidebar Studio (Light Theme) -->
    <aside class="landlord-sidebar" id="landlordSidebar">
        <!-- Brand Header -->
        <a href="{{ route('home') }}" class="landlord-brand">
            <div class="landlord-brand-mark">
                <i class="bi bi-house-door-fill"></i>
            </div>
            <div>
                <div class="landlord-brand-title">NhaTro<span style="color: var(--ll-primary)">Tot</span></div>
                <span class="landlord-brand-badge">KÊNH CHỦ TRỌ</span>
            </div>
        </a>
        
        <!-- Profile & Wallet Mini Card -->
        <div class="landlord-profile-card">
            <div class="landlord-profile-header">
                <div class="landlord-avatar-circle">
                    {{ strtoupper(substr(auth()->user()?->name ?? 'C', 0, 1)) }}
                </div>
                <div class="text-truncate">
                    <strong class="d-block text-dark text-truncate" style="font-size: 0.88rem;">{{ auth()->user()?->name ?? 'Chủ phòng trọ' }}</strong>
                    <small class="text-muted d-block" style="font-size: 0.72rem;">Đối tác cho thuê</small>
                </div>
            </div>
            <div class="landlord-profile-wallet">
                <div>
                    <small class="text-muted d-block" style="font-size: 0.68rem; font-weight: 700; text-transform: uppercase;">Số dư ví</small>
                    <strong class="text-success" style="font-size: 0.88rem;">
                        {{ number_format((float)(auth()->user()?->wallet_balance ?? 0), 0, ',', '.') }}đ
                    </strong>
                </div>
                <a href="{{ route('landlord.wallet.index') }}" class="btn btn-sm btn-outline-success rounded-pill py-0 px-2 fw-bold" style="font-size: 0.72rem;">
                    + Nạp ví
                </a>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="landlord-nav" aria-label="Điều hướng chủ trọ">
            <a href="{{ route('landlord.posts.index') }}" class="{{ request()->routeIs('landlord.posts.index') ? 'active' : '' }}">
                <i class="bi bi-collection-fill text-primary"></i>
                <span>Bài đăng của tôi</span>
            </a>
            <a href="{{ route('landlord.posts.create') }}" class="{{ request()->routeIs('landlord.posts.create') ? 'active' : '' }}">
                <i class="bi bi-plus-circle-fill text-success"></i>
                <span>Đăng phòng trọ mới</span>
            </a>
            <a href="{{ route('landlord.wallet.index') }}" class="{{ request()->routeIs('landlord.wallet.*') ? 'active' : '' }}">
                <i class="bi bi-wallet2 text-warning"></i>
                <span>Ví & Gói tin VIP</span>
            </a>
            <a href="{{ route('landlord.messages') }}" class="{{ request()->routeIs('landlord.messages') ? 'active' : '' }}">
                <i class="bi bi-chat-dots-fill text-info"></i>
                <span>Tin nhắn người thuê</span>
            </a>
            <a href="{{ route('home') }}" target="_blank">
                <i class="bi bi-box-arrow-up-right text-secondary"></i>
                <span>Xem trang chủ khách</span>
            </a>
        </nav>

        <!-- Sidebar Bottom Logout -->
        @auth
            <div class="landlord-sidebar-bottom">
                <form action="{{ route('logout') }}" method="POST" onsubmit="if(window.clearAllLocalFavorites) clearAllLocalFavorites(); return confirm('Bạn có chắc chắn muốn đăng xuất khỏi Kênh Chủ trọ?');">
                    @csrf
                    <button type="submit" class="text-danger">
                        <i class="bi bi-box-arrow-right text-danger"></i>
                        <span>Đăng xuất an toàn</span>
                    </button>
                </form>
            </div>
        @endauth
    </aside>

    <!-- Main Content Area -->
    <div class="landlord-content">
        <!-- Topbar -->
        <header class="landlord-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm btn-light border p-2 rounded-3 d-lg-none" id="landlordMenuToggle" type="button" aria-label="Mở menu">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div>
                    <h1 class="h6 fw-bold mb-0 text-dark">@yield('page-heading', 'Không gian quản lý Chủ trọ')</h1>
                    <small class="text-muted d-none d-sm-block" style="font-size: 0.75rem;">Quản lý phòng trọ, đẩy tin và kết nối trực tiếp với người thuê.</small>
                </div>
            </div>

            <div class="d-flex align-items-center gap-3">
                <!-- Nút nạp ví / Số dư ví -->
                <a href="{{ route('landlord.wallet.index') }}" class="btn btn-sm btn-light border rounded-pill px-3 py-1 d-inline-flex align-items-center gap-2 text-decoration-none shadow-sm">
                    <i class="bi bi-wallet2 text-success fs-6"></i>
                    <span class="small text-muted d-none d-md-inline">Ví:</span>
                    <strong class="text-success small">{{ number_format((float)(auth()->user()?->wallet_balance ?? 0), 0, ',', '.') }}đ</strong>
                </a>

                <!-- Nút Đăng Tin Mới -->
                <a href="{{ route('landlord.posts.create') }}" class="btn btn-sm btn-ll-primary d-inline-flex align-items-center gap-1 shadow-sm">
                    <i class="bi bi-plus-lg"></i>
                    <span class="d-none d-sm-inline">Đăng tin mới</span>
                </a>
            </div>
        </header>

        <!-- Main Page Container -->
        <main class="landlord-page" style="padding: 28px 32px; background: #f8fafc; flex: 1;">
            <div class="container-fluid px-0">
                @if(session('success'))
                    <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center gap-2">
                        <i class="bi bi-check-circle-fill text-success fs-5"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif 

                @if(isset($errors) && $errors->any())
                    <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ $errors->first() }}
                    </div>
                @endif 

                @yield('content')
            </div>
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

        document.getElementById('landlordMenuToggle')?.addEventListener('click', () => {
            document.body.classList.toggle('sidebar-open');
        });
    </script>
    @stack('scripts')
</body>
</html>