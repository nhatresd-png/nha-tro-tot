<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phòng trọ yêu thích | NhaTroTot</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Base CSS -->
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">

    <style>
        :root {
            --primary-color: #159a9c;
            --primary-gradient: linear-gradient(135deg, #159a9c 0%, #087f81 100%);
            --primary-light: #e6f7f7;
            --primary-border: #b4e1e2;
            --primary-dark: #002333;
            --accent-coral: #ef4444;
            --bg-subtle: #f8fafc;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: var(--bg-subtle);
            color: #1e293b;
            overflow-x: hidden;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .header {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo span {
            color: var(--primary-color) !important;
        }

        .menu a.active {
            color: var(--primary-color) !important;
            border-bottom: 2px solid var(--primary-color) !important;
        }

        /* Thẻ phòng hiện đại */
        .modern-room-card {
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            display: flex;
            flex-direction: column;
            height: 100%;
            border: 2px solid transparent;
        }
        .modern-room-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 16px 36px rgba(0, 0, 0, 0.1);
            border-color: var(--primary-border);
        }

        .card-img-wrapper {
            position: relative;
            width: 100%;
            height: 200px;
            overflow: hidden;
            background: #f1f5f9;
        }
        .card-img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }
        .modern-room-card:hover .card-img-wrapper img {
            transform: scale(1.06);
        }

        .card-price-badge {
            position: absolute;
            bottom: 12px;
            left: 12px;
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(8px);
            color: #ffffff;
            font-size: 0.95rem;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.15);
        }

        .btn-favorite-heart {
            position: absolute;
            top: 12px;
            right: 12px;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(6px);
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            font-size: 1.05rem;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            z-index: 10;
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .btn-favorite-heart:hover {
            transform: scale(1.15);
            background: #ffffff;
            color: #f43f5e;
        }
        .btn-favorite-heart.is-favorite {
            color: #f43f5e;
            background: #fff1f2;
        }
    </style>
</head>
<body>
    <!-- HEADER -->
    <header class="header">
        <div class="container header-content">
            <a href="{{ route('home') }}" class="logo">NhaTro<span>Tot</span></a>

            <nav class="menu">
                <a href="{{ route('home') }}">Trang chủ</a>
                <a href="{{ route('tim-phong') }}">Tìm phòng</a>
                <a href="{{ route('yeu-thich') }}" class="active">
                    Yêu thích
                    <span class="badge rounded-pill bg-danger favorite-count-badge d-none" style="font-size: 0.7rem; margin-left: 2px;">0</span>
                </a>
                <a href="{{ route('lien-he') }}">Liên hệ</a>
                <a href="{{ route('tin-nhan') }}">Tin nhắn</a>
            </nav>

            @include('partials.header-account')
        </div>
    </header>

    @include('partials.auth-modals')

    <!-- NỘI DUNG CHÍNH -->
    <main class="flex-grow-1 py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <div>
                    <h1 class="h3 fw-bold text-dark mb-1 d-flex align-items-center gap-2">
                        <i class="bi bi-heart-fill text-danger"></i> Danh sách phòng trọ đã lưu
                        <span class="badge rounded-pill text-white" id="favoriteCountHeader" style="background:#159a9c; font-size:0.85rem">0</span>
                    </h1>
                    @if(Auth::check())
                        <p class="text-muted mb-0 small"><i class="bi bi-shield-check text-success me-1"></i>Danh sách yêu thích được đồng bộ riêng theo tài khoản <strong>{{ Auth::user()->name }}</strong>.</p>
                    @else
                        <p class="text-muted mb-0 small">Vui lòng <a href="javascript:void(0)" onclick="if(typeof window.openAuthModal==='function') window.openAuthModal('login'); else (document.querySelector('[data-auth-open=\'login\']')?.click() || (window.location.href='{{ route('tenant.login') }}'));" class="fw-bold" style="color:#159a9c">đăng nhập</a> để xem và quản lý danh sách phòng trọ yêu thích của bạn.</p>
                    @endif
                </div>
                <div>
                    <a href="{{ route('tim-phong') }}" class="btn btn-outline-secondary rounded-pill px-4 btn-sm fw-semibold">
                        <i class="bi bi-search me-1"></i>Tìm thêm phòng khác
                    </a>
                </div>
            </div>

            <!-- CONTAINER RENDER DANH SÁCH -->
            <div data-favorite-list class="w-100">
                <div class="text-center py-5">
                    <span class="spinner-border text-teal" style="color:#159a9c" role="status"></span>
                    <p class="mt-2 text-muted small">Đang tải danh sách phòng yêu thích...</p>
                </div>
            </div>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="footer mt-auto">
        <div class="container text-center py-4">
            <div class="fw-bold fs-5 text-dark mb-1">NhaTro<span style="color:#159a9c">Tot</span></div>
            <p class="text-muted small mb-0">Nền tảng kết nối phòng trọ chính chủ số 1 TP.HCM</p>
        </div>
    </footer>

    <script>
        window.favoriteRooms = @json($favoriteRooms);
        window.__isAuth = @json($isAuth ?? false);
        window.__currentUserId = @json($currentUserId ?? 'guest');
        window.__currentUserRole = @json($currentUserRole ?? 'guest');
        window.__initialFavoriteIds = @json($initialIds ?? []);
        window.__purgeFavorites = @json(session('purge_favorites') ? true : false);
    </script>
    <script src="{{ asset('js/favorites.js') }}?v={{ filemtime(public_path('js/favorites.js')) }}"></script>
    @include('partials.ai-assistant-widget')
</body>
</html>