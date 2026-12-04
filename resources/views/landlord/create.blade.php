@extends('layouts.landlord')

@section('title', 'Đăng tin phòng trọ mới | NhaTroTot Studio')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.css" />
<style>
    .custom-pin-marker {
        cursor: grab;
    }
    .custom-pin-marker:active {
        cursor: grabbing;
    }
    #pickerMap .leaflet-control-layers {
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        font-size: 0.8rem;
        font-weight: 600;
        border: 1px solid #cbd5e1;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(4px);
    }
    #pickerMap .leaflet-bar a {
        background-color: #fff;
        color: #334155;
        border-bottom: 1px solid #e2e8f0;
    }

    /* Ghim cờ đỏ định vị phong cách NhaTroTot */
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
    .user-flag-marker:active {
        cursor: grabbing;
    }

    /* Nút định vị GPS vị trí hiện tại nổi trên bản đồ giống Tìm phòng */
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
        color: #159a9c;
        font-size: 1.15rem;
        line-height: 1;
    }
    .btn-current-location:hover {
        background: #ffffff;
        color: #159a9c;
        border-color: #159a9c;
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

    /* BẢO VỆ TUYỆT ĐỐI: Không cho bất kỳ CSS cha nào ghi đè kích thước ô gạch bản đồ Leaflet */
    #pickerMap img,
    .leaflet-container img,
    .leaflet-tile-pane img,
    .leaflet-tile {
        width: 256px !important;
        height: 256px !important;
        max-width: none !important;
        max-height: none !important;
        object-fit: fill !important;
        display: inline !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        padding: 0 !important;
        margin: 0 !important;
        background: transparent !important;
    }
</style>
@endpush

@section('content')
<div class="mb-4">
    <a class="btn btn-sm btn-light border rounded-pill px-3 fw-semibold text-secondary d-inline-flex align-items-center gap-1 mb-3" href="{{ route('landlord.posts.index') }}">
        <i class="bi bi-arrow-left"></i> Quay lại danh sách tin
    </a>
    <h1 class="h3 fw-bold mb-1 text-dark">Đăng phòng trọ mới</h1>
    <p class="text-muted small mb-0">Hệ thống áp dụng <strong>Mô hình đánh giá rủi ro (Risk Scoring)</strong> tự động. Tin đăng đầy đủ, rõ ràng và trung thực sẽ được duyệt nhanh nhất.</p>
</div>

<form action="{{ route('landlord.posts.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row g-4">
        <!-- CỘT TRÁI (8 CỘT): FORM NHẬP LIỆU -->
        <div class="col-lg-8">
            <!-- PHẦN 1: THÔNG TIN CƠ BẢN -->
            <div class="landlord-card p-4 mb-4">
                <h2 class="h6 fw-bold text-dark mb-3 d-flex align-items-center gap-2">
                    <span class="badge bg-primary rounded-circle" style="width: 24px; height: 24px; display: inline-flex; align-items: center; justify-content: center; font-size: 0.75rem;">1</span>
                    <span>Thông tin cơ bản & Giá thuê</span>
                </h2>

                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-bold small text-secondary" for="title">Tiêu đề tin đăng <span class="text-danger">*</span></label>
                        <input class="form-control rounded-3 py-2 px-3 @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title') }}" placeholder="Ví dụ: Phòng trọ đầy đủ nội thất ban công thoáng mát gần ĐH Bách Khoa" required>
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-secondary" for="category_id">Loại hình phòng trọ <span class="text-danger">*</span></label>
                        <select class="form-select rounded-3 py-2 px-3 @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
                            <option value="">-- Chọn loại phòng --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-secondary" for="price">Giá thuê mỗi tháng <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input class="form-control rounded-start-3 py-2 px-3 @error('price') is-invalid @enderror" id="price" name="price" type="number" min="0" value="{{ old('price') }}" placeholder="3500000" required>
                            <span class="input-group-text rounded-end-3 bg-light fw-bold text-muted">VNĐ / tháng</span>
                            @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-secondary" for="area">Diện tích phòng (m²)</label>
                        <div class="input-group">
                            <input class="form-control rounded-start-3 py-2 px-3 @error('area') is-invalid @enderror" id="area" name="area" type="number" min="0" step="0.1" value="{{ old('area') }}" placeholder="25">
                            <span class="input-group-text rounded-end-3 bg-light text-muted">m²</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PHẦN 2: ĐỊA CHỈ & ĐỊNH VỊ BẢN ĐỒ CHI TIẾT -->
            <div class="landlord-card p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <h2 class="h6 fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                        <span class="badge bg-primary rounded-circle" style="width: 24px; height: 24px; display: inline-flex; align-items: center; justify-content: center; font-size: 0.75rem;">2</span>
                        <span>Địa chỉ &amp; Bản đồ định vị phòng trọ</span>
                    </h2>
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1 small fw-medium">
                        <i class="bi bi-geo-alt-fill me-1"></i>Đồng bộ 2 chiều: Chọn địa chỉ hoặc Kéo thả bản đồ
                    </span>
                </div>

                <!-- 1. BỘ CHỌN PHÂN CẤP HÀNH CHÍNH (Cascade Dropdowns) -->
                <div class="row g-2 mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-secondary mb-1" for="selectCity">
                            Tỉnh / Thành phố <span class="text-danger">*</span>
                        </label>
                        <select class="form-select rounded-3 py-2 px-3 small @error('city') is-invalid @enderror" id="selectCity" name="city">
                            <option value="TP. Hồ Chí Minh" @selected(old('city', 'TP. Hồ Chí Minh') === 'TP. Hồ Chí Minh')>TP. Hồ Chí Minh</option>
                            <option value="Hà Nội" @selected(old('city') === 'Hà Nội')>Hà Nội</option>
                            <option value="Đà Nẵng" @selected(old('city') === 'Đà Nẵng')>Đà Nẵng</option>
                            <option value="Bình Dương" @selected(old('city') === 'Bình Dương')>Bình Dương</option>
                            <option value="Cần Thơ" @selected(old('city') === 'Cần Thơ')>Cần Thơ</option>
                        </select>
                        @error('city') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-secondary mb-1" for="selectDistrict">
                            Quận / Huyện <span class="text-danger">*</span>
                        </label>
                        <select class="form-select rounded-3 py-2 px-3 small @error('district') is-invalid @enderror" id="selectDistrict" name="district">
                            <option value="">-- Đang nạp danh sách --</option>
                        </select>
                        @error('district') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-secondary mb-1" for="selectWard">
                            Phường / Xã
                        </label>
                        <select class="form-select rounded-3 py-2 px-3 small @error('ward') is-invalid @enderror" id="selectWard" name="ward">
                            <option value="">-- Chọn Phường / Xã --</option>
                        </select>
                        @error('ward') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <!-- 2. SỐ NHÀ, NGÕ/HẺM, ĐƯỜNG KÈM AUTOCOMPLETE GỢI Ý -->
                <div class="mb-3 position-relative">
                    <label class="form-label fw-bold small text-secondary mb-1" for="streetAddressInput">
                        Số nhà, ngõ/hẻm &amp; Tên đường <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-geo-alt"></i></span>
                        <input class="form-control border-start-0 py-2 px-3 @error('street_address') is-invalid @enderror" 
                               id="streetAddressInput" name="street_address" value="{{ old('street_address') }}" 
                               placeholder="Gõ số nhà, tên đường (VD: 12 Trịnh Đình Thảo hoặc 24/5i Bến Lội...)" autocomplete="off">
                        <button class="btn btn-outline-primary px-3 fw-semibold" type="button" id="btnGeocodeStreet" title="Tìm và định vị địa chỉ này trên bản đồ">
                            <i class="bi bi-search me-1"></i>Định vị
                        </button>
                    </div>
                    <!-- Menu dropdown gợi ý Autocomplete -->
                    <div id="autocompleteList" class="dropdown-menu w-100 shadow-lg border rounded-3 mt-1 py-1" style="display:none; max-height:260px; overflow-y:auto; z-index:1050;"></div>
                    <div class="d-flex justify-content-between align-items-center mt-1 flex-wrap gap-2">
                        <small class="text-muted" style="font-size:0.75rem">
                            <i class="bi bi-magic text-warning me-1"></i>Tự động gợi ý địa chỉ khi gõ. Bấm vào gợi ý để bản đồ tự động bay tới và cắm ghim.
                        </small>
                        <a href="https://www.google.com/maps" id="btnOpenGoogleMaps" class="small text-decoration-none fw-semibold" target="_blank" style="color: #159a9c; font-size:0.75rem">
                            <i class="bi bi-box-arrow-up-right me-1"></i>Tra cứu Google Maps
                        </a>
                    </div>
                    @error('street_address') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>

                <!-- 3. CHỈ DẪN HẺM & NHẬN DIỆN PHÒNG TRỌ -->
                <div class="mb-3">
                    <label class="form-label fw-bold small text-secondary mb-1" for="landmarkNote">
                        <i class="bi bi-signpost-split me-1 text-primary"></i>Chỉ dẫn nhận diện &amp; Chỉ dẫn hẻm <span class="text-muted fw-normal">(Không bắt buộc)</span>
                    </label>
                    <input class="form-control rounded-3 py-2 px-3 @error('landmark_note') is-invalid @enderror" 
                           id="landmarkNote" name="landmark_note" value="{{ old('landmark_note') }}" 
                           placeholder="Ví dụ: Vào hẻm 24 quẹo trái ở ngã ba đầu tiên, nhà cửa cuốn xanh đối diện tạp hóa Cô Ba...">
                    <small class="text-muted" style="font-size:0.75rem">Rất hữu ích để người thuê tìm đúng nhà trong các con hẻm ngoằn ngoèo tại đô thị.</small>
                    @error('landmark_note') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- 4. THẺ XEM TRƯỚC ĐỊA CHỈ THỜI GIAN THỰC (ADDRESS LIVE PREVIEW CARD) -->
                <div class="address-preview-card p-3 rounded-3 mb-3 border position-relative" style="background: linear-gradient(135deg, #f0fdf4 0%, #e6fffa 100%); border-color: #99f6e4 !important;">
                    <div class="d-flex justify-content-between align-items-center mb-1 flex-wrap gap-2">
                        <span class="badge bg-success text-white px-2 py-1 small fw-semibold d-inline-flex align-items-center gap-1">
                            <i class="bi bi-geo-alt-fill"></i> ĐỊA CHỈ HIỂN THỊ CÔNG KHAI TRÊN TIN ĐĂNG
                        </span>
                        <div class="d-flex align-items-center gap-2">
                            <span class="text-success small fw-medium" style="font-size: 0.75rem;">
                                <i class="bi bi-lightning-charge-fill"></i> Tự động đồng bộ thời gian thực
                            </span>
                            <button type="button" class="btn btn-sm btn-outline-secondary bg-white py-0 px-2 rounded-pill" id="btnToggleManualAddress" style="font-size: 0.75rem;" title="Bấm để chỉnh sửa câu chữ chuỗi địa chỉ nếu muốn">
                                <i class="bi bi-pencil-square me-1"></i>Chỉnh sửa chuỗi
                            </button>
                        </div>
                    </div>
                    
                    <!-- Dòng hiển thị địa chỉ thời gian thực -->
                    <div class="address-display-text text-dark fw-bold py-1" id="addressLivePreview" style="font-size: 0.98rem; min-height: 26px;">
                        {{ old('address') ?: 'Chưa có địa chỉ. Vui lòng chọn quận/huyện hoặc cắm ghim trên bản đồ...' }}
                    </div>

                    <!-- Ô input ẩn/mở khi cần chỉnh sửa chuỗi gửi đi -->
                    <div id="manualAddressWrapper" style="display: none;" class="mt-2 pt-2 border-top border-success-subtle">
                        <label class="form-label small fw-semibold text-secondary mb-1">
                            Chuỗi địa chỉ gửi đi (Bạn có thể tinh chỉnh lại nếu muốn):
                        </label>
                        <div class="input-group input-group-sm">
                            <input class="form-control rounded-start-2 py-1 px-3 bg-white" id="address" name="address" value="{{ old('address') }}" placeholder="Địa chỉ tự động tổng hợp theo các mục chọn ở trên...">
                            <button class="btn btn-outline-success" type="button" id="btnSyncAddress" title="Làm mới lại chuỗi địa chỉ từ các ô chọn">
                                <i class="bi bi-arrow-repeat me-1"></i>Đồng bộ lại
                            </button>
                        </div>
                    </div>
                    <input type="hidden" id="addressHiddenSync" name="address_sync" value="{{ old('address') }}">
                    @error('address') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>

                <!-- 5. TÙY CHỌN QUYỀN RIÊNG TƯ & HIỂN THỊ VỊ TRÍ -->
                <div class="location-privacy-container p-3 bg-white rounded-3 border mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-1">
                        <label class="form-label fw-bold small text-dark mb-0 d-flex align-items-center gap-1">
                            <i class="bi bi-shield-lock-fill text-primary"></i>Quyền riêng tư vị trí trên bản đồ công khai
                        </label>
                        <span class="text-muted small" style="font-size: 0.74rem;">Chủ trọ có toàn quyền lựa chọn</span>
                    </div>
                    <div class="row g-2">
                        <div class="col-sm-6">
                            <label class="privacy-option-card d-block p-2.5 rounded-3 border h-100 position-relative" for="privacyExact" style="cursor: pointer; transition: all 0.2s ease;">
                                <div class="d-flex align-items-start gap-2">
                                    <input class="form-check-input mt-1" type="radio" name="location_privacy" id="privacyExact" value="exact" {{ old('location_privacy', 'exact') === 'exact' ? 'checked' : '' }}>
                                    <div>
                                        <div class="fw-bold text-dark small d-flex align-items-center gap-1">
                                            <span>🎯 Hiển thị chính xác</span>
                                            <span class="badge bg-success-subtle text-success py-0 px-1.5 rounded-pill" style="font-size:0.65rem;">Khuyên dùng</span>
                                        </div>
                                        <p class="text-secondary mb-0 mt-0.5" style="font-size: 0.74rem; line-height: 1.35;">
                                            Hiện số nhà và ghim đỏ 🚩 trên bản đồ để khách dễ tìm đường đến xem phòng.
                                        </p>
                                    </div>
                                </div>
                            </label>
                        </div>
                        <div class="col-sm-6">
                            <label class="privacy-option-card d-block p-2.5 rounded-3 border h-100 position-relative" for="privacyApprox" style="cursor: pointer; transition: all 0.2s ease;">
                                <div class="d-flex align-items-start gap-2">
                                    <input class="form-check-input mt-1" type="radio" name="location_privacy" id="privacyApprox" value="approximate" {{ old('location_privacy') === 'approximate' ? 'checked' : '' }}>
                                    <div>
                                        <div class="fw-bold text-dark small d-flex align-items-center gap-1">
                                            <span>🛡️ Bán kính tương đối (~200m)</span>
                                        </div>
                                        <p class="text-secondary mb-0 mt-0.5" style="font-size: 0.74rem; line-height: 1.35;">
                                            Chỉ vẽ vòng tròn khu vực xung quanh. Bảo mật số nhà cho đến khi khách liên hệ.
                                        </p>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- 6. KHU VỰC BẢN ĐỒ TƯƠNG TÁC NÂNG CAO -->
                <div class="p-3 bg-light rounded-4 border position-relative">
                    <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                        <div>
                            <label class="form-label fw-bold text-dark small mb-0 d-flex align-items-center gap-1">
                                <i class="bi bi-geo-alt-fill text-danger"></i> Bản đồ xác định vị trí phòng trọ thực tế
                            </label>
                            <span class="text-muted d-block" style="font-size: 0.73rem;">Bấm trực tiếp hoặc kéo thả <strong>cờ đỏ 🚩</strong> để chọn đúng vị trí cửa nhà</span>
                        </div>
                    </div>

                    <!-- THANH ĐIỀU KHIỂN BẢN ĐỒ: TÌM KIẾM NHANH + CHỌN TRƯỜNG ĐH / ĐIỂM MỐC (GIỐNG TÌM PHÒNG) -->
                    <div class="row g-2 mb-2">
                        <div class="col-md-7 position-relative">
                            <div class="input-group input-group-sm shadow-sm bg-white rounded-pill overflow-hidden border">
                                <span class="input-group-text bg-white border-0 text-muted ps-3"><i class="bi bi-search"></i></span>
                                <input type="text" id="mapOverlaySearch" class="form-control border-0 py-2 small" placeholder="Gõ tên trường, chợ, địa danh (VD: UEH, Bách Khoa, IUH...)" autocomplete="off">
                                <button class="btn btn-primary border-0 px-3 fw-bold" type="button" id="btnMapSearchExec">Bay tới</button>
                            </div>
                            <div id="mapOverlayResults" class="dropdown-menu w-100 shadow border rounded-3 mt-1 py-1" style="display:none; max-height:220px; overflow-y:auto; z-index:1001;"></div>
                        </div>
                        <div class="col-md-5">
                            <select class="form-select form-select-sm rounded-pill shadow-sm border py-2 px-3 fw-semibold text-secondary" id="quickLandmarkSelect">
                                <option value="">🏫 Chọn nhanh trường ĐH / Điểm mốc...</option>
                                <option value="dh_kinh_te" data-lat="10.7828" data-lng="106.6961" data-district="Quận 3">ĐH Kinh Tế UEH (Q.3)</option>
                                <option value="dh_bach_khoa" data-lat="10.7721" data-lng="106.6579" data-district="Quận 10">ĐH Bách Khoa TP.HCM (Q.10)</option>
                                <option value="dh_cong_nghiep" data-lat="10.8222" data-lng="106.6875" data-district="Gò Vấp">ĐH Công Nghiệp IUH (Gò Vấp)</option>
                                <option value="dh_quoc_gia" data-lat="10.8700" data-lng="106.8030" data-district="TP. Thủ Đức">Làng ĐH Quốc Gia (TP. Thủ Đức)</option>
                                <option value="dh_hutech" data-lat="10.8013" data-lng="106.7145" data-district="Bình Thạnh">ĐH Hutech (Bình Thạnh)</option>
                                <option value="dh_su_pham_kt" data-lat="10.8510" data-lng="106.7720" data-district="TP. Thủ Đức">ĐH Sư Phạm Kỹ Thuật (Thủ Đức)</option>
                                <option value="dh_ton_duc_thang" data-lat="10.7325" data-lng="106.6992" data-district="Quận 7">ĐH Tôn Đức Thắng (Quận 7)</option>
                                <option value="dh_khtn" data-lat="10.7628" data-lng="106.6825" data-district="Quận 5">ĐH Khoa Học Tự Nhiên (Quận 5)</option>
                                <option value="cd_cntt_itc" data-lat="10.77472" data-lng="106.63439" data-district="Tân Phú">CĐ CNTT ITC (12 Trịnh Đình Thảo)</option>
                                <option value="hang_xanh" data-lat="10.8016" data-lng="106.7118" data-district="Bình Thạnh">Ngã Tư Hàng Xanh (Bình Thạnh)</option>
                                <option value="cho_ben_thanh" data-lat="10.7725" data-lng="106.6980" data-district="Quận 1">Chợ Bến Thành (Quận 1)</option>
                                <option value="tan_son_nhat" data-lat="10.8185" data-lng="106.6588" data-district="Tân Bình">Sân bay Tân Sơn Nhất</option>
                                <option value="aeon_tan_phu" data-lat="10.8011" data-lng="106.6166" data-district="Tân Phú">Aeon Mall Tân Phú</option>
                            </select>
                        </div>
                    </div>

                    <!-- KHUNG BẢN ĐỒ KÈM NÚT GPS NỔI -->
                    <div class="position-relative mb-2">
                        <!-- Nút GPS vị trí hiện tại nổi góc trên bên trái bản đồ giống trang Tìm phòng -->
                        <button type="button" class="btn-current-location" id="btnMyPos" title="Lấy tọa độ vị trí bạn đang đứng">
                            <i class="bi bi-crosshair"></i>
                            <span>Vị trí hiện tại của tôi</span>
                        </button>

                        <!-- BẢN ĐỒ LEAFLET -->
                        <div id="pickerMap" class="rounded-4 border shadow-sm position-relative" style="height: 380px; width: 100%; z-index: 1;"></div>
                    </div>

                    <!-- THÔNG BÁO VỊ TRÍ REVERSE GEOCODING -->
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 py-1 mb-2">
                        <small class="text-success fw-semibold" id="reverseGeoNotice" style="font-size: 0.78rem;">
                            <i class="bi bi-check-circle-fill me-1"></i>Đã ghim vị trí. Kéo cờ đỏ 🚩 để tinh chỉnh đến đúng vị trí phòng.
                        </small>
                        <small class="text-muted fw-semibold font-monospace" style="font-size: 0.75rem;">
                            <i class="bi bi-geo-alt text-danger me-1"></i><span id="pinCoordsPreview">10.77210, 106.65790</span>
                        </small>
                    </div>

                    <!-- TIỆN ÍCH LÂN CẬN TỰ ĐỘNG TÍNH TOÁN (Auto-computed Landmarks) -->
                    <div id="nearbyLandmarksBox" class="p-2 bg-white rounded-3 border mb-2" style="font-size: 0.75rem;">
                        <div class="d-flex align-items-center gap-1 text-secondary mb-1 fw-semibold">
                            <i class="bi bi-compass text-primary"></i>Tiện ích &amp; Trường ĐH gần phòng trọ nhất (Tự động tính toán):
                        </div>
                        <div id="nearbyLandmarksList" class="d-flex flex-wrap gap-1">
                            <span class="text-muted">Đang tính toán theo vị trí ghim...</span>
                        </div>
                    </div>

                    <!-- ACCORDION / TOGGLE: NHẬP TỌA ĐỘ THỦ CÔNG (Tinh gọn) -->
                    <details class="bg-white rounded-3 border p-2 mt-2">
                        <summary class="small fw-semibold text-secondary user-select-none" style="cursor: pointer;">
                            <i class="bi bi-sliders me-1 text-primary"></i>Tùy chọn nâng cao: Nhập / Dán tọa độ thủ công Lat &amp; Lng
                        </summary>
                        <div class="row g-2 pt-2 mt-1 border-top">
                            <div class="col-md-5">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light text-muted fw-semibold">Vĩ độ (Lat)</span>
                                    <input type="number" step="0.0000001" class="form-control" name="latitude" id="inputLat" value="{{ old('latitude', '10.7721') }}" placeholder="10.7721">
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light text-muted fw-semibold">Kinh độ (Lng)</span>
                                    <input type="number" step="0.0000001" class="form-control" name="longitude" id="inputLng" value="{{ old('longitude', '106.6579') }}" placeholder="106.6579">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-sm btn-outline-secondary w-100 py-1" onclick="pasteCoordinatesPrompt()" title="Dán cặp tọa độ đã copy từ Google Maps">
                                    <i class="bi bi-clipboard-check me-1"></i>Dán tọa độ
                                </button>
                            </div>
                            <div class="col-12">
                                <div class="d-flex gap-1 flex-wrap align-items-center pt-1">
                                    <small class="text-muted me-1" style="font-size: 0.73rem;">Ghim nhanh quận:</small>
                                    <button type="button" class="btn btn-sm btn-light border py-0 px-2 rounded-pill" style="font-size: 0.72rem;" onclick="setMapCoords(10.7721, 106.6579)">Quận 10</button>
                                    <button type="button" class="btn btn-sm btn-light border py-0 px-2 rounded-pill" style="font-size: 0.72rem;" onclick="setMapCoords(10.7650, 106.6020)">Bình Tân</button>
                                    <button type="button" class="btn btn-sm btn-light border py-0 px-2 rounded-pill" style="font-size: 0.72rem;" onclick="setMapCoords(10.8700, 106.8030)">Làng ĐH Thủ Đức</button>
                                    <button type="button" class="btn btn-sm btn-light border py-0 px-2 rounded-pill" style="font-size: 0.72rem;" onclick="setMapCoords(10.7900, 106.6280)">Tân Phú</button>
                                    <button type="button" class="btn btn-sm btn-light border py-0 px-2 rounded-pill" style="font-size: 0.72rem;" onclick="setMapCoords(10.8016, 106.7118)">Bình Thạnh</button>
                                    <button type="button" class="btn btn-sm btn-light border py-0 px-2 rounded-pill" style="font-size: 0.72rem;" onclick="setMapCoords(10.7540, 106.6630)">Quận 5</button>
                                </div>
                            </div>
                        </div>
                    </details>
                </div>
            </div>

            <!-- PHẦN 3: MÔ TẢ & HÌNH ẢNH -->
            <div class="landlord-card p-4 mb-4">
                <h2 class="h6 fw-bold text-dark mb-3 d-flex align-items-center gap-2">
                    <span class="badge bg-primary rounded-circle" style="width: 24px; height: 24px; display: inline-flex; align-items: center; justify-content: center; font-size: 0.75rem;">3</span>
                    <span>Mô tả chi tiết & Hình ảnh thực tế</span>
                </h2>

                <div class="mb-3">
                    <label class="form-label fw-bold small text-secondary" for="description">Mô tả phòng trọ</label>
                    <textarea class="form-control rounded-3 p-3 @error('description') is-invalid @enderror" id="description" name="description" rows="4" placeholder="Mô tả cụ thể về tiện ích (máy lạnh, máy giặt, gác lửng, chỗ để xe), giờ giấc tự do, an ninh khu vực...">{{ old('description') }}</textarea>
                </div>

                <div class="mb-2">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label fw-bold small text-secondary mb-0" for="imagesInput">
                            Hình ảnh chi tiết phòng trọ <span class="text-danger">*</span>
                        </label>
                        <span class="badge bg-danger rounded-pill px-3 py-1" id="minPhotosBadge">
                            <i class="bi bi-shield-check me-1"></i>Bắt buộc tối thiểu 3 ảnh
                        </span>
                    </div>

                    <div class="alert alert-light border rounded-3 p-3 mb-3">
                        <div class="d-flex gap-2">
                            <i class="bi bi-camera-fill text-primary fs-5 mt-1"></i>
                            <div class="small">
                                <strong>Yêu cầu kiểm duyệt của Quản trị viên:</strong>
                                <p class="text-muted mb-2">Chủ trọ buộc phải tải lên <strong>ít nhất 3 hình ảnh thực tế</strong> chụp rõ các góc của phòng trọ:</p>
                                <div class="row g-2 text-secondary">
                                    <div class="col-sm-6">📸 <strong>Ảnh 1:</strong> Toàn cảnh phòng / không gian chính</div>
                                    <div class="col-sm-6">📸 <strong>Ảnh 2:</strong> Khu vực ngủ / gác lửng / giường</div>
                                    <div class="col-sm-6">📸 <strong>Ảnh 3:</strong> Nhà vệ sinh / khu vực bồn rửa</div>
                                    <div class="col-sm-6">📸 <strong>Ảnh 4+:</strong> Bếp, ban công, chỗ để xe, cửa ra vào...</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Input file ẩn hỗ trợ chọn nhiều ảnh -->
                    <input class="d-none @error('images') is-invalid @enderror @error('images.*') is-invalid @enderror" 
                           id="imagesInput" 
                           name="images[]" 
                           type="file" 
                           accept="image/jpeg,image/png,image/jpg,image/webp" 
                           multiple>

                    <!-- Vùng kéo thả / nút bấm chọn ảnh -->
                    <div class="image-dropzone rounded-4 border-2 border-dashed text-center p-4" 
                         id="dropZone" 
                         style="background: #f8fafc; border-color: #cbd5e1; cursor: pointer; transition: all 0.2s ease;">
                        <i class="bi bi-cloud-arrow-up-fill fs-1 text-primary d-block mb-2"></i>
                        <h6 class="fw-bold text-dark mb-1">Kéo thả ảnh vào đây hoặc nhấp để chọn</h6>
                        <p class="text-muted small mb-3">Hỗ trợ JPG, PNG, WEBP (Tối đa 10 ảnh, mỗi ảnh tối đa 5 MB)</p>
                        <button type="button" class="btn btn-sm btn-primary rounded-pill px-4 py-2 fw-semibold" onclick="document.getElementById('imagesInput').click()">
                            <i class="bi bi-folder-plus me-1"></i> Chọn hình ảnh chi tiết (Tối thiểu 3 ảnh)
                        </button>
                    </div>

                    @error('images') 
                        <div class="text-danger small mt-2 fw-bold"><i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $message }}</div> 
                    @enderror
                    @error('images.*') 
                        <div class="text-danger small mt-1 fw-bold"><i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $message }}</div> 
                    @enderror

                    <!-- Thanh đếm & Trạng thái ảnh -->
                    <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top">
                        <div class="small fw-semibold">
                            Đã chọn: <span id="photoCountDisplay" class="fw-bold text-danger">0</span> / 10 ảnh
                        </div>
                        <div id="photoStatusBadge">
                            <span class="badge bg-warning text-dark"><i class="bi bi-exclamation-triangle-fill me-1"></i>Chưa đủ ảnh (Cần thêm ít nhất 3 ảnh)</span>
                        </div>
                    </div>

                    <!-- Lưới hiển thị danh sách ảnh đã chọn xem trước -->
                    <div class="row g-2 mt-2" id="previewGrid">
                        <!-- Render qua Javascript -->
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mb-4">
                <a class="btn btn-light rounded-pill px-4 fw-semibold" href="{{ route('landlord.posts.index') }}">Hủy bỏ</a>
                <button class="btn btn-ll-primary px-5 py-2 fw-bold shadow" type="submit" id="btnSubmitPost">
                    <i class="bi bi-send-fill me-1"></i> Gửi duyệt tin đăng
                </button>
            </div>
        </div>

        <!-- CỘT PHẢI (4 CỘT): HƯỚNG DẪN & LIVE PREVIEW -->
        <div class="col-lg-4">
            <div class="sticky-top" style="top: 90px; z-index: 10;">
                <!-- Card Mẹo đăng tin -->
                <div class="landlord-card p-4 mb-4">
                    <h2 class="h6 fw-bold text-dark mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-lightbulb-fill text-warning"></i>
                        <span>Mẹo đăng tin hiệu quả</span>
                    </h2>
                    <ul class="small text-secondary ps-3 mb-0 d-flex flex-column gap-2">
                        <li><strong>Tiêu đề rõ ràng:</strong> Nêu rõ loại phòng và địa điểm (ví dụ gần trường ĐH nào).</li>
                        <li><strong>Giá thuê minh bạch:</strong> Điền chính xác giá phòng, ghi chú thêm phí điện nước (nếu có).</li>
                        <li><strong>Ảnh chụp thực tế:</strong> Chụp phòng gọn gàng, đủ ánh sáng giúp tăng 300% tỷ lệ gọi điện.</li>
                        <li><strong>Ghim đúng GPS:</strong> Giúp phòng trọ của bạn xuất hiện trên bản đồ tìm kiếm thông minh.</li>
                    </ul>
                </div>

                <!-- Card Cam kết An toàn -->
                <div class="landlord-card p-4 bg-light border-0">
                    <div class="d-flex align-items-center gap-2 text-success fw-bold small mb-2">
                        <i class="bi bi-shield-check fs-5"></i>
                        <span>Kiểm duyệt an toàn NhaTroTot</span>
                    </div>
                    <p class="small text-muted mb-0">
                        Bài đăng sẽ được hệ thống AI và Quản trị viên đối soát trong vòng <strong>15 - 30 phút</strong>. Bạn có thể theo dõi trạng thái bất cứ lúc nào tại mục <em>Bài đăng của tôi</em>.
                    </p>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    // Quản lý danh sách tệp ảnh qua DataTransfer
    const dt = new DataTransfer();
    const imagesInput = document.getElementById('imagesInput');
    const dropZone = document.getElementById('dropZone');
    const previewGrid = document.getElementById('previewGrid');
    const photoCountDisplay = document.getElementById('photoCountDisplay');
    const photoStatusBadge = document.getElementById('photoStatusBadge');
    const form = document.querySelector('form');

    function renderPreviews() {
        previewGrid.innerHTML = '';
        const count = dt.files.length;
        photoCountDisplay.textContent = count;

        if (count < 3) {
            photoCountDisplay.className = 'fw-bold text-danger fs-5';
            photoStatusBadge.innerHTML = `<span class="badge bg-danger px-3 py-2"><i class="bi bi-exclamation-triangle-fill me-1"></i>Chưa đủ ảnh (Cần thêm ít nhất ${3 - count} ảnh nữa)</span>`;
        } else {
            photoCountDisplay.className = 'fw-bold text-success fs-5';
            photoStatusBadge.innerHTML = `<span class="badge bg-success px-3 py-2"><i class="bi bi-check-circle-fill me-1"></i>Đã đủ ảnh gửi duyệt (${count} ảnh chi tiết)</span>`;
        }

        Array.from(dt.files).forEach((file, index) => {
            const col = document.createElement('div');
            col.className = 'col-6 col-sm-4 col-md-3 position-relative';
            
            const isPrimary = index === 0;
            const badgeHtml = isPrimary 
                ? '<span class="position-absolute top-0 start-0 m-2 badge bg-primary shadow-sm"><i class="bi bi-star-fill me-1"></i>Ảnh bìa</span>' 
                : `<span class="position-absolute top-0 start-0 m-2 badge bg-dark bg-opacity-75 shadow-sm">Ảnh #${index + 1}</span>`;

            col.innerHTML = `
                <div class="card h-100 border rounded-3 overflow-hidden shadow-sm position-relative">
                    ${badgeHtml}
                    <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2 rounded-circle p-0 d-flex align-items-center justify-content-center shadow-sm" style="width: 24px; height: 24px;" onclick="removeImage(${index})" title="Xóa ảnh này">
                        <i class="bi bi-x fs-6"></i>
                    </button>
                    <img src="${URL.createObjectURL(file)}" class="w-100" style="height: 120px; object-fit: cover;" alt="Ảnh chi tiết phòng">
                    <div class="p-1 px-2 text-truncate small bg-white text-muted" style="font-size: 0.72rem;">${file.name}</div>
                </div>
            `;
            previewGrid.appendChild(col);
        });

        // Đồng bộ tệp vào thẻ input
        imagesInput.files = dt.files;
    }

    window.removeImage = function(index) {
        dt.items.remove(index);
        renderPreviews();
    };

    function handleFiles(files) {
        let added = 0;
        for (let i = 0; i < files.length; i++) {
            if (dt.files.length >= 10) {
                alert('Bạn chỉ có thể tải lên tối đa 10 hình ảnh cho mỗi phòng trọ.');
                break;
            }
            if (files[i].type.startsWith('image/')) {
                dt.items.add(files[i]);
                added++;
            }
        }
        if (added > 0) {
            renderPreviews();
        }
    }

    imagesInput?.addEventListener('change', function() {
        handleFiles(this.files);
    });

    // Kéo thả file
    dropZone?.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.style.borderColor = 'var(--brand-primary, #159a9c)';
        dropZone.style.background = '#e6f7f7';
    });

    dropZone?.addEventListener('dragleave', (e) => {
        e.preventDefault();
        dropZone.style.borderColor = '#cbd5e1';
        dropZone.style.background = '#f8fafc';
    });

    dropZone?.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.style.borderColor = '#cbd5e1';
        dropZone.style.background = '#f8fafc';
        if (e.dataTransfer.files) {
            handleFiles(e.dataTransfer.files);
        }
    });

    // Ràng buộc kiểm tra tối thiểu 3 ảnh khi bấm Gửi duyệt
    form?.addEventListener('submit', function(e) {
        if (dt.files.length < 3) {
            e.preventDefault();
            alert('⚠️ BẮT BUỘC ĐỦ ẢNH:\nChủ trọ vui lòng tải lên tối thiểu 3 hình ảnh chi tiết của phòng trọ (ảnh tổng quan, phòng ngủ, nhà vệ sinh/bếp...) trước khi gửi bài cho Quản trị viên phê duyệt!');
            dropZone.scrollIntoView({ behavior: 'smooth', block: 'center' });
            dropZone.style.borderColor = '#dc3545';
            setTimeout(() => { dropZone.style.borderColor = '#cbd5e1'; }, 3000);
            return false;
        }
    });

