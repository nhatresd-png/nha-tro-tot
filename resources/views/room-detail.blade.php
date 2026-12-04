<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $post->title }} | NhaTroTot</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.css" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        :root {
            --brand-teal: #159a9c;
            --brand-teal-hover: #0e787a;
            --brand-teal-light: #e6f6f6;
            --brand-teal-border: rgba(21, 154, 156, 0.2);
        }
        .text-teal { color: var(--brand-teal) !important; }
        .bg-teal { background-color: var(--brand-teal) !important; }
        .bg-teal-subtle { background-color: var(--brand-teal-light) !important; }
        .border-teal-subtle { border-color: var(--brand-teal-border) !important; }

        /* ================= 🌟 GLASSMORPHISM LUXURY BADGES (PHƯƠNG ÁN 1) ================= */
        .glass-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 50rem;
            font-size: 0.82rem;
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

        /* Bento Spec Grid */
        .bento-spec-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }
        @media (max-width: 576px) {
            .bento-spec-grid {
                grid-template-columns: 1fr;
            }
        }
        .spec-item {
            background: #ffffff;
            border: 1px solid #eef2f6;
            border-radius: 12px;
            padding: 12px 14px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            transition: all 0.2s ease;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        }
        .spec-item:hover {
            border-color: #cbd5e1;
            background: #fafbfc;
            transform: translateY(-1px);
        }
        .spec-icon-wrap {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        /* Amenities Checklist */
        .amenity-pill {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 10px 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.2s ease;
        }
        .amenity-pill:hover {
            background: #ffffff;
            border-color: var(--brand-teal);
            box-shadow: 0 4px 12px rgba(21, 154, 156, 0.08);
        }
        .amenity-icon-box {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        /* Styled Description Section Cards */
        .desc-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow: hidden;
            margin-bottom: 16px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.03);
            transition: border-color 0.2s ease;
        }
        .desc-card:hover {
            border-color: #cbd5e1;
        }
        .desc-card-header {
            padding: 12px 18px;
            font-weight: 700;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1px solid #edf2f7;
        }
        .desc-card-body {
            padding: 14px 18px;
        }
        .desc-bullet-row {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 8px 0;
            color: #475569;
            font-size: 0.95rem;
            line-height: 1.55;
        }
        .desc-bullet-row:not(:last-child) {
            border-bottom: 1px dashed #f1f5f9;
        }

        /* Highlights chips */
        .highlight-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            background: #f1f5f9;
            color: #334155;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 500;
            border: 1px solid #e2e8f0;
        }
        .highlight-chip i {
            color: var(--brand-teal);
        }

        /* Chat button */
        .btn-chat-primary {
            background: linear-gradient(135deg, #159a9c 0%, #0e787a 100%);
            color: #ffffff;
            font-weight: 600;
            border: none;
            box-shadow: 0 4px 14px rgba(21, 154, 156, 0.25);
            transition: all 0.2s ease;
        }
        .btn-chat-primary:hover {
            background: linear-gradient(135deg, #128284 0%, #0a5c5d 100%);
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(21, 154, 156, 0.35);
        }
        .gallery-nav-btn {
            transition: all 0.2s ease;
        }
        .gallery-nav-btn:hover {
            opacity: 1 !important;
            transform: translateY(-50%) scale(1.1) !important;
        }
        .gallery-thumb-btn:hover {
            opacity: 0.9 !important;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container header-content">
            <a href="{{ route('home') }}" class="logo">NhaTro<span>Tot</span></a>
            <nav class="menu">
                <a href="{{ route('home') }}">Trang chủ</a>
                <a href="{{ route('tim-phong') }}">Tìm phòng</a>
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

    @php
        $descLower = mb_strtolower($post->description ?? '');
        $priceNum = (float)$post->price;
        $depositFmt = number_format($priceNum, 0, ',', '.') . 'đ (1 tháng)';

        // Detect amenities from description
        $hasAirConditioner = str_contains($descLower, 'máy lạnh') || str_contains($descLower, 'điều hòa');
        $hasMezzanine = str_contains($descLower, 'gác') || str_contains($descLower, 'gác lửng');
        $hasPrivateWc = str_contains($descLower, 'wc') || str_contains($descLower, 'vệ sinh') || str_contains($descLower, 'toilet') || str_contains($descLower, 'khép kín');
        $hasKitchen = str_contains($descLower, 'bếp') || str_contains($descLower, 'nấu ăn');
        $hasWindow = str_contains($descLower, 'cửa sổ') || str_contains($descLower, 'ban công') || str_contains($descLower, 'thoáng');
        $hasFingerprint = str_contains($descLower, 'vân tay') || str_contains($descLower, 'khóa');
        $hasParking = str_contains($descLower, 'xe') || str_contains($descLower, 'giữ xe') || str_contains($descLower, 'bãi xe');
        $hasWifi = str_contains($descLower, 'wifi') || str_contains($descLower, 'internet');
        $hasCamera = str_contains($descLower, 'camera') || str_contains($descLower, 'an ninh');
        $hasNoOwner = str_contains($descLower, 'không chung chủ') || str_contains($descLower, 'giờ giấc tự do') || str_contains($descLower, 'tự do');

        $amenitiesList = [
            ['name' => 'Máy lạnh Inverter', 'icon' => 'bi-snow2', 'active' => $hasAirConditioner, 'desc' => 'Tiết kiệm điện', 'color' => '#0284c7', 'bg' => '#e0f2fe'],
            ['name' => 'Gác lửng đúc cao', 'icon' => 'bi-stairs', 'active' => $hasMezzanine, 'desc' => 'Không chạm đầu', 'color' => '#d97706', 'bg' => '#fef3c7'],
            ['name' => 'WC riêng khép kín', 'icon' => 'bi-droplet-half', 'active' => $hasPrivateWc, 'desc' => 'Sạch sẽ, riêng tư', 'color' => '#0891b2', 'bg' => '#cffafe'],
            ['name' => 'Kệ bếp nấu ăn', 'icon' => 'bi-fire', 'active' => $hasKitchen, 'desc' => 'Có bồn rửa chén', 'color' => '#ea580c', 'bg' => '#ffedd5'],
            ['name' => 'Cửa sổ thoáng sáng', 'icon' => 'bi-window', 'active' => $hasWindow, 'desc' => 'Đón gió tự nhiên', 'color' => '#16a34a', 'bg' => '#dcfce7'],
            ['name' => 'Khóa cổng vân tay', 'icon' => 'bi-fingerprint', 'active' => $hasFingerprint, 'desc' => 'Bảo mật 24/7', 'color' => '#059669', 'bg' => '#d1fae5'],
            ['name' => 'Bãi để xe trong nhà', 'icon' => 'bi-bicycle', 'active' => $hasParking, 'desc' => 'Camera an ninh', 'color' => '#475569', 'bg' => '#f1f5f9'],
            ['name' => 'Wifi cáp quang', 'icon' => 'bi-wifi', 'active' => $hasWifi, 'desc' => 'Tốc độ cao', 'color' => '#2563eb', 'bg' => '#dbeafe'],
            ['name' => 'Giờ giấc tự do 24/7', 'icon' => 'bi-clock-history', 'active' => $hasNoOwner, 'desc' => 'Không chung chủ', 'color' => '#159a9c', 'bg' => '#ccfbf1'],
            ['name' => 'Camera an ninh', 'icon' => 'bi-camera-video', 'active' => $hasCamera, 'desc' => 'Giám sát 24/24', 'color' => '#7c3aed', 'bg' => '#ede9fe'],
        ];

        // Parse structured description sections
        $rawDesc = trim($post->description ?? '');
        $descLines = preg_split('/\r\n|\r|\n/', $rawDesc);
        $sections = [];
        $currentSection = null;

        foreach ($descLines as $line) {
            $line = trim($line);
            if ($line === '') continue;

            if (preg_match('/^(🌟|📍|💡|🔒|⚡|📌)\s*(.*?):?$/u', $line, $m) ||
                preg_match('/^(TỔNG QUAN|VỊ TRÍ|BẢNG CHI PHÍ|CHI PHÍ|AN NINH|NỘI QUY)/iu', $line)) {
                
                $headerTitle = preg_replace('/^(🌟|📍|💡|🔒|⚡|📌)\s*/u', '', $line);
                $headerTitle = rtrim($headerTitle, ':');
                
                $sections[] = [
                    'title' => $headerTitle,
                    'raw' => $line,
                    'items' => [],
                ];
                $currentSection = &$sections[count($sections) - 1];
            } else {
                if ($currentSection !== null) {
                    $currentSection['items'][] = $line;
                } else {
                    if (empty($sections)) {
                        $sections[] = [
                            'title' => 'Tổng quan phòng trọ',
                            'raw' => 'Tổng quan phòng trọ',
                            'items' => [$line],
                        ];
                        $currentSection = &$sections[count($sections) - 1];
                    } else {
                        $sections[0]['items'][] = $line;
                    }
                }
            }
        }
        unset($currentSection);
    @endphp

    <main class="py-5" style="background:#f6f8fb;min-height:calc(100vh - 160px)">
        <div class="container">
            @if (session('success')) <div class="alert alert-success alert-dismissible fade show rounded-3">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div> @endif
            @if (session('error')) <div class="alert alert-danger alert-dismissible fade show rounded-3">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div> @endif

            <div class="d-flex justify-content-between align-items-center mb-4">
                <a href="{{ route('tim-phong') }}" class="text-decoration-none text-secondary small fw-semibold">
                    <i class="bi bi-arrow-left me-1"></i>Quay lại danh sách tìm phòng
                </a>
                
                <!-- NÚT BÁO CÁO VI PHẠM -->
                <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-medium" data-bs-toggle="modal" data-bs-target="#reportModal">
                    <i class="bi bi-flag-fill me-1"></i>Báo cáo tin vi phạm / giá ảo
                </button>
            </div>

            <div class="row g-4">
                <!-- CỘT TRÁI: HÌNH ẢNH, TIÊU ĐỀ, TIỆN ÍCH & MÔ TẢ CHI TIẾT -->
                <div class="col-lg-7">
                    <div class="bg-white rounded-4 overflow-hidden shadow-sm mb-4">
                        @php
                            $galleryImages = [];
                            if ($post->images && $post->images->count() > 0) {
                                $galleryImages = $post->images->pluck('image_path')->toArray();
                            } elseif ($post->image_path) {
                                $galleryImages = [$post->image_path];
                            }
                            $galleryCount = count($galleryImages);
                        @endphp

                        @if($galleryCount > 0)
                            <div class="position-relative" style="background:#0f172a;">
                                <!-- ẢNH CHÍNH -->
                                <img id="mainGalleryImage" 
                                     src="{{ asset('storage/' . $galleryImages[0]) }}" 
                                     class="w-100" 
                                     style="height:440px;object-fit:cover;cursor:pointer;transition:opacity 0.25s ease;" 
                                     alt="{{ $post->title }}"
                                     onclick="openGalleryModal(currentGalleryIdx)">

                                <!-- BADGES GÓC TRÊN TRÁI: CÒN PHÒNG & VIP -->
                                <div class="position-absolute top-0 start-0 m-3 d-flex gap-2 z-2">
                                    <span class="badge rounded-pill {{ $post->availability === 'available' ? 'bg-success' : 'bg-secondary' }} px-3 py-2 shadow-sm fs-6">
                                        <i class="bi {{ $post->availability === 'available' ? 'bi-check-circle-fill' : 'bi-x-circle-fill' }} me-1"></i>
                                        {{ $post->availability === 'available' ? 'Còn phòng' : 'Hết phòng' }}
                                    </span>
                                    @if($post->isVip())
                                        {!! $post->vip_badge !!}
                                    @else
                                        <span class="badge rounded-pill bg-white text-dark shadow-sm px-3 py-2 border fs-6">
                                            <i class="bi bi-patch-check-fill text-primary me-1"></i>Tin đã duyệt
                                        </span>
                                    @endif
                                </div>

                                <!-- BADGES GÓC TRÊN PHẢI: BỘ ĐẾM ẢNH & NÚT PHÓNG TO -->
                                <div class="position-absolute top-0 end-0 m-3 d-flex gap-2 z-2">
                                    <button type="button" 
                                            class="btn btn-dark bg-dark bg-opacity-75 text-white rounded-pill px-3 py-2 border-0 shadow-sm d-flex align-items-center gap-2 small fw-medium"
                                            onclick="openGalleryModal(currentGalleryIdx)"
                                            title="Xem toàn màn hình">
                                        <i class="bi bi-camera-fill text-warning"></i>
                                        <span id="galleryCounterText">1 / {{ $galleryCount }} ảnh</span>
                                        <i class="bi bi-arrows-fullscreen ms-1"></i>
                                    </button>
                                </div>

                                <!-- MŨI TÊN PREV / NEXT TRÊN ẢNH CHÍNH (NẾU CÓ NHIỀU HƠN 1 ẢNH) -->
                                @if($galleryCount > 1)
                                    <button type="button" 
                                            class="btn btn-light rounded-circle shadow position-absolute top-50 start-0 translate-middle-y ms-3 d-flex align-items-center justify-content-center gallery-nav-btn z-2" 
                                            style="width:42px;height:42px;border:none;opacity:0.85;"
                                            onclick="prevGalleryImage(event)" 
                                            aria-label="Ảnh trước">
                                        <i class="bi bi-chevron-left fs-5"></i>
                                    </button>
                                    <button type="button" 
                                            class="btn btn-light rounded-circle shadow position-absolute top-50 end-0 translate-middle-y me-3 d-flex align-items-center justify-content-center gallery-nav-btn z-2" 
                                            style="width:42px;height:42px;border:none;opacity:0.85;"
                                            onclick="nextGalleryImage(event)" 
                                            aria-label="Ảnh tiếp theo">
                                        <i class="bi bi-chevron-right fs-5"></i>
                                    </button>
                                @endif
                            </div>

                            <!-- THANH THUMBNAILS ALBUM ẢNH CHI TIẾT DƯỚI ẢNH CHÍNH -->
                            @if($galleryCount > 1)
                                <div class="px-3 py-2 bg-light border-top border-bottom">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <div class="small text-muted fw-semibold d-flex align-items-center gap-1">
                                            <i class="bi bi-images text-primary"></i>
                                            <span>Album {{ $galleryCount }} ảnh thực tế</span>
                                            <span class="badge bg-success-subtle text-success border border-success-subtle ms-1" style="font-size:10px">Đủ góc chụp</span>
                                        </div>
                                        <span class="small text-secondary fst-italic">Bấm ảnh để chuyển đổi</span>
                                    </div>
                                    <div class="d-flex gap-2 overflow-x-auto pb-1" id="thumbnailStrip" style="scrollbar-width: thin;">
                                        @foreach($galleryImages as $idx => $img)
                                            <button type="button" 
                                                    class="gallery-thumb-btn flex-shrink-0 border-0 p-0 rounded-3 overflow-hidden position-relative" 
                                                    style="width: 82px; height: 58px; outline: {{ $idx === 0 ? '3px solid #159a9c' : 'none' }}; opacity: {{ $idx === 0 ? '1' : '0.65' }}; transition: all 0.2s; cursor: pointer;"
                                                    onclick="selectGalleryImage({{ $idx }})"
                                                    data-thumb-index="{{ $idx }}"
                                                    title="Góc chụp {{ $idx + 1 }}">
                                                <img src="{{ asset('storage/' . $img) }}" class="w-100 h-100" style="object-fit: cover;" alt="Góc chụp {{ $idx + 1 }}">
                                                @if($idx === 0)
                                                    <span class="badge bg-primary position-absolute bottom-0 start-0 m-1 px-1 py-0" style="font-size: 8px;">Bìa</span>
                                                @else
                                                    <span class="badge bg-dark bg-opacity-75 text-white position-absolute bottom-0 start-0 m-1 px-1 py-0" style="font-size: 8px;">#{{ $idx + 1 }}</span>
                                                @endif
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @else
                            <div class="d-flex align-items-center justify-content-center bg-light text-secondary" style="height:440px">
                                <i class="bi bi-image fs-1"></i>
                            </div>
                        @endif

                        @if($post->isVip())
                            @php
                                $bannerConfig = match((int)$post->vip_level) {
                                    3 => [
                                        'bg' => 'linear-gradient(135deg, #f0fdfa 0%, #e0f2fe 100%)',
                                        'border' => '#14b8a6',
                                        'icon' => 'bi-stars text-teal',
                                        'title' => 'PHÒNG TUYỂN CHỌN CAO CẤP',
                                        'sub' => 'Đã được NhaTroTot thẩm định kỹ càng về hình ảnh, tiện nghi và mức giá',
                                        'tag' => 'bg-teal',
                                        'tagText' => 'Tuyển Chọn'
                                    ],
                                    2 => [
                                        'bg' => 'linear-gradient(135deg, #fffcf0 0%, #fef3c7 100%)',
                                        'border' => '#f59e0b',
                                        'icon' => 'bi-fire text-warning',
                                        'title' => 'PHÒNG ĐANG ĐƯỢC QUAN TÂM',
                                        'sub' => 'Lượt tìm kiếm và tương tác cao, chủ trọ phản hồi nhanh chóng',
                                        'tag' => 'bg-warning text-dark',
                                        'tagText' => 'Nổi Bật'
                                    ],
                                    1 => [
                                        'bg' => '#f8fafc',
                                        'border' => '#94a3b8',
                                        'icon' => 'bi-shield-check text-primary',
                                        'title' => 'PHÒNG ĐÃ THẨM ĐỊNH',
                                        'sub' => 'Thông tin phòng và chủ nhà minh bạch, xác thực trên hệ thống',
                                        'tag' => 'bg-secondary',
                                        'tagText' => 'Đã Thẩm Định'
                                    ],
                                    default => null
                                };
                            @endphp
                            @if($bannerConfig)
                                <div class="px-4 py-2 d-flex align-items-center justify-content-between flex-wrap gap-2" style="background: {{ $bannerConfig['bg'] }}; border-bottom: 2px solid {{ $bannerConfig['border'] }};">
                                    <div class="d-flex align-items-center gap-2 small">
                                        <i class="bi {{ $bannerConfig['icon'] }} fs-5"></i>
                                        <div>
                                            <strong class="text-dark">{{ $bannerConfig['title'] }}</strong>
                                            <span class="text-muted d-none d-md-inline ms-1">• {{ $bannerConfig['sub'] }}</span>
                                        </div>
                                    </div>
                                    <span class="badge {{ $bannerConfig['tag'] }} text-white rounded-pill px-3 py-1 fw-bold">{{ $bannerConfig['tagText'] }}</span>
                                </div>
                            @endif
                        @endif

                        <div class="p-4">
                            <!-- THANH TIÊU ĐỀ & YÊU THÍCH -->
                            <div class="d-flex justify-content-between align-items-start gap-3">
                                <div>
                                    <h1 class="h3 fw-bold text-dark mb-2">{{ $post->title }}</h1>
                                    <p class="text-secondary mb-0">
                                        <i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $post->address }}
                                    </p>
                                </div>
                                <button class="btn btn-outline-danger rounded-circle btn-heart-box flex-shrink-0" data-room-id="{{ $post->id }}" aria-label="Thêm vào yêu thích" title="Lưu phòng yêu thích" onclick="toggleFavorite('{{ $post->id }}', this, event)">
                                    <i class="bi bi-heart"></i>
                                </button>
                            </div>

                            <!-- GIÁ THUÊ & TIỀN CỌC NỔI BẬT -->
                            <div class="d-flex flex-wrap align-items-baseline gap-3 mt-3 pt-3 border-top">
                                <div>
                                    <span class="display-6 fw-bold" style="color:#159a9c">{{ number_format($priceNum, 0, ',', '.') }}đ</span>
                                    <span class="text-muted fs-6 fw-normal">/ tháng</span>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-light text-dark border py-2 px-3 fw-medium">
                                        <i class="bi bi-shield-lock-fill text-warning me-1"></i>Đặt cọc: {{ $depositFmt }}
                                    </span>
                                    @if($distance !== null)
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle py-2 px-3 fw-medium">
                                            <i class="bi bi-cursor-fill text-danger me-1"></i>Cách bạn {{ $distance }} km
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- CÁC CHỈ SỐ NHANH (QUICK HIGHLIGHTS) -->
                            <div class="d-flex flex-wrap gap-2 mt-3 pt-2">
                                <span class="highlight-chip"><i class="bi bi-aspect-ratio-fill"></i>{{ $post->area ? $post->area.' m²' : '22.00 m²' }}</span>
                                <span class="highlight-chip"><i class="bi bi-grid-fill"></i>{{ $post->category?->name ?? 'Phòng trọ' }}</span>
                                <span class="highlight-chip"><i class="bi bi-people-fill"></i>1 - 3 người</span>
                                <span class="highlight-chip"><i class="bi bi-clock-history"></i>Giờ tự do 24/7</span>
                                <span class="highlight-chip"><i class="bi bi-fingerprint"></i>Khóa vân tay</span>
                                <span class="highlight-chip"><i class="bi bi-shield-check"></i>Không chung chủ</span>
                            </div>

                            <!-- TIỆN ÍCH & TRANG THIẾT BỊ CÓ SẴN (CHECKLIST) -->
                            <div class="mt-4 pt-4 border-top">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h3 class="h5 fw-bold mb-0 text-dark">
                                        <i class="bi bi-stars text-warning me-2"></i>Tiện ích & Trang thiết bị có sẵn
                                    </h3>
                                    <small class="text-muted"><i class="bi bi-check2-all text-success me-1"></i>Đầy đủ thiết bị</small>
                                </div>
                                <div class="row g-2">
                                    @foreach($amenitiesList as $amenity)
                                        <div class="col-6 col-md-6">
                                            <div class="amenity-pill">
                                                <div class="amenity-icon-box" style="background:{{ $amenity['bg'] }};color:{{ $amenity['color'] }}">
                                                    <i class="bi {{ $amenity['icon'] }}"></i>
                                                </div>
                                                <div class="overflow-hidden">
                                                    <div class="fw-semibold text-dark small text-truncate">{{ $amenity['name'] }}</div>
                                                    <div class="text-muted" style="font-size:0.75rem">{{ $amenity['desc'] }}</div>
                                                </div>
                                                <i class="bi bi-check-circle-fill text-success ms-auto flex-shrink-0" style="font-size:0.95rem"></i>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- MÔ TẢ CHI TIẾT THEO CẤU TRÚC RÕ RÀNG -->
                            <div class="mt-4 pt-4 border-top">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h3 class="h5 fw-bold mb-0 text-dark">
                                        <i class="bi bi-file-earmark-text-fill text-teal me-2"></i>Mô tả chi tiết phòng trọ
                                    </h3>
                                    <span class="badge bg-light text-secondary border px-3 py-1">Thông tin xác thực</span>
                                </div>

                                @if(!empty($sections))
                                    @foreach($sections as $sec)
                                        @php
                                            $secTitle = $sec['title'];
                                            $cardBorderColor = '#159a9c';
                                            $secIcon = 'bi-info-circle-fill';
                                            $secBg = '#f0fdfa';
                                            $secTextColor = '#0f766e';

                                            if (mb_stripos($secTitle, 'TỔNG QUAN') !== false || mb_stripos($secTitle, 'KHÔNG GIAN') !== false) {
                                                $cardBorderColor = '#0284c7';
                                                $secIcon = 'bi-house-door-fill';
                                                $secBg = '#f0f9ff';
                                                $secTextColor = '#0369a1';
                                            } elseif (mb_stripos($secTitle, 'VỊ TRÍ') !== false || mb_stripos($secTitle, 'KẾT NỐI') !== false) {
                                                $cardBorderColor = '#ef4444';
                                                $secIcon = 'bi-geo-alt-fill';
                                                $secBg = '#fef2f2';
                                                $secTextColor = '#b91c1c';
                                            } elseif (mb_stripos($secTitle, 'CHI PHÍ') !== false) {
                                                $cardBorderColor = '#10b981';
                                                $secIcon = 'bi-wallet2';
                                                $secBg = '#ecfdf5';
                                                $secTextColor = '#047857';
                                            } elseif (mb_stripos($secTitle, 'AN NINH') !== false || mb_stripos($secTitle, 'NỘI QUY') !== false) {
                                                $cardBorderColor = '#f59e0b';
                                                $secIcon = 'bi-shield-check';
                                                $secBg = '#fffbeb';
                                                $secTextColor = '#b45309';
                                            }
                                        @endphp
                                        <div class="desc-card" style="border-left: 4px solid {{ $cardBorderColor }};">
                                            <div class="desc-card-header" style="background:{{ $secBg }};color:{{ $secTextColor }}">
                                                <i class="bi {{ $secIcon }} fs-5"></i>
                                                <span>{{ $secTitle }}</span>
                                            </div>
                                            <div class="desc-card-body">
                                                @foreach($sec['items'] as $item)
                                                    @php
                                                        $cleanItem = ltrim($item, "-•* \t");
                                                        $colonParts = explode(':', $cleanItem, 2);
                                                    @endphp
                                                    <div class="desc-bullet-row">
                                                        <i class="bi bi-check2-circle text-teal flex-shrink-0 mt-1" style="font-size:0.95rem"></i>
                                                        <div>
                                                            @if(count($colonParts) === 2)
                                                                <strong class="text-dark">{{ trim($colonParts[0]) }}:</strong>
                                                                <span>{{ trim($colonParts[1]) }}</span>
                                                            @else
                                                                <span>{{ $cleanItem }}</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="p-3 bg-light rounded-3 text-secondary lh-lg" style="white-space:pre-line">
                                        {{ $post->description ?: 'Chủ trọ chưa cập nhật mô tả chi tiết cho phòng trọ này.' }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CỘT PHẢI: BẢNG THÔNG SỐ BENTO, BẢN ĐỒ & THÔNG TIN CHỦ TRỌ -->
                <div class="col-lg-5">
                    <!-- BẢNG THÔNG SỐ PHÒNG TRỌ (BENTO GRID) -->
                    <div class="bg-white rounded-4 shadow-sm p-4 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                            <div>
                                <h2 class="h5 fw-bold mb-0 text-dark">
                                    <i class="bi bi-sliders2 text-teal me-2"></i>Thông số phòng trọ
                                </h2>
                                <small class="text-muted">Thông tin niêm yết chính xác</small>
                            </div>
                            <span class="badge bg-teal-subtle text-teal border-teal-subtle border rounded-pill px-3 py-1">Chi tiết</span>
                        </div>

                        <div class="bento-spec-grid">
                            <!-- Diện tích -->
                            <div class="spec-item">
                                <div class="spec-icon-wrap bg-primary-subtle text-primary">
                                    <i class="bi bi-aspect-ratio"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block" style="font-size:0.75rem">Diện tích</small>
                                    <div class="fw-bold text-dark fs-6">{{ $post->area ? $post->area.' m²' : '22.00 m²' }}</div>
                                </div>
                            </div>

                            <!-- Loại phòng -->
                            <div class="spec-item">
                                <div class="spec-icon-wrap bg-info-subtle text-info">
                                    <i class="bi bi-grid"></i>
                                </div>
                                <div class="overflow-hidden">
                                    <small class="text-muted d-block" style="font-size:0.75rem">Loại phòng</small>
                                    <div class="fw-bold text-dark fs-6 text-truncate">{{ $post->category?->name ?? 'Phòng trọ' }}</div>
                                </div>
                            </div>

                            <!-- Giá thuê niêm yết -->
                            <div class="spec-item">
                                <div class="spec-icon-wrap bg-teal-subtle text-teal">
                                    <i class="bi bi-cash-stack"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block" style="font-size:0.75rem">Giá thuê</small>
                                    <div class="fw-bold text-teal fs-6">{{ number_format($priceNum, 0, ',', '.') }}đ<small class="text-muted fw-normal">/th</small></div>
                                </div>
                            </div>

                            <!-- Tiền đặt cọc -->
                            <div class="spec-item">
                                <div class="spec-icon-wrap bg-warning-subtle text-warning">
                                    <i class="bi bi-shield-lock"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block" style="font-size:0.75rem">Tiền đặt cọc</small>
                                    <div class="fw-bold text-dark fs-6">{{ number_format($priceNum, 0, ',', '.') }}đ</div>
                                    <small class="text-muted" style="font-size:0.7rem">1 tháng tiền phòng</small>
                                </div>
                            </div>

                            <!-- Tiền điện -->
                            <div class="spec-item">
                                <div class="spec-icon-wrap bg-warning-subtle text-warning">
                                    <i class="bi bi-lightning-charge-fill"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block" style="font-size:0.75rem">Tiền điện</small>
                                    <div class="fw-bold text-dark fs-6">3.500đ <small class="text-muted fw-normal">/ kWh</small></div>
                                    <small class="text-muted" style="font-size:0.7rem">Đồng hồ riêng từng phòng</small>
                                </div>
                            </div>

                            <!-- Tiền nước -->
                            <div class="spec-item">
                                <div class="spec-icon-wrap bg-primary-subtle text-primary">
                                    <i class="bi bi-droplet-fill"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block" style="font-size:0.75rem">Tiền nước máy</small>
                                    <div class="fw-bold text-dark fs-6">20.000đ <small class="text-muted fw-normal">/ m³</small></div>
                                    <small class="text-muted" style="font-size:0.7rem">Nước thủy cục sạch sẽ</small>
                                </div>
                            </div>

                            <!-- Wifi / Internet -->
                            <div class="spec-item">
                                <div class="spec-icon-wrap bg-success-subtle text-success">
                                    <i class="bi bi-wifi"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block" style="font-size:0.75rem">Internet / Wifi</small>
                                    <div class="fw-bold text-success fs-6">Miễn phí</div>
                                    <small class="text-muted" style="font-size:0.7rem">Cáp quang từng tầng</small>
                                </div>
                            </div>

                            <!-- Giữ xe máy -->
                            <div class="spec-item">
                                <div class="spec-icon-wrap bg-secondary-subtle text-secondary">
                                    <i class="bi bi-bicycle"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block" style="font-size:0.75rem">Chỗ để xe máy</small>
                                    <div class="fw-bold text-success fs-6">Miễn phí</div>
                                    <small class="text-muted" style="font-size:0.7rem">Tầng trệt có camera</small>
                                </div>
                            </div>

                            <!-- Sức chứa -->
                            <div class="spec-item">
                                <div class="spec-icon-wrap bg-light text-dark border">
                                    <i class="bi bi-people-fill"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block" style="font-size:0.75rem">Sức chứa tối đa</small>
                                    <div class="fw-bold text-dark fs-6">2 - 3 người</div>
                                    <small class="text-muted" style="font-size:0.7rem">Phù hợp sv / người đi làm</small>
                                </div>
                            </div>

                            <!-- Tình trạng phòng -->
                            <div class="spec-item">
                                <div class="spec-icon-wrap {{ $post->availability === 'available' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                                    <i class="bi {{ $post->availability === 'available' ? 'bi-door-open-fill' : 'bi-door-closed-fill' }}"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block" style="font-size:0.75rem">Tình trạng</small>
                                    <div class="fw-bold fs-6 {{ $post->availability === 'available' ? 'text-success' : 'text-danger' }}">
                                        {{ $post->availability === 'available' ? 'Còn trống' : 'Đã thuê' }}
                                    </div>
                                    <small class="text-muted" style="font-size:0.7rem">Vào ở ngay trong ngày</small>
                                </div>
                            </div>
                        </div>

                        <!-- Giờ giấc & An ninh (Full width) -->
                        <div class="mt-3 p-3 rounded-3 border bg-light">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-clock-history text-teal fs-5"></i>
                                    <div>
                                        <small class="text-muted d-block" style="font-size:0.75rem">Giờ giấc & Quản lý</small>
                                        <strong class="text-dark">Tự do 24/7 • Không chung chủ</strong>
                                    </div>
                                </div>
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1"><i class="bi bi-check2"></i> Khóa vân tay</span>
                            </div>
                        </div>

                        <!-- Địa chỉ chi tiết -->
                        <div class="mt-3 p-3 rounded-3 border bg-light">
                            <div class="d-flex align-items-start gap-2">
                                <i class="bi bi-geo-alt-fill text-danger fs-5 mt-1 flex-shrink-0"></i>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-secondary fw-semibold">Địa chỉ phòng trọ</small>
                                        @if($post->is_approximate_location)
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle" style="font-size:0.7rem">
                                                <i class="bi bi-shield-lock me-1"></i>Bảo vệ riêng tư (~250m)
                                            </span>
                                        @else
                                            <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size:0.7rem">
                                                <i class="bi bi-check-circle me-1"></i>Địa chỉ chính xác
                                            </span>
                                        @endif
                                    </div>
                                    <strong class="text-dark d-block mt-1">{{ $post->address }}</strong>

                                    @if($post->landmark_note)
                                        <div class="mt-2 p-2 bg-white rounded-2 border border-info-subtle small text-secondary">
                                            <i class="bi bi-signpost-split-fill text-info me-1"></i>
                                            <strong>Chỉ dẫn nhận diện / hẻm:</strong> {{ $post->landmark_note }}
                                        </div>
                                    @endif

                                    @if($post->is_approximate_location)
                                        <small class="text-muted d-block mt-2" style="font-size:0.75rem">
                                            <i class="bi bi-info-circle me-1"></i>Chủ nhà chọn chế độ bảo vệ riêng tư. Vị trí trên bản đồ là bán kính xấp xỉ ~250m. Bạn vui lòng nhắn tin trao đổi với chủ trọ để nhận số nhà cụ thể nhé!
                                        </small>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Tiện ích & Trường ĐH lân cận (Auto-computed) -->
                        @php $nearby = $post->nearby_landmarks; @endphp
                        @if(!empty($nearby))
                            <div class="mt-3 p-3 rounded-3 border bg-white shadow-xs">
                                <small class="text-secondary fw-semibold d-block mb-2">
                                    <i class="bi bi-compass text-primary me-1"></i>Tiện ích &amp; Trường ĐH gần nhất:
                                </small>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($nearby as $item)
                                        <span class="badge bg-light text-dark border px-2 py-1 rounded-pill small fw-normal">
                                            🎓 <strong>{{ $item['name'] }}</strong>: <span class="text-primary fw-semibold">{{ $item['distance_label'] }}</span>
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Mini Map Leaflet -->
                        @if($post->latitude && $post->longitude)
                            <div class="mt-3 pt-3 border-top">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <small class="text-secondary fw-semibold">
                                        <i class="bi bi-map-fill text-teal me-1"></i>{{ $post->is_approximate_location ? 'Khu vực phòng trên bản đồ số' : 'Vị trí phòng trên bản đồ số' }}
                                    </small>
                                    <a href="https://www.google.com/maps/dir/?api=1&destination={{ $post->latitude }},{{ $post->longitude }}" target="_blank" class="text-teal text-decoration-none small fw-semibold">
                                        <i class="bi bi-compass-fill me-1"></i>Chỉ đường Google Maps
                                    </a>
                                </div>
                                <div id="roomMiniMap" style="height:230px;border-radius:12px;overflow:hidden" class="border shadow-sm"></div>
                                <div class="d-flex align-items-center justify-content-between mt-2 px-1">
                                    <small class="text-muted" style="font-size:0.75rem">
                                        <i class="bi bi-info-circle me-1"></i>{{ $post->is_approximate_location ? 'Vòng tròn bán kính 250m bảo vệ quyền riêng tư' : 'Ghim chính xác vị trí phòng' }}
                                    </small>
                                    <small class="text-muted" style="font-size:0.75rem">
                                        {{ round($post->latitude, 4) }}, {{ round($post->longitude, 4) }}
                                    </small>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- THÔNG TIN CHỦ CHO THUÊ -->
                    <div class="bg-white rounded-4 shadow-sm p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                            <h2 class="h5 fw-bold mb-0 text-dark">Thông tin Chủ cho thuê</h2>
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1"><i class="bi bi-check-circle-fill me-1"></i>Đã xác minh</span>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <span class="rounded-circle d-grid bg-info-subtle text-info shadow-sm" style="width:54px;height:54px;place-items:center;font-size:1.5rem">
                                <i class="bi bi-person-fill"></i>
                            </span>
                            <div>
                                <strong class="fs-6 text-dark d-block">{{ $post->user?->name ?? 'Chủ trọ NhaTroTot' }}</strong>
                                <small class="text-secondary d-block">{{ $post->user?->email }}</small>
                                <div class="d-flex align-items-center gap-2 mt-1 flex-wrap">
                                    <span class="badge bg-light text-dark border">
                                        <i class="bi bi-shield-check text-success me-1"></i>Điểm uy tín: {{ $post->user?->reputation_score ?? 80 }}/100
                                    </span>
                                    <span class="badge bg-light text-muted border">
                                        <i class="bi bi-chat-dots-fill text-primary me-1"></i>Phản hồi: ~100%
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- NÚT NHẮN TIN TRỰC TIẾP -->
                        <button type="button" class="btn w-100 mt-4 rounded-pill py-3 btn-chat-primary" id="btnStartChat">
                            <i class="bi bi-chat-dots-fill me-2 fs-5 align-middle"></i>
                            <span class="align-middle">Nhắn tin trao đổi ngay với chủ trọ</span>
                        </button>

                        <div class="mt-3 p-3 bg-light rounded-3 small text-muted border">
                            <div class="d-flex align-items-start gap-2">
                                <i class="bi bi-shield-exclamation text-warning fs-5 flex-shrink-0"></i>
                                <div>
                                    <strong class="text-dark">Mẹo an toàn từ NhaTroTot:</strong>
                                    <p class="mb-0 mt-1">Mọi trao đổi đều được lưu vết trong hệ thống để bảo vệ người thuê. <strong>Tuyệt đối không chuyển tiền cọc</strong> khi chưa trực tiếp đến xem phòng thực tế!</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- MODAL BÁO CÁO TIN GIẢ / PHÒNG ẢO -->
    <div class="modal fade" id="reportModal" tabindex="-1" aria-labelledby="reportModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold text-danger" id="reportModalLabel"><i class="bi bi-shield-exclamation me-1"></i>Báo cáo tin phòng vi phạm</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <form action="{{ route('room.report', $post) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="alert alert-info py-2 px-3 small border-0 bg-info-subtle text-dark rounded-3 mb-3">
                            <i class="bi bi-shield-check text-primary me-1"></i>
                            <strong>Cơ chế kiểm duyệt công bằng:</strong> Để chống dìm hàng, báo cáo từ người đã <strong>nhắn tin/tương tác thực tế</strong> với chủ trọ sẽ có độ tin cậy cao nhất. Báo cáo khống sẽ bị trừ điểm uy tín tài khoản.
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Lý do báo cáo vi phạm <span class="text-danger">*</span></label>
                            <select class="form-select" name="reason" required>
                                <option value="scam_deposit">⚠️ Có dấu hiệu lừa đảo / ép chuyển khoản đặt cọc</option>
                                <option value="fake_price">💸 Giá ảo (thực tế đắt hơn nhiều so với giá đăng)</option>
                                <option value="non_existent">🏚️ Phòng ảo / Địa chỉ không có thật hoặc đã hết lâu rồi</option>
                                <option value="misleading_photos">🖼️ Hình ảnh giả mạo (phòng thực tế khác ảnh)</option>
                                <option value="unreachable_phone">📵 Số điện thoại không liên lạc được / spam</option>
                                <option value="other">❓ Lý do vi phạm khác</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Mô tả chi tiết sự việc</label>
                            <textarea class="form-control" name="description" rows="3" placeholder="Ví dụ: Mình gọi điện chủ trọ báo giá thực tế 5 triệu chứ không phải 2 triệu như đăng tin..."></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Ảnh chụp bằng chứng <small class="text-muted fw-normal">(Tin nhắn, biên lai, v.v. - Không bắt buộc)</small></label>
                            <input type="file" name="proof_image" class="form-control" accept="image/*">
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 pt-0">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-danger rounded-pill px-4">Gửi báo cáo ngay</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js"></script>
    <script src="{{ asset('js/favorites.js') }}?v={{ filemtime(public_path('js/favorites.js')) }}"></script>
    <script>
        @if($post->latitude && $post->longitude)
        document.addEventListener('DOMContentLoaded', function() {
            const roomLat = {{ (float)$post->latitude }};
            const roomLng = {{ (float)$post->longitude }};
            const mapEl = document.getElementById('roomMiniMap');
            if (mapEl) {
                const miniMap = L.map('roomMiniMap', {
                    center: [roomLat, roomLng],
                    zoom: 15,
                    zoomControl: false,
                    attributionControl: false
                });

                L.control.zoom({ position: 'bottomright' }).addTo(miniMap);

                // Bản đồ đường phố Google Maps tiếng Việt sắc nét, tải tức thì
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

                streetLayer.addTo(miniMap);

                L.control.layers({
                    '🗺️ Bản đồ': streetLayer,
                    '🛰️ Vệ tinh': satLayer
                }, null, { position: 'topright' }).addTo(miniMap);

                const isApprox = {{ $post->is_approximate_location ? 'true' : 'false' }};

                if (isApprox) {
                    // Chế độ bảo vệ riêng tư: Vẽ vòng tròn bán kính 250m mờ thay vì ghim chuẩn xác
                    L.circle([roomLat, roomLng], {
                        radius: 250,
                        color: '#2563eb',
                        fillColor: '#3b82f6',
                        fillOpacity: 0.25,
                        weight: 2,
                        dashArray: '5, 5'
                    }).addTo(miniMap)
                    .bindPopup('<strong>Khu vực phòng trọ (Bán kính ~250m)</strong><br><small class="text-muted">Chủ trọ bảo vệ quyền riêng tư. Liên hệ để nhận số nhà cụ thể.</small>')
                    .openPopup();
                } else {
                    const customMarker = L.divIcon({
                        className: 'room-mini-marker',
                        html: '<div style="background:#159a9c;color:#fff;width:34px;height:34px;border-radius:50%;display:flex;align-items:center;justify-content:center;border:3px solid #fff;box-shadow:0 3px 12px rgba(0,0,0,0.3)"><i class="bi bi-house-door-fill" style="font-size:16px"></i></div>',
                        iconSize: [34, 34],
                        iconAnchor: [17, 17]
                    });

                    L.marker([roomLat, roomLng], { icon: customMarker }).addTo(miniMap)
                        .bindPopup('<strong>{{ addslashes($post->title) }}</strong><br><small>{{ addslashes($post->address) }}</small>')
                        .openPopup();

                    // Vòng tròn bán kính 500m tiện ích xung quanh
                    L.circle([roomLat, roomLng], {
                        radius: 500,
                        color: '#159a9c',
                        fillColor: '#159a9c',
                        fillOpacity: 0.12,
                        weight: 1.5
                    }).addTo(miniMap);
                }

                setTimeout(() => miniMap.invalidateSize(), 150);
                setTimeout(() => miniMap.invalidateSize(), 500);
                setTimeout(() => miniMap.invalidateSize(), 1500);
            }
        });
        @endif

        document.getElementById('btnStartChat').addEventListener('click', function() {
            @guest
                alert('Vui lòng đăng nhập tài lòng người thuê để nhắn tin với chủ trọ!');
                const loginModal = new bootstrap.Modal(document.getElementById('authModal'));
                loginModal.show();
            @else
                fetch('/api/chat/start/{{ $post->id }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.conversation_id) {
                        window.location.href = '/tin-nhan?conv=' + data.conversation_id;
                    } else if (data.error) {
                        alert(data.error);
                    }
                })
                .catch(err => {
                    window.location.href = '/tin-nhan';
                });
            @endguest
        });

        // HỆ THỐNG XEM ALBUM ẢNH CHI TIẾT
        const roomGalleryImages = @json(array_map(fn($img) => asset('storage/' . $img), $galleryImages));
        let currentGalleryIdx = 0;

        function selectGalleryImage(idx) {
            if (idx < 0 || idx >= roomGalleryImages.length) return;
            currentGalleryIdx = idx;
            const mainImg = document.getElementById('mainGalleryImage');
            if (mainImg) {
                mainImg.style.opacity = '0.35';
                setTimeout(() => {
                    mainImg.src = roomGalleryImages[idx];
                    mainImg.style.opacity = '1';
                }, 100);
            }
            const counter = document.getElementById('galleryCounterText');
            if (counter) counter.textContent = (idx + 1) + ' / ' + roomGalleryImages.length + ' ảnh';

            document.querySelectorAll('.gallery-thumb-btn').forEach((btn, i) => {
                if (i === idx) {
                    btn.style.outline = '3px solid #159a9c';
                    btn.style.opacity = '1';
                    btn.scrollIntoView({ behavior: 'smooth', inline: 'nearest', block: 'nearest' });
                } else {
                    btn.style.outline = 'none';
                    btn.style.opacity = '0.65';
                }
            });
        }

        function nextGalleryImage(e) {
            if (e) e.stopPropagation();
            if (roomGalleryImages.length <= 1) return;
            selectGalleryImage((currentGalleryIdx + 1) % roomGalleryImages.length);
        }

        function prevGalleryImage(e) {
            if (e) e.stopPropagation();
            if (roomGalleryImages.length <= 1) return;
            selectGalleryImage((currentGalleryIdx - 1 + roomGalleryImages.length) % roomGalleryImages.length);
        }

        function openGalleryModal(idx) {
            if (!roomGalleryImages.length) return;
            currentGalleryIdx = idx;
            updateModalGallery();
            const modalEl = document.getElementById('galleryModal');
            if (modalEl) {
                const modal = new bootstrap.Modal(modalEl);
                modal.show();
            }
        }

        function updateModalGallery() {
            const modalImg = document.getElementById('modalGalleryImg');
            const counterBadge = document.getElementById('modalCounterBadge');
            if (modalImg) modalImg.src = roomGalleryImages[currentGalleryIdx];
            if (counterBadge) counterBadge.textContent = 'Ảnh ' + (currentGalleryIdx + 1) + ' / ' + roomGalleryImages.length;
        }

        function nextModalGalleryImage() {
            if (roomGalleryImages.length <= 1) return;
            currentGalleryIdx = (currentGalleryIdx + 1) % roomGalleryImages.length;
            updateModalGallery();
            selectGalleryImage(currentGalleryIdx);
        }

        function prevModalGalleryImage() {
            if (roomGalleryImages.length <= 1) return;
            currentGalleryIdx = (currentGalleryIdx - 1 + roomGalleryImages.length) % roomGalleryImages.length;
            updateModalGallery();
            selectGalleryImage(currentGalleryIdx);
        }

        // Bàn phím điều hướng ảnh
        document.addEventListener('keydown', function(e) {
            const modalEl = document.getElementById('galleryModal');
            const isModalOpen = modalEl && modalEl.classList.contains('show');
            if (e.key === 'ArrowRight') {
                if (isModalOpen) nextModalGalleryImage();
                else nextGalleryImage();
            } else if (e.key === 'ArrowLeft') {
                if (isModalOpen) prevModalGalleryImage();
                else prevGalleryImage();
            }
        });
    </script>

    <!-- MODAL XEM ALBUM ẢNH PHÓNG TO TOÀN MÀN HÌNH -->
    <div class="modal fade" id="galleryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content bg-dark border-0 rounded-4 overflow-hidden shadow-lg">
                <div class="modal-header border-0 bg-transparent text-white p-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-primary rounded-pill px-3 py-2 fw-medium" id="modalCounterBadge">Ảnh 1 / {{ $galleryCount }}</span>
                        <span class="text-white-50 small d-none d-md-inline">{{ $post->title }}</span>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0 position-relative text-center d-flex align-items-center justify-content-center" style="min-height: 500px; max-height: 82vh; background: #000;">
                    <img id="modalGalleryImg" src="" class="img-fluid" style="max-height: 82vh; object-fit: contain; user-select: none;" alt="Ảnh phóng to phòng trọ">
                    @if($galleryCount > 1)
                        <button type="button" class="btn btn-dark bg-opacity-75 text-white rounded-circle position-absolute top-50 start-0 translate-middle-y ms-3 p-3 border-0" onclick="prevModalGalleryImage()" aria-label="Ảnh trước">
                            <i class="bi bi-chevron-left fs-4"></i>
                        </button>
                        <button type="button" class="btn btn-dark bg-opacity-75 text-white rounded-circle position-absolute top-50 end-0 translate-middle-y me-3 p-3 border-0" onclick="nextModalGalleryImage()" aria-label="Ảnh tiếp theo">
                            <i class="bi bi-chevron-right fs-4"></i>
                        </button>
                    @endif
                </div>
                <div class="modal-footer border-0 bg-black bg-opacity-50 py-2 px-3 justify-content-between text-white-50 small">
                    <span><i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $post->address }}</span>
                    <span>Dùng phím mũi tên ← → để chuyển ảnh</span>
                </div>
            </div>
        </div>
    </div>

    @include('partials.ai-assistant-widget')
</body>
</html>