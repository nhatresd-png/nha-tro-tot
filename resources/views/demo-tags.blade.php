<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demo So Sánh 3 Phong Cách Huy Hiệu Phòng Trọ | NhaTroTot</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand-teal: #159a9c;
            --brand-dark: #0f172a;
            --brand-gold: #f59e0b;
            --brand-cyan: #06b6d4;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }

        /* CARD BASE */
        .preview-card {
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
        .preview-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 16px 36px rgba(0, 0, 0, 0.1);
        }

        .img-wrapper {
            position: relative;
            width: 100%;
            height: 200px;
            overflow: hidden;
            background: #e2e8f0;
        }
        .img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }
        .preview-card:hover .img-wrapper img {
            transform: scale(1.06);
        }

        .price-badge {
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
        .price-badge span { color: #6ee7b7; font-size: 0.8rem; }

        .btn-heart {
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
            font-size: 1rem;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            z-index: 10;
        }

        /* ========================================================
           🌟 PHƯƠNG ÁN 1: GLASSMORPHISM LUXURY (KÍNH MỜ SIÊU MỎNG)
           ======================================================== */
        .glass-badge {
            position: absolute;
            top: 12px;
            left: 12px;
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
            z-index: 6;
            letter-spacing: 0.2px;
        }
        /* Cấp 3: Kim Cương */
        .glass-diamond {
            background: rgba(15, 23, 42, 0.78);
            border: 1px solid rgba(20, 184, 166, 0.6);
            color: #ffffff;
        }
        .glass-diamond i { color: #2dd4bf; text-shadow: 0 0 8px rgba(45, 212, 191, 0.8); }

        /* Cấp 2: Vàng */
        .glass-gold {
            background: rgba(15, 23, 42, 0.78);
            border: 1px solid rgba(245, 158, 11, 0.6);
            color: #ffffff;
        }
        .glass-gold i { color: #fbbf24; text-shadow: 0 0 8px rgba(251, 191, 36, 0.8); }

        /* Cấp 1: Bạc */
        .glass-silver {
            background: rgba(15, 23, 42, 0.78);
            border: 1px solid rgba(148, 163, 184, 0.4);
            color: #f1f5f9;
        }
        .glass-silver i { color: #38bdf8; }

        /* Viền thẻ PA1 */
        .card-pa1.vip-diamond {
            border-color: #14b8a6;
            box-shadow: 0 8px 24px rgba(20, 184, 166, 0.15);
        }
        .card-pa1.vip-gold {
            border-color: #f59e0b;
            box-shadow: 0 6px 20px rgba(245, 158, 11, 0.12);
        }
        .card-pa1.vip-silver {
            border-color: #cbd5e1;
        }

        /* ========================================================
           🎗️ PHƯƠNG ÁN 2: CORNER RIBBON (RUY BĂNG CHÉO GÓC KHÁCH SẠN 5*)
           ======================================================== */
        .ribbon-wrapper {
            position: absolute;
            top: 0;
            left: 0;
            width: 105px;
            height: 105px;
            overflow: hidden;
            pointer-events: none;
            z-index: 6;
        }
        .corner-ribbon {
            position: absolute;
            top: 18px;
            left: -32px;
            transform: rotate(-45deg);
            width: 125px;
            text-align: center;
            font-size: 0.68rem;
            font-weight: 800;
            padding: 4px 0;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.3);
        }
        .ribbon-diamond {
            background: linear-gradient(135deg, #0d9488 0%, #0284c7 100%);
            color: #ffffff;
        }
        .ribbon-gold {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: #ffffff;
        }
        .ribbon-silver {
            background: linear-gradient(135deg, #475569 0%, #334155 100%);
            color: #ffffff;
        }

        /* ========================================================
           ✨ PHƯƠNG ÁN 3: PURE PHOTO + AURA BORDER + INLINE BADGE (ẢNH SẠCH 100%)
           ======================================================== */
        .card-pa3 {
            position: relative;
        }
        /* Viền Aura phát sáng tinh tế */
        .card-pa3.vip-diamond {
            border: 2px solid #0d9488 !important;
            box-shadow: 0 8px 30px rgba(13, 148, 136, 0.22) !important;
        }
        .card-pa3.vip-gold {
            border: 2px solid #f59e0b !important;
            box-shadow: 0 8px 25px rgba(245, 158, 11, 0.2) !important;
        }
        .card-pa3.vip-silver {
            border: 2px solid #94a3b8 !important;
            box-shadow: 0 4px 18px rgba(148, 163, 184, 0.2) !important;
        }

        .title-badge-diamond {
            background: #ccfbf1;
            color: #0f766e;
            border: 1px solid #99f6e4;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            margin-right: 6px;
        }
        .title-badge-gold {
            background: #fef3c7;
            color: #b45309;
            border: 1px solid #fde68a;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            margin-right: 6px;
        }
        .title-badge-silver {
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #e2e8f0;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            margin-right: 6px;
        }

        /* FILTER TABS */
        .filter-tab-btn {
            border-radius: 50rem;
            padding: 10px 24px;
            font-weight: 700;
            font-size: 0.95rem;
            color: #64748b;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .filter-tab-btn:hover {
            color: var(--brand-teal);
            border-color: var(--brand-teal);
            background: #f0fdfa;
        }
        .filter-tab-btn.active {
            background: var(--brand-teal);
            color: #ffffff;
            border-color: var(--brand-teal);
            box-shadow: 0 4px 14px rgba(21, 154, 156, 0.35);
        }

        .amenity-chip {
            background: #f1f5f9;
            border-radius: 8px;
            padding: 3px 8px;
            font-size: 0.72rem;
            color: #475569;
            font-weight: 500;
        }
    </style>
</head>
<body class="py-4">

    <div class="container-fluid px-lg-5">
        <!-- HEADER -->
        <div class="text-center mb-4">
            <a href="{{ route('home') }}" class="text-decoration-none text-muted small fw-bold">
                <i class="bi bi-arrow-left me-1"></i>Quay về Trang chủ NhaTroTot
            </a>
            <h1 class="fw-bold mt-2 text-dark">🎨 So Sánh 3 Phương Án Thay Thế Tag VIP</h1>
            <p class="text-muted" style="max-width: 650px; margin: 0 auto;">
                Chuyển từ chữ <strong>"VIP Kim Cương / VIP Bạc"</strong> thô cứng sang các bảo chứng tín nhiệm tinh tế, sang trọng, mang lại cảm giác tin cậy tuyệt đối cho người đi thuê phòng.
            </p>

            <!-- TABS LỌC NHANH -->
            <div class="d-flex justify-content-center gap-2 mt-4 flex-wrap" id="demoFilters">
                <button class="filter-tab-btn active btn" onclick="selectFilter('all', this)">
                    <i class="bi bi-grid-3x3-gap-fill me-1"></i>Xem tất cả 3 Phương án
                </button>
                <button class="filter-tab-btn btn" onclick="selectFilter('pa1', this)">
                    <i class="bi bi-stars text-warning me-1"></i>PA 1: Kính Mờ Glassmorphism
                </button>
                <button class="filter-tab-btn btn" onclick="selectFilter('pa2', this)">
                    <i class="bi bi-bookmark-star-fill text-danger me-1"></i>PA 2: Dải Ruy-băng Ribbon
                </button>
                <button class="filter-tab-btn btn" onclick="selectFilter('pa3', this)">
                    <i class="bi bi-gem text-teal me-1"></i>PA 3: Ảnh Sạch 100% + Viền Aura
                </button>
            </div>
        </div>

        <div id="demoContent">

            <!-- KHỐI 1: PHƯƠNG ÁN 1 -->
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 option-section" id="sectionPA1">
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <div>
                        <span class="badge bg-primary-subtle text-primary px-3 py-1 rounded-pill fw-bold">PHƯƠNG ÁN 1 (KHUYÊN DÙNG)</span>
                        <h3 class="h5 fw-bold text-dark mt-2 mb-0">🌟 Kính mờ siêu mỏng (Glassmorphism Luxury) + Tên gọi Tín nhiệm</h3>
                        <small class="text-muted">Nhãn bo tròn nhỏ gọn kính mờ, icon lấp lánh, không che góc ảnh. Đổi tên thành: <strong>Tuyển Chọn • Nổi Bật • Đã Xác Thực</strong></small>
                    </div>
                    <button onclick="chooseOption('Phương Án 1 (Glassmorphism Luxury)')" class="btn btn-teal rounded-pill px-4 fw-bold text-white shadow-sm" style="background:#159a9c">
                        <i class="bi bi-check2-circle me-1"></i>Chọn Phương Án 1
                    </button>
                </div>

                <div class="row g-4">
                        <!-- DIAMOND -->
                        <div class="col-md-6 col-lg-3">
                            <article class="preview-card card-pa1 vip-diamond">
                                <div class="img-wrapper">
                                    <img src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=600&auto=format&fit=crop&q=80" alt="Room 1">
                                    <div class="glass-badge glass-diamond">
                                        <i class="bi bi-stars"></i>Phòng Tuyển Chọn
                                    </div>
                                    <div class="price-badge">3.800.000 <span>đ/th</span></div>
                                    <button class="btn-heart"><i class="bi bi-heart"></i></button>
                                </div>
                                <div class="p-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="badge text-bg-light border small text-secondary">Căn hộ mini</span>
                                        <span class="small text-muted fw-bold">35 m²</span>
                                    </div>
                                    <h4 class="fs-6 fw-bold text-dark mb-1 text-truncate">Studio Full Nội Thất Cao Cấp Quận 1</h4>
                                    <div class="small text-secondary mb-2 text-truncate"><i class="bi bi-geo-alt text-danger me-1"></i>Nguyễn Thị Minh Khai, Quận 1</div>
                                    <div class="d-flex gap-1 flex-wrap">
                                        <span class="amenity-chip">❄️ Máy lạnh</span>
                                        <span class="amenity-chip">🛵 Để xe</span>
                                        <span class="amenity-chip">🪜 Gác lửng</span>
                                    </div>
                                </div>
                            </article>
                        </div>

                        <!-- GOLD -->
                        <div class="col-md-6 col-lg-3">
                            <article class="preview-card card-pa1 vip-gold">
                                <div class="img-wrapper">
                                    <img src="https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=600&auto=format&fit=crop&q=80" alt="Room 2">
                                    <div class="glass-badge glass-gold">
                                        <i class="bi bi-fire"></i>Đang Được Quan Tâm
                                    </div>
                                    <div class="price-badge">2.800.000 <span>đ/th</span></div>
                                    <button class="btn-heart"><i class="bi bi-heart"></i></button>
                                </div>
                                <div class="p-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="badge text-bg-light border small text-secondary">Phòng trọ gác</span>
                                        <span class="small text-muted fw-bold">25 m²</span>
                                    </div>
                                    <h4 class="fs-6 fw-bold text-dark mb-1 text-truncate">Phòng Gác Cao Cấp Gần ĐH Hutech</h4>
                                    <div class="small text-secondary mb-2 text-truncate"><i class="bi bi-geo-alt text-danger me-1"></i>Điện Biên Phủ, Bình Thạnh</div>
                                    <div class="d-flex gap-1 flex-wrap">
                                        <span class="amenity-chip">❄️ Máy lạnh</span>
                                        <span class="amenity-chip">🚪 WC riêng</span>
                                        <span class="amenity-chip">⏰ Tự do</span>
                                    </div>
                                </div>
                            </article>
                        </div>

                        <!-- SILVER -->
                        <div class="col-md-6 col-lg-3">
                            <article class="preview-card card-pa1 vip-silver">
                                <div class="img-wrapper">
                                    <img src="https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=600&auto=format&fit=crop&q=80" alt="Room 3">
                                    <div class="glass-badge glass-silver">
                                        <i class="bi bi-shield-check"></i>Đã Thẩm Định
                                    </div>
                                    <div class="price-badge">2.200.000 <span>đ/th</span></div>
                                    <button class="btn-heart"><i class="bi bi-heart"></i></button>
                                </div>
                                <div class="p-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="badge text-bg-light border small text-secondary">Phòng trọ</span>
                                        <span class="small text-muted fw-bold">20 m²</span>
                                    </div>
                                    <h4 class="fs-6 fw-bold text-dark mb-1 text-truncate">Phòng Trọ An Ninh Gần Chợ Tân Bình</h4>
                                    <div class="small text-secondary mb-2 text-truncate"><i class="bi bi-geo-alt text-danger me-1"></i>Lý Thường Kiệt, Tân Bình</div>
                                    <div class="d-flex gap-1 flex-wrap">
                                        <span class="amenity-chip">🛵 Để xe</span>
                                        <span class="amenity-chip">🚪 WC riêng</span>
                                    </div>
                                </div>
                            </article>
                        </div>

                        <!-- NORMAL -->
                        <div class="col-md-6 col-lg-3">
                            <article class="preview-card">
                                <div class="img-wrapper">
                                    <img src="https://images.unsplash.com/photo-1493809842364-78817add7ffb?w=600&auto=format&fit=crop&q=80" alt="Room 4">
                                    <div class="price-badge">1.800.000 <span>đ/th</span></div>
                                    <button class="btn-heart"><i class="bi bi-heart"></i></button>
                                </div>
                                <div class="p-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="badge text-bg-light border small text-secondary">Tin thường</span>
                                        <span class="small text-muted fw-bold">18 m²</span>
                                    </div>
                                    <h4 class="fs-6 fw-bold text-dark mb-1 text-truncate">Phòng Giá Rẻ Cho Sinh Viên Q10</h4>
                                    <div class="small text-secondary mb-2 text-truncate"><i class="bi bi-geo-alt text-danger me-1"></i>Sư Vạn Hạnh, Quận 10</div>
                                    <div class="d-flex gap-1 flex-wrap">
                                        <span class="amenity-chip">🛵 Để xe</span>
                                    </div>
                                </div>
                            </article>
                        </div>
                    </div>
                </div>

                <!-- KHỐI 2: PHƯƠNG ÁN 2 -->
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 option-section" id="sectionPA2">
                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                        <div>
                            <span class="badge bg-warning-subtle text-warning-emphasis px-3 py-1 rounded-pill fw-bold">PHƯƠNG ÁN 2</span>
                            <h3 class="h5 fw-bold text-dark mt-2 mb-0">🎗️ Dải Ruy-băng chéo góc (Corner Ribbon Hotel Style)</h3>
                            <small class="text-muted">Phong cách các khách sạn Boutique sang trọng trên Booking/Agoda. Dải ribbon vát chéo góc trên 45 độ cực kỳ bắt mắt.</small>
                        </div>
                        <button onclick="chooseOption('Phương Án 2 (Corner Ribbon Hotel Style)')" class="btn btn-outline-warning rounded-pill px-4 fw-bold text-dark shadow-sm">
                            <i class="bi bi-check2-circle me-1"></i>Chọn Phương Án 2
                        </button>
                    </div>

                    <div class="row g-4">
                        <!-- DIAMOND -->
                        <div class="col-md-6 col-lg-3">
                            <article class="preview-card">
                                <div class="img-wrapper">
                                    <img src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=600&auto=format&fit=crop&q=80" alt="Room 1">
                                    <div class="ribbon-wrapper">
                                        <div class="corner-ribbon ribbon-diamond">Tuyển Chọn</div>
                                    </div>
                                    <div class="price-badge">3.800.000 <span>đ/th</span></div>
                                    <button class="btn-heart"><i class="bi bi-heart"></i></button>
                                </div>
                                <div class="p-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="badge text-bg-light border small text-secondary">Căn hộ mini</span>
                                        <span class="small text-muted fw-bold">35 m²</span>
                                    </div>
                                    <h4 class="fs-6 fw-bold text-dark mb-1 text-truncate">Studio Full Nội Thất Cao Cấp Quận 1</h4>
                                    <div class="small text-secondary mb-2 text-truncate"><i class="bi bi-geo-alt text-danger me-1"></i>Nguyễn Thị Minh Khai, Quận 1</div>
                                    <div class="d-flex gap-1 flex-wrap">
                                        <span class="amenity-chip">❄️ Máy lạnh</span>
                                        <span class="amenity-chip">🛵 Để xe</span>
                                    </div>
                                </div>
                            </article>
                        </div>

                        <!-- GOLD -->
                        <div class="col-md-6 col-lg-3">
                            <article class="preview-card">
                                <div class="img-wrapper">
                                    <img src="https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=600&auto=format&fit=crop&q=80" alt="Room 2">
                                    <div class="ribbon-wrapper">
                                        <div class="corner-ribbon ribbon-gold">Nổi Bật</div>
                                    </div>
                                    <div class="price-badge">2.800.000 <span>đ/th</span></div>
                                    <button class="btn-heart"><i class="bi bi-heart"></i></button>
                                </div>
                                <div class="p-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="badge text-bg-light border small text-secondary">Phòng trọ gác</span>
                                        <span class="small text-muted fw-bold">25 m²</span>
                                    </div>
                                    <h4 class="fs-6 fw-bold text-dark mb-1 text-truncate">Phòng Gác Cao Cấp Gần ĐH Hutech</h4>
                                    <div class="small text-secondary mb-2 text-truncate"><i class="bi bi-geo-alt text-danger me-1"></i>Điện Biên Phủ, Bình Thạnh</div>
                                    <div class="d-flex gap-1 flex-wrap">
                                        <span class="amenity-chip">❄️ Máy lạnh</span>
                                        <span class="amenity-chip">🚪 WC riêng</span>
                                    </div>
                                </div>
                            </article>
                        </div>

                        <!-- SILVER -->
                        <div class="col-md-6 col-lg-3">
                            <article class="preview-card">
                                <div class="img-wrapper">
                                    <img src="https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=600&auto=format&fit=crop&q=80" alt="Room 3">
                                    <div class="ribbon-wrapper">
                                        <div class="corner-ribbon ribbon-silver">Xác Thực</div>
                                    </div>
                                    <div class="price-badge">2.200.000 <span>đ/th</span></div>
                                    <button class="btn-heart"><i class="bi bi-heart"></i></button>
                                </div>
                                <div class="p-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="badge text-bg-light border small text-secondary">Phòng trọ</span>
                                        <span class="small text-muted fw-bold">20 m²</span>
                                    </div>
                                    <h4 class="fs-6 fw-bold text-dark mb-1 text-truncate">Phòng Trọ An Ninh Gần Chợ Tân Bình</h4>
                                    <div class="small text-secondary mb-2 text-truncate"><i class="bi bi-geo-alt text-danger me-1"></i>Lý Thường Kiệt, Tân Bình</div>
                                    <div class="d-flex gap-1 flex-wrap">
                                        <span class="amenity-chip">🛵 Để xe</span>
                                    </div>
                                </div>
                            </article>
                        </div>

                        <!-- NORMAL -->
                        <div class="col-md-6 col-lg-3">
                            <article class="preview-card">
                                <div class="img-wrapper">
                                    <img src="https://images.unsplash.com/photo-1493809842364-78817add7ffb?w=600&auto=format&fit=crop&q=80" alt="Room 4">
                                    <div class="price-badge">1.800.000 <span>đ/th</span></div>
                                    <button class="btn-heart"><i class="bi bi-heart"></i></button>
                                </div>
                                <div class="p-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="badge text-bg-light border small text-secondary">Tin thường</span>
                                        <span class="small text-muted fw-bold">18 m²</span>
                                    </div>
                                    <h4 class="fs-6 fw-bold text-dark mb-1 text-truncate">Phòng Giá Rẻ Cho Sinh Viên Q10</h4>
                                    <div class="small text-secondary mb-2 text-truncate"><i class="bi bi-geo-alt text-danger me-1"></i>Sư Vạn Hạnh, Quận 10</div>
                                </div>
                            </article>
                        </div>
                    </div>
                </div>

                <!-- KHỐI 3: PHƯƠNG ÁN 3 -->
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 option-section" id="sectionPA3">
                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                        <div>
                            <span class="badge bg-teal text-white px-3 py-1 rounded-pill fw-bold" style="background:#159a9c">PHƯƠNG ÁN 3 (TỐI GIẢN HIỆN ĐẠI)</span>
                            <h3 class="h5 fw-bold text-dark mt-2 mb-0">💎 Để ảnh sạch 100% + Viền phát sáng Aura + Nhãn cạnh Tiêu đề</h3>
                            <small class="text-muted">Không có bất kỳ chữ nào đè lên ảnh phòng, ảnh sạch sẽ hoàn hảo. Căn phòng được nhấn mạnh bằng viền màu phát sáng và tag nhỏ xinh xắn ngay cạnh tên phòng.</small>
                        </div>
                        <button onclick="chooseOption('Phương Án 3 (Ảnh Sạch 100% + Viền Aura)')" class="btn btn-outline-teal rounded-pill px-4 fw-bold shadow-sm" style="color:#159a9c; border-color:#159a9c">
                            <i class="bi bi-check2-circle me-1"></i>Chọn Phương Án 3
                        </button>
                    </div>

                    <div class="row g-4">
                        <!-- DIAMOND -->
                        <div class="col-md-6 col-lg-3">
                            <article class="preview-card card-pa3 vip-diamond">
                                <div class="img-wrapper">
                                    <img src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=600&auto=format&fit=crop&q=80" alt="Room 1">
                                    <div class="price-badge">3.800.000 <span>đ/th</span></div>
                                    <button class="btn-heart"><i class="bi bi-heart"></i></button>
                                </div>
                                <div class="p-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="badge text-bg-light border small text-secondary">Căn hộ mini</span>
                                        <span class="small text-muted fw-bold">35 m²</span>
                                    </div>
                                    <h4 class="fs-6 fw-bold text-dark mb-1 text-truncate">
                                        <span class="title-badge-diamond"><i class="bi bi-stars"></i>Tuyển chọn</span>Studio Full Nội Thất Cao Cấp Quận 1
                                    </h4>
                                    <div class="small text-secondary mb-2 text-truncate"><i class="bi bi-geo-alt text-danger me-1"></i>Nguyễn Thị Minh Khai, Quận 1</div>
                                    <div class="d-flex gap-1 flex-wrap">
                                        <span class="amenity-chip">❄️ Máy lạnh</span>
                                        <span class="amenity-chip">🛵 Để xe</span>
                                    </div>
                                </div>
                            </article>
                        </div>

                        <!-- GOLD -->
                        <div class="col-md-6 col-lg-3">
                            <article class="preview-card card-pa3 vip-gold">
                                <div class="img-wrapper">
                                    <img src="https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=600&auto=format&fit=crop&q=80" alt="Room 2">
                                    <div class="price-badge">2.800.000 <span>đ/th</span></div>
                                    <button class="btn-heart"><i class="bi bi-heart"></i></button>
                                </div>
                                <div class="p-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="badge text-bg-light border small text-secondary">Phòng trọ gác</span>
                                        <span class="small text-muted fw-bold">25 m²</span>
                                    </div>
                                    <h4 class="fs-6 fw-bold text-dark mb-1 text-truncate">
                                        <span class="title-badge-gold"><i class="bi bi-fire"></i>Nổi bật</span>Phòng Gác Cao Cấp Gần ĐH Hutech
                                    </h4>
                                    <div class="small text-secondary mb-2 text-truncate"><i class="bi bi-geo-alt text-danger me-1"></i>Điện Biên Phủ, Bình Thạnh</div>
                                    <div class="d-flex gap-1 flex-wrap">
                                        <span class="amenity-chip">❄️ Máy lạnh</span>
                                        <span class="amenity-chip">🚪 WC riêng</span>
                                    </div>
                                </div>
                            </article>
                        </div>

                        <!-- SILVER -->
                        <div class="col-md-6 col-lg-3">
                            <article class="preview-card card-pa3 vip-silver">
                                <div class="img-wrapper">
                                    <img src="https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=600&auto=format&fit=crop&q=80" alt="Room 3">
                                    <div class="price-badge">2.200.000 <span>đ/th</span></div>
                                    <button class="btn-heart"><i class="bi bi-heart"></i></button>
                                </div>
                                <div class="p-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="badge text-bg-light border small text-secondary">Phòng trọ</span>
                                        <span class="small text-muted fw-bold">20 m²</span>
                                    </div>
                                    <h4 class="fs-6 fw-bold text-dark mb-1 text-truncate">
                                        <span class="title-badge-silver"><i class="bi bi-check-circle"></i>Xác thực</span>Phòng Trọ An Ninh Gần Chợ Tân Bình
                                    </h4>
                                    <div class="small text-secondary mb-2 text-truncate"><i class="bi bi-geo-alt text-danger me-1"></i>Lý Thường Kiệt, Tân Bình</div>
                                    <div class="d-flex gap-1 flex-wrap">
                                        <span class="amenity-chip">🛵 Để xe</span>
                                    </div>
                                </div>
                            </article>
                        </div>

                        <!-- NORMAL -->
                        <div class="col-md-6 col-lg-3">
                            <article class="preview-card">
                                <div class="img-wrapper">
                                    <img src="https://images.unsplash.com/photo-1493809842364-78817add7ffb?w=600&auto=format&fit=crop&q=80" alt="Room 4">
                                    <div class="price-badge">1.800.000 <span>đ/th</span></div>
                                    <button class="btn-heart"><i class="bi bi-heart"></i></button>
                                </div>
                                <div class="p-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="badge text-bg-light border small text-secondary">Tin thường</span>
                                        <span class="small text-muted fw-bold">18 m²</span>
                                    </div>
                                    <h4 class="fs-6 fw-bold text-dark mb-1 text-truncate">Phòng Giá Rẻ Cho Sinh Viên Q10</h4>
                                    <div class="small text-secondary mb-2 text-truncate"><i class="bi bi-geo-alt text-danger me-1"></i>Sư Vạn Hạnh, Quận 10</div>
                                </div>
                            </article>
                        </div>
                    </div>
                </div>

            </div>

        </div>

        <!-- BẢNG SO SÁNH TỔNG QUAN -->
        <div class="card border-0 shadow-sm rounded-4 p-4 mt-4 bg-white">
            <h4 class="fw-bold text-dark mb-3"><i class="bi bi-table me-2 text-teal" style="color:#159a9c"></i>Bảng So Sánh Chi Tiết 3 Phương Án</h4>
            <div class="table-responsive">
                <table class="table table-bordered align-middle text-center mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="text-start" style="width:25%">Tiêu chí</th>
                            <th style="width:25%" class="table-primary text-primary fw-bold">🌟 PA 1: Kính Mờ (Glassmorphism)</th>
                            <th style="width:25%" class="table-warning text-dark fw-bold">🎗️ PA 2: Ruy Băng (Corner Ribbon)</th>
                            <th style="width:25%" class="table-info text-teal fw-bold" style="color:#0f766e">💎 PA 3: Ảnh Sạch + Viền Aura</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-start fw-bold">Độ che hình ảnh</td>
                            <td><span class="badge bg-success-subtle text-success">Rất ít (~5%)</span><br><small class="text-muted">Viên con nhộng nhỏ góc trên</small></td>
                            <td><span class="badge bg-warning-subtle text-warning-emphasis">Trung bình (~12%)</span><br><small class="text-muted">Vát chéo 1 góc ảnh</small></td>
                            <td><span class="badge bg-primary-subtle text-primary">0% (Hoàn toàn sạch)</span><br><small class="text-muted">Không chữ nào đè lên ảnh</small></td>
                        </tr>
                        <tr>
                            <td class="text-start fw-bold">Phong cách thiết kế</td>
                            <td>Apple / Airbnb Luxury UI</td>
                            <td>Booking.com / Agoda Hotel style</td>
                            <td>Tối giản hiện đại (Minimalism)</td>
                        </tr>
                        <tr>
                            <td class="text-start fw-bold">Cảm xúc người thuê</td>
                            <td>Phòng chất lượng cao, thẩm mỹ xịn xò</td>
                            <td>Phòng chuyên nghiệp, chuẩn du lịch</td>
                            <td>Cực kỳ trung thực, tôn trọng hình ảnh thực tế</td>
                        </tr>
                        <tr>
                            <td class="text-start fw-bold">Cấp độ VIP hiển thị</td>
                            <td>
                                <div><strong class="text-teal" style="color:#0f766e">✨ Tuyển Chọn</strong> (VIP Kim Cương)</div>
                                <div><strong class="text-warning">🔥 Đang Quan Tâm</strong> (VIP Vàng)</div>
                                <div><strong class="text-secondary">✓ Đã Thẩm Định</strong> (VIP Bạc)</div>
                            </td>
                            <td>
                                <div><strong>TUYỂN CHỌN</strong> (Xanh lam)</div>
                                <div><strong>NỔI BẬT</strong> (Cam vàng)</div>
                                <div><strong>XÁC THỰC</strong> (Ghi xám)</div>
                            </td>
                            <td>
                                <div><span class="title-badge-diamond"><i class="bi bi-stars"></i>Tuyển chọn</span> + Viền xanh ngọc</div>
                                <div><span class="title-badge-gold"><i class="bi bi-fire"></i>Nổi bật</span> + Viền vàng</div>
                                <div><span class="title-badge-silver"><i class="bi bi-check-circle"></i>Xác thực</span> + Viền xám</div>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-start fw-bold">Thao tác lựa chọn</td>
                            <td>
                                <button onclick="chooseOption('Phương Án 1 (Glassmorphism Luxury)')" class="btn btn-sm btn-teal text-white rounded-pill px-3 fw-bold" style="background:#159a9c">
                                    Áp dụng PA 1
                                </button>
                            </td>
                            <td>
                                <button onclick="chooseOption('Phương Án 2 (Corner Ribbon Hotel Style)')" class="btn btn-sm btn-warning text-dark rounded-pill px-3 fw-bold">
                                    Áp dụng PA 2
                                </button>
                            </td>
                            <td>
                                <button onclick="chooseOption('Phương Án 3 (Ảnh Sạch 100% + Viền Aura)')" class="btn btn-sm btn-outline-teal rounded-pill px-3 fw-bold" style="color:#159a9c; border-color:#159a9c">
                                    Áp dụng PA 3
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- MODAL CHỌN PHƯƠNG ÁN -->
    <div class="modal fade" id="chooseModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-body p-4 text-center">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px; background: #ccfbf1; color: #0f766e; font-size: 2rem;">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                    <h4 class="fw-bold text-dark mb-2">Lựa Chọn Xuất Sắc!</h4>
                    <p class="text-muted mb-3">Bạn đã chọn <strong id="selectedOptionName" class="text-teal" style="color:#159a9c">Phương Án 1</strong>.</p>
                    <div class="alert alert-light border small text-start mb-4">
                        <i class="bi bi-info-circle me-1 text-primary"></i>Hãy quay lại khung chat và bảo: <strong>"Áp dụng phương án [1/2/3]"</strong>, Antigravity sẽ tiến hành áp dụng đồng bộ ngay lập tức lên toàn bộ hệ thống!
                    </div>
                    <button type="button" class="btn btn-teal text-white rounded-pill px-4 fw-bold" data-bs-dismiss="modal" style="background:#159a9c">
                        Đã Hiểu
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function selectFilter(opt, btn) {
            document.querySelectorAll('.filter-tab-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const p1 = document.getElementById('sectionPA1');
            const p2 = document.getElementById('sectionPA2');
            const p3 = document.getElementById('sectionPA3');

            if (opt === 'all') {
                p1.style.display = 'block';
                p2.style.display = 'block';
                p3.style.display = 'block';
            } else if (opt === 'pa1') {
                p1.style.display = 'block';
                p2.style.display = 'none';
                p3.style.display = 'none';
            } else if (opt === 'pa2') {
                p1.style.display = 'none';
                p2.style.display = 'block';
                p3.style.display = 'none';
            } else if (opt === 'pa3') {
                p1.style.display = 'none';
                p2.style.display = 'none';
                p3.style.display = 'block';
            }
        }

        function chooseOption(name) {
            document.getElementById('selectedOptionName').textContent = name;
            const modal = new bootstrap.Modal(document.getElementById('chooseModal'));
            modal.show();
        }
    </script>
</body>
</html>