</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js"></script>
<script src="{{ asset('js/vietnam-address-picker.js') }}?v={{ filemtime(public_path('js/vietnam-address-picker.js')) }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        window.addressPickerInstance = new VietnamAddressPicker({
            mapId: 'pickerMap',
            citySelectId: 'selectCity',
            districtSelectId: 'selectDistrict',
            wardSelectId: 'selectWard',
            streetInputId: 'streetAddressInput',
            addressInputId: 'address',
            latInputId: 'inputLat',
            lngInputId: 'inputLng',
            previewId: 'pinCoordsPreview',
            reverseNoticeId: 'reverseGeoNotice',
            landmarksBoxId: 'nearbyLandmarksList',
            autocompleteListId: 'autocompleteList',
            overlaySearchId: 'mapOverlaySearch',
            overlayResultsId: 'mapOverlayResults',
            btnMyPosId: 'btnMyPos',
            initialCity: "{{ old('city', 'TP. Hồ Chí Minh') }}",
            initialDistrict: "{{ old('district', '') }}",
            initialWard: "{{ old('ward', '') }}",
            initialStreet: "{{ old('street_address', '') }}",
            initialAddress: "{{ old('address', '') }}",
            initialLat: {{ (float) old('latitude', 10.7721) }},
            initialLng: {{ (float) old('longitude', 106.6579) }}
        });
    });
</script>
@endpush