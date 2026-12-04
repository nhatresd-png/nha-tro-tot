@extends('layouts.admin')

@section('title', 'Bảng điều khiển Quản trị')

@section('content')
<!-- Welcome Banner -->
<div class="admin-welcome-banner d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
    <div>
        <div class="d-flex align-items-center gap-2 mb-2">
            <span class="badge bg-info bg-opacity-20 text-info border border-info border-opacity-25 px-2 py-1">ADMINISTRATOR CONTROL</span>
            <small class="text-white-50"><i class="bi bi-calendar3 me-1"></i>{{ now()->format('l, d/m/Y') }}</small>
        </div>
        <h1 class="h3 fw-bold mb-1">Xin chào, {{ auth()->user()->name }}! 👋</h1>
        <p class="text-white-50 mb-0 small">Hệ thống đang hoạt động tối ưu. Có <strong>{{ $pendingPosts }}</strong> bài đăng đang chờ bạn phê duyệt kiểm duyệt.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.moderation') }}" class="btn btn-warning fw-bold px-3 py-2 rounded-pill shadow-sm d-inline-flex align-items-center gap-2">
            <i class="bi bi-shield-check fs-5"></i>
            <span>Kiểm duyệt ngay ({{ $pendingPosts }})</span>
        </a>
        <a href="{{ route('admin.posts.create') }}" class="btn btn-outline-light fw-bold px-3 py-2 rounded-pill d-inline-flex align-items-center gap-2">
            <i class="bi bi-plus-lg"></i>
            <span>Thêm phòng</span>
        </a>
    </div>
</div>

<!-- 4 Modern Stat Cards -->
<div class="row g-3 mb-4">
    <!-- Stat 1: Tổng tin đăng -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="admin-stat-card stat-sky d-flex align-items-center justify-content-between">
            <div>
                <div class="stat-label">Tổng tin đăng</div>
                <div class="stat-value">{{ number_format($totalPosts) }}</div>
                <div class="stat-trend text-primary">
                    <i class="bi bi-arrow-up-right"></i> Toàn bộ phòng trọ
                </div>
            </div>
            <div class="stat-icon-wrapper">
                <i class="bi bi-houses-fill"></i>
            </div>
        </div>
    </div>

    <!-- Stat 2: Đã duyệt -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="admin-stat-card stat-emerald d-flex align-items-center justify-content-between">
            <div>
                <div class="stat-label">Đang hiển thị</div>
                <div class="stat-value">{{ number_format($approvedPosts) }}</div>
                <div class="stat-trend text-success">
                    <i class="bi bi-check-circle-fill"></i> Đã kiểm duyệt
                </div>
            </div>
            <div class="stat-icon-wrapper">
                <i class="bi bi-patch-check-fill"></i>
            </div>
        </div>
    </div>

    <!-- Stat 3: Chờ duyệt -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="admin-stat-card stat-amber d-flex align-items-center justify-content-between">
            <div>
                <div class="stat-label">Chờ phê duyệt</div>
                <div class="stat-value text-warning">{{ number_format($pendingPosts) }}</div>
                <div class="stat-trend text-warning">
                    <i class="bi bi-hourglass-split"></i> Cần xử lý sớm
                </div>
            </div>
            <div class="stat-icon-wrapper">
                <i class="bi bi-shield-exclamation"></i>
            </div>
        </div>
    </div>

    <!-- Stat 4: Loại phòng -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="admin-stat-card stat-indigo d-flex align-items-center justify-content-between">
            <div>
                <div class="stat-label">Danh mục loại phòng</div>
                <div class="stat-value">{{ number_format($categoriesCount) }}</div>
                <div class="stat-trend text-info">
                    <i class="bi bi-tags-fill"></i> Đang hoạt động
                </div>
            </div>
            <div class="stat-icon-wrapper">
                <i class="bi bi-grid-fill"></i>
            </div>
        </div>
    </div>
</div>

<!-- Main Dashboard Grid -->
<div class="row g-4">
    <!-- Cột trái: Danh sách phòng chờ duyệt -->
    <div class="col-xl-8">
        <section class="admin-card overflow-hidden">
            <div class="p-3 p-lg-4 border-bottom d-flex justify-content-between align-items-center bg-white">
                <div>
                    <h2 class="h5 fw-bold mb-1 d-flex align-items-center gap-2">
                        <i class="bi bi-hourglass-split text-warning"></i>
                        <span>Tin đăng chờ duyệt gần nhất</span>
                    </h2>
                    <p class="text-muted small mb-0">Các bài đăng mới từ chủ trọ cần kiểm duyệt tính xác thực và an toàn.</p>
                </div>
                <a href="{{ route('admin.moderation') }}" class="btn btn-sm btn-adm-primary rounded-pill px-3">
                    Xem tất cả <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="table-responsive">
                <table class="table admin-table align-middle">
                    <thead>
                        <tr>
                            <th>Phòng trọ</th>
                            <th>Chủ tin đăng</th>
                            <th>Loại phòng</th>
                            <th>Giá thuê</th>
                            <th>Trạng thái</th>
                            <th class="text-end">Chi tiết</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendingPostsList as $post)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if($post->image_path)
                                            <img src="{{ asset('storage/'.$post->image_path) }}" alt="{{ $post->title }}" class="admin-room-thumb">
                                        @else
                                            <div class="admin-room-thumb-placeholder"><i class="bi bi-image"></i></div>
                                        @endif
                                        <div>
                                            <a href="{{ route('admin.posts.show', $post) }}" class="fw-bold text-dark text-decoration-none d-block text-truncate" style="max-width: 220px;">
                                                {{ $post->title }}
                                            </a>
                                            <small class="text-muted text-truncate d-block" style="max-width: 220px;">
                                                <i class="bi bi-geo-alt me-1 text-danger"></i>{{ $post->address }}
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $post->user?->name ?? 'Chủ trọ ẩn' }}</div>
                                    <small class="text-muted">{{ $post->user?->email }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $post->category?->name ?? 'Chưa phân loại' }}</span>
                                </td>
                                <td>
                                    <strong class="text-primary">{{ number_format((float)$post->price, 0, ',', '.') }}đ</strong>
                                </td>
                                <td>
                                    <span class="admin-badge-pill admin-badge-pending">
                                        <i class="bi bi-clock-history"></i> Chờ duyệt
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.posts.show', $post) }}" class="btn-action-icon" title="Xem & Phê duyệt">
                                        <i class="bi bi-chevron-right"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-5">
                                    <i class="bi bi-check2-circle fs-1 text-success d-block mb-2"></i>
                                    <div class="fw-semibold">Tuyệt vời! Hiện tại không có bài đăng nào cần duyệt.</div>
                                    <small>Tất cả các tin mới đều đã được xử lý xong.</small>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- Cột phải: Phân bổ loại phòng & Quick Actions -->
    <div class="col-xl-4 d-flex flex-column gap-4">
        <!-- Card Phân bổ danh mục -->
        <section class="admin-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 fw-bold mb-0">Loại phòng phổ biến</h2>
                <a href="{{ route('admin.categories.index') }}" class="small fw-semibold text-decoration-none text-primary">Quản lý</a>
            </div>
            <p class="text-muted small mb-4">Tỷ lệ phân bổ bài đăng theo danh mục phòng.</p>

            <div class="d-flex flex-column gap-3">
                @php $maxPosts = max($popularCategories->max('room_posts_count') ?? 1, 1); @endphp
                @forelse($popularCategories as $category)
                    @php $percent = round(($category->room_posts_count / $maxPosts) * 100); @endphp
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-1 small">
                            <span class="fw-bold text-dark"><i class="bi bi-circle-fill text-info me-2" style="font-size: 0.5rem;"></i>{{ $category->name }}</span>
                            <span class="badge bg-light text-dark border">{{ $category->room_posts_count }} tin</span>
                        </div>
                        <div class="progress" style="height: 6px; border-radius: 999px;">
                            <div class="progress-bar bg-info" role="progressbar" style="width: {{ $percent }}%;" aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted small">Chưa có dữ liệu danh mục.</p>
                @endforelse
            </div>

            <div class="mt-4 pt-3 border-top">
                <a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-light border w-100 fw-bold py-2 rounded-3 text-secondary">
                    <i class="bi bi-gear me-1"></i> Quản lý danh mục loại phòng
                </a>
            </div>
        </section>

        <!-- Card Lối tắt quản trị an toàn -->
        <section class="admin-card p-4">
            <h2 class="h6 fw-bold mb-3 d-flex align-items-center gap-2">
                <i class="bi bi-lightning-charge-fill text-warning"></i>
                <span>Lối tắt an ninh & báo cáo</span>
            </h2>
            <div class="d-grid gap-2">
                <a href="{{ route('admin.reports.index') }}" class="btn btn-light border text-start d-flex align-items-center justify-content-between p-2 rounded-3">
                    <span class="small fw-semibold"><i class="bi bi-flag-fill text-danger me-2"></i>Báo cáo lừa đảo / cọc ảo</span>
                    <i class="bi bi-arrow-right text-muted small"></i>
                </a>
                <a href="{{ route('admin.audit.index') }}" class="btn btn-light border text-start d-flex align-items-center justify-content-between p-2 rounded-3">
                    <span class="small fw-semibold"><i class="bi bi-shield-lock-fill text-primary me-2"></i>Giám sát tin nhắn vi phạm</span>
                    <i class="bi bi-arrow-right text-muted small"></i>
                </a>
                <a href="{{ route('admin.revenue.index') }}" class="btn btn-light border text-start d-flex align-items-center justify-content-between p-2 rounded-3">
                    <span class="small fw-semibold"><i class="bi bi-wallet2 text-success me-2"></i>Báo cáo Doanh thu & Dòng tiền VIP</span>
                    <i class="bi bi-arrow-right text-muted small"></i>
                </a>
            </div>
        </section>
    </div>
</div>
@endsection
