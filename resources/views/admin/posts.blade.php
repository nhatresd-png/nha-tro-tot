@extends('layouts.admin')

@section('title', request()->routeIs('admin.moderation') ? 'Duyệt bài đăng phòng trọ' : 'Quản lý phòng trọ')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">
            @if(request()->routeIs('admin.moderation'))
                <i class="bi bi-shield-check text-warning me-2"></i>Kiểm duyệt tin đăng phòng trọ
            @else
                <i class="bi bi-houses text-primary me-2"></i>Quản lý danh sách phòng trọ
            @endif
        </h1>
        <p class="text-muted small mb-0">
            {{ request()->routeIs('admin.moderation') 
                ? 'Đánh giá, đối soát và phê duyệt tin đăng mới từ chủ trọ để ngăn ngừa tin ảo / lừa đảo.' 
                : 'Theo dõi toàn bộ tin đăng phòng trọ, quản lý giá thuê, địa chỉ và trạng thái duyệt trên nền tảng.' }}
        </p>
    </div>
    @unless(request()->routeIs('admin.moderation'))
        <a href="{{ route('admin.posts.create') }}" class="btn btn-adm-primary d-inline-flex align-items-center gap-2 rounded-pill shadow-sm">
            <i class="bi bi-plus-lg"></i>
            <span>Đăng phòng trọ mới</span>
        </a>
    @endunless
</div>

<!-- Bộ lọc tìm kiếm thông minh -->
<section class="admin-filter-bar mb-4">
    <form class="row g-3 align-items-center" method="GET">
        <div class="col-lg-5">
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
                <input class="form-control border-start-0 ps-0" name="search" value="{{ request('search') }}" placeholder="Tìm theo tiêu đề phòng, địa chỉ hoặc tên chủ trọ...">
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <select class="form-select" name="status">
                <option value="">-- Tất cả trạng thái --</option>
                <option value="pending" @selected(request('status') === 'pending')>⏳ Chờ duyệt (Pending)</option>
                <option value="approved" @selected(request('status') === 'approved')>✅ Đã duyệt (Approved)</option>
                <option value="rejected" @selected(request('status') === 'rejected')>❌ Từ chối (Rejected)</option>
            </select>
        </div>
        <div class="col-sm-6 col-lg-3">
            <select class="form-select" name="category_id">
                <option value="">-- Tất cả loại phòng --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-lg-1">
            <button class="btn btn-adm-primary w-100" type="submit" title="Lọc dữ liệu">
                <i class="bi bi-funnel-fill"></i>
            </button>
        </div>
    </form>
</section>

<!-- Bảng dữ liệu phòng trọ -->
<section class="admin-card overflow-hidden">
    <div class="table-responsive">
        <table class="table admin-table align-middle">
            <thead>
                <tr>
                    <th>Thông tin phòng</th>
                    <th>Giá thuê</th>
                    <th>Loại phòng</th>
                    <th>Chủ tin đăng</th>
                    <th>Trạng thái</th>
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($posts as $post)
                    <tr data-href="{{ route('admin.posts.show', $post) }}" onclick="if(event.target.closest('button,form,a')) return; window.location=this.dataset.href" style="cursor: pointer;">
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <a href="{{ route('admin.posts.show', $post) }}" class="text-decoration-none position-relative">
                                    @if($post->image_path)
                                        <img src="{{ asset('storage/'.$post->image_path) }}" alt="{{ $post->title }}" class="admin-room-thumb">
                                    @else
                                        <div class="admin-room-thumb-placeholder"><i class="bi bi-image"></i></div>
                                    @endif
                                    @if($post->isVip())
                                        <span class="position-absolute top-0 start-0 badge rounded-pill bg-danger border border-white" style="font-size: 0.6rem; transform: translate(-20%, -20%);">VIP</span>
                                    @endif
                                </a>
                                <div>
                                    <a href="{{ route('admin.posts.show', $post) }}" class="fw-bold text-dark text-decoration-none d-block text-truncate" style="max-width: 260px;">
                                        {{ $post->title }}
                                    </a>
                                    <small class="text-muted d-block text-truncate" style="max-width: 260px;">
                                        <i class="bi bi-geo-alt text-danger me-1"></i>{{ $post->address }}
                                    </small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="fw-bold text-primary">{{ number_format((float)$post->price, 0, ',', '.') }}đ</div>
                            <small class="text-muted">{{ $post->area ? $post->area.' m²' : 'Chưa có DT' }}</small>
                        </td>
                        <td>
                            <span class="badge bg-light text-secondary border fw-semibold">{{ $post->category?->name ?? 'Chưa phân loại' }}</span>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $post->user?->name ?? 'N/A' }}</div>
                            <small class="text-muted">{{ $post->user?->email }}</small>
                        </td>
                        <td>
                            @if($post->status === 'approved')
                                <span class="admin-badge-pill admin-badge-approved">
                                    <i class="bi bi-check-circle-fill"></i> Đã duyệt
                                </span>
                            @elseif($post->status === 'pending')
                                <span class="admin-badge-pill admin-badge-pending">
                                    <i class="bi bi-clock-history"></i> Chờ duyệt
                                </span>
                            @else
                                <span class="admin-badge-pill admin-badge-rejected">
                                    <i class="bi bi-x-circle-fill"></i> Từ chối
                                </span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <div class="d-inline-flex gap-1">
                                <a class="btn-action-icon" href="{{ route('admin.posts.show', $post) }}" title="Chi tiết & Kiểm duyệt">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a class="btn-action-icon" href="{{ route('admin.posts.edit', $post) }}" title="Chỉnh sửa">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" class="d-inline m-0" onsubmit="return confirm('Bạn có chắc chắn muốn xóa phòng trọ này?');">
                                    @csrf 
                                    @method('DELETE')
                                    <button class="btn-action-icon danger border-0" type="submit" title="Xóa phòng">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="bi bi-inbox fs-1 text-secondary opacity-50 d-block mb-2"></i>
                            <div class="fw-semibold">Không tìm thấy phòng trọ nào phù hợp với bộ lọc.</div>
                            <small>Hãy thử tìm với từ khóa hoặc điều kiện lọc khác.</small>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Phân trang -->
    <div class="p-3 border-top d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 bg-white">
        <small class="text-muted fw-semibold">Hiển thị {{ $posts->count() }} trên tổng số {{ $posts->total() }} phòng trọ</small>
        <div>
            {{ $posts->links() }}
        </div>
    </div>
</section>
@endsection
