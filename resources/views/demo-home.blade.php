<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NhaTroTot - Nền tảng Tìm kiếm Phòng trọ & Nhà trọ Thông minh TP.HCM</title>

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
        }

        /* Banner demo thông báo */
        .demo-announcement-bar {
            background: linear-gradient(90deg, #002333 0%, #159a9c 100%);
            color: #e2e8f0;
            font-size: 0.82rem;
            padding: 7px 16px;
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

        /* Header nâng cấp */
        .header {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        }
        .logo span {
            color: var(--primary-color) !important;
        }
        .menu a.active {
            color: var(--primary-color) !important;
            border-bottom: 2px solid var(--primary-color) !important;
        }

        /* ================= 🌟 1. HERO SECTION ================= */
        .modern-hero {
            position: relative;
            background: radial-gradient(circle at 80% 20%, rgba(21, 154, 156, 0.12) 0%, rgba(248, 250, 252, 0) 60%),
                        linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
            padding: 50px 0 70px;
            border-bottom: 1px solid #e2e8f0;
        }

        .hero-badge-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--primary-light);
            border: 1px solid var(--primary-border);
            color: var(--primary-color);
            padding: 6px 14px;
            border-radius: 50rem;
            font-size: 0.82rem;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .hero-headline {
            font-size: 2.85rem;
            font-weight: 800;
            line-height: 1.22;
            color: #0f172a;
            letter-spacing: -0.5px;
            margin-bottom: 16px;
        }
        .hero-headline .text-gradient {
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-desc {
            font-size: 1.05rem;
            color: #64748b;
            line-height: 1.6;
            margin-bottom: 28px;
            max-width: 580px;
        }

        /* ================= 🌟 1. HERO SECTION (AI-FIRST CENTERED) ================= */
        .modern-hero {
            position: relative;
            background: radial-gradient(circle at 50% 15%, rgba(21, 154, 156, 0.12) 0%, rgba(248, 250, 252, 0) 65%),
                        linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
            padding: 60px 0 80px;
            border-bottom: 1px solid #e2e8f0;
        }

        .hero-badge-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--primary-light);
            border: 1px solid var(--primary-border);
            color: var(--primary-color);
            padding: 7px 18px;
            border-radius: 50rem;
            font-size: 0.85rem;
            font-weight: 700;
            margin-bottom: 22px;
        }

        .hero-headline {
            font-size: 3.1rem;
            font-weight: 800;
            line-height: 1.22;
            color: #0f172a;
            letter-spacing: -0.6px;
            margin-bottom: 18px;
        }
        @media (max-width: 768px) {
            .hero-headline { font-size: 2.1rem; }
        }
        .hero-headline .text-gradient {
            background: linear-gradient(135deg, #159a9c 0%, #087f81 50%, #4338ca 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-desc {
            font-size: 1.08rem;
            color: #64748b;
            line-height: 1.65;
            margin-bottom: 32px;
            max-width: 680px;
        }

        /* Khung AI Search trung tâm nổi bật phong cách Perplexity / ChatGPT */
        .ai-hero-card {
            background: #ffffff;
            border-radius: 26px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.08), 0 0 0 1px rgba(21, 154, 156, 0.15);
            padding: 24px;
            position: relative;
            z-index: 10;
            transition: box-shadow 0.3s, border-color 0.3s;
        }
        .ai-hero-card:focus-within {
            box-shadow: 0 24px 60px rgba(21, 154, 156, 0.18), 0 0 0 2px var(--primary-color);
        }

        .ai-hero-input-wrapper {
            background: #f8fafc;
            border: 2px solid #e2e8f0;
            border-radius: 20px;
            padding: 16px 20px;
            transition: all 0.25s;
        }
        .ai-hero-input-wrapper:focus-within {
            background: #ffffff;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px var(--primary-light);
        }

        .ai-hero-input-flex {
            display: flex;
            align-items: center;
            gap: 16px;
            width: 100%;
        }

        .ai-hero-icon-pulse {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: linear-gradient(135deg, #159a9c 0%, #4338ca 50%, #ec4899 100%);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            flex-shrink: 0;
            box-shadow: 0 4px 14px rgba(21, 154, 156, 0.35);
        }

        .ai-hero-textarea-box {
            flex: 1 1 auto;
            min-width: 0;
        }

        .ai-hero-textarea {
            width: 100%;
            min-height: 52px;
            border: none;
            outline: none;
            background: transparent;
            font-size: 1.05rem;
            font-weight: 500;
            color: #0f172a;
            resize: none;
            line-height: 1.5;
            font-family: inherit;
            display: block;
        }
        .ai-hero-textarea::placeholder {
            color: #94a3b8;
            font-size: 0.98rem;
        }

        .btn-ai-hero-submit {
            background: linear-gradient(135deg, #159a9c 0%, #6366f1 100%);
            color: #ffffff;
            border: none;
            border-radius: 16px;
            padding: 14px 28px;
            font-weight: 700;
            font-size: 1rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 6px 20px rgba(99, 102, 241, 0.35);
            transition: all 0.25s ease;
            cursor: pointer;
            white-space: nowrap;
            flex: 0 0 auto;
        }
        .btn-ai-hero-submit:hover {
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 10px 28px rgba(99, 102, 241, 0.45);
            color: #ffffff;
        }
        @media (max-width: 768px) {
            .ai-hero-input-flex {
                flex-direction: column;
                align-items: stretch;
            }
            .btn-ai-hero-submit {
                width: 100%;
            }
        }

        /* ================= 🌟 BANNER HÌNH ẢNH CHẠY QUA LẠI ================= */
        .banner-slider-wrapper {
            position: relative;
            margin-top: 40px;
            border-radius: 24px;
            padding: 10px 0 0;
        }
        .banner-slider-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
            padding: 0 8px;
        }
        .banner-slider-title {
            font-size: 0.92rem;
            font-weight: 700;
            color: #334155;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .banner-slider-controls {
            display: flex;
            gap: 8px;
        }
        .btn-slider-arrow {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            color: #475569;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 2px 6px rgba(0,0,0,0.06);
        }
        .btn-slider-arrow:hover {
            background: var(--primary-color);
            color: #ffffff;
            border-color: var(--primary-color);
            transform: scale(1.1);
        }

        .banner-slider-viewport {
            overflow: hidden;
            width: 100%;
            border-radius: 20px;
            position: relative;
            mask-image: linear-gradient(to right, transparent, black 3%, black 97%, transparent);
            -webkit-mask-image: linear-gradient(to right, transparent, black 3%, black 97%, transparent);
        }
        .banner-slider-track {
            display: flex;
            gap: 16px;
            width: max-content;
            animation: slideRoomsBackAndForth 28s ease-in-out infinite alternate;
            padding: 6px 10px 14px;
        }
        .banner-slider-track:hover {
            animation-play-state: paused;
        }
        @keyframes slideRoomsBackAndForth {
            0% { transform: translateX(0); }
            100% { transform: translateX(calc(-100% + 800px)); }
        }

        .banner-room-item {
            width: 230px;
            flex-shrink: 0;
            border-radius: 18px;
            overflow: hidden;
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            box-shadow: 0 4px 16px rgba(0,0,0,0.06);
            transition: transform 0.28s ease, box-shadow 0.28s;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
            display: block;
            text-align: left;
        }
        .banner-room-item:hover {
            transform: translateY(-5px) scale(1.03);
            box-shadow: 0 12px 28px rgba(0,0,0,0.12);
            border-color: var(--primary-color);
            color: inherit;
        }
        .banner-room-img-wrap {
            position: relative;
            width: 100%;
            height: 135px;
            overflow: hidden;
            background: #f1f5f9;
        }
        .banner-room-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }
        .banner-room-item:hover .banner-room-img-wrap img {
            transform: scale(1.08);
        }
        .banner-room-price {
            position: absolute;
            bottom: 8px;
            left: 8px;
            background: rgba(15, 23, 42, 0.9);
            backdrop-filter: blur(6px);
            color: #34d399;
            font-weight: 800;
            font-size: 0.82rem;
            padding: 3px 9px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .banner-room-info {
            padding: 10px 12px;
        }
        .banner-room-title {
            font-size: 0.84rem;
            font-weight: 700;
            color: #0f172a;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            margin-bottom: 3px;
        }
        .banner-room-loc {
            font-size: 0.74rem;
            color: #64748b;
            display: flex;
            align-items: center;
            gap: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .btn-prompt-chip {
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            color: #334155;
            font-size: 0.83rem;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
        }
        .btn-prompt-chip:hover {
            background: var(--primary-light);
            border-color: var(--primary-color);
            color: var(--primary-color);
            transform: translateY(-2px);
        }

        /* ================= 🌟 2. TRUST METRICS ================= */
        .trust-strip-section {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 30px 0;
        }
        .stat-box-item {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 10px;
        }
        .stat-icon-circle {
            width: 52px;
            height: 52px;
            border-radius: 16px;
            background: var(--primary-light);
            color: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            flex-shrink: 0;
        }
        .stat-num {
            font-size: 1.45rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.1;
        }
        .stat-text {
            font-size: 0.84rem;
            color: #64748b;
            margin-top: 2px;
            font-weight: 500;
        }

        /* ================= 🌟 3. SECTIONS CHUNG ================= */
        .section-py {
            padding: 65px 0;
        }
        .section-header-title {
            font-size: 1.85rem;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.3px;
        }
        .section-header-subtitle {
            color: #64748b;
            font-size: 0.95rem;
            margin-top: 4px;
        }

        /* ================= 🌟 4. KHU VỰC HOT (DISTRICTS) ================= */
        .district-card {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            height: 180px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.06);
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            display: block;
        }
        .district-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        .district-card:hover img {
            transform: scale(1.08);
        }
        .district-card-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(15, 23, 42, 0.1) 0%, rgba(15, 23, 42, 0.85) 100%);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 16px;
            color: #ffffff;
        }
        .district-title {
            font-size: 1.15rem;
            font-weight: 700;
            margin-bottom: 2px;
        }
        .district-desc {
            font-size: 0.78rem;
            color: #cbd5e1;
        }

        /* ================= 🌟 5. CỤM TRƯỜNG ĐH (UNIVERSITIES) ================= */
        .campus-pill-card {
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 18px;
            padding: 14px 18px;
            display: flex;
            align-items: center;
            gap: 14px;
            text-decoration: none;
            color: #1e293b;
            box-shadow: 0 2px 8px rgba(0,0,0,0.03);
            transition: all 0.25s ease;
        }
        .campus-pill-card:hover {
            border-color: var(--primary-color);
            background: var(--primary-light);
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(21, 154, 156, 0.15);
            color: var(--primary-color);
        }
        .campus-icon-box {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: #f1f5f9;
            color: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }
        .campus-pill-card:hover .campus-icon-box {
            background: #ffffff;
        }

        /* ================= 🌟 6. MODERN ROOM CARDS ================= */
        .modern-room-card {
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2e8f0;
            transition: all 0.28s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
            height: 100%;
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
            background: rgba(15, 23, 42, 0.88);
            backdrop-filter: blur(8px);
            color: #ffffff;
            font-size: 0.95rem;
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .card-price-badge span {
            color: #6ee7b7;
        }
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

        /* ================= 🌟 7. FEATURE BANNER BẢN ĐỒ ================= */
        .feature-map-banner {
            background: linear-gradient(135deg, #002333 0%, #0a4d5a 50%, #159a9c 100%);
            border-radius: 32px;
            padding: 48px;
            color: #ffffff;
            position: relative;
            overflow: hidden;
        }
        .feature-map-banner::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(21, 154, 156, 0.4) 0%, transparent 70%);
            border-radius: 50%;
        }

        /* ================= 🌟 8. BƯỚC THUÊ PHÒNG ================= */
        .step-item-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 28px 20px;
            border: 1px solid #e2e8f0;
            text-align: center;
            height: 100%;
            transition: all 0.25s;
        }
        .step-item-card:hover {
            transform: translateY(-4px);
            border-color: var(--primary-border);
            box-shadow: 0 12px 30px rgba(0,0,0,0.06);
        }
        .step-number-circle {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: var(--primary-light);
            color: var(--primary-color);
            font-weight: 800;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
        }

        /* ================= 🌟 9. FOOTER HIỆN ĐẠI ================= */
        .modern-footer {
            background: #0f172a;
            color: #94a3b8;
            padding: 60px 0 24px;
            font-size: 0.9rem;
        }
        .footer-logo {
            font-size: 1.5rem;
            font-weight: 800;
            color: #ffffff;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 14px;
        }
        .footer-logo span {
            color: var(--primary-color);
        }
        .footer-heading {
            color: #ffffff;
            font-weight: 700;
            font-size: 0.98rem;
            margin-bottom: 18px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .footer-links-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .footer-links-list li {
            margin-bottom: 10px;
        }
        .footer-links-list a {
            color: #94a3b8;
            text-decoration: none;
            transition: color 0.2s;
        }
        .footer-links-list a:hover {
            color: #ffffff;
        }
        .footer-bottom-bar {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 24px;
            margin-top: 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.82rem;
        }

        /* ================= Thẻ phòng mini hiển thị trong AI Results ================= */
        .ai-mini-room-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
            display: flex;
            gap: 10px;
            padding: 8px;
            margin-top: 8px;
            text-decoration: none;
            color: inherit;
            transition: all 0.2s;
        }
        .ai-mini-room-card:hover {
            border-color: var(--primary-color);
            box-shadow: 0 4px 12px rgba(0,0,0,0.06);
            transform: translateY(-2px);
        }
        .ai-mini-room-card img {
            width: 65px;
            height: 65px;
            object-fit: cover;
            border-radius: 8px;
            flex-shrink: 0;
        }
        .ai-mini-title {
            font-size: 0.82rem;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.3;
            margin-bottom: 2px;
        }
        .ai-mini-price {
            font-size: 0.82rem;
            font-weight: 800;
            color: var(--primary-color);
        }
        .ai-mini-addr {
            font-size: 0.72rem;
            color: #64748b;
        }
    </style>
</head>
<body>

    <!-- 🌟 BANNER DEMO TRỰC TIẾP -->
    <div class="demo-announcement-bar">
        <div class="d-flex align-items-center gap-2">
            <span class="demo-badge-tag">Bản Demo Trực Tiếp</span>
            <span class="text-white fw-semibold">Giao diện Trang Chủ thế hệ mới NhaTroTot</span>
            <span class="d-none d-md-inline">• Tìm kiếm đa năng • Khám phá theo quận & trường ĐH • Thẻ phòng chuẩn Airbnb</span>
        </div>
        <div>
            <a href="{{ route('home') }}" class="btn btn-sm btn-outline-light py-0 px-2 rounded-pill" style="font-size:0.75rem">
                <i class="bi bi-arrow-left me-1"></i>Về trang cũ
            </a>
        </div>
    </div>

    <!-- 🌟 HEADER -->
    <header class="header">
        <div class="container header-content">
            <a href="{{ route('home') }}" class="logo">NhaTro<span>Tot</span></a>
            <nav class="menu">
                <a href="{{ route('demo.home') }}" class="active">Trang chủ (Demo)</a>
                <a href="{{ route('tim-phong') }}">Tìm phòng</a>
                <a href="{{ route('yeu-thich') }}">Yêu thích</a>
                <a href="{{ route('lien-he') }}">Liên hệ</a>
                <a href="{{ route('tin-nhan') }}">Tin nhắn</a>
            </nav>
            @include('partials.header-account')
        </div>
    </header>

    @include('partials.auth-modals')

    <!-- ================= 🌟 1. HERO SECTION (AI-FIRST CENTERED) ================= -->
    <section class="modern-hero">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-10 col-xl-9">
                    <div class="hero-badge-pill">
                        <i class="bi bi-stars" style="color: #6366f1;"></i>
                        Tìm phòng trọ thông minh với Trợ lý Google Gemini AI
                    </div>

                    <h1 class="hero-headline">
                        Tìm phòng trọ lý tưởng thông minh
                        <br>
                        <span class="text-gradient">Chỉ bằng một câu mô tả tự nhiên.</span>
                    </h1>

                    <p class="hero-desc mx-auto">
                        Không cần lọc nhiều bước. Hãy nhập bất kỳ nhu cầu nào (gần trường, tuyến đường, mức giá, gác lửng, máy lạnh...), <strong>Gemini AI</strong> sẽ phân tích và gợi ý phòng chính chủ chuẩn xác nhất!
                    </p>

                    <!-- Hộp AI Search trung tâm Google Gemini phong cách Perplexity -->
                    <div class="ai-hero-card text-start">
                        <div class="ai-hero-input-wrapper">
                            <div class="ai-hero-input-flex">
                                <div class="ai-hero-icon-pulse" title="Google Gemini AI">
                                    <i class="bi bi-stars"></i>
                                </div>
                                <div class="ai-hero-textarea-box">
                                    <textarea id="aiPromptInput" class="ai-hero-textarea" rows="2" 
                                        placeholder="Nhập yêu cầu bằng tiếng Việt (Ví dụ: Cần tìm phòng trọ gần 12 Trịnh Đình Thảo dưới 3 triệu có gác lửng và máy lạnh)..."
                                        onkeydown="if(event.key==='Enter' && !event.shiftKey){ event.preventDefault(); executeAiSearch(); }"></textarea>
                                </div>
                                <button type="button" id="btnRunAiSearch" class="btn-ai-hero-submit" onclick="executeAiSearch()">
                                    <i class="bi bi-stars"></i>
                                    <span id="btnAiText">Gemini AI Tìm Kiếm</span>
                                </button>
                            </div>
                        </div>

                        <!-- Gợi ý nhanh các câu lệnh mẫu -->
                        <div class="mt-3 pt-3 border-top">
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <span class="small fw-bold text-muted"><i class="bi bi-magic text-primary me-1"></i>Thử ngay:</span>
                                <button type="button" class="btn-prompt-chip" onclick="fillAndRunAiPrompt('Tìm phòng trọ gần 12 Trịnh Đình Thảo dưới 3 triệu có gác lửng')">
                                    💬 12 Trịnh Đình Thảo &lt; 3tr có gác
                                </button>
                                <button type="button" class="btn-prompt-chip" onclick="fillAndRunAiPrompt('Cần tìm căn hộ mini gần ĐH Bách Khoa Quận 10 dưới 5 triệu')">
                                    💬 Căn hộ ĐH Bách Khoa Q.10
                                </button>
                                <button type="button" class="btn-prompt-chip" onclick="fillAndRunAiPrompt('Tìm phòng trọ Quận Bình Thạnh gần Hutech có máy lạnh')">
                                    💬 Bình Thạnh gần Hutech &lt; 3.5tr
                                </button>
                                <button type="button" class="btn-prompt-chip" onclick="fillAndRunAiPrompt('Phòng trọ Quận 7 gần ĐH Tôn Đức Thắng có máy lạnh')">
                                    💬 Q.7 gần Tôn Đức Thắng
                                </button>
                            </div>
                        </div>

                        <!-- Kết quả AI trả về trực tiếp -->
                        <div id="aiResultsBox" class="mt-3 d-none">
                            <div class="p-3 rounded-4 bg-light border shadow-sm">
                                <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap gap-2">
                                    <div class="d-flex align-items-center gap-2 flex-wrap">
                                        <span class="badge rounded-pill px-3 py-1" style="background: linear-gradient(135deg, #159a9c 0%, #6366f1 100%); color:#fff">
                                            <i class="bi bi-stars me-1"></i>Google Gemini AI
                                        </span>
                                        <span id="aiParsedSummary" class="small fw-bold text-dark"></span>
                                    </div>
                                    <a href="#" id="aiMapLinkBtn" class="btn btn-sm btn-dark rounded-pill px-3 py-1 flex-shrink-0">
                                        Xem tất cả trên bản đồ <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>
                                <div id="aiMessageText" class="small text-secondary mb-2"></div>
                                <!-- Thẻ phòng trả về -->
                                <div id="aiRoomCardsRow" class="row g-2"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Trust indicators nhỏ gọn dưới Hero -->
                    <div class="d-flex align-items-center justify-content-center gap-3 gap-md-4 flex-wrap mt-4 text-muted small">
                        <span><i class="bi bi-patch-check-fill text-success me-1"></i> 100% Tin thật kiểm duyệt</span>
                        <span class="d-none d-sm-inline">•</span>
                        <span><i class="bi bi-geo-alt-fill text-danger me-1"></i> Quét bán kính bản đồ chuẩn xác</span>
                        <span class="d-none d-sm-inline">•</span>
                        <span><i class="bi bi-lightning-charge-fill text-warning me-1"></i> Powered by Google Gemini AI</span>
                    </div>

                    <!-- 🌟 BANNER HÌNH ẢNH PHÒNG TRỌ CHẠY QUA LẠI LIÊN TỤC -->
                    <div class="banner-slider-wrapper">
                        <div class="banner-slider-header">
                            <div class="banner-slider-title">
                                <i class="bi bi-fire text-danger fs-5"></i>
                                <span>Phòng trọ hot đang có người xem • Lướt xem nhanh:</span>
                            </div>
                            <div class="banner-slider-controls">
                                <button type="button" class="btn-slider-arrow" onclick="moveBannerSlider(-1)" title="Lướt sang trái">
                                    <i class="bi bi-chevron-left"></i>
                                </button>
                                <button type="button" class="btn-slider-arrow" onclick="moveBannerSlider(1)" title="Lướt sang phải">
                                    <i class="bi bi-chevron-right"></i>
                                </button>
                            </div>
                        </div>

                        <div class="banner-slider-viewport" id="bannerSliderViewport">
                            <div class="banner-slider-track" id="bannerSliderTrack">
                                <!-- Card 1: Tân Phú -->
                                <div class="banner-room-item" onclick="fillAndRunAiPrompt('Tìm phòng trọ gần 12 Trịnh Đình Thảo Tân Phú dưới 3 triệu')">
                                    <div class="banner-room-img-wrap">
                                        <img src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=500&auto=format&fit=crop&q=80" alt="Phòng trọ gác lửng Tân Phú">
                                        <div class="banner-room-price">2.8 tr/tháng</div>
                                    </div>
                                    <div class="banner-room-info">
                                        <div class="banner-room-title">Phòng gác lửng mới xây</div>
                                        <div class="banner-room-loc"><i class="bi bi-geo-alt-fill text-danger"></i> 12 Trịnh Đình Thảo, Tân Phú</div>
                                    </div>
                                </div>

                                <!-- Card 2: Bách Khoa Q.10 -->
                                <div class="banner-room-item" onclick="fillAndRunAiPrompt('Cần tìm căn hộ mini gần ĐH Bách Khoa Quận 10 dưới 5 triệu')">
                                    <div class="banner-room-img-wrap">
                                        <img src="https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=500&auto=format&fit=crop&q=80" alt="Căn hộ studio Bách Khoa">
                                        <div class="banner-room-price">4.5 tr/tháng</div>
                                    </div>
                                    <div class="banner-room-info">
                                        <div class="banner-room-title">Studio Bách Khoa Q.10</div>
                                        <div class="banner-room-loc"><i class="bi bi-geo-alt-fill text-danger"></i> Lý Thường Kiệt, Quận 10</div>
                                    </div>
                                </div>

                                <!-- Card 3: Bình Thạnh Hutech -->
                                <div class="banner-room-item" onclick="fillAndRunAiPrompt('Tìm phòng trọ Quận Bình Thạnh gần Hutech có máy lạnh')">
                                    <div class="banner-room-img-wrap">
                                        <img src="https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=500&auto=format&fit=crop&q=80" alt="Phòng trọ Bình Thạnh">
                                        <div class="banner-room-price">3.2 tr/tháng</div>
                                    </div>
                                    <div class="banner-room-info">
                                        <div class="banner-room-title">Phòng ban công Hutech</div>
                                        <div class="banner-room-loc"><i class="bi bi-geo-alt-fill text-danger"></i> Điện Biên Phủ, Bình Thạnh</div>
                                    </div>
                                </div>

                                <!-- Card 4: Quận 7 -->
                                <div class="banner-room-item" onclick="fillAndRunAiPrompt('Phòng trọ Quận 7 gần ĐH Tôn Đức Thắng có máy lạnh')">
                                    <div class="banner-room-img-wrap">
                                        <img src="https://images.unsplash.com/photo-1536376072261-38c75010e6c9?w=500&auto=format&fit=crop&q=80" alt="Căn hộ Q.7">
                                        <div class="banner-room-price">3.8 tr/tháng</div>
                                    </div>
                                    <div class="banner-room-info">
                                        <div class="banner-room-title">Căn hộ Tôn Đức Thắng Q.7</div>
                                        <div class="banner-room-loc"><i class="bi bi-geo-alt-fill text-danger"></i> Nguyễn Hữu Thọ, Quận 7</div>
                                    </div>
                                </div>

                                <!-- Card 5: Thủ Đức -->
                                <div class="banner-room-item" onclick="fillAndRunAiPrompt('Tìm phòng trọ sinh viên gần Làng Đại Học Thủ Đức dưới 2.5 triệu')">
                                    <div class="banner-room-img-wrap">
                                        <img src="https://images.unsplash.com/photo-1493809842364-78817add7ffb?w=500&auto=format&fit=crop&q=80" alt="Phòng trọ Thủ Đức">
                                        <div class="banner-room-price">2.2 tr/tháng</div>
                                    </div>
                                    <div class="banner-room-info">
                                        <div class="banner-room-title">Phòng sinh viên Làng ĐH</div>
                                        <div class="banner-room-loc"><i class="bi bi-geo-alt-fill text-danger"></i> Linh Trung, TP. Thủ Đức</div>
                                    </div>
                                </div>

                                <!-- Card 6: Quận 3 UEH -->
                                <div class="banner-room-item" onclick="fillAndRunAiPrompt('Căn hộ mini gần ĐH Kinh Tế UEH Quận 3')">
                                    <div class="banner-room-img-wrap">
                                        <img src="https://images.unsplash.com/photo-1540518614846-7ede433c4ef3?w=500&auto=format&fit=crop&q=80" alt="Studio Quận 3">
                                        <div class="banner-room-price">4.2 tr/tháng</div>
                                    </div>
                                    <div class="banner-room-info">
                                        <div class="banner-room-title">Studio UEH Quận 3</div>
                                        <div class="banner-room-loc"><i class="bi bi-geo-alt-fill text-danger"></i> Nguyễn Đình Chiểu, Quận 3</div>
                                    </div>
                                </div>

                                <!-- Card 7: Tân Bình -->
                                <div class="banner-room-item" onclick="fillAndRunAiPrompt('Tìm phòng trọ Quận Tân Bình gần sân bay có gác')">
                                    <div class="banner-room-img-wrap">
                                        <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?w=500&auto=format&fit=crop&q=80" alt="Phòng trọ Tân Bình">
                                        <div class="banner-room-price">3.5 tr/tháng</div>
                                    </div>
                                    <div class="banner-room-info">
                                        <div class="banner-room-title">Phòng mới Cộng Hòa</div>
                                        <div class="banner-room-loc"><i class="bi bi-geo-alt-fill text-danger"></i> Cộng Hòa, Tân Bình</div>
                                    </div>
                                </div>

                                <!-- Card 8: Quận 1 -->
                                <div class="banner-room-item" onclick="fillAndRunAiPrompt('Căn hộ dịch vụ cao cấp Quận 1 gần Chợ Bến Thành')">
                                    <div class="banner-room-img-wrap">
                                        <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=500&auto=format&fit=crop&q=80" alt="Căn hộ Quận 1">
                                        <div class="banner-room-price">5.5 tr/tháng</div>
                                    </div>
                                    <div class="banner-room-info">
                                        <div class="banner-room-title">Studio Bến Thành Q.1</div>
                                        <div class="banner-room-loc"><i class="bi bi-geo-alt-fill text-danger"></i> CMT8, Quận 1</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= 🌟 2. TRUST METRICS ================= -->
    <section class="trust-strip-section">
        <div class="container">
            <div class="row g-4 justify-content-between">
                <div class="col-6 col-md-3">
                    <div class="stat-box-item">
                        <div class="stat-icon-circle">
                            <i class="bi bi-houses"></i>
                        </div>
                        <div>
                            <div class="stat-num">{{ $totalPosts ?? '1.200' }}+</div>
                            <div class="stat-text">Phòng trọ kiểm duyệt</div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="stat-box-item">
                        <div class="stat-icon-circle">
                            <i class="bi bi-door-open"></i>
                        </div>
                        <div>
                            <div class="stat-num">{{ $availablePosts ?? '850' }}</div>
                            <div class="stat-text">Phòng trống vào ở ngay</div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="stat-box-item">
                        <div class="stat-icon-circle">
                            <i class="bi bi-map"></i>
                        </div>
                        <div>
                            <div class="stat-num">{{ $areasCount ?? '15' }}+</div>
                            <div class="stat-text">Quận huyện TP.HCM</div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="stat-box-item">
                        <div class="stat-icon-circle">
                            <i class="bi bi-shield-lock"></i>
                        </div>
                        <div>
                            <div class="stat-num">100%</div>
                            <div class="stat-text">Chống lừa đảo & tin ảo</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= 🌟 3. KHÁM PHÁ THEO QUẬN HOT ================= -->
    <section class="section-py">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <h2 class="section-header-title">Khám phá theo Khu vực Hot</h2>
                    <p class="section-header-subtitle">Tìm nhanh phòng trọ tại các quận trung tâm sầm uất nhất TP.HCM</p>
                </div>
                <a href="{{ route('tim-phong') }}" class="btn btn-outline-dark rounded-pill px-3 py-1 fw-semibold" style="font-size:0.88rem">
                    Xem tất cả quận <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="row g-3">
                <!-- Quận 1: Bình Thạnh -->
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('tim-phong', ['keyword' => 'Quận Bình Thạnh']) }}" class="district-card">
                        <img src="https://images.unsplash.com/photo-1583417319070-4a69db38a482?w=400&auto=format&fit=crop&q=80" alt="Bình Thạnh">
                        <div class="district-card-overlay">
                            <div class="district-title">Bình Thạnh</div>
                            <div class="district-desc">Gần Hutech, UEF</div>
                        </div>
                    </a>
                </div>

                <!-- Quận 2: Tân Phú -->
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('tim-phong', ['keyword' => 'Quận Tân Phú']) }}" class="district-card">
                        <img src="https://images.unsplash.com/photo-1544984243-ec57ea16fe25?w=400&auto=format&fit=crop&q=80" alt="Tân Phú">
                        <div class="district-card-overlay">
                            <div class="district-title">Tân Phú</div>
                            <div class="district-desc">Gần ITC, Aeon Mall</div>
                        </div>
                    </a>
                </div>

                <!-- Quận 3: Quận 10 -->
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('tim-phong', ['keyword' => 'Quận 10']) }}" class="district-card">
                        <img src="https://images.unsplash.com/photo-1570129477492-45c003edd2be?w=400&auto=format&fit=crop&q=80" alt="Quận 10">
                        <div class="district-card-overlay">
                            <div class="district-title">Quận 10</div>
                            <div class="district-desc">Gần ĐH Bách Khoa</div>
                        </div>
                    </a>
                </div>

                <!-- Quận 4: Thủ Đức -->
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('tim-phong', ['keyword' => 'TP. Thủ Đức']) }}" class="district-card">
                        <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?w=400&auto=format&fit=crop&q=80" alt="Thủ Đức">
                        <div class="district-card-overlay">
                            <div class="district-title">TP. Thủ Đức</div>
                            <div class="district-desc">Làng ĐH, KCNC</div>
                        </div>
                    </a>
                </div>

                <!-- Quận 5: Quận 7 -->
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('tim-phong', ['keyword' => 'Quận 7']) }}" class="district-card">
                        <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=400&auto=format&fit=crop&q=80" alt="Quận 7">
                        <div class="district-card-overlay">
                            <div class="district-title">Quận 7</div>
                            <div class="district-desc">Gần Tôn Đức Thắng</div>
                        </div>
                    </a>
                </div>

                <!-- Quận 6: Tân Bình -->
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('tim-phong', ['keyword' => 'Quận Tân Bình']) }}" class="district-card">
                        <img src="https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=400&auto=format&fit=crop&q=80" alt="Tân Bình">
                        <div class="district-card-overlay">
                            <div class="district-title">Tân Bình</div>
                            <div class="district-desc">Gần Sân bay, Cộng Hòa</div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= 🌟 4. CỤM TRƯỜNG ĐẠI HỌC ================= -->
    <section class="section-py bg-white border-top border-bottom">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <h2 class="section-header-title">Phòng trọ gần Trường Đại Học & Cao Đẳng</h2>
                    <p class="section-header-subtitle">Dành riêng cho sinh viên: Tìm nhanh phòng trọ quanh trường học của bạn</p>
                </div>
                <a href="{{ route('tim-phong') }}" class="btn btn-outline-dark rounded-pill px-3 py-1 fw-semibold" style="font-size:0.88rem">
                    Khám phá thêm <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="row g-3">
                <!-- Trường 1: CĐ ITC -->
                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('tim-phong', ['keyword' => 'CĐ Công nghệ Thông tin TP.HCM (12 Trịnh Đình Thảo)', 'lat' => 10.77472, 'lng' => 106.63439, 'radius' => 5, 'landmark' => 'cd_cntt_itc']) }}" class="campus-pill-card">
                        <div class="campus-icon-box">
                            <i class="bi bi-laptop"></i>
                        </div>
                        <div>
                            <div class="fw-bold fs-6">CĐ Công nghệ Thông tin (ITC)</div>
                            <div class="small text-muted">12 Trịnh Đình Thảo, Q. Tân Phú</div>
                        </div>
                    </a>
                </div>

                <!-- Trường 2: ĐH Bách Khoa -->
                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('tim-phong', ['keyword' => 'ĐH Bách Khoa TP.HCM', 'lat' => 10.7721, 'lng' => 106.6579, 'radius' => 5, 'landmark' => 'dh_bach_khoa']) }}" class="campus-pill-card">
                        <div class="campus-icon-box">
                            <i class="bi bi-mortarboard"></i>
                        </div>
                        <div>
                            <div class="fw-bold fs-6">ĐH Bách Khoa TP.HCM</div>
                            <div class="small text-muted">268 Lý Thường Kiệt, Quận 10</div>
                        </div>
                    </a>
                </div>

                <!-- Trường 3: ĐH Kinh Tế UEH -->
                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('tim-phong', ['keyword' => 'ĐH Kinh Tế UEH', 'lat' => 10.7828, 'lng' => 106.6961, 'radius' => 5, 'landmark' => 'dh_kinh_te']) }}" class="campus-pill-card">
                        <div class="campus-icon-box">
                            <i class="bi bi-graph-up-arrow"></i>
                        </div>
                        <div>
                            <div class="fw-bold fs-6">ĐH Kinh Tế TP.HCM (UEH)</div>
                            <div class="small text-muted">Nguyễn Đình Chiểu, Quận 3</div>
                        </div>
                    </a>
                </div>

                <!-- Trường 4: Làng ĐH Quốc Gia -->
                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('tim-phong', ['keyword' => 'Làng ĐH Quốc Gia', 'lat' => 10.8700, 'lng' => 106.8030, 'radius' => 5, 'landmark' => 'dh_quoc_gia']) }}" class="campus-pill-card">
                        <div class="campus-icon-box">
                            <i class="bi bi-book"></i>
                        </div>
                        <div>
                            <div class="fw-bold fs-6">Làng ĐH Quốc Gia TP.HCM</div>
                            <div class="small text-muted">Phường Linh Trung, TP. Thủ Đức</div>
                        </div>
                    </a>
                </div>

                <!-- Trường 5: ĐH Hutech -->
                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('tim-phong', ['keyword' => 'ĐH Hutech', 'lat' => 10.8013, 'lng' => 106.7145, 'radius' => 5, 'landmark' => 'dh_hutech']) }}" class="campus-pill-card">
                        <div class="campus-icon-box">
                            <i class="bi bi-building"></i>
                        </div>
                        <div>
                            <div class="fw-bold fs-6">ĐH Hutech (Bình Thạnh)</div>
                            <div class="small text-muted">Điện Biên Phủ, Q. Bình Thạnh</div>
                        </div>
                    </a>
                </div>

                <!-- Trường 6: ĐH Tôn Đức Thắng -->
                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('tim-phong', ['keyword' => 'ĐH Tôn Đức Thắng', 'lat' => 10.7325, 'lng' => 106.6992, 'radius' => 5, 'landmark' => 'dh_ton_duc_thang']) }}" class="campus-pill-card">
                        <div class="campus-icon-box">
                            <i class="bi bi-award"></i>
                        </div>
                        <div>
                            <div class="fw-bold fs-6">ĐH Tôn Đức Thắng (Q.7)</div>
                            <div class="small text-muted">19 Nguyễn Hữu Thọ, Quận 7</div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= 🌟 5. PHÒNG TRỌ MỚI NHẤT ================= -->
    <section class="section-py">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <h2 class="section-header-title">Phòng trọ mới cập nhật hôm nay</h2>
                    <p class="section-header-subtitle">Danh sách phòng chính chủ vừa được duyệt, sẵn sàng đón bạn vào ở</p>
                </div>
                <a href="{{ route('tim-phong') }}" class="btn btn-primary rounded-pill px-4 py-2 fw-bold text-white" style="background:var(--primary-color); border:none">
                    Xem tất cả phòng trọ <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="row g-4">
                @forelse($rooms as $room)
                    <div class="col-md-6 col-lg-3">
                        <article class="modern-room-card">
                            <div class="card-img-wrapper">
                                <img src="{{ $room->image_path ? asset('storage/' . $room->image_path) : 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=600&auto=format&fit=crop&q=80' }}"
                                     alt="{{ $room->title }}" loading="lazy">
                                
                                <div class="card-price-badge">
                                    {{ number_format((float)$room->price, 0, ',', '.') }} <span>đ/th</span>
                                </div>

                                <button type="button" class="btn-favorite-heart" title="Lưu phòng yêu thích" onclick="toggleFavorite(this)">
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
                                    <a href="{{ route('room.show', $room) }}" class="text-dark text-decoration-none">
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
                                    <a href="{{ route('room.show', $room) }}" class="btn btn-sm btn-outline-dark rounded-pill px-3 fw-semibold">
                                        Chi tiết
                                    </a>
                                </div>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <i class="bi bi-search text-muted fs-1 mb-3 d-block"></i>
                        <h4 class="fw-bold">Chưa có phòng trống nào được duyệt</h4>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- ================= 🌟 6. SPOTLIGHT TÍNH NĂNG BẢN ĐỒ ================= -->
    <section class="section-py pt-0">
        <div class="container">
            <div class="feature-map-banner">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <div class="badge bg-white text-dark rounded-pill px-3 py-1 fw-bold mb-3" style="font-size:0.8rem">
                            ✨ ĐỘT PHÁ TÌM KIẾM
                        </div>
                        <h2 class="display-6 fw-bold mb-3">Tìm trọ bằng Bản đồ Thông minh & Bán kính quét</h2>
                        <p class="fs-6 opacity-75 mb-4" style="line-height:1.7">
                            Không còn cảnh phải chạy xe dưới trời nắng gắt tìm từng con hẻm. Với NhaTroTot, bạn chỉ cần cắm cờ tại trường học hoặc nơi làm việc, hệ thống sẽ tự động quét toàn bộ phòng trọ quanh bạn theo đúng bán kính mong muốn!
                        </p>
                        <div class="d-flex flex-wrap gap-3">
                            <a href="{{ route('tim-phong') }}" class="btn btn-light rounded-pill px-4 py-2 fw-bold text-dark shadow">
                                <i class="bi bi-map-fill text-danger me-2"></i> Mở Bản Đồ Tìm Trọ Ngay
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-5 text-center">
                        <div class="p-3 bg-white bg-opacity-10 rounded-4 border border-white border-opacity-25 backdrop-blur">
                            <div class="d-flex align-items-center gap-3 text-start mb-3">
                                <div style="font-size:2rem">🚩</div>
                                <div>
                                    <div class="fw-bold">Cắm cờ mọi địa điểm</div>
                                    <small class="opacity-75">Tự do kéo thả hoặc gõ tên đường</small>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-3 text-start mb-3">
                                <div style="font-size:2rem">⭕</div>
                                <div>
                                    <div class="fw-bold">Bán kính quét 1km - 15km</div>
                                    <small class="opacity-75">Tính chính xác theo đường chim bay</small>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-3 text-start">
                                <div style="font-size:2rem">⚡</div>
                                <div>
                                    <div class="fw-bold">50+ Tuyến đường tức thì</div>
                                    <small class="opacity-75">Tốc độ phản hồi cực nhanh dưới 1ms</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= 🌟 7. QUY TRÌNH 4 BƯỚC ================= -->
    <section class="section-py bg-white border-top border-bottom">
        <div class="container">
            <div class="text-center max-w-600 mx-auto mb-5">
                <h2 class="section-header-title">Thuê trọ An tâm với 4 bước đơn giản</h2>
                <p class="section-header-subtitle">NhaTroTot giúp bạn kết nối trực tiếp với chủ trọ uy tín, loại bỏ 100% rủi ro</p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="step-item-card">
                        <div class="step-number-circle">1</div>
                        <h4 class="fw-bold fs-6 mb-2">Khoanh vùng tìm kiếm</h4>
                        <p class="small text-muted mb-0">Tìm phòng theo quận, trường học hoặc cắm cờ định vị bán kính xung quanh bạn.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="step-item-card">
                        <div class="step-number-circle">2</div>
                        <h4 class="fw-bold fs-6 mb-2">Xem chi tiết minh bạch</h4>
                        <p class="small text-muted mb-0">Hình ảnh thực tế, diện tích, tiện ích và giá điện nước rõ ràng không phát sinh.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="step-item-card">
                        <div class="step-number-circle">3</div>
                        <h4 class="fw-bold fs-6 mb-2">Chat trực tiếp chủ trọ</h4>
                        <p class="small text-muted mb-0">Nhắn tin hẹn giờ xem phòng trực tiếp trên hệ thống an toàn, không lộ số cá nhân.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="step-item-card">
                        <div class="step-number-circle">4</div>
                        <h4 class="fw-bold fs-6 mb-2">Dọn vào ở an tâm</h4>
                        <p class="small text-muted mb-0">Đến xem phòng thực tế, ký hợp đồng và bắt đầu cuộc sống sinh viên thoải mái.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= 🌟 8. BANNER DÀNH CHO CHỦ TRỌ ================= -->
    <section class="section-py">
        <div class="container">
            <div class="p-5 rounded-4" style="background: linear-gradient(135deg, #f0fdfa 0%, #ccfbf1 100%); border: 1.5px solid var(--primary-border);">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <span class="badge text-bg-success rounded-pill px-3 py-1 mb-2">Dành cho Chủ Nhà Trọ</span>
                        <h3 class="fw-bold fs-3 text-dark mb-2">Bạn có phòng trọ, căn hộ trống cần cho thuê?</h3>
                        <p class="text-secondary mb-0">Đăng tin miễn phí trên NhaTroTot và tiếp cận hơn <strong>50.000+ sinh viên & người đi làm</strong> đang tìm phòng mỗi tháng tại TP.HCM.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="{{ route('landlord.login') }}" class="btn btn-primary rounded-pill px-4 py-3 fw-bold text-white shadow" style="background:var(--primary-color); border:none">
                            <i class="bi bi-plus-circle me-2"></i> Đăng tin cho thuê ngay
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= 🌟 9. FOOTER ================= -->
    <footer class="modern-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <a href="{{ route('home') }}" class="footer-logo">NhaTro<span>Tot</span></a>
                    <p class="small opacity-75 pe-lg-4">
                        Nền tảng tìm kiếm và quản lý phòng trọ thế hệ mới tại TP.HCM. Ứng dụng công nghệ định vị bán kính bản đồ trực quan giúp người thuê tìm được nơi ở ưng ý chỉ trong 5 phút.
                    </p>
                    <div class="d-flex gap-3 fs-5 text-white mt-3">
                        <a href="#" class="text-white opacity-75"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-white opacity-75"><i class="bi bi-tiktok"></i></a>
                        <a href="#" class="text-white opacity-75"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>

                <div class="col-6 col-lg-2">
                    <div class="footer-heading">Dành cho Người thuê</div>
                    <ul class="footer-links-list">
                        <li><a href="{{ route('tim-phong') }}">Tìm phòng bản đồ</a></li>
                        <li><a href="{{ route('tim-phong', ['keyword' => 'Quận Bình Thạnh']) }}">Phòng trọ Bình Thạnh</a></li>
                        <li><a href="{{ route('tim-phong', ['keyword' => 'Quận Tân Phú']) }}">Phòng trọ Tân Phú</a></li>
                        <li><a href="{{ route('tim-phong', ['keyword' => 'Quận 10']) }}">Phòng trọ Quận 10</a></li>
                        <li><a href="{{ route('yeu-thich') }}">Phòng trọ đã lưu</a></li>
                    </ul>
                </div>

                <div class="col-6 col-lg-2">
                    <div class="footer-heading">Dành cho Chủ trọ</div>
                    <ul class="footer-links-list">
                        <li><a href="{{ route('landlord.login') }}">Đăng tin cho thuê</a></li>
                        <li><a href="{{ route('landlord.login') }}">Quản lý phòng trọ</a></li>
                        <li><a href="{{ route('lien-he') }}">Quy định kiểm duyệt</a></li>
                        <li><a href="{{ route('lien-he') }}">Bảng giá dịch vụ VIP</a></li>
                    </ul>
                </div>

                <div class="col-lg-4">
                    <div class="footer-heading">Liên hệ & Hỗ trợ</div>
                    <ul class="footer-links-list">
                        <li><i class="bi bi-geo-alt me-2 text-danger"></i> 12 Trịnh Đình Thảo, P. Hòa Thạnh, Q. Tân Phú, TP.HCM</li>
                        <li><i class="bi bi-telephone me-2 text-success"></i> Hotline: 0909.123.456 (8:00 - 21:00)</li>
                        <li><i class="bi bi-envelope me-2 text-info"></i> support@nhatrotot.vn</li>
                        <li><i class="bi bi-shield-check me-2 text-warning"></i> Giấy phép sàn TMĐT số 0312345678</li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom-bar">
                <div>© 2026 NhaTroTot.vn - Nền tảng kết nối phòng trọ chính chủ số 1 TP.HCM.</div>
                <div class="d-flex gap-3">
                    <a href="{{ route('lien-he') }}" class="text-secondary text-decoration-none">Điều khoản sử dụng</a>
                    <a href="{{ route('lien-he') }}" class="text-secondary text-decoration-none">Chính sách bảo mật</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // Toggle Favorite Heart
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

        // Điều khiển Banner lướt qua lại bằng tay
        let bannerSliderOffset = 0;
        function moveBannerSlider(dir) {
            const track = document.getElementById('bannerSliderTrack');
            const viewport = document.getElementById('bannerSliderViewport');
            if (!track || !viewport) return;

            track.style.animation = 'none'; // Tạm dừng animation tự động khi người dùng can thiệp
            const step = 260;
            bannerSliderOffset += -dir * step;

            const maxOffset = -(track.scrollWidth - viewport.clientWidth + 30);
            if (bannerSliderOffset > 0) bannerSliderOffset = 0;
            if (bannerSliderOffset < maxOffset) bannerSliderOffset = maxOffset;

            track.style.transform = `translateX(${bannerSliderOffset}px)`;
            track.style.transition = 'transform 0.4s cubic-bezier(0.25, 1, 0.5, 1)';
        }

        function fillAndRunAiPrompt(text) {
            const input = document.getElementById('aiPromptInput');
            input.value = text;
            executeAiSearch();
        }

        async function executeAiSearch() {
            const input = document.getElementById('aiPromptInput');
            const prompt = input.value.trim();
            if (!prompt) {
                alert('Vui lòng nhập câu hỏi tìm phòng hoặc chọn câu lệnh mẫu!');
                input.focus();
                return;
            }

            const btn = document.getElementById('btnRunAiSearch');
            const btnText = document.getElementById('btnAiText');
            btn.disabled = true;
            btnText.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Gemini AI đang xử lý...';

            const resultsBox = document.getElementById('aiResultsBox');
            const summaryEl = document.getElementById('aiParsedSummary');
            const msgEl = document.getElementById('aiMessageText');
            const mapLinkBtn = document.getElementById('aiMapLinkBtn');
            const cardsRow = document.getElementById('aiRoomCardsRow');

            try {
                const res = await fetch('/api/ai-search', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ prompt: prompt })
                });

                const data = await res.json();
                if (data.success) {
                    summaryEl.innerHTML = data.summary;
                    msgEl.innerHTML = data.ai_message;
                    mapLinkBtn.href = data.redirect_url;

                    if (data.rooms && data.rooms.length > 0) {
                        cardsRow.innerHTML = data.rooms.map(room => `
                            <div class="col-md-6">
                                <a href="${room.url}" target="_blank" class="ai-mini-room-card">
                                    <img src="${room.image_url}" alt="${room.title}">
                                    <div class="flex-grow-1 overflow-hidden">
                                        <div class="ai-mini-title text-truncate">${room.title}</div>
                                        <div class="ai-mini-price">${room.price_formatted} ${room.distance ? '<span class="badge text-bg-danger ms-1" style="font-size:0.68rem">Cách ' + room.distance + ' km</span>' : ''}</div>
                                        <div class="ai-mini-addr text-truncate"><i class="bi bi-geo-alt text-danger me-1"></i>${room.address}</div>
                                    </div>
                                </a>
                            </div>
                        `).join('');
                    } else {
                        cardsRow.innerHTML = `
                            <div class="col-12 text-center py-2">
                                <div class="p-3 rounded-3 border bg-white text-muted small">
                                    <i class="bi bi-info-circle text-warning fs-5 d-block mb-1"></i>
                                    <span class="fw-semibold text-dark">Hiện chưa có bài đăng phòng trọ nào tại khu vực này trong kho dữ liệu.</span>
                                    <div class="mt-1 text-secondary" style="font-size: 0.8rem;">Bạn có thể bấm <strong>"Xem tất cả trên bản đồ"</strong> ở góc phải hoặc tìm kiếm các quận lân cận nhé!</div>
                                </div>
                            </div>`;
                    }

                    resultsBox.classList.remove('d-none');
                } else {
                    alert(data.message || 'Đã có lỗi xảy ra khi phân tích yêu cầu.');
                }
            } catch (err) {
                alert('Không thể kết nối đến máy chủ AI. Vui lòng thử lại!');
            } finally {
                btn.disabled = false;
                btnText.innerHTML = 'Gemini AI Tìm Kiếm';
            }
        }
    </script>
</body>
</html>
