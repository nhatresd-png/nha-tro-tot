@extends('layouts.admin')

@section('title', 'Chi tiết & Kiểm duyệt phòng trọ | NhaTroTot')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.css" />
@endpush

@section('content')
<div class="page-heading d-flex justify-content-between align-items-end gap-3 mb-4">
    <div>
        <a href="{{ route('admin.posts.index') }}" class="small text-decoration-none" style="color:var(--admin-primary)">
            <i class="bi bi-arrow-left me-1"></i>Quay lại danh sách phòng
        </a>
        <h1 class="h3 fw-bold mt-2 mb-1">{{ $post->title }}</h1>
        <p class="text-secondary mb-0"><i class="bi bi-geo-alt me-1 text-danger"></i>{{ $post->address }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-outline-secondary px-3">
            <i class="bi bi-pencil me-1"></i>Chỉnh sửa
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Cột trái: Hình ảnh & Mô tả -->
    <div class="col-lg-7">
        <section class="card border-0 shadow-sm p-4 mb-4">
            @php
                $adminImages = [];
                if ($post->images && $post->images->count() > 0) {
                    $adminImages = $post->images;
                } elseif ($post->image_path) {
                    $adminImages = collect([(object)['image_path' => $post->image_path, 'is_primary' => true]]);
                } else {
                    $adminImages = collect();
                }
            @endphp

            @if($adminImages->isNotEmpty())
                <div class="mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <h2 class="h6 fw-bold mb-0 text-dark">
                            <i class="bi bi-images text-primary me-1"></i>Bộ ảnh chi tiết phòng trọ ({{ $adminImages->count() }} ảnh)
                        </h2>
                        <small class="text-muted">Kiểm tra kỹ các góc chụp: phòng ngủ, toilet, ban công/bếp, lối đi</small>
                    </div>
                    @if($adminImages->count() >= 3)
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill fw-medium">
                            <i class="bi bi-check-circle-fill me-1"></i>Đạt chuẩn: {{ $adminImages->count() }} ảnh chi tiết
                        </span>
                    @else
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2 rounded-pill fw-medium">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i>Chưa đạt chuẩn: {{ $adminImages->count() }}/3 ảnh tối thiểu
                        </span>
                    @endif
                </div>

                <!-- ẢNH ĐẠI DIỆN / ĐANG CHỌN ĐỂ XEM -->
                <div class="position-relative rounded-4 overflow-hidden mb-3 border shadow-sm" style="background:#000">
                    <img id="adminMainPreview" class="w-100" style="height:380px;object-fit:cover;cursor:pointer;transition:opacity 0.2s;" src="{{ asset('storage/' . ($post->image_path ?: $adminImages->first()->image_path)) }}" alt="{{ $post->title }}" onclick="openAdminImageModal(this.src)">
                    <span class="badge bg-dark bg-opacity-75 text-white position-absolute bottom-0 start-0 m-3 px-3 py-2 rounded-pill">
                        <i class="bi bi-arrows-fullscreen me-1"></i>Nhấn vào ảnh để xem kích thước lớn
                    </span>
                </div>

                <!-- LƯỚI TẤT CẢ ẢNH CHI TIẾT -->
                <div class="row g-2 mb-2">
                    @foreach($adminImages as $idx => $img)
                        <div class="col-4 col-sm-3 col-md-2">
                            <div class="position-relative rounded-3 overflow-hidden border admin-thumb-card {{ $idx === 0 ? 'border-primary' : '' }}" 
                                 style="height: 75px; cursor: pointer; {{ $idx === 0 ? 'border-width: 2px !important;' : '' }}"
                                 onclick="previewAdminImage('{{ asset('storage/' . $img->image_path) }}', this)">
                                <img src="{{ asset('storage/' . $img->image_path) }}" class="w-100 h-100" style="object-fit:cover;" alt="Ảnh {{ $idx + 1 }}">
                                @if(!empty($img->is_primary) || ($idx === 0 && empty($post->images)))
                                    <span class="badge bg-primary position-absolute top-0 start-0 m-1 px-1 py-0" style="font-size:9px">Bìa</span>
                                @else
                                    <span class="badge bg-dark bg-opacity-75 position-absolute top-0 start-0 m-1 px-1 py-0" style="font-size:9px">#{{ $idx + 1 }}</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="d-flex flex-column align-items-center justify-content-center bg-light text-secondary rounded-4 border p-5 mb-3" style="min-height:260px">
                    <i class="bi bi-image fs-1 mb-2 text-muted"></i>
                    <p class="mb-0 fw-medium">Chưa có ảnh nào được tải lên cho phòng trọ này.</p>
                </div>
            @endif

            <div class="d-flex justify-content-between align-items-center mt-4">
                <div>
                    <small class="text-muted d-block">Giá thuê niêm yết</small>
                    <div class="h4 fw-bold mb-0 text-success">{{ number_format((float)$post->price, 0, ',', '.') }}đ/tháng</div>
                </div>
                <div>
                    <span class="badge {{ $post->status === 'approved' ? 'bg-success' : ($post->status === 'pending' ? 'bg-warning text-dark' : 'bg-danger') }} px-3 py-2 fs-6">
                        {{ ['pending'=>'Chờ duyệt','approved'=>'Đã duyệt','rejected'=>'Từ chối'][$post->status] ?? $post->status }}
                    </span>
                    <span class="badge {{ $post->availability === 'available' ? 'bg-info' : 'bg-secondary' }} px-3 py-2 fs-6">
                        {{ $post->availability === 'available' ? 'Còn phòng' : 'Hết phòng' }}
                    </span>
                </div>
            </div>

            <hr class="my-4">
            <h2 class="h5 fw-bold">Mô tả phòng</h2>
            <p class="text-secondary mb-0" style="white-space:pre-line">{{ $post->description ?: 'Chưa có mô tả cho phòng trọ này.' }}</p>
        </section>

        <!-- HỆ THỐNG PHÁT HIỆN TIN GIẢ / PHÒNG ẢO (WEIGHTED RISK SCORING MODEL) -->
        <section class="card border-0 shadow-sm p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h3 class="h5 fw-bold mb-0 text-dark">
                        <i class="bi bi-shield-exclamation text-warning me-1"></i>Phân tích Rủi ro &amp; Phát hiện Tin giả
                    </h3>
                    <small class="text-muted">Mô hình tính điểm rủi ro theo trọng số (Weighted Spam/Risk Scoring)</small>
                </div>
                @php
                    $score = $post->risk_score ?? 0;
                    $badgeClass = $score >= 75 ? 'bg-danger' : ($score >= 40 ? 'bg-warning text-dark' : 'bg-success');
                    $levelText = $score >= 75 ? 'RỦI RO CAO (HIGH)' : ($score >= 40 ? 'NGHI VẤN (MEDIUM)' : 'AN TOÀN (LOW)');
                @endphp
                <div class="text-end">
                    <span class="badge {{ $badgeClass }} fs-6 px-3 py-2">{{ $levelText }}</span>
                    <div class="fw-bold mt-1 text-secondary fs-6">{{ $score }} / 100 điểm</div>
                </div>
            </div>

            <!-- Thanh tiến trình Risk Bar -->
            <div class="progress mb-4" style="height: 12px;">
                <div class="progress-bar {{ $badgeClass }}" role="progressbar" style="width: {{ $score }}%" aria-valuenow="{{ $score }}" aria-valuemin="0" aria-valuemax="100"></div>
            </div>

            <!-- Chi tiết 4 thành phần trọng số -->
            @php $factors = $post->risk_factors ?? []; @endphp
            <div class="list-group list-group-flush small">
                <!-- Factor 1 -->
                <div class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                    <div>
                        <strong>1. Bất thường về giá (W1: 30%)</strong>
                        <div class="text-muted">{{ $factors['price_anomaly']['detail'] ?? 'Bình thường' }}</div>
                    </div>
                    <span class="badge bg-light text-dark border">+{{ $factors['price_anomaly']['score'] ?? 0 }}/30</span>
                </div>

                <!-- Factor 2 -->
                <div class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                    <div>
                        <strong>2. Chất lượng nội dung &amp; Từ khóa giục cọc (W2: 20%)</strong>
                        <div class="text-muted">{{ $factors['content_quality']['detail'] ?? 'Bình thường' }}</div>
                    </div>
                    <span class="badge bg-light text-dark border">+{{ $factors['content_quality']['score'] ?? 0 }}/20</span>
                </div>

                <!-- Factor 3 -->
                <div class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                    <div>
                        <strong>3. Uy tín tài khoản chủ trọ (W3: 20%)</strong>
                        <div class="text-muted">{{ $factors['author_credibility']['detail'] ?? 'Bình thường' }}</div>
                    </div>
                    <span class="badge bg-light text-dark border">+{{ $factors['author_credibility']['score'] ?? 0 }}/20</span>
                </div>

                <!-- Factor 4 -->
                <div class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                    <div>
                        <strong>4. Báo cáo cộng đồng có trọng số tín nhiệm (W4: 30%)</strong>
                        <div class="text-muted">{{ $factors['crowdsourced_reports']['detail'] ?? 'Chưa có báo cáo vi phạm' }}</div>
                    </div>
                    <span class="badge bg-light text-dark border">+{{ $factors['crowdsourced_reports']['score'] ?? 0 }}/30</span>
                </div>
            </div>
        </section>
    </div>

    <!-- Cột phải: Thông số, Tọa độ GPS & Phê duyệt -->
    <div class="col-lg-5">
        <section class="card border-0 shadow-sm p-4 mb-4">
            <h2 class="h5 fw-bold mb-3">Thông số &amp; Vị trí</h2>
            <div class="row g-3">
                <div class="col-6"><small class="text-muted d-block">Loại phòng</small><strong>{{ $post->category?->name ?? 'Chưa phân loại' }}</strong></div>
                <div class="col-6"><small class="text-muted d-block">Diện tích</small><strong>{{ $post->area ? $post->area.' m²' : 'Chưa cập nhật' }}</strong></div>
                <div class="col-12"><small class="text-muted d-block">Địa chỉ</small><strong>{{ $post->address }}</strong></div>
                @if($post->landmark_note)
                    <div class="col-12">
                        <small class="text-muted d-block">Chỉ dẫn nhận diện / hẻm</small>
                        <span class="text-secondary"><i class="bi bi-signpost-split text-primary me-1"></i>{{ $post->landmark_note }}</span>
                    </div>
                @endif
                <div class="col-6">
                    <small class="text-muted d-block">Chế độ hiển thị vị trí</small>
                    @if($post->is_approximate_location)
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle"><i class="bi bi-shield-lock me-1"></i>Bảo vệ riêng tư (~250m)</span>
                    @else
                        <span class="badge bg-success-subtle text-success border border-success-subtle"><i class="bi bi-check-circle me-1"></i>Chính xác 100%</span>
                    @endif
                </div>
                <div class="col-6"><small class="text-muted d-block">Ngày đăng tin</small><strong>{{ $post->created_at->format('H:i d/m/Y') }}</strong></div>
                <div class="col-12">
                    <small class="text-muted d-block">Tọa độ GPS (Vĩ độ / Kinh độ)</small>
                    @if($post->latitude && $post->longitude)
                        <strong class="text-primary font-monospace">{{ $post->latitude }}, {{ $post->longitude }}</strong>
                        <a href="https://www.google.com/maps?q={{ $post->latitude }},{{ $post->longitude }}" target="_blank" class="d-inline-block small text-decoration-none mt-1">
                            <i class="bi bi-geo-alt me-1"></i>Mở trên Google Maps
                        </a>
                        <div id="adminMiniMap" class="rounded-3 border shadow-sm mt-2" style="height: 180px; width: 100%;"></div>
                        @php $nearby = $post->nearby_landmarks; @endphp
                        @if(!empty($nearby))
                            <div class="mt-2 pt-2 border-top">
                                <small class="text-muted d-block mb-1">Tiện ích gần nhất:</small>
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach($nearby as $item)
                                        <span class="badge bg-light text-dark border small fw-normal">{{ $item['name'] }}: <strong class="text-primary">{{ $item['distance_label'] }}</strong></span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @else
                        <span class="text-muted">Chưa ghim tọa độ</span>
                    @endif
                </div>
            </div>
        </section>

        <section class="card border-0 shadow-sm p-4 mb-4">
            <h2 class="h5 fw-bold mb-3">Thông tin Chủ trọ</h2>
            <div class="d-flex align-items-center gap-3">
                <span class="rounded-circle d-grid bg-primary-subtle text-primary" style="width:48px;height:48px;place-items:center;font-size:1.4rem">
                    <i class="bi bi-person"></i>
                </span>
                <div>
                    <strong>{{ $post->user?->name }}</strong>
                    <small class="d-block text-muted">{{ $post->user?->email }}</small>
                    <span class="badge bg-light text-dark border mt-1">
                        ⭐ Điểm uy tín: <strong>{{ $post->user?->reputation_score ?? 80 }}/100</strong>
                    </span>
                </div>
            </div>

            <!-- Nút duyệt / từ chối -->
            <div class="mt-4 pt-3 border-top">
                <form action="{{ route('admin.posts.status', $post) }}" method="POST">
                    @csrf
                    <div class="d-flex gap-2">
                        @if($post->status !== 'approved')
                            <button type="submit" name="status" value="approved" class="btn btn-success flex-grow-1">
                                <i class="bi bi-check-lg me-1"></i>Phê duyệt phòng
                            </button>
                        @endif
                        @if($post->status !== 'rejected')
                            <button type="submit" name="status" value="rejected" class="btn btn-outline-danger flex-grow-1">
                                <i class="bi bi-x-lg me-1"></i>Từ chối phòng
                            </button>
                        @endif
                    </div>
                </form>
            </div>
        </section>
    </div>
</div>

<!-- MODAL PHÓNG TO ẢNH CHO ADMIN -->
<div class="modal fade" id="adminImageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content bg-dark border-0 rounded-4 overflow-hidden">
            <div class="modal-header border-0 bg-transparent text-white p-3">
                <span class="badge bg-primary rounded-pill px-3 py-2">Soi chi tiết chất lượng ảnh phòng</span>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 text-center d-flex align-items-center justify-content-center" style="min-height: 500px; max-height: 85vh; background: #000;">
                <img id="adminModalImg" src="" class="img-fluid" style="max-height: 85vh; object-fit: contain;" alt="Xem ảnh phóng to">
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function previewAdminImage(src, cardEl) {
    const main = document.getElementById('adminMainPreview');
    if (main) {
        main.style.opacity = '0.3';
        setTimeout(() => {
            main.src = src;
            main.style.opacity = '1';
        }, 120);
    }
    document.querySelectorAll('.admin-thumb-card').forEach(el => {
        el.classList.remove('border-primary');
        el.style.borderWidth = '1px';
    });
    if (cardEl) {
        cardEl.classList.add('border-primary');
        cardEl.style.borderWidth = '2px';
    }
}

function openAdminImageModal(src) {
    const modalImg = document.getElementById('adminModalImg');
    if (modalImg) modalImg.src = src;
    const modal = new bootstrap.Modal(document.getElementById('adminImageModal'));
    modal.show();
}
</script>
@if($post->latitude && $post->longitude)
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const el = document.getElementById('adminMiniMap');
    if (el) {
        const map = L.map('adminMiniMap', {
            center: [{{ (float)$post->latitude }}, {{ (float)$post->longitude }}],
            zoom: 15,
            zoomControl: false,
            attributionControl: false
        });
        L.control.zoom({ position: 'bottomright' }).addTo(map);

        const street = L.tileLayer('https://mt{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
            maxZoom: 20,
            subdomains: ['0', '1', '2', '3'],
            attribution: '&copy; Google Maps'
        });
        const sat = L.tileLayer('https://mt{s}.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
            maxZoom: 20,
            subdomains: ['0', '1', '2', '3'],
            attribution: '&copy; Google Maps'
        });
        street.addTo(map);
        L.control.layers({ '🗺️ Đường phố': street, '🛰️ Vệ tinh': sat }, null, { position: 'topright' }).addTo(map);

        L.marker([{{ (float)$post->latitude }}, {{ (float)$post->longitude }}]).addTo(map)
            .bindPopup('<strong>{{ addslashes($post->title) }}</strong><br><small>{{ addslashes($post->address) }}</small>');

        setTimeout(() => map.invalidateSize(), 200);
        setTimeout(() => map.invalidateSize(), 800);
    }
});
</script>
@endif
@endpush
@endsection