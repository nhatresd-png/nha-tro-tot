@extends('layouts.landlord')

@section('title', 'Chỉnh sửa tin đăng | NhaTroTot Studio')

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
    <h1 class="h3 fw-bold mb-1 text-dark">Chỉnh sửa tin đăng: {{ $post->title }}</h1>
    <p class="text-muted small mb-0">Sau khi cập nhật, tin đăng sẽ được hệ thống tính toán lại <strong>Điểm rủi ro (Risk Score)</strong> và gửi xét duyệt lại.</p>
</div>

@if($post->rejection_reason)
    <div class="alert alert-danger rounded-4 border-0 shadow-sm p-4 mb-4 d-flex align-items-start gap-3">
        <i class="bi bi-exclamation-octagon-fill text-danger fs-3"></i>
        <div>
            <h5 class="fw-bold mb-1 text-danger">Lý do tin đăng bị từ chối trước đó:</h5>
            <p class="mb-0 text-dark">{{ $post->rejection_reason }}</p>
            <small class="text-muted mt-1 d-block">Vui lòng điều chỉnh lại thông tin hoặc hình ảnh theo đúng yêu cầu để được phê duyệt nhanh chóng.</small>
        </div>
    </div>
@endif

<form action="{{ route('landlord.posts.update', $post) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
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
                        <input class="form-control rounded-3 py-2 px-3 @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $post->title) }}" required>
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-secondary" for="category_id">Loại hình phòng trọ <span class="text-danger">*</span></label>
                        <select class="form-select rounded-3 py-2 px-3 @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
                            <option value="">-- Chọn loại phòng --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id', $post->category_id) == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-secondary" for="price">Giá thuê mỗi tháng <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input class="form-control rounded-start-3 py-2 px-3 @error('price') is-invalid @enderror" id="price" name="price" type="number" min="0" value="{{ old('price', $post->price) }}" required>
                            <span class="input-group-text rounded-end-3 bg-light fw-bold text-muted">VNĐ / tháng</span>
                            @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-secondary" for="area">Diện tích phòng (m²)</label>
                        <div class="input-group">
                            <input class="form-control rounded-start-3 py-2 px-3 @error('area') is-invalid @enderror" id="area" name="area" type="number" min="0" step="0.1" value="{{ old('area', $post->area) }}">
                            <span class="input-group-text rounded-end-3 bg-light text-muted">m²</span>
                        </div>
                    </div>
                </div>
            </div>

            @php
                $currentCity = old('city', $post->city ?: 'TP. Hồ Chí Minh');
                $currentDistrict = old('district', $post->district ?: '');
                $currentWard = old('ward', $post->ward ?: '');
                $currentStreet = old('street_address', $post->street_address ?: '');
                $currentPrivacy = old('location_privacy', $post->location_privacy ?: 'exact');

                if (!$currentDistrict && $post->address) {
                    $addrLower = mb_strtolower($post->address);
                    foreach (['Quận 1', 'Quận 3', 'Quận 4', 'Quận 5', 'Quận 6', 'Quận 7', 'Quận 8', 'Quận 10', 'Quận 11', 'Quận 12', 'Bình Thạnh', 'Gò Vấp', 'Phú Nhuận', 'Tân Bình', 'Tân Phú', 'Bình Tân', 'TP. Thủ Đức', 'Thủ Đức', 'Hóc Môn', 'Bình Chánh', 'Nhà Bè'] as $d) {
                        if (str_contains($addrLower, mb_strtolower($d))) {
                            $currentDistrict = $d === 'Thủ Đức' ? 'TP. Thủ Đức' : $d;
                            break;
                        }
                    }
                }
            @endphp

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
                            <option value="TP. Hồ Chí Minh" @selected($currentCity === 'TP. Hồ Chí Minh')>TP. Hồ Chí Minh</option>
                            <option value="Hà Nội" @selected($currentCity === 'Hà Nội')>Hà Nội</option>
                            <option value="Đà Nẵng" @selected($currentCity === 'Đà Nẵng')>Đà Nẵng</option>
                            <option value="Bình Dương" @selected($currentCity === 'Bình Dương')>Bình Dương</option>
                            <option value="Cần Thơ" @selected($currentCity === 'Cần Thơ')>Cần Thơ</option>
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
                               id="streetAddressInput" name="street_address" value="{{ $currentStreet }}" 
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
                           id="landmarkNote" name="landmark_note" value="{{ old('landmark_note', $post->landmark_note) }}" 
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
                        {{ old('address', $post->address) ?: 'Chưa có địa chỉ. Vui lòng chọn quận/huyện hoặc cắm ghim trên bản đồ...' }}
                    </div>

                    <!-- Ô input ẩn/mở khi cần chỉnh sửa chuỗi gửi đi -->
                    <div id="manualAddressWrapper" style="display: none;" class="mt-2 pt-2 border-top border-success-subtle">
                        <label class="form-label small fw-semibold text-secondary mb-1">
                            Chuỗi địa chỉ gửi đi (Bạn có thể tinh chỉnh lại nếu muốn):
                        </label>
                        <div class="input-group input-group-sm">
                            <input class="form-control rounded-start-2 py-1 px-3 bg-white" id="address" name="address" value="{{ old('address', $post->address) }}" placeholder="Địa chỉ tự động tổng hợp theo các mục chọn ở trên...">
                            <button class="btn btn-outline-success" type="button" id="btnSyncAddress" title="Làm mới lại chuỗi địa chỉ từ các ô chọn">
                                <i class="bi bi-arrow-repeat me-1"></i>Đồng bộ lại
                            </button>
                        </div>
                    </div>
                    <input type="hidden" id="addressHiddenSync" name="address_sync" value="{{ old('address', $post->address) }}">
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
                                    <input class="form-check-input mt-1" type="radio" name="location_privacy" id="privacyExact" value="exact" {{ $currentPrivacy === 'exact' ? 'checked' : '' }}>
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
                                    <input class="form-check-input mt-1" type="radio" name="location_privacy" id="privacyApprox" value="approximate" {{ $currentPrivacy === 'approximate' ? 'checked' : '' }}>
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
                            <i class="bi bi-geo-alt text-danger me-1"></i><span id="pinCoordsPreview">{{ number_format((float)($post->latitude ?: 10.7721), 5) }}, {{ number_format((float)($post->longitude ?: 106.6579), 5) }}</span>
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
                                    <input type="number" step="0.0000001" class="form-control" name="latitude" id="inputLat" value="{{ old('latitude', $post->latitude ?: '10.7721') }}" placeholder="10.7721">
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light text-muted fw-semibold">Kinh độ (Lng)</span>
                                    <input type="number" step="0.0000001" class="form-control" name="longitude" id="inputLng" value="{{ old('longitude', $post->longitude ?: '106.6579') }}" placeholder="106.6579">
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
                    <span>Mô tả chi tiết & Cập nhật ảnh</span>
                </h2>

                <div class="mb-3">
                    <label class="form-label fw-bold small text-secondary" for="description">Mô tả phòng trọ</label>
                    <textarea class="form-control rounded-3 p-3 @error('description') is-invalid @enderror" id="description" name="description" rows="4">{{ old('description', $post->description) }}</textarea>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label fw-bold small text-secondary mb-0">
                            Hình ảnh chi tiết phòng trọ <span class="text-danger">*</span>
                        </label>
                        <span class="badge bg-danger rounded-pill px-3 py-1">
                            <i class="bi bi-shield-check me-1"></i>Bắt buộc duy trì tối thiểu 3 ảnh
                        </span>
                    </div>

                    @error('images') 
                        <div class="alert alert-danger py-2 px-3 small mb-3"><i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $message }}</div> 
                    @enderror
                    @error('images.*') 
                        <div class="alert alert-danger py-2 px-3 small mb-3"><i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $message }}</div> 
                    @enderror

                    <!-- Danh sách ảnh hiện tại -->
                    <div class="mb-4">
                        <h6 class="small fw-bold text-dark mb-2">Ảnh hiện có của bài đăng:</h6>
                        @if($post->images->isNotEmpty())
                            <div class="row g-2" id="existingImagesList">
                                @foreach($post->images as $img)
                                    <div class="col-6 col-sm-4 col-md-3 existing-image-item" id="img-card-{{ $img->id }}">
                                        <div class="card h-100 border rounded-3 overflow-hidden shadow-sm position-relative">
                                            @if($img->is_primary)
                                                <span class="position-absolute top-0 start-0 m-2 badge bg-primary shadow-sm">
                                                    <i class="bi bi-star-fill me-1"></i>Ảnh bìa
                                                </span>
                                            @endif
                                            <img src="{{ asset('storage/' . $img->image_path) }}" class="w-100" style="height: 120px; object-fit: cover;" alt="Ảnh phòng">
                                            <div class="p-2 bg-light border-top text-center">
                                                <div class="form-check form-check-inline m-0">
                                                    <input class="form-check-input delete-image-cb" type="checkbox" name="delete_images[]" value="{{ $img->id }}" id="del_{{ $img->id }}" onchange="updateTotalCount()">
                                                    <label class="form-check-label text-danger small fw-semibold" for="del_{{ $img->id }}" style="font-size: 0.75rem;">
                                                        Xóa ảnh này
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @elseif($post->image_path)
                            <div class="row g-2">
                                <div class="col-6 col-sm-4 col-md-3">
                                    <div class="card border rounded-3 overflow-hidden shadow-sm">
                                        <span class="badge bg-primary m-2 position-absolute top-0 start-0"><i class="bi bi-star-fill me-1"></i>Ảnh bìa</span>
                                        <img src="{{ asset('storage/' . $post->image_path) }}" class="w-100" style="height: 120px; object-fit: cover;" alt="{{ $post->title }}">
                                    </div>
                                </div>
                            </div>
                        @else
                            <p class="text-muted small">Chưa có ảnh nào.</p>
                        @endif
                    </div>

                    <!-- Tải thêm ảnh mới -->
                    <div class="p-3 bg-light rounded-3 border">
                        <label class="form-label fw-bold small text-dark mb-1">Tải thêm ảnh chi tiết mới:</label>
                        <p class="text-muted small mb-2">Chụp thêm các góc: phòng ngủ, nhà vệ sinh, ban công, bếp, lối đi... (Tối đa 10 ảnh)</p>

                        <input class="d-none" id="imagesInput" name="images[]" type="file" accept="image/jpeg,image/png,image/jpg,image/webp" multiple>

                        <div class="text-center p-3 border-2 border-dashed rounded-3 bg-white" id="dropZone" style="cursor: pointer; border-color: #cbd5e1;">
                            <i class="bi bi-plus-circle-dotted fs-2 text-primary d-block mb-1"></i>
                            <span class="small fw-semibold text-secondary">Nhấp hoặc kéo thả để chọn thêm ảnh chi tiết</span>
                            <div class="mt-2">
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="document.getElementById('imagesInput').click()">
                                    <i class="bi bi-folder-plus me-1"></i> Chọn tệp từ máy tính
                                </button>
                            </div>
                        </div>

                        <!-- Lưới xem trước ảnh mới tải lên -->
                        <div class="row g-2 mt-2" id="previewGrid"></div>
                    </div>

                    <!-- Tổng kết số lượng ảnh sau cập nhật -->
                    <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top">
                        <div class="small fw-semibold">
                            Tổng số ảnh sau cập nhật: <span id="totalPhotoCountDisplay" class="fw-bold fs-6">0</span> / 10
                        </div>
                        <div id="totalPhotoStatusBadge">
                            <!-- Render bằng JS -->
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mb-4">
                <a class="btn btn-light rounded-pill px-4 fw-semibold" href="{{ route('landlord.posts.index') }}">Hủy</a>
                <button class="btn btn-ll-primary px-5 py-2 fw-bold shadow" type="submit" id="btnSubmitEdit">
                    <i class="bi bi-check2-circle me-1"></i> Lưu và Gửi duyệt lại
                </button>
            </div>
        </div>

        <!-- CỘT PHẢI (4 CỘT) -->
        <div class="col-lg-4">
            <div class="sticky-top" style="top: 90px; z-index: 10;">
                <div class="landlord-card p-4 mb-4">
                    <h2 class="h6 fw-bold text-dark mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-info-circle text-primary"></i>
                        <span>Trạng thái bài đăng</span>
                    </h2>
                    <div class="d-flex justify-content-between align-items-center p-2 rounded-3 bg-light mb-2">
                        <span class="small text-muted">Trạng thái:</span>
                        <span class="badge bg-secondary rounded-pill px-2">{{ $post->status }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center p-2 rounded-3 bg-light mb-2">
                        <span class="small text-muted">Tình trạng:</span>
                        <span class="badge {{ $post->availability === 'available' ? 'bg-success' : 'bg-danger' }} rounded-pill px-2">
                            {{ $post->availability === 'available' ? 'Còn phòng' : 'Hết phòng' }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center p-2 rounded-3 bg-light">
                        <span class="small text-muted">Ngày đăng:</span>
                        <strong class="small text-dark">{{ $post->created_at->format('d/m/Y') }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    const dt = new DataTransfer();
    const imagesInput = document.getElementById('imagesInput');
    const dropZone = document.getElementById('dropZone');
    const previewGrid = document.getElementById('previewGrid');
    const totalPhotoCountDisplay = document.getElementById('totalPhotoCountDisplay');
    const totalPhotoStatusBadge = document.getElementById('totalPhotoStatusBadge');
    const initialImagesCount = {{ $post->images->count() ?: ($post->image_path ? 1 : 0) }};
    const form = document.querySelector('form');

    function updateTotalCount() {
        const checkedDeletes = document.querySelectorAll('.delete-image-cb:checked').length;
        const newFilesCount = dt.files.length;
        const finalCount = Math.max(0, initialImagesCount - checkedDeletes) + newFilesCount;

        totalPhotoCountDisplay.textContent = finalCount;

        if (finalCount < 3) {
            totalPhotoCountDisplay.className = 'fw-bold text-danger fs-5';
            totalPhotoStatusBadge.innerHTML = `<span class="badge bg-danger px-3 py-2"><i class="bi bi-exclamation-triangle-fill me-1"></i>Chưa đủ ảnh (Cần thêm ít nhất ${3 - finalCount} ảnh nữa)</span>`;
        } else {
            totalPhotoCountDisplay.className = 'fw-bold text-success fs-5';
            totalPhotoStatusBadge.innerHTML = `<span class="badge bg-success px-3 py-2"><i class="bi bi-check-circle-fill me-1"></i>Đã đủ ảnh gửi duyệt (${finalCount} ảnh chi tiết)</span>`;
        }
    }

    function renderPreviews() {
        previewGrid.innerHTML = '';
        Array.from(dt.files).forEach((file, index) => {
            const col = document.createElement('div');
            col.className = 'col-6 col-sm-4 col-md-3 position-relative';
            col.innerHTML = `
                <div class="card h-100 border rounded-3 overflow-hidden shadow-sm position-relative">
                    <span class="position-absolute top-0 start-0 m-2 badge bg-success shadow-sm">Mới thêm #${index + 1}</span>
                    <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2 rounded-circle p-0 d-flex align-items-center justify-content-center shadow-sm" style="width: 24px; height: 24px;" onclick="removeNewImage(${index})" title="Hủy ảnh này">
                        <i class="bi bi-x fs-6"></i>
                    </button>
                    <img src="${URL.createObjectURL(file)}" class="w-100" style="height: 120px; object-fit: cover;" alt="Ảnh mới">
                    <div class="p-1 px-2 text-truncate small bg-white text-muted" style="font-size: 0.72rem;">${file.name}</div>
                </div>
            `;
            previewGrid.appendChild(col);
        });

        imagesInput.files = dt.files;
        updateTotalCount();
    }

    window.removeNewImage = function(index) {
        dt.items.remove(index);
        renderPreviews();
    };

    function handleFiles(files) {
        let added = 0;
        for (let i = 0; i < files.length; i++) {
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

    dropZone?.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.style.borderColor = 'var(--brand-primary, #159a9c)';
        dropZone.style.background = '#e6f7f7';
    });

    dropZone?.addEventListener('dragleave', (e) => {
        e.preventDefault();
        dropZone.style.borderColor = '#cbd5e1';
        dropZone.style.background = '#ffffff';
    });

    dropZone?.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.style.borderColor = '#cbd5e1';
        dropZone.style.background = '#ffffff';
        if (e.dataTransfer.files) {
            handleFiles(e.dataTransfer.files);
        }
    });

    form?.addEventListener('submit', function(e) {
        const checkedDeletes = document.querySelectorAll('.delete-image-cb:checked').length;
        const newFilesCount = dt.files.length;
        const finalCount = Math.max(0, initialImagesCount - checkedDeletes) + newFilesCount;

        if (finalCount < 3) {
            e.preventDefault();
            alert('⚠️ BẮT BUỘC ĐỦ ẢNH:\nChủ trọ buộc phải duy trì tối thiểu 3 hình ảnh chi tiết của phòng trọ để bài đăng đủ điều kiện cho Quản trị viên duyệt lại!');
            dropZone.scrollIntoView({ behavior: 'smooth', block: 'center' });
            dropZone.style.borderColor = '#dc3545';
            setTimeout(() => { dropZone.style.borderColor = '#cbd5e1'; }, 3000);
            return false;
        }
    });

    // Khởi tạo đếm ảnh
    updateTotalCount();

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
            initialCity: "{{ $currentCity }}",
            initialDistrict: "{{ $currentDistrict }}",
            initialWard: "{{ $currentWard }}",
            initialStreet: "{{ $currentStreet }}",
            initialAddress: "{{ old('address', $post->address) }}",
            initialLat: {{ (float) old('latitude', $post->latitude ?: 10.7721) }},
            initialLng: {{ (float) old('longitude', $post->longitude ?: 106.6579) }}
        });
    });
</script>
@endpush