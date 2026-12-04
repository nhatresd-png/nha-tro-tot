<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tìm phòng trọ theo bản đồ & vị trí | NhaTroTot</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.css" />
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    
    <style>
        :root {
            --primary-color: #159a9c;
            --primary-gradient: linear-gradient(135deg, #159a9c 0%, #087f81 100%);
            --primary-light: #e6f7f7;
            --primary-border: #b4e1e2;
            --accent-text: #159a9c;
            --primary-dark: #002333;
            --accent-coral: #ef4444;
            --bg-subtle: #f8fafc;
        }
        body {
            background-color: var(--bg-subtle);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            overflow-x: hidden;
        }

        .logo span {
            color: var(--primary-color) !important;
            transition: color 0.3s;
        }
        .menu a.active {
            color: var(--primary-color) !important;
            border-bottom: 2px solid var(--primary-color) !important;
        }

        /* 🌟 1. SMART FLOATING PILL FILTER BAR */
        .smart-pill-bar-container {
            background: #ffffff;
            border-radius: 50rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            border: 1px solid #e2e8f0;
            padding: 6px 10px;
            margin: 12px auto;
            max-width: 1240px;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }
        .smart-pill-bar-container:hover, .smart-pill-bar-container:focus-within {
            box-shadow: 0 14px 40px rgba(21, 154, 156, 0.16);
            border-color: var(--primary-border);
        }
        .pill-field {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 4px 12px;
            border-radius: 50rem;
            transition: background-color 0.2s;
        }
        .pill-field:hover {
            background-color: #f1f5f9;
        }
        .pill-field input:not([type="checkbox"]):not([type="radio"]), .pill-field select {
            border: none;
            background: transparent;
            font-size: 0.88rem;
            font-weight: 500;
            color: #1e293b;
            width: 100%;
            outline: none;
        }
        .pill-field input::placeholder {
            color: #94a3b8;
            font-size: 0.85rem;
        }
        .pill-divider {
            width: 1px;
            height: 28px;
            background: #e2e8f0;
        }
        .btn-pill-search {
            background: var(--primary-gradient);
            color: #ffffff;
            border: none;
            border-radius: 50rem;
            padding: 10px 22px;
            font-weight: 600;
            font-size: 0.92rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 4px 14px rgba(21, 154, 156, 0.3);
            transition: all 0.2s ease;
            white-space: nowrap;
        }
        .btn-pill-search:hover {
            transform: scale(1.03);
            box-shadow: 0 6px 20px rgba(21, 154, 156, 0.4);
            color: #fff;
        }

        /* Dropdown gợi ý địa chỉ */
        .suggest-dropdown-box {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 12px 35px rgba(0,0,0,0.18);
            max-height: 290px;
            overflow-y: auto;
            z-index: 1200;
            border: 1px solid #cbd5e1;
            margin-top: 8px;
        }
        .suggest-item {
            padding: 11px 16px;
            cursor: pointer;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.88rem;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.15s;
        }
        .suggest-item:hover {
            background: var(--primary-light);
            color: var(--primary-color);
        }

        /* 🌟 2. THÔNG TIN BÁN KÍNH MỎNG TINH TẾ */
        .proximity-mini-strip {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--primary-light);
            border: 1px solid var(--primary-border);
            border-radius: 12px;
            padding: 8px 16px;
            margin-bottom: 12px;
            font-size: 0.86rem;
            color: var(--primary-dark);
        }

        /* 🌟 3. MAIN SPLIT VIEWPORT FULL-HEIGHT */
        .main-app-container {
            height: calc(100vh - 165px);
            min-height: 580px;
        }
        .rooms-scroll-pane {
            height: 100%;
            overflow-y: auto;
            padding-right: 8px;
        }
        .rooms-scroll-pane::-webkit-scrollbar {
            width: 6px;
        }
        .rooms-scroll-pane::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        /* 🌟 4. THẺ PHÒNG TRỌ CAO CẤP MỚI (MODERN ROOM CARDS) */
        .modern-room-card {
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.05);
            border: 2px solid transparent;
            transition: all 0.28s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        .modern-room-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 36px rgba(0, 0, 0, 0.1);
            border-color: var(--primary-border);
        }
        .modern-room-card.highlight-sync {
            border-color: var(--primary-color) !important;
            box-shadow: 0 0 0 3px var(--primary-light) !important;
        }

        .card-img-wrapper {
            position: relative;
            width: 100%;
            height: 195px;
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

        /* Huy hiệu giá nổi bật trên ảnh */
        .card-price-badge {
            position: absolute;
            bottom: 12px;
            left: 12px;
            background: rgba(15, 23, 42, 0.88);
            backdrop-filter: blur(8px);
            color: #ffffff;
            font-size: 0.95rem;
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 4px 12px rgba(0,0,0,0.25);
        }
        .card-price-badge span {
            color: #6ee7b7;
        }

        /* Huy hiệu khoảng cách */
        .card-distance-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(6px);
            color: #dc2626;
            font-size: 0.76rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 50rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.12);
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        /* Nút tim yêu thích */
        .btn-favorite-heart {
            position: absolute;
            top: 12px;
            right: 12px;
            width: 36px;
            height: 36px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(6px);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            font-size: 1.15rem;
            border: 1px solid rgba(0, 0, 0, 0.08);
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 4px 12px rgba(0,0,0,0.12);
            z-index: 25;
            pointer-events: auto;
            padding: 0;
            line-height: 1;
        }
        .btn-favorite-heart:hover {
            color: #ef4444;
            transform: scale(1.15);
            background: #ffffff;
        }
        .btn-favorite-heart.is-favorite {
            color: #ef4444 !important;
            background: #fff1f2 !important;
            border-color: rgba(239, 68, 68, 0.35) !important;
        }
        .btn-favorite-heart.is-favorite i {
            color: #ef4444 !important;
        }

        /* Tags tiện ích sinh động */
        .amenity-chip {
            background: #f8fafc;
            color: #475569;
            font-size: 0.74rem;
            font-weight: 600;
            padding: 3px 8px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            display: inline-flex;
            align-items: center;
            gap: 3px;
        }

        /* 🌟 5. BẢN ĐỒ TOÀN CHIỀU CAO (FULL HEIGHT MAP) */
        .map-wrapper-card {
            height: 100%;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0,0,0,0.08);
            border: 1px solid #e2e8f0;
            position: relative;
        }
        #mapContainer {
            width: 100%;
            height: 100%;
        }

        /* 🌟 Nút định vị GPS vị trí hiện tại nổi trên bản đồ */
        .btn-current-location {
            position: absolute;
            top: 14px;
            left: 14px;
            z-index: 800;
            background: rgba(255, 255, 255, 0.95);
            color: #0f172a;
            border: 1.5px solid #cbd5e1;
            border-radius: 50rem;
            padding: 8px 16px;
            font-size: 0.85rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.18);
            cursor: pointer;
            transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }
        .btn-current-location i {
            color: var(--primary-color);
            font-size: 1.15rem;
            line-height: 1;
        }
        .btn-current-location:hover {
            background: #ffffff;
            color: var(--primary-color);
            border-color: var(--primary-color);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(21, 154, 156, 0.3);
        }
        .btn-current-location.loading {
            pointer-events: none;
            opacity: 0.85;
        }
        .btn-current-location.loading i {
            animation: gpsSpin 0.9s linear infinite;
        }
        @keyframes gpsSpin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* Chấm phát xung GPS trên bản đồ */
        .user-gps-pulse-wrap {
            position: relative;
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .user-gps-dot {
            width: 14px;
            height: 14px;
            background: #0284c7;
            border: 2.5px solid #ffffff;
            border-radius: 50%;
            box-shadow: 0 2px 8px rgba(0,0,0,0.35);
            z-index: 2;
        }
        .user-gps-ring {
            position: absolute;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: rgba(2, 132, 199, 0.35);
            animation: gpsPulse 1.8s ease-out infinite;
            z-index: 1;
        }
        @keyframes gpsPulse {
            0% { transform: scale(0.5); opacity: 1; }
            100% { transform: scale(2.4); opacity: 0; }
        }

        /* Ghim giá trên bản đồ kiểu bong bóng hiện đại */
        .room-price-marker {
            background: var(--primary-color);
            color: #ffffff;
            font-weight: 700;
            font-size: 0.82rem;
            padding: 5px 10px;
            border-radius: 20px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.3);
            white-space: nowrap;
            border: 2px solid #ffffff;
            cursor: pointer;
            transition: all 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .room-price-marker:hover, .room-price-marker.active-marker {
            background: #0f172a;
            transform: scale(1.22) translateY(-4px);
            z-index: 9999 !important;
            box-shadow: 0 8px 24px rgba(0,0,0,0.45);
        }

        /* ================= 🌟 GLASSMORPHISM LUXURY BADGES (PHƯƠNG ÁN 1) ================= */
        .glass-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 50rem;
            font-size: 0.76rem;
            font-weight: 700;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.25);
            letter-spacing: 0.2px;
            white-space: nowrap;
        }
        .glass-diamond {
            background: rgba(15, 23, 42, 0.78) !important;
            border: 1px solid rgba(20, 184, 166, 0.6) !important;
            color: #ffffff !important;
        }
        .glass-diamond i {
            color: #2dd4bf;
            text-shadow: 0 0 8px rgba(45, 212, 191, 0.8);
        }
        .glass-gold {
            background: rgba(15, 23, 42, 0.78) !important;
            border: 1px solid rgba(245, 158, 11, 0.6) !important;
            color: #ffffff !important;
        }
        .glass-gold i {
            color: #fbbf24;
            text-shadow: 0 0 8px rgba(251, 191, 36, 0.8);
        }
        .glass-silver {
            background: rgba(15, 23, 42, 0.78) !important;
            border: 1px solid rgba(148, 163, 184, 0.4) !important;
            color: #f1f5f9 !important;
        }
        .glass-silver i {
            color: #38bdf8;
        }

        .room-price-marker.vip-marker-diamond {
            background: linear-gradient(135deg, #159a9c 0%, #0284c7 100%) !important;
            color: #ffffff !important;
            border: 2.5px solid #ffffff !important;
            box-shadow: 0 4px 16px rgba(21, 154, 156, 0.6) !important;
            font-weight: 800 !important;
            transform: scale(1.12);
        }
        .room-price-marker.vip-marker-gold {
            background: #eab308 !important;
            color: #0f172a !important;
            border: 2.5px solid #ffffff !important;
            box-shadow: 0 4px 14px rgba(234, 179, 8, 0.5) !important;
            font-weight: 800 !important;
            transform: scale(1.06);
        }
        .modern-room-card.vip-diamond {
            border: 2.5px solid #14b8a6 !important;
            box-shadow: 0 8px 24px rgba(20, 184, 166, 0.22) !important;
        }
        .modern-room-card.vip-gold {
            border: 2.5px solid #f59e0b !important;
            box-shadow: 0 8px 24px rgba(245, 158, 11, 0.25) !important;
        }
        .modern-room-card.vip-silver {
            border: 2.5px solid #64748b !important;
            box-shadow: 0 8px 20px rgba(100, 116, 139, 0.2) !important;
        }

        /* Ghim cờ đỏ trung tâm */
        .user-flag-marker {
            display: flex;
            flex-direction: column;
            align-items: center;
            cursor: grab;
            user-select: none;
            filter: drop-shadow(0 6px 14px rgba(220, 38, 38, 0.45));
            animation: flag-float 2.5s infinite ease-in-out;
        }
        @keyframes flag-float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
        }

        .page-item.active .page-link {
            background-color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
        }
        .page-link {
            color: var(--primary-color);
        }
    </style>
</head>
<body>
    <!-- HEADER CHÍNH -->
    <header class="header">
        <div class="container header-content">
            <a href="{{ route('home') }}" class="logo">NhaTro<span>Tot</span></a>
            <nav class="menu">
                <a href="{{ route('home') }}">Trang chủ</a>
                <a href="{{ route('tim-phong') }}" class="active">Tìm phòng</a>
                <a href="{{ route('yeu-thich') }}">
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

    <main class="container-fluid px-lg-4 py-2">
        <!-- 🌟 SMART FLOATING PILL FILTER BAR -->
        <form action="{{ route('tim-phong') }}" method="GET" id="searchForm">
            <div class="smart-pill-bar-container">
                <!-- 1. Địa chỉ / Vị trí -->
                <div class="pill-field flex-grow-1 position-relative" style="min-width: 260px;">
                    <i class="bi bi-geo-alt-fill text-danger fs-5"></i>
                    <div class="w-100">
                        <label class="d-block text-secondary" style="font-size: 0.68rem; font-weight: 700; margin-bottom: -2px; text-transform: uppercase;">Địa điểm tìm kiếm</label>
                        <input name="keyword" id="mainKeywordInput" value="{{ $keyword }}" placeholder="Nhập địa chỉ, tên đường (VD: 12 Trịnh Đình Thảo)..." autocomplete="off">
                    </div>
                    <div id="mainSearchSuggestBox" class="suggest-dropdown-box d-none"></div>
                </div>

                <div class="pill-divider d-none d-md-block"></div>

                <!-- 2. Điểm mốc / Trường ĐH -->
                <div class="pill-field d-none d-md-flex" style="width: 220px;">
                    <i class="bi bi-mortarboard-fill text-primary fs-5"></i>
                    <div class="w-100">
                        <label class="d-block text-secondary" style="font-size: 0.68rem; font-weight: 700; margin-bottom: -2px; text-transform: uppercase;">Trường ĐH / Điểm mốc</label>
                        <select name="landmark" id="landmarkSelect">
                            <option value="">Tất cả điểm mốc</option>
                            <option value="current_location" @selected($landmark === 'current_location') data-lat="{{ $lat ?? 10.8220 }}" data-lng="{{ $lng ?? 106.6257 }}" style="font-weight: 700; color: #0d6efd;">
                                🎯 Vị trí hiện tại của tôi (GPS / IP)
                            </option>
                            @foreach($landmarks as $key => $lm)
                                <option value="{{ $key }}" @selected($landmark === $key) data-lat="{{ $lm['lat'] }}" data-lng="{{ $lm['lng'] }}">
                                    {{ $lm['name'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="pill-divider d-none d-lg-block"></div>

                <!-- 3. Loại phòng -->
                <div class="pill-field d-none d-lg-flex" style="width: 170px;">
                    <i class="bi bi-house-door-fill text-success fs-5"></i>
                    <div class="w-100">
                        <label class="d-block text-secondary" style="font-size: 0.68rem; font-weight: 700; margin-bottom: -2px; text-transform: uppercase;">Loại phòng</label>
                        <select name="loai_phong">
                            <option value="">Tất cả loại phòng</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected($loaiPhong === $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="pill-divider d-none d-lg-block"></div>

                <!-- 4. Bán kính quét quanh cờ -->
                <div class="pill-field d-none d-lg-flex" style="width: 150px;">
                    <i class="bi bi-record-circle text-danger fs-5"></i>
                    <div class="w-100">
                        <label class="d-block text-secondary" style="font-size: 0.68rem; font-weight: 700; margin-bottom: -2px; text-transform: uppercase;">Bán kính quét</label>
                        <select name="radius" id="radiusSelect">
                            <option value="1" @selected((float)$radius == 1.0)>Bán kính: 1 km</option>
                            <option value="2" @selected((float)$radius == 2.0)>Bán kính: 2 km</option>
                            <option value="3" @selected((float)$radius == 3.0)>Bán kính: 3 km</option>
                            <option value="5" @selected((float)$radius == 5.0 || !$radius)>Bán kính: 5 km</option>
                            <option value="10" @selected((float)$radius == 10.0)>Bán kính: 10 km</option>
                            <option value="15" @selected((float)$radius == 15.0)>Bán kính: 15 km</option>
                        </select>
                    </div>
                </div>

                <div class="pill-divider d-none d-xl-block"></div>

                <!-- 5. Giá tối đa -->
                <div class="pill-field d-none d-xl-flex" style="width: 140px;">
                    <i class="bi bi-cash-stack text-warning fs-5"></i>
                    <div class="w-100">
                        <label class="d-block text-secondary" style="font-size: 0.68rem; font-weight: 700; margin-bottom: -2px; text-transform: uppercase;">Giá tối đa</label>
                        <select name="gia">
                            <option value="">Mọi mức giá</option>
                            <option value="2000000" @selected($giaToiDa == '2000000')>Dưới 2 triệu</option>
                            <option value="3500000" @selected($giaToiDa == '3500000')>Dưới 3.5 triệu</option>
                            <option value="5000000" @selected($giaToiDa == '5000000')>Dưới 5 triệu</option>
                            <option value="8000000" @selected($giaToiDa == '8000000')>Dưới 8 triệu</option>
                        </select>
                    </div>
                </div>

                <!-- Tọa độ ẩn để form submit chuẩn -->
                <input type="hidden" name="lat" id="inputLat" value="{{ $lat }}">
                <input type="hidden" name="lng" id="inputLng" value="{{ $lng }}">

                <!-- Nút Submit Tìm kiếm -->
                <div class="ps-1">
                    <button type="submit" class="btn-pill-search">
                        <i class="bi bi-search"></i>
                        <span class="d-none d-sm-inline">Tìm phòng</span>
                    </button>
                </div>
            </div>
        </form>

        <!-- 🌟 SPLIT VIEWPORT FULL-HEIGHT (Cards Trái 55% - Bản đồ Phải 45%) -->
        <div class="row g-3 main-app-container mt-1">
            <!-- CỘT DANH SÁCH PHÒNG TRỌ (55%) -->
            <div class="col-lg-6 col-xl-7 rooms-scroll-pane">
                @if($lat && $lng)
                    <div class="proximity-mini-strip">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-success fs-5"></i>
                            <div>
                                <strong>Đang quét trong bán kính {{ $radius }} km</strong> quanh tâm cắm cờ.
                                <span class="d-none d-md-inline text-muted ms-1">(Tìm thấy {{ $rooms->total() }} phòng trọ phù hợp)</span>
                            </div>
                        </div>
                        <a href="{{ route('tim-phong') }}" class="btn btn-sm btn-outline-secondary rounded-pill py-0 px-2" style="font-size:0.78rem">
                            <i class="bi bi-x me-1"></i>Bỏ lọc tọa độ
                        </a>
                    </div>
                @else
                    <div class="d-flex justify-content-between align-items-center mb-3 px-1">
                        <div>
                            <h5 class="fw-bold mb-0 text-dark">Danh sách phòng trọ TP.HCM</h5>
                            <small class="text-secondary">Tìm thấy {{ $rooms->total() }} phòng trọ sẵn sàng đón bạn</small>
                        </div>
                    </div>
                @endif

                <div class="row g-3">
                    @forelse($rooms as $room)
                        @php
                            $isVip = $room->isVip();
                            $vipClass = match((int) $room->vip_level) {
                                3 => 'vip-diamond',
                                2 => 'vip-gold',
                                1 => 'vip-silver',
                                default => '',
                            };
                        @endphp
                        <div class="col-md-6 room-item-wrapper" data-room-id="{{ $room->id }}">
                            <article class="modern-room-card {{ $isVip ? $vipClass : '' }}" id="roomCard-{{ $room->id }}">
                                <div class="card-img-wrapper position-relative">
                                    <img src="{{ $room->image_path ? asset('storage/' . $room->image_path) : 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=600&auto=format&fit=crop&q=80' }}"
                                         alt="{{ $room->title }}" loading="lazy">
                                    
                                    @if($isVip)
                                        <div class="position-absolute top-0 start-0 m-2" style="z-index:3">
                                            {!! $room->vip_badge !!}
                                        </div>
                                    @endif

                                    <div class="card-price-badge">
                                        {{ number_format($room->price, 0, ',', '.') }} <span>đ/th</span>
                                    </div>

                                    @if(isset($room->distance))
                                        <div class="card-distance-badge">
                                            <i class="bi bi-geo-alt-fill"></i>{{ round($room->distance, 1) }} km
                                        </div>
                                    @endif

                                    <button type="button" class="btn-favorite-heart" data-room-id="{{ $room->id }}" title="Lưu phòng yêu thích" onclick="toggleFavorite('{{ $room->id }}', this, event)">
                                        <i class="bi bi-heart"></i>
                                    </button>
                                </div>

                                <div class="p-3 d-flex flex-column flex-grow-1">
                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                        <span class="badge text-bg-light border text-secondary fw-semibold" style="font-size: 0.72rem;">
                                            {{ $room->category?->name ?? 'Phòng trọ' }}
                                        </span>
                                        <span class="small text-muted fw-semibold">
                                            <i class="bi bi-arrows-fullscreen me-1"></i>{{ $room->area ? $room->area . ' m²' : 'Đang cập nhật' }}
                                        </span>
                                    </div>

                                    <h3 class="fw-bold fs-6 mb-2 text-truncate" title="{{ $room->title }}">
                                        <a href="{{ route('room.show', array_merge(['post' => $room->id], ($lat && $lng) ? ['lat' => $lat, 'lng' => $lng] : [])) }}" class="text-dark text-decoration-none">
                                            {{ $room->title }}
                                        </a>
                                    </h3>

                                    <div class="small text-secondary mb-3 text-truncate">
                                        <i class="bi bi-geo-alt text-danger me-1"></i>{{ $room->address }}
                                    </div>

                                    <div class="d-flex flex-wrap gap-1 mb-3">
                                        <span class="amenity-chip">❄️ Máy lạnh</span>
                                        <span class="amenity-chip">🛵 Để xe</span>
                                        <span class="amenity-chip">🪜 Gác lửng</span>
                                        <span class="amenity-chip">🚪 WC riêng</span>
                                    </div>

                                    <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center gap-1 small text-muted">
                                            <i class="bi bi-shield-check text-success"></i>Chính chủ uy tín
                                        </div>
                                        <a href="{{ route('room.show', array_merge(['post' => $room->id], ($lat && $lng) ? ['lat' => $lat, 'lng' => $lng] : [])) }}" class="btn btn-sm btn-outline-dark rounded-pill px-3 fw-semibold">
                                            Chi tiết
                                        </a>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @empty
                        <div class="col-12 text-center py-5">
                            <i class="bi bi-search text-muted fs-1 mb-3 d-block"></i>
                            <h4 class="fw-bold">Không tìm thấy phòng trọ nào phù hợp</h4>
                            <p class="text-secondary small">Hãy thử mở rộng bán kính quét (ví dụ lên 10km) hoặc đổi vị trí cắm cờ nhé!</p>
                        </div>
                    @endforelse
                </div>

                <div class="my-4 d-flex justify-content-center">
                    {{ $rooms->links('pagination::bootstrap-5') }}
                </div>
            </div>

            <!-- CỘT BẢN ĐỒ TOÀN DIỆN (45%) -->
            <div class="col-lg-6 col-xl-5 h-100">
                <div class="map-wrapper-card position-relative">
                    <div id="mapContainer"></div>

                    <!-- Nút lấy vị trí hiện tại qua GPS -->
                    <button type="button" class="btn-current-location" id="btnGetCurrentLocation" onclick="getCurrentUserLocation()" title="Lấy vị trí hiện tại của bạn qua GPS">
                        <i class="bi bi-crosshair"></i>
                        <span>Vị trí hiện tại</span>
                    </button>
                </div>
            </div>
        </div>
    </main>

    <!-- Leaflet JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js"></script>
    <script>
        const initialLat = {{ $lat ? (float)$lat : 'null' }};
        const initialLng = {{ $lng ? (float)$lng : 'null' }};
        const initialRadius = {{ (float)$radius }};
        const mapRoomsData = @json($mapRooms);
        const landmarksData = @json($landmarks);

        const defaultHcmLat = 10.77472;
        const defaultHcmLng = 106.63439;

        let centerLat = initialLat || defaultHcmLat;
        let centerLng = initialLng || defaultHcmLng;
        let searchRadius = initialRadius || 5;

        let map, centerFlagMarker, radiusCircle;
        let roomMarkers = {};

        function initLeafletMap() {
            const mapEl = document.getElementById('mapContainer');
            if (!mapEl) return;

            map = L.map('mapContainer', {
                center: [centerLat, centerLng],
                zoom: initialLat && initialLng ? 15 : 12,
                zoomControl: false,
                doubleClickZoom: false,
                scrollWheelZoom: true
            });

            L.control.zoom({ position: 'bottomright' }).addTo(map);

            // Bản đồ đường phố Google Maps sắc nét, tiếng Việt 100%, CDN siêu nhanh
            const streetLayer = L.tileLayer('https://mt{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
                maxZoom: 20,
                subdomains: '0123',
                attribution: '&copy; Google Maps'
            });

            // Ảnh vệ tinh thực tế Google Hybrid (kèm tên đường)
            const satLayer = L.tileLayer('https://mt{s}.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
                maxZoom: 20,
                subdomains: '0123',
                attribution: '&copy; Google Maps'
            });

            // Bản đồ chi tiết OSM France
            const osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.fr/osmfr/{z}/{x}/{y}.png', {
                maxZoom: 20,
                subdomains: 'abc',
                attribution: '&copy; OpenStreetMap France'
            });

            streetLayer.on('tileerror', function(error, tile) {
                const coords = error.coords;
                if (coords && !tile._fallbackTried) {
                    tile._fallbackTried = true;
                    tile.src = `https://a.tile.openstreetmap.fr/osmfr/${coords.z}/${coords.x}/${coords.y}.png`;
                }
            });

            streetLayer.addTo(map);

            L.control.layers({
                '🗺️ Đường phố': streetLayer,
                '🛰️ Vệ tinh': satLayer,
                '🚗 Chi tiết': osmLayer
            }, null, { position: 'topright' }).addTo(map);

            // Cắm cờ tìm kiếm và vẽ vòng tròn bán kính nếu có tọa độ tìm kiếm
            updateSearchCenter(centerLat, centerLng, searchRadius, initialLat !== null);

            @if($landmark === 'current_location' || request()->boolean('locate'))
                const initialGpsIcon = L.divIcon({
                    className: '',
                    html: `
                        <div class="user-gps-pulse-wrap" title="Vị trí hiện tại của bạn">
                            <div class="user-gps-ring"></div>
                            <div class="user-gps-dot"></div>
                        </div>
                    `,
                    iconSize: [28, 28],
                    iconAnchor: [14, 14]
                });
                userGpsMarker = L.marker([centerLat, centerLng], { icon: initialGpsIcon, zIndexOffset: 9999 }).addTo(map);
                userGpsMarker.bindPopup('<strong>📍 Vị trí hiện tại của bạn</strong><br><small class="text-muted">Đang tìm các phòng trọ quanh vị trí này.</small>');
            @endif

            // Render ghim phòng trọ
            renderRoomMarkers();

            // Click bản đồ -> Di chuyển cờ (Debounce chống nhảy vị trí khi double-click)
            let timPhongClickTimer = null;
            map.on('click', function(e) {
                clearTimeout(timPhongClickTimer);
                timPhongClickTimer = setTimeout(() => {
                    dropFlagAt(e.latlng.lat, e.latlng.lng, '', true);
                }, 250);
            });

            // Double click chỉ phóng to bản đồ, tuyệt đối không di chuyển cờ
            map.on('dblclick', function() {
                clearTimeout(timPhongClickTimer);
                map.zoomIn();
            });

            initPillSearchFeatures();
        }

        function updateSearchCenter(lat, lng, radiusKm, isUserActive) {
            if (!map) return;

            if (centerFlagMarker) map.removeLayer(centerFlagMarker);
            if (radiusCircle) map.removeLayer(radiusCircle);

            if (isUserActive) {
                const flagIcon = L.divIcon({
                    className: 'user-flag-marker-wrapper',
                    html: `
                        <div class="user-flag-marker" style="display:flex;flex-direction:column;align-items:center;cursor:grab;width:120px;" title="Kéo cờ hoặc bấm bản đồ để đổi vị trí">
                            <div style="font-size:32px;line-height:1;filter:drop-shadow(0 2px 5px rgba(0,0,0,0.35));">🚩</div>
                            <div style="background:#dc2626;color:#fff;font-size:0.75rem;font-weight:700;padding:2px 8px;border-radius:10px;white-space:nowrap;border:1.5px solid #fff;box-shadow:0 3px 8px rgba(0,0,0,0.25);margin-top:-2px">Tâm tìm kiếm</div>
                            <div style="width:2px;height:4px;background:#dc2626;margin:0 auto;"></div>
                            <div style="width:6px;height:6px;background:#dc2626;border-radius:50%;border:1.5px solid #fff;margin:0 auto;box-shadow:0 1px 3px rgba(0,0,0,0.4)"></div>
                        </div>
                    `,
                    iconSize: [120, 66],
                    iconAnchor: [60, 66]
                });

                centerFlagMarker = L.marker([lat, lng], {
                    icon: flagIcon,
                    draggable: true,
                    zIndexOffset: 8000
                }).addTo(map);

                centerFlagMarker.on('drag', function(e) {
                    if (radiusCircle) radiusCircle.setLatLng(e.latlng);
                });

                centerFlagMarker.on('dragend', function(e) {
                    const newPos = e.target.getLatLng();
                    dropFlagAt(newPos.lat, newPos.lng, '', false);
                });

                radiusCircle = L.circle([lat, lng], {
                    radius: radiusKm * 1000,
                    color: '#159a9c',
                    fillColor: '#159a9c',
                    fillOpacity: 0.14,
                    weight: 2,
                    dashArray: '5, 6'
                }).addTo(map);
            }
        }

        function dropFlagAt(lat, lng, landmarkKey = '', openPopupImmediately = false) {
            document.getElementById('inputLat').value = lat.toFixed(6);
            document.getElementById('inputLng').value = lng.toFixed(6);
            if (landmarkKey) {
                document.getElementById('landmarkSelect').value = landmarkKey;
            }

            const currentR = parseFloat(document.getElementById('radiusSelect').value) || 5;
            updateSearchCenter(lat, lng, currentR, true);
        }

        let userGpsMarker = null;

        function applyCurrentLocation(lat, lng, locationName = 'Vị trí hiện tại của tôi', autoSubmit = true) {
            document.getElementById('inputLat').value = Number(lat).toFixed(6);
            document.getElementById('inputLng').value = Number(lng).toFixed(6);
            document.getElementById('mainKeywordInput').value = locationName;

            const landmarkSelect = document.getElementById('landmarkSelect');
            if (landmarkSelect) {
                landmarkSelect.value = 'current_location';
            }

            if (map) {
                map.flyTo([lat, lng], 15, { duration: 1.2 });

                const currentR = parseFloat(document.getElementById('radiusSelect').value) || 5;
                updateSearchCenter(lat, lng, currentR, true);

                if (userGpsMarker) map.removeLayer(userGpsMarker);
                const gpsIcon = L.divIcon({
                    className: '',
                    html: `
                        <div class="user-gps-pulse-wrap" title="Vị trí hiện tại của bạn">
                            <div class="user-gps-ring"></div>
                            <div class="user-gps-dot"></div>
                        </div>
                    `,
                    iconSize: [28, 28],
                    iconAnchor: [14, 14]
                });
                userGpsMarker = L.marker([lat, lng], { icon: gpsIcon, zIndexOffset: 9999 }).addTo(map);
                userGpsMarker.bindPopup(`<strong>📍 ${locationName}</strong><br><small class="text-muted">Đang quét phòng trọ xung quanh bán kính ${currentR}km.</small>`).openPopup();
            }

            if (autoSubmit) {
                setTimeout(() => {
                    document.getElementById('searchForm').submit();
                }, 500);
            }
        }

        async function fetchServerFallbackLocation() {
            try {
                const response = await fetch('{{ route('api.location.current') }}');
                const data = await response.json();
                if (data && data.lat && data.lng) {
                    return data;
                }
            } catch (err) {
                console.warn('IP Geolocation error:', err);
            }
            return {
                lat: 10.77472,
                lng: 106.63439,
                name: 'Vị trí hiện tại của tôi (TP.HCM)'
            };
        }

        function getCurrentUserLocation() {
            const btn = document.getElementById('btnGetCurrentLocation');
            const originalHtml = btn ? btn.innerHTML : '';
            if (btn) {
                btn.classList.add('loading');
                btn.innerHTML = `<span class="spinner-border spinner-border-sm text-teal" style="color:#159a9c;width:0.9rem;height:0.9rem" role="status"></span><span>Đang định vị...</span>`;
            }

            // =================================================================================
            // [DEMO THUYẾT TRÌNH]: Tọa độ cố định mô phỏng GPS chuẩn xác (10.775343, 106.634397)
            // 👉 SAU KHI THUYẾT TRÌNH XONG: Đổi IS_DEMO_MODE = false (hoặc xóa khối này) để về GPS thật!
            // =================================================================================
            const IS_DEMO_MODE = true;
            if (IS_DEMO_MODE) {
                setTimeout(() => {
                    if (btn) {
                        btn.classList.remove('loading');
                        btn.innerHTML = originalHtml;
                    }
                    applyCurrentLocation(10.775343427227995, 106.63439748699234, 'Vị trí hiện tại của tôi', true);
                }, 800);
                return;
            }
            // =================================================================================

            const fallbackToServer = async () => {
                const loc = await fetchServerFallbackLocation();
                if (btn) {
                    btn.classList.remove('loading');
                    btn.innerHTML = originalHtml;
                }
                applyCurrentLocation(loc.lat, loc.lng, loc.name || 'Vị trí hiện tại của tôi', true);
            };

            // Nếu không có navigator.geolocation hoặc trình duyệt đang chạy HTTP không phải localhost (Chrome/Edge chặn tuyệt đối)
            const isSecureOrLocal = window.location.protocol === 'https:' || window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1';
            if (!navigator.geolocation || !isSecureOrLocal) {
                fallbackToServer();
                return;
            }

            let hasResponded = false;
            const timer = setTimeout(() => {
                if (!hasResponded) {
                    hasResponded = true;
                    fallbackToServer();
                }
            }, 2500);

            try {
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        if (hasResponded) return;
                        hasResponded = true;
                        clearTimeout(timer);
                        if (btn) {
                            btn.classList.remove('loading');
                            btn.innerHTML = originalHtml;
                        }
                        const lat = position.coords.latitude;
                        const lng = position.coords.longitude;
                        applyCurrentLocation(lat, lng, 'Vị trí hiện tại của tôi', true);
                    },
                    function(error) {
                        if (hasResponded) return;
                        hasResponded = true;
                        clearTimeout(timer);
                        fallbackToServer();
                    },
                    {
                        enableHighAccuracy: true,
                        timeout: 2500,
                        maximumAge: 60000
                    }
                );
            } catch (e) {
                if (!hasResponded) {
                    hasResponded = true;
                    clearTimeout(timer);
                    fallbackToServer();
                }
            }
        }

        function renderRoomMarkers() {
            if (!map || !mapRoomsData || !mapRoomsData.length) return;

            mapRoomsData.forEach(room => {
                if (!room.latitude || !room.longitude) return;

                let markerClass = 'room-price-marker';
                let vipPrefix = '';
                const vipLevel = parseInt(room.vip_level) || 0;
                if (vipLevel === 3) {
                    markerClass += ' vip-marker-diamond';
                    vipPrefix = '✨ ';
                } else if (vipLevel === 2) {
                    markerClass += ' vip-marker-gold';
                    vipPrefix = '🔥 ';
                }

                const priceIcon = L.divIcon({
                    className: 'custom-room-marker-wrap',
                    html: `<div class="${markerClass}" id="marker-${room.id}">${vipPrefix}${room.price_label}</div>`,
                    iconSize: vipLevel > 0 ? [82, 34] : [70, 32],
                    iconAnchor: vipLevel > 0 ? [41, 17] : [35, 16]
                });

                const marker = L.marker([room.latitude, room.longitude], {
                    icon: priceIcon,
                    title: room.title,
                    zIndexOffset: vipLevel > 0 ? (vipLevel * 1000) : 100
                }).addTo(map);

                const popupHtml = `
                    <div style="width: 230px; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
                        ${room.image_url ? `<img src="${room.image_url}" style="width:100%;height:120px;object-fit:cover;border-radius:12px;margin-bottom:8px">` : ''}
                        <div style="font-weight:700;font-size:0.9rem;margin-bottom:4px;color:#0f172a;line-height:1.3">${room.title}</div>
                        <div style="font-size:0.8rem;color:#64748b;margin-bottom:6px"><i class="bi bi-geo-alt text-danger me-1"></i>${room.address}</div>
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:6px;border-top:1px solid #f1f5f9;padding-top:6px">
                            <span style="font-weight:800;color:#159a9c;font-size:0.95rem">${room.price_formatted}</span>
                            <a href="${room.url}" target="_blank" style="background:#0f172a;color:#fff;padding:3px 10px;border-radius:20px;text-decoration:none;font-size:0.75rem;font-weight:600">Xem ngay</a>
                        </div>
                    </div>
                `;
                marker.bindPopup(popupHtml);

                marker.on('click', () => {
                    highlightRoomCard(room.id);
                });

                roomMarkers[room.id] = marker;
            });
        }

        function highlightRoomCard(roomId) {
            document.querySelectorAll('.modern-room-card').forEach(c => c.classList.remove('highlight-sync'));
            const target = document.getElementById('roomCard-' + roomId);
            if (target) {
                target.classList.add('highlight-sync');
                target.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        }

        function initPillSearchFeatures() {
            // Hover card -> nhảy ghim
            document.querySelectorAll('.room-item-wrapper').forEach(wrapper => {
                const rId = wrapper.dataset.roomId;
                wrapper.addEventListener('mouseenter', () => {
                    const markerEl = document.getElementById('marker-' + rId);
                    if (markerEl) markerEl.classList.add('active-marker');
                });
                wrapper.addEventListener('mouseleave', () => {
                    const markerEl = document.getElementById('marker-' + rId);
                    if (markerEl) markerEl.classList.remove('active-marker');
                });
            });

            // Chọn trường ĐH / Điểm mốc
            const landmarkSelect = document.getElementById('landmarkSelect');
            if (landmarkSelect) {
                landmarkSelect.addEventListener('change', function() {
                    if (this.value === 'current_location') {
                        getCurrentUserLocation();
                        return;
                    }
                    const selectedOpt = this.options[this.selectedIndex];
                    const lat = parseFloat(selectedOpt.dataset.lat);
                    const lng = parseFloat(selectedOpt.dataset.lng);
                    if (lat && lng) {
                        if (map) map.flyTo([lat, lng], 14, { duration: 0.8 });
                        dropFlagAt(lat, lng, this.value, true);
                        document.getElementById('mainKeywordInput').value = selectedOpt.text.trim();
                        document.getElementById('searchForm').submit();
                    }
                });
            }

            // Thay đổi bán kính quét
            const radiusSelect = document.getElementById('radiusSelect');
            if (radiusSelect) {
                radiusSelect.addEventListener('change', function() {
                    const lat = parseFloat(document.getElementById('inputLat').value);
                    const lng = parseFloat(document.getElementById('inputLng').value);
                    if (lat && lng) {
                        updateSearchCenter(lat, lng, parseFloat(this.value), true);
                        document.getElementById('searchForm').submit();
                    }
                });
            }

            // Autocomplete gợi ý tìm kiếm địa chỉ
            const input = document.getElementById('mainKeywordInput');
            const suggestBox = document.getElementById('mainSearchSuggestBox');
            if (!input || !suggestBox) return;

            let debounceTimer = null;
            input.addEventListener('input', function() {
                const query = this.value.trim();
                clearTimeout(debounceTimer);

                if (query.length < 2) {
                    suggestBox.classList.add('d-none');
                    return;
                }

                debounceTimer = setTimeout(async () => {
                    try {
                        const res = await fetch('/api/geocode?q=' + encodeURIComponent(query));
                        const items = await res.json();
                        if (Array.isArray(items) && items.length > 0) {
                            suggestBox.innerHTML = items.map(item => `
                                <div class="suggest-item" data-lat="${item.lat}" data-lng="${item.lng}" data-name="${item.name}">
                                    <i class="bi bi-geo-alt text-danger"></i>
                                    <div>
                                        <div style="font-weight:600;color:#1e293b">${item.name}</div>
                                        <div style="font-size:0.75rem;color:#64748b">Tọa độ: ${item.lat.toFixed(5)}, ${item.lng.toFixed(5)}</div>
                                    </div>
                                </div>
                            `).join('');
                            suggestBox.classList.remove('d-none');

                            suggestBox.querySelectorAll('.suggest-item').forEach(el => {
                                el.addEventListener('click', function() {
                                    const lat = parseFloat(this.dataset.lat);
                                    const lng = parseFloat(this.dataset.lng);
                                    const name = this.dataset.name;

                                    input.value = name;
                                    document.getElementById('inputLat').value = lat.toFixed(6);
                                    document.getElementById('inputLng').value = lng.toFixed(6);
                                    suggestBox.classList.add('d-none');

                                    if (map) map.flyTo([lat, lng], 15, { duration: 0.8 });
                                    dropFlagAt(lat, lng, '', true);
                                    setTimeout(() => document.getElementById('searchForm').submit(), 400);
                                });
                            });
                        } else {
                            suggestBox.classList.add('d-none');
                        }
                    } catch (err) {
                        suggestBox.classList.add('d-none');
                    }
                }, 200);
            });

            input.addEventListener('keydown', async function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    const firstItem = suggestBox.querySelector('.suggest-item');
                    if (firstItem && !suggestBox.classList.contains('d-none')) {
                        firstItem.click();
                        return;
                    }

                    const q = input.value.trim();
                    if (q.length >= 2) {
                        try {
                            const res = await fetch('/api/geocode?q=' + encodeURIComponent(q));
                            const data = await res.json();
                            if (Array.isArray(data) && data.length > 0) {
                                const best = data[0];
                                input.value = best.name;
                                document.getElementById('inputLat').value = best.lat.toFixed(6);
                                document.getElementById('inputLng').value = best.lng.toFixed(6);
                                if (map) map.flyTo([best.lat, best.lng], 15, { duration: 0.8 });
                                dropFlagAt(best.lat, best.lng, '', true);
                                setTimeout(() => document.getElementById('searchForm').submit(), 600);
                                return;
                            }
                        } catch (err) {}
                    }
                    document.getElementById('searchForm').submit();
                }
            });

            document.addEventListener('click', function(e) {
                if (!input.contains(e.target) && !suggestBox.contains(e.target)) {
                    suggestBox.classList.add('d-none');
                }
            });
        }

        document.addEventListener('DOMContentLoaded', () => {
            initLeafletMap();
        });
    </script>

    <script src="{{ asset('js/favorites.js') }}?v={{ filemtime(public_path('js/favorites.js')) }}"></script>
    @include('partials.ai-assistant-widget')
</body>
</html>