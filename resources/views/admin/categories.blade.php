@extends('layouts.admin')

@section('title', 'Quản lý loại phòng')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1"><i class="bi bi-tags-fill text-primary me-2"></i>Danh mục loại phòng</h1>
        <p class="text-muted small mb-0">Thiết lập các nhóm phòng trọ hiển thị trong bộ lọc tìm kiếm trên toàn hệ thống.</p>
    </div>
    <button type="button" class="btn btn-adm-primary rounded-pill px-3 shadow-sm d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalAddCategory">
        <i class="bi bi-plus-lg"></i>
        <span>Thêm loại phòng mới</span>
    </button>
</div>

<div class="admin-card overflow-hidden">
    <div class="table-responsive">
        <table class="table admin-table align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 70px;">STT</th>
                    <th>Tên danh mục</th>
                    <th>Số phòng đang có</th>
                    <th>Trạng thái</th>
                    <th class="text-end" style="width: 140px;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td class="text-muted fw-bold">{{ $loop->iteration }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-3 bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; font-size: 1.1rem;">
                                    <i class="bi bi-house-door-fill"></i>
                                </div>
                                <span class="fw-bold text-dark fs-6">{{ $category->name }}</span>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-light text-secondary border fw-bold px-3 py-2 rounded-pill">
                                <i class="bi bi-houses me-1 text-primary"></i>{{ $category->room_posts_count }} phòng
                            </span>
                        </td>
                        <td>
                            @if($category->is_active)
                                <span class="admin-badge-pill admin-badge-approved">
                                    <i class="bi bi-check-circle-fill"></i> Đang hiển thị
                                </span>
                            @else
                                <span class="admin-badge-pill admin-badge-rejected">
                                    <i class="bi bi-eye-slash-fill"></i> Đang ẩn
                                </span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="btn-action-icon" title="Chỉnh sửa">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-inline m-0" onsubmit="return confirm('Bạn có chắc chắn muốn xóa loại phòng này?');">
                                    @csrf 
                                    @method('DELETE')
                                    <button class="btn-action-icon danger border-0" type="submit" title="Xóa">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-5">
                            <i class="bi bi-tags fs-1 text-secondary opacity-50 d-block mb-2"></i>
                            Chưa có danh mục loại phòng nào.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Thêm Danh Mục -->
<div class="modal fade" id="modalAddCategory" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
            <div class="modal-header bg-light border-bottom py-3">
                <h5 class="modal-title fw-bold text-dark d-flex align-items-center gap-2">
                    <i class="bi bi-plus-circle text-primary"></i>
                    <span>Thêm loại phòng mới</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="category-create-form" action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary">Tên loại phòng <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control rounded-3 py-2 px-3" placeholder="Ví dụ: Căn hộ dịch vụ, Homestay, Ký túc xá..." required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary">Trạng thái kích hoạt</label>
                        <select name="is_active" class="form-select rounded-3 py-2 px-3">
                            <option value="1">Hiển thị ngay trên website</option>
                            <option value="0">Tạm ẩn (chưa hiển thị)</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer bg-light border-top py-3">
                <button type="button" class="btn btn-light rounded-pill px-4 fw-semibold" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" form="category-create-form" class="btn btn-adm-primary rounded-pill px-4">
                    <i class="bi bi-check2 me-1"></i> Lưu loại phòng
                </button>
            </div>
        </div>
    </div>
</div>
@endsection