@extends('layouts.admin')

@section('title', 'Quản lý người dùng')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1"><i class="bi bi-people-fill text-primary me-2"></i>Quản lý người dùng</h1>
        <p class="text-muted small mb-0">Theo dõi, kiểm soát và phân quyền tài khoản chủ trọ cũng như người thuê trọ trong hệ thống.</p>
    </div>
</div>

<div class="admin-card overflow-hidden">
    <div class="table-responsive">
        <table class="table admin-table align-middle mb-0">
            <thead>
                <tr>
                    <th>Người dùng</th>
                    <th>Email</th>
                    <th>Vai trò</th>
                    <th>Ngày tham gia</th>
                    <th>Trạng thái</th>
                    <th class="text-end">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white shadow-sm" style="width: 40px; height: 40px; background: linear-gradient(135deg, #0ea5e9, #14b8a6); font-size: 0.9rem;">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <strong class="text-dark d-block">{{ $user->name }}</strong>
                                    <small class="text-muted">ID: #{{ $user->id }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="text-secondary fw-semibold">{{ $user->email }}</span>
                        </td>
                        <td>
                            {!! $user->role_badge !!}
                        </td>
                        <td>
                            <small class="text-muted"><i class="bi bi-calendar3 me-1"></i>{{ $user->created_at->format('d/m/Y') }}</small>
                        </td>
                        <td>
                            @if($user->is_active)
                                <span class="admin-badge-pill admin-badge-approved">
                                    <i class="bi bi-check-circle-fill"></i> Hoạt động
                                </span>
                            @else
                                <span class="admin-badge-pill admin-badge-rejected">
                                    <i class="bi bi-lock-fill"></i> Đã khóa
                                </span>
                            @endif
                        </td>
                        <td class="text-end">
                            <form action="{{ route('admin.users.toggle-status', $user) }}" method="POST" class="d-inline m-0" onsubmit="return confirm('Bạn có chắc chắn muốn {{ $user->is_active ? 'KHÓA' : 'MỞ KHÓA' }} tài khoản {{ $user->name }}?');">
                                @csrf
                                <button class="btn btn-sm btn-outline-{{ $user->is_active ? 'danger' : 'success' }} rounded-pill px-3 fw-semibold">
                                    <i class="bi bi-{{ $user->is_active ? 'lock' : 'unlock' }} me-1"></i>
                                    {{ $user->is_active ? 'Khóa tài khoản' : 'Mở khóa' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="bi bi-people fs-1 text-secondary opacity-50 d-block mb-2"></i>
                            Chưa có dữ liệu người dùng.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Phân trang -->
    <div class="p-3 border-top d-flex justify-content-between align-items-center bg-white">
        <small class="text-muted fw-semibold">Tổng cộng: {{ $users->total() }} thành viên</small>
        <div>
            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection
