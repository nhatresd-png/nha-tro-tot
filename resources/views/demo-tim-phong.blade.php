<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bản Demo Giao diện Mới - Tìm phòng trọ | NhaTroTot</title>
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
            box-shadow: 0 14px 40px rgba(37, 99, 235, 0.16);
            border-color: var(--primary-border);
        }
        .pill-field {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 50rem;
            transition: background 0.2s;
            position: relative;
        }
        .pill-field:hover {
            background: #f1f5f9;
        }
        .pill-field input, .pill-field select {
            border: none;
            background: transparent;
            font-size: 0.9rem;
            font-weight: 500;
            color: #1e293b;
            outline: none;
            padding: 0;
            width: 100%;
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
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.3);
            transition: all 0.2s ease;
            white-space: nowrap;
        }
        .btn-pill-search:hover {
            transform: scale(1.03);
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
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
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            border-radius: 12px;
            padding: 8px 16px;
            margin-bottom: 12px;
            font-size: 0.86rem;
            color: #065f46;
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
            color: var(--accent-text);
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
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(4px);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            font-size: 1.1rem;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 2px 8px rgba(0,0,0,0.12);
        }
        .btn-favorite-heart:hover {
            color: #ef4444;
            transform: scale(1.15);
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

        /* 🎨 THEME COLOR SWITCHER WIDGET */
        .theme-switcher-box {
            position: fixed;
            bottom: 24px;
            left: 24px;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(12px);
            border-radius: 20px;
            box-shadow: 0 12px 36px rgba(0, 0, 0, 0.18);
            border: 1px solid #cbd5e1;
            padding: 12px 18px;
            z-index: 9999;
            transition: all 0.3s ease;
        }
        .theme-switcher-box:hover {
            box-shadow: 0 16px 44px rgba(0, 0, 0, 0.25);
            transform: translateY(-2px);
        }
        .theme-switcher-title {
            font-size: 0.78rem;
            font-weight: 700;
            color: #1e293b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
        }
        .theme-buttons-row {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .theme-btn {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: 2px solid #ffffff;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            position: relative;
        }
        .theme-btn:hover {
            transform: scale(1.2);
        }
        .theme-btn.active {
            transform: scale(1.25);
            box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.25);
        }
        .theme-btn.active::after {
            content: '✓';
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
        }
        .theme-active-name {
            font-size: 0.75rem;
            font-weight: 600;
            color: #64748b;
            margin-top: 6px;
        }

        .page-item.active .page-link {
            background-color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
        }
        .page-link {
            color: var(--primary-color);
        }

        /* Banner demo thông báo */
        .demo-announcement-bar {
            background: linear-gradient(90deg, #0f172a 0%, #1e293b 100%);
            color: #94a3b8;
            font-size: 0.82rem;
            padding: 6px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .demo-badge-tag {
            background: #10b981;
            color: #ffffff;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
    </style>
</head>
<body>
    <!-- BANNER DEMO GIAO DIỆN -->
    <div class="demo-announcement-bar">
        <div class="d-flex align-items-center gap-2">
            <span class="demo-badge-tag">Bản Demo Trực Tiếp</span>
            <span class="text-white fw-semibold">Giao diện thế hệ mới của NhaTroTot</span>
            <span class="d-none d-md-inline">• Thanh tìm kiếm dạng viên thuốc (Pill Bar) • Thẻ phòng chuẩn Airbnb • Đồng bộ tương tác bản đồ</span>
        </div>
        <div>
            <a href="{{ route('tim-phong') }}" class="btn btn-sm btn-outline-light py-0 px-2 rounded-pill" style="font-size:0.75rem">
                <i class="bi bi-arrow-left me-1"></i>Về trang cũ
            </a>
        </div>
    </div>

    <!-- HEADER CHÍNH -->
    <header class="header">
        <div class="container header-content">
            <a href="{{ route('home') }}" class="logo">NhaTro<span>Tot</span></a>
            <nav class="menu">
                <a href="{{ route('home') }}">Trang chủ</a>
                <a href="{{ route('demo.tim-phong') }}" class="active">Tìm phòng (Demo mới)</a>
                <a href="{{ route('yeu-thich') }}">Yêu thích</a>
                <a href="{{ route('lien-he') }}">Liên hệ</a>
                <a href="{{ route('tin-nhan') }}">Tin nhắn</a>
            </nav>
            @include('partials.header-account')
        </div>
    </header>

    @include('partials.auth-modals')

    <main class="container-fluid px-lg-4 py-2">
        <!-- 🌟 SMART FLOATING PILL FILTER BAR -->
        <form action="{{ route('demo.tim-phong') }}" method="GET" id="searchForm">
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
                            <option value="1" @selected($radius == 1)>Bán kính 1 km</option>
                            <option value="3" @selected($radius == 3)>Bán kính 3 km</option>
                            <option value="5" @selected($radius == 5)>Bán kính 5 km</option>
                            <option value="10" @selected($radius == 10)>Bán kính 10 km</option>
                        </select>
                    </div>
                </div>

                <!-- Hidden inputs -->
                <input type="hidden" name="lat" id="inputLat" value="{{ $lat }}">
                <input type="hidden" name="lng" id="inputLng" value="{{ $lng }}">

                <!-- Nút tìm kiếm tròn -->
                <button type="submit" class="btn-pill-search">
                    <i class="bi bi-search"></i>
                    <span class="d-none d-sm-inline">Tìm kiếm</span>
                </button>
            </div>
        </form>

        <!-- THÔNG TIN CẮM CỜ BÁN KÍNH MỎNG -->
        @if($lat && $lng)
            <div class="proximity-mini-strip mx-auto" style="max-width: 1240px;">
                <div>
                    <i class="bi bi-flag-fill text-danger me-1"></i>
                    Đang cắm cờ quanh: <strong>{{ $keyword ? $keyword : (number_format($lat, 4) . ', ' . number_format($lng, 4)) }}</strong> 
                    trong bán kính <strong>{{ $radius }} km</strong> (Tìm thấy <strong>{{ $rooms->total() }}</strong> phòng).
                </div>
                <div>
                    <a href="{{ route('demo.tim-phong', array_filter(['loai_phong' => $loaiPhong, 'gia' => $giaToiDa])) }}" class="text-danger text-decoration-none fw-semibold">
                        <i class="bi bi-x-circle me-1"></i>Đặt lại cờ
                    </a>
                </div>
            </div>
        @endif

        <!-- KHU VỰC CHÍNH SPLIT VIEWPORT FULL-HEIGHT -->
        <div class="row g-3 main-app-container">
            <!-- CỘT DANH SÁCH BÀI ĐĂNG (55%) -->
            <div class="col-lg-6 col-xl-7 rooms-scroll-pane">
                <div class="row g-3">
                    @forelse($rooms as $room)
                        <div class="col-sm-6 col-md-6 col-xl-6 room-wrapper-card" data-room-id="{{ $room->id }}">
                            <article class="modern-room-card" id="roomCard-{{ $room->id }}">
                                <div class="card-img-wrapper">
                                    <a href="{{ route('room.show', array_merge(['post' => $room->id], ($lat && $lng) ? ['lat' => $lat, 'lng' => $lng] : [])) }}">
                                        @if($room->image_path)
                                            <img src="{{ asset('storage/'.$room->image_path) }}" alt="{{ $room->title }}">
                                        @else
                                            <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted"><i class="bi bi-image fs-1"></i></div>
                                        @endif
                                    </a>

                                    <!-- Khoảng cách tới cờ -->
                                    @if(isset($room->distance))
                                        <div class="card-distance-badge">
                                            <i class="bi bi-geo-alt-fill"></i>Cách cờ {{ number_format($room->distance, 1) }} km
                                        </div>
                                    @endif

                                    <!-- Nút thả tim -->
                                    <button class="btn-favorite-heart" title="Lưu phòng yêu thích" onclick="toggleFavorite(this)">
                                        <i class="bi bi-heart"></i>
                                    </button>

                                    <!-- Giá tiền bo tròn nổi bật -->
                                    <div class="card-price-badge">
                                        <span>{{ number_format((float)$room->price / 1000000, 1) }} tr</span>/tháng
                                    </div>
                                </div>

                                <div class="p-3 d-flex flex-column flex-grow-1">
                                    <div class="small text-secondary mb-1 text-truncate" title="{{ $room->address }}">
                                        <i class="bi bi-pin-map text-danger me-1"></i>{{ $room->category?->name ?? 'Phòng trọ' }} • {{ $room->address }}
                                    </div>

                                    <h3 class="h6 fw-bold text-dark text-truncate mb-2" title="{{ $room->title }}">
                                        <a href="{{ route('room.show', array_merge(['post' => $room->id], ($lat && $lng) ? ['lat' => $lat, 'lng' => $lng] : [])) }}" class="text-decoration-none text-dark">
                                            {{ $room->title }}
                                        </a>
                                    </h3>

                                    <!-- Tags tiện ích sinh động -->
                                    <div class="d-flex flex-wrap gap-1 mb-3">
                                        <span class="amenity-chip">📐 {{ $room->area ? $room->area.' m²' : '25 m²' }}</span>
                                        <span class="amenity-chip">❄️ Máy lạnh</span>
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
                <div class="map-wrapper-card">
                    <div id="mapContainer"></div>
                </div>
            </div>
        </div>
    </main>

    <!-- 🎨 THEME COLOR SWITCHER FLOATING WIDGET -->
    <div class="theme-switcher-box">
        <div class="theme-switcher-title">
            <i class="bi bi-palette2 me-1"></i> Tông màu chủ đạo
        </div>
        <div class="theme-buttons-row">
            <button type="button" class="theme-btn active" data-theme="teal" style="background: #159a9c;" title="Original Teal (Màu cũ gốc của NhaTroTot)"></button>
            <button type="button" class="theme-btn" data-theme="blue" style="background: #2563eb;" title="Royal Blue (Công nghệ & Tin cậy)"></button>
            <button type="button" class="theme-btn" data-theme="emerald" style="background: #059669;" title="Emerald Green (Tươi trẻ & Thoáng đãng)"></button>
            <button type="button" class="theme-btn" data-theme="coral" style="background: #ff5a5f;" title="Airbnb Coral (Hiện đại, Thân thiện)"></button>
            <button type="button" class="theme-btn" data-theme="indigo" style="background: #6366f1;" title="Modern Indigo (Sang trọng, Thời thượng)"></button>
        </div>
        <div class="theme-active-name" id="themeActiveLabel">Đang chọn: 🌊 Xanh Teal (Màu cũ gốc NhaTroTot)</div>
    </div>

    <!-- Leaflet JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js"></script>
    <script>
        const initialLat = {{ $lat ? (float)$lat : 'null' }};
        const initialLng = {{ $lng ? (float)$lng : 'null' }};
        const initialRadius = {{ (float)$radius }};
        const mapRoomsData = @json($mapRooms);
        const landmarksData = @json($landmarks);

        const defaultHcmLat = 10.7769;
        const defaultHcmLng = 106.7009;

        let centerLat = initialLat || defaultHcmLat;
        let centerLng = initialLng || defaultHcmLng;
        let searchRadius = initialRadius || 5;

        let map, centerFlagMarker, radiusCircle;
        let currentThemeKey = 'teal';

        const THEMES = {
            teal: {
                name: '🌊 Xanh Teal (Màu cũ gốc NhaTroTot)',
                primary: '#159a9c',
                gradient: 'linear-gradient(135deg, #159a9c 0%, #087f81 100%)',
                light: '#e6f7f7',
                border: '#b4e1e2',
                accentText: '#159a9c',
                mapCircleStroke: '#159a9c',
                mapCircleFill: '#159a9c'
            },
            blue: {
                name: '🔵 Xanh Royal Blue (Tin cậy & Công nghệ)',
                primary: '#2563eb',
                gradient: 'linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%)',
                light: '#eff6ff',
                border: '#bfdbfe',
                accentText: '#60a5fa',
                mapCircleStroke: '#2563eb',
                mapCircleFill: '#3b82f6'
            },
            emerald: {
                name: '🟢 Xanh Ngọc Emerald (Tươi trẻ & Thoáng đãng)',
                primary: '#059669',
                gradient: 'linear-gradient(135deg, #059669 0%, #047857 100%)',
                light: '#ecfdf5',
                border: '#a7f3d0',
                accentText: '#34d399',
                mapCircleStroke: '#059669',
                mapCircleFill: '#10b981'
            },
            coral: {
                name: '🔴 Cam San Hô Airbnb (Hiện đại & Thân thiện)',
                primary: '#ff5a5f',
                gradient: 'linear-gradient(135deg, #ff5a5f 0%, #e0484d 100%)',
                light: '#fff1f2',
                border: '#fecdd3',
                accentText: '#fb7185',
                mapCircleStroke: '#ff5a5f',
                mapCircleFill: '#f43f5e'
            },
            indigo: {
                name: '🟣 Tím Indigo (Thời thượng & Sang trọng)',
                primary: '#6366f1',
                gradient: 'linear-gradient(135deg, #6366f1 0%, #4f46e5 100%)',
                light: '#eef2ff',
                border: '#c7d2fe',
                accentText: '#818cf8',
                mapCircleStroke: '#6366f1',
                mapCircleFill: '#818cf8'
            }
        };

        function applyTheme(themeKey) {
            const theme = THEMES[themeKey];
            if (!theme) return;
            currentThemeKey = themeKey;

            document.documentElement.style.setProperty('--primary-color', theme.primary);
            document.documentElement.style.setProperty('--primary-gradient', theme.gradient);
            document.documentElement.style.setProperty('--primary-light', theme.light);
            document.documentElement.style.setProperty('--primary-border', theme.border);
            document.documentElement.style.setProperty('--accent-text', theme.accentText);

            const labelEl = document.getElementById('themeActiveLabel');
            if (labelEl) labelEl.textContent = 'Đang chọn: ' + theme.name;

            document.querySelectorAll('.theme-btn').forEach(btn => {
                btn.classList.toggle('active', btn.dataset.theme === themeKey);
            });

            if (radiusCircle) {
                radiusCircle.setStyle({
                    color: theme.mapCircleStroke,
                    fillColor: theme.mapCircleFill
                });
            }

            try {
                localStorage.setItem('nhatrotot_demo_theme', themeKey);
            } catch(e) {}
        }

        function initThemeSwitcher() {
            try {
                const savedTheme = localStorage.getItem('nhatrotot_demo_theme') || 'teal';
                applyTheme(savedTheme);
            } catch(e) {
                applyTheme('teal');
            }

            document.querySelectorAll('.theme-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    applyTheme(btn.dataset.theme);
                });
            });
        }

        function initLeafletMap() {
            const mapEl = document.getElementById('mapContainer');
            if (!mapEl) return;

            map = L.map('mapContainer', {
                center: [centerLat, centerLng],
                zoom: initialLat && initialLng ? 14 : 12,
                zoomControl: false
            });

            L.control.zoom({ position: 'bottomright' }).addTo(map);

            // Bản đồ đường phố Google Maps sắc nét, tiếng Việt 100%, CDN siêu nhanh
            const streetLayer = L.tileLayer('https://mt{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
                maxZoom: 20,
                subdomains: ['0', '1', '2', '3'],
                attribution: '&copy; Google Maps'
            });

            // Ảnh vệ tinh thực tế Google Hybrid kèm tên đường
            const satLayer = L.tileLayer('https://mt{s}.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
                maxZoom: 20,
                subdomains: ['0', '1', '2', '3'],
                attribution: '&copy; Google Maps'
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
                '🛰️ Vệ tinh': satLayer
            }, null, { position: 'topright' }).addTo(map);

            // Cắm cờ tìm kiếm và vẽ vòng tròn bán kính
            updateSearchCenter(centerLat, centerLng, searchRadius, initialLat !== null);

            // Render ghim phòng trọ
            renderRoomMarkers();

            // Click bản đồ -> Di chuyển cờ
            map.on('click', function(e) {
                dropFlagAt(e.latlng.lat, e.latlng.lng, '', true);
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
                        <div class="user-flag-marker" title="Kéo cờ hoặc bấm bản đồ để đổi vị trí">
                            <div style="font-size:36px;line-height:1">🚩</div>
                            <div style="background:#dc2626;color:#fff;font-size:0.75rem;font-weight:700;padding:2px 8px;border-radius:10px;white-space:nowrap;border:1.5px solid #fff;margin-top:-4px">Tâm tìm kiếm</div>
                        </div>
                    `,
                    iconSize: [80, 55],
                    iconAnchor: [40, 52]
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

                const activeTheme = THEMES[currentThemeKey] || THEMES.blue;
                radiusCircle = L.circle([lat, lng], {
                    radius: radiusKm * 1000,
                    color: activeTheme.mapCircleStroke,
                    fillColor: activeTheme.mapCircleFill,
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

        function renderRoomMarkers() {
            if (!map || !mapRoomsData || !mapRoomsData.length) return;

            mapRoomsData.forEach(room => {
                if (!room.latitude || !room.longitude) return;

                const priceIcon = L.divIcon({
                    className: 'room-price-marker-wrapper',
                    html: `<div class="room-price-marker" id="marker-${room.id}">${room.price_label}</div>`,
                    iconSize: [60, 30],
                    iconAnchor: [30, 15]
                });

                const marker = L.marker([room.latitude, room.longitude], {
                    icon: priceIcon,
                    title: room.title,
                    zIndexOffset: 3000
                }).addTo(map);

                marker.on('click', function() {
                    highlightRoomCard(room.id);
                });

                roomMarkers[room.id] = marker;
            });
        }

        function highlightRoomCard(roomId) {
            document.querySelectorAll('.modern-room-card').forEach(card => card.classList.remove('highlight-sync'));
            const targetCard = document.getElementById('roomCard-' + roomId);
            if (targetCard) {
                targetCard.classList.add('highlight-sync');
                targetCard.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        }

        // Tương tác hover 2 chiều (Sync animation)
        document.querySelectorAll('.room-wrapper-card').forEach(wrapper => {
            const roomId = wrapper.dataset.roomId;
            wrapper.addEventListener('mouseenter', () => {
                const markerEl = document.getElementById('marker-' + roomId);
                if (markerEl) markerEl.classList.add('active-marker');
            });
            wrapper.addEventListener('mouseleave', () => {
                const markerEl = document.getElementById('marker-' + roomId);
                if (markerEl) markerEl.classList.remove('active-marker');
            });
        });

        // Tìm kiếm địa chỉ với Pill Bar
        function initPillSearchFeatures() {
            const input = document.getElementById('mainKeywordInput');
            const suggestBox = document.getElementById('mainSearchSuggestBox');
            if (!input || !suggestBox) return;

            let debounceTimer = null;

            input.addEventListener('input', function() {
                const q = this.value.trim();
                clearTimeout(debounceTimer);
                if (q.length < 2) {
                    suggestBox.classList.add('d-none');
                    return;
                }

                suggestBox.innerHTML = '<div class="p-3 text-center text-muted small"><span class="spinner-border spinner-border-sm me-2 text-danger"></span>Đang tìm địa điểm...</div>';
                suggestBox.classList.remove('d-none');

                debounceTimer = setTimeout(() => {
                    fetch('/api/geocode?q=' + encodeURIComponent(q))
                        .then(res => res.json())
                        .then(data => {
                            if (!Array.isArray(data) || data.length === 0) {
                                suggestBox.innerHTML = '<div class="p-3 text-center text-muted small">Không tìm thấy địa điểm cụ thể.</div>';
                                return;
                            }

                            suggestBox.innerHTML = data.map(item => `
                                <div class="suggest-item" data-lat="${item.lat}" data-lng="${item.lng}" data-name="${item.name.replace(/"/g, '&quot;')}">
                                    <span class="fs-5">${item.icon || '📍'}</span>
                                    <div class="flex-grow-1 text-truncate">
                                        <div class="fw-semibold text-dark text-truncate">${item.name}</div>
                                        <div class="text-muted" style="font-size:0.75rem">Cắm cờ tìm trọ quanh vị trí này</div>
                                    </div>
                                    <span class="badge bg-danger-subtle text-danger rounded-pill" style="font-size:0.72rem">🚩 Cắm cờ</span>
                                </div>
                            `).join('');

                            suggestBox.querySelectorAll('.suggest-item').forEach(el => {
                                el.addEventListener('click', function() {
                                    const lat = parseFloat(this.dataset.lat);
                                    const lng = parseFloat(this.dataset.lng);
                                    const name = this.dataset.name;
                                    suggestBox.classList.add('d-none');
                                    input.value = name;
                                    document.getElementById('inputLat').value = lat.toFixed(6);
                                    document.getElementById('inputLng').value = lng.toFixed(6);
                                    if (map) map.flyTo([lat, lng], 15, { duration: 0.8 });
                                    dropFlagAt(lat, lng, '', true);
                                    setTimeout(() => document.getElementById('searchForm').submit(), 600);
                                });
                            });
                        })
                        .catch(() => suggestBox.classList.add('d-none'));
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

        function toggleFavorite(btn) {
            const icon = btn.querySelector('i');
            if (icon.classList.contains('bi-heart')) {
                icon.classList.remove('bi-heart');
                icon.classList.add('bi-heart-fill', 'text-danger');
            } else {
                icon.classList.remove('bi-heart-fill', 'text-danger');
                icon.classList.add('bi-heart');
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            initThemeSwitcher();
            initLeafletMap();
        });
    </script>
</body>
</html>
