@extends('layouts.landlord')

@section('title', 'Quản lý tin đăng | NhaTroTot Studio')

@section('content')
<!-- Hero Welcome Banner -->
<section class="landlord-hero-banner mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
    <div>
        <div class="d-flex align-items-center gap-2 mb-2">
            <span class="badge bg-white bg-opacity-20 text-white border border-white border-opacity-25 px-2 py-1" style="font-size: 0.72rem;">STUDIO CHỦ TRỌ</span>
            <small class="text-white-50"><i class="bi bi-calendar3 me-1"></i>Hôm nay, {{ now()->format('d/m/Y') }}</small>
        </div>
        <h1 class="h3 fw-bold mb-1 text-white">Quản lý tin đăng phòng trọ</h1>
        <p class="text-white-50 mb-0 small">Theo dõi lượt tiếp cận, cập nhật tình trạng phòng và đẩy tin lên TOP để tiếp cận sinh viên nhanh nhất.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('landlord.posts.create') }}" class="btn btn-light rounded-pill px-4 py-2 fw-bold text-dark shadow-sm d-inline-flex align-items-center gap-2">
            <i class="bi bi-plus-circle-fill text-success fs-5"></i>
            <span>Đăng phòng trọ mới</span>
        </a>
    </div>
</section>

<!-- 4 Chỉ số thống kê kinh doanh -->
<div class="row g-3 mb-4">
    <!-- Tổng tin -->
    <div class="col-6 col-lg-3">
        <div class="landlord-stat-card d-flex align-items-center justify-content-between">
            <div>
                <small class="text-muted fw-bold text-uppercase d-block mb-1" style="font-size: 0.72rem;">Tổng số tin</small>
                <div class="fs-3 fw-bold text-dark">{{ $counts['all'] }}</div>
                <div class="small text-primary fw-semibold" style="font-size: 0.75rem;">Toàn bộ bài đăng</div>
            </div>
            <div class="stat-icon teal">
                <i class="bi bi-collection-fill"></i>
            </div>
        </div>
    </div>

    <!-- Đã duyệt -->
    <div class="col-6 col-lg-3">
        <div class="landlord-stat-card d-flex align-items-center justify-content-between">
            <div>
                <small class="text-muted fw-bold text-uppercase d-block mb-1" style="font-size: 0.72rem;">Đang hiển thị</small>
                <div class="fs-3 fw-bold text-success">{{ $counts['approved'] }}</div>
                <div class="small text-success fw-semibold" style="font-size: 0.75rem;">Khách đang xem</div>
            </div>
            <div class="stat-icon emerald">
                <i class="bi bi-patch-check-fill"></i>
            </div>
        </div>
    </div>

    <!-- Chờ duyệt -->
    <div class="col-6 col-lg-3">
        <div class="landlord-stat-card d-flex align-items-center justify-content-between">
            <div>
                <small class="text-muted fw-bold text-uppercase d-block mb-1" style="font-size: 0.72rem;">Chờ kiểm duyệt</small>
                <div class="fs-3 fw-bold text-warning">{{ $counts['pending'] }}</div>
                <div class="small text-warning fw-semibold" style="font-size: 0.75rem;">Đang đối soát</div>
            </div>
            <div class="stat-icon amber">
                <i class="bi bi-hourglass-split"></i>
            </div>
        </div>
    </div>

    <!-- Cần sửa / Từ chối -->
    <div class="col-6 col-lg-3">
        <div class="landlord-stat-card d-flex align-items-center justify-content-between">
            <div>
                <small class="text-muted fw-bold text-uppercase d-block mb-1" style="font-size: 0.72rem;">Cần bổ sung</small>
                <div class="fs-3 fw-bold text-danger">{{ $counts['rejected'] }}</div>
                <div class="small text-danger fw-semibold" style="font-size: 0.75rem;">Cần cập nhật lại</div>
            </div>
            <div class="stat-icon purple">
                <i class="bi bi-exclamation-triangle-fill"></i>
            </div>
        </div>
    </div>
</div>

<!-- Bộ lọc tab & Tìm kiếm -->
<section class="landlord-card p-3 mb-4">
    <form class="row g-2 align-items-center" method="GET" action="{{ route('landlord.posts.index') }}">
        <div class="col-md">
            <div class="d-flex flex-wrap gap-2">
                @foreach (['' => 'Tất cả (' . $counts['all'] . ')', 'approved' => 'Đã duyệt (' . $counts['approved'] . ')', 'pending' => 'Chờ duyệt (' . $counts['pending'] . ')', 'rejected' => 'Từ chối (' . $counts['rejected'] . ')'] as $value => $label)
                    <a class="btn btn-sm rounded-pill px-3 fw-semibold {{ request('status', '') === $value ? 'btn-ll-primary' : 'btn-light border text-secondary' }}" 
                       href="{{ route('landlord.posts.index', array_filter(['status' => $value, 'search' => request('search')])) }}">
                       {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>
        <div class="col-md-5 col-lg-4">
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
                <input class="form-control form-control-sm border-start-0 ps-0" name="search" value="{{ request('search') }}" placeholder="Tìm theo tiêu đề hoặc địa chỉ phòng...">
                <button class="btn btn-sm btn-ll-primary px-3" type="submit">Tìm kiếm</button>
            </div>
        </div>
    </form>
</section>

<!-- Danh sách bài đăng Grid Card -->
@if ($posts->isEmpty())
    <div class="landlord-card p-5 text-center my-4">
        <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
            <i class="bi bi-house-add fs-1 text-teal" style="color: var(--ll-primary);"></i>
        </div>
        <h2 class="h5 fw-bold text-dark">Chưa có tin đăng nào</h2>
        <p class="text-muted small mb-4">Đăng tin phòng trọ để bắt đầu tiếp cận hàng ngàn sinh viên và người đi làm đang tìm kiếm.</p>
        <a class="btn btn-ll-primary rounded-pill px-4 py-2" href="{{ route('landlord.posts.create') }}">
            <i class="bi bi-plus-lg me-1"></i> Đăng tin phòng đầu tiên
        </a>
    </div>
@else
    <div class="row g-4">
        @foreach ($posts as $post)
            <div class="col-md-6 col-xl-4">
                <article class="post-grid-card position-relative" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 20px; overflow: hidden; height: 100%; display: flex; flex-direction: column;">
                    <!-- Ảnh đại diện phòng trọ -->
                    <div class="post-grid-image-wrap" style="height: 200px; max-height: 200px; width: 100%; position: relative; overflow: hidden; background: #f1f5f9; border-top-left-radius: 18px; border-top-right-radius: 18px;">
                        @if ($post->image_path)
                            <img src="{{ asset('storage/'.$post->image_path) }}" alt="{{ $post->title }}" style="width: 100%; height: 200px; max-height: 200px; object-fit: cover; display: block;">
                        @else
                            <div class="post-grid-placeholder" style="width: 100%; height: 200px; display: flex; align-items: center; justify-content: center; background: #e2e8f0; color: #94a3b8; font-size: 2.5rem;"><i class="bi bi-image"></i></div>
                        @endif

                        <!-- Badge VIP & Loại tin (Góc trái trên) -->
                        <div class="position-absolute top-0 start-0 m-2 d-flex flex-column gap-1">
                            @if($post->status === 'approved' && $post->isVip())
                                {!! $post->vip_badge !!}
                            @else
                                <span class="badge bg-dark bg-opacity-75 text-white backdrop-blur rounded-pill px-2 py-1" style="font-size: 0.68rem;">Tin thường</span>
                            @endif
                        </div>

                        <!-- Badge Tình trạng phòng (Góc phải trên) -->
                        <div class="position-absolute top-0 end-0 m-2">
                            <span class="badge rounded-pill {{ $post->availability === 'available' ? 'bg-success' : 'bg-secondary' }} shadow-sm">
                                {{ $post->availability === 'available' ? 'Còn phòng' : 'Hết phòng' }}
                            </span>
                        </div>
                    </div>

                    <!-- Nội dung bài đăng -->
                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <!-- Trạng thái kiểm duyệt -->
                            @if($post->status === 'approved')
                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2">
                                    <i class="bi bi-check-circle-fill me-1"></i>Đã duyệt
                                </span>
                            @elseif($post->status === 'pending')
                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-2">
                                    <i class="bi bi-clock-history me-1"></i>Chờ duyệt
                                </span>
                            @else
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2">
                                    <i class="bi bi-x-circle-fill me-1"></i>Từ chối
                                </span>
                            @endif

                            <small class="text-muted"><i class="bi bi-calendar3 me-1"></i>{{ $post->created_at->format('d/m/Y') }}</small>
                        </div>

                        <!-- Tiêu đề phòng -->
                        <h2 class="h6 fw-bold mb-1 text-truncate" title="{{ $post->title }}">
                            <a href="{{ route('room.show', $post) }}" target="_blank" class="text-dark text-decoration-none hover-primary">
                                {{ $post->title }}
                            </a>
                        </h2>

                        <!-- Địa chỉ -->
                        <p class="small text-muted mb-2 text-truncate" title="{{ $post->address }}">
                            <i class="bi bi-geo-alt text-danger me-1"></i>{{ $post->address }}
                        </p>

                        @if($post->status === 'approved')
                            <!-- Khối VIP & Đẩy tin status cho tin đã duyệt -->
                            <div class="p-2 rounded-3 bg-light border mb-3 small">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        @if($post->isVip())
                                            <span class="text-success fw-bold"><i class="bi bi-patch-check-fill me-1"></i>Đang chạy VIP</span>
                                            @if($post->vip_expires_at)
                                                <div class="text-muted" style="font-size: 0.7rem;">Hết hạn: {{ $post->vip_expires_at->format('d/m/Y') }}</div>
                                            @endif
                                        @else
                                            <span class="text-muted" style="font-size: 0.75rem;">Chưa nâng cấp VIP</span>
                                        @endif
                                    </div>
                                    <div class="text-end">
                                        @if($post->pushed_at)
                                            <span class="text-muted" style="font-size: 0.72rem;">
                                                <i class="bi bi-lightning-charge text-warning"></i> Đẩy: {{ $post->pushed_at->format('H:i d/m') }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Hàng nút dịch vụ tăng khách: ĐẨY TIN (10K) & MUA VIP -->
                            <div class="d-flex gap-2 mb-3">
                                <form action="{{ route('landlord.posts.push', $post) }}" method="POST" class="flex-grow-1 m-0" onsubmit="return confirm('Dùng 10.000đ từ ví để đẩy tin này lên TOP 1 đầu danh sách ngay tức thì?');">
                                    @csrf
                                    <button type="submit" class="btn btn-ll-push btn-sm w-100 py-1" title="Đẩy tin lên vị trí số 1 (Phí 10.000đ)">
                                        <i class="bi bi-rocket-takeoff-fill me-1"></i>Đẩy tin TOP (10k)
                                    </button>
                                </form>
                                <button type="button" class="btn btn-warning btn-sm rounded-pill px-3 fw-bold text-dark shadow-sm" data-bs-toggle="modal" data-bs-target="#vipModal-{{ $post->id }}">
                                    <i class="bi bi-stars me-1"></i>Mua VIP
                                </button>
                            </div>
                        @elseif($post->status === 'pending')
                            <!-- Trạng thái chờ duyệt: Không hiện nút mua VIP/đẩy tin vì chưa hiển thị công khai -->
                            <div class="alert alert-warning border-0 bg-warning-subtle py-2 px-3 rounded-3 mb-3 d-flex align-items-center gap-2 small text-warning-emphasis">
                                <i class="bi bi-clock-history fs-5 flex-shrink-0 text-warning"></i>
                                <div>
                                    <strong>Đang chờ Admin duyệt:</strong>
                                    <div style="font-size: 0.72rem;">Sau khi duyệt xong, tin sẽ hiển thị công khai và mở nút Đẩy tin / Mua VIP.</div>
                                </div>
                            </div>
                        @else
                            <!-- Trạng thái bị từ chối: Nêu lý do và nút sửa lại -->
                            <div class="alert alert-danger border-0 bg-danger-subtle py-2 px-3 rounded-3 mb-3 small text-danger">
                                <div class="d-flex align-items-start justify-content-between gap-2">
                                    <div class="d-flex align-items-start gap-2">
                                        <i class="bi bi-exclamation-octagon-fill fs-6 mt-1 flex-shrink-0 text-danger"></i>
                                        <div>
                                            <strong>Bị từ chối duyệt:</strong>
                                            <div class="text-danger-emphasis" style="font-size: 0.72rem;">{{ Str::limit($post->rejection_reason ?: 'Nội dung hoặc hình ảnh chưa đạt tiêu chuẩn.', 65) }}</div>
                                        </div>
                                    </div>
                                    <a href="{{ route('landlord.posts.edit', $post) }}" class="btn btn-sm btn-outline-danger rounded-pill px-2 py-0 fw-semibold flex-shrink-0" style="font-size: 0.7rem; white-space:nowrap;">
                                        Sửa lại
                                    </a>
                                </div>
                            </div>
                        @endif

                        <!-- Footer Card: Giá thuê & Bộ nút hành động -->
                        <div class="d-flex justify-content-between align-items-end mt-auto pt-2 border-top">
                            <div>
                                <div class="fw-bold text-primary fs-6">{{ number_format((float) $post->price, 0, ',', '.') }}đ<small class="text-muted fw-normal">/tháng</small></div>
                                <small class="text-muted">{{ $post->area ? $post->area.' m²' : 'Chưa có DT' }}</small>
                            </div>
                            <div class="d-flex align-items-center gap-1">
                                <!-- Đổi trạng thái phòng -->
                                <form action="{{ route('landlord.posts.availability', $post) }}" method="POST" class="m-0">
                                    @csrf
                                    <input type="hidden" name="availability" value="{{ $post->availability === 'available' ? 'unavailable' : 'available' }}">
                                    <button class="btn btn-sm rounded-pill px-2 {{ $post->availability === 'available' ? 'btn-outline-success' : 'btn-outline-secondary' }}" title="Chuyển trạng thái phòng">
                                        <i class="bi bi-toggle2-{{ $post->availability === 'available' ? 'on' : 'off' }} me-1"></i>
                                        {{ $post->availability === 'available' ? 'Còn' : 'Hết' }}
                                    </button>
                                </form>

                                <!-- Nút Sửa -->
                                <a class="btn btn-sm btn-light border rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;" href="{{ route('landlord.posts.edit', $post) }}" title="Chỉnh sửa bài đăng">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <!-- Nút Xem -->
                                <a class="btn btn-sm btn-light border rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;" href="{{ route('room.show', $post) }}" target="_blank" title="Xem trên web">
                                    <i class="bi bi-box-arrow-up-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </article>

                @if($post->status === 'approved')
                    <!-- MODAL NÂNG CẤP GÓI VIP -->
                    <div class="modal fade" id="vipModal-{{ $post->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                                <div class="modal-header bg-light border-bottom py-3">
                                    <h5 class="modal-title fw-bold text-dark d-flex align-items-center gap-2">
                                        <i class="bi bi-stars text-warning fs-5"></i>
                                        <span>Nâng cấp Gói Tin VIP</span>
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('landlord.posts.buy_vip', $post) }}" method="POST">
                                    @csrf
                                    <div class="modal-body p-4">
                                        <div class="p-3 bg-light rounded-3 small mb-3 border">
                                            <span class="text-muted d-block small">Phòng trọ áp dụng:</span>
                                            <strong class="text-dark">{{ $post->title }}</strong>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-bold small text-secondary text-uppercase">Chọn gói VIP tăng lượt tiếp cận</label>
                                            <div class="d-flex flex-column gap-2">
                                                @foreach(\App\Http\Controllers\Landlord\WalletController::VIP_PACKAGES as $key => $pkg)
                                                    <label class="d-flex justify-content-between align-items-center p-3 border rounded-3 cursor-pointer hover-bg-light" style="cursor:pointer; transition: all 0.2s;">
                                                        <div class="d-flex align-items-center gap-2">
                                                            <input type="radio" name="package" value="{{ $key }}" class="form-check-input mt-0" required {{ $key === 'gold_7' ? 'checked' : '' }}>
                                                            <div>
                                                                <strong class="text-dark">{{ $pkg['name'] }}</strong>
                                                                <div class="small text-muted">{{ $pkg['days'] }} ngày ghim nổi bật</div>
                                                            </div>
                                                        </div>
                                                        <span class="fw-bold text-success fs-6">{{ number_format($pkg['price'], 0, ',', '.') }}đ</span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>

                                        <div class="d-flex justify-content-between align-items-center small p-3 bg-success-subtle text-success-emphasis rounded-3 border border-success-subtle">
                                            <span><i class="bi bi-wallet2 me-1"></i>Số dư ví hiện tại:</span>
                                            <strong class="fs-6">{{ number_format((float)(auth()->user()->wallet_balance ?? 0), 0, ',', '.') }}đ</strong>
                                        </div>
                                    </div>
                                    <div class="modal-footer bg-light border-top py-3">
                                        <button type="button" class="btn btn-light rounded-pill px-4 fw-semibold" data-bs-dismiss="modal">Hủy</button>
                                        <button type="submit" class="btn btn-warning rounded-pill px-4 fw-bold text-dark shadow-sm">
                                            <i class="bi bi-check2-circle me-1"></i> Xác nhận thanh toán
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        @endforeach
    </div>

    @if ($posts->hasPages())
        <div class="mt-4 d-flex justify-content-center">{{ $posts->links() }}</div>
    @endif
@endif
@endsection