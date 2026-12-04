@extends('layouts.landlord')

@section('title', 'Đăng Nhập - Nhà Trọ Tốt')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-12 col-md-8 col-lg-5">
        <div class="card shadow-sm border-0 p-4">
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded-circle mb-3" style="width: 64px; height: 64px;">
                    <i class="bi bi-box-arrow-in-right fs-2"></i>
                </div>
                <h4 class="fw-bold text-dark">Đăng Nhập Kênh Cho Thuê</h4>
                <p class="text-muted small mb-0">Hệ thống dành cho <strong>Chủ phòng trọ</strong> &amp; <strong>Quản trị viên</strong></p>
            </div>

            @auth
                <div class="alert alert-warning py-2 px-3 small d-flex align-items-center justify-content-between mb-3 border-0">
                    <div>
                        <i class="bi bi-person-check-fill me-1"></i> Đang đăng nhập: <strong>{{ Auth::user()->name }}</strong>
                    </div>
                    <form action="{{ route('landlord.logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2">Đăng xuất</button>
                    </form>
                </div>
            @endauth

            <form action="{{ route('landlord.login.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Địa chỉ Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="Nhập email chủ trọ hoặc admin" required autofocus>
                    </div>
                    @error('email')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">Mật khẩu</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Nhập mật khẩu của bạn" required>
                    </div>
                    @error('password')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4 form-check">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember" value="1">
                    <label class="form-check-label small text-muted" for="remember">Ghi nhớ đăng nhập</label>
                </div>

                <button type="submit" class="btn btn-brand w-100 py-2 fs-6 rounded-pill mb-3">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Đăng nhập
                </button>

                <div class="text-center small text-muted">
                    Chưa có tài khoản chủ trọ?
                    <a href="{{ route('landlord.register') }}" class="text-primary fw-semibold text-decoration-none">Đăng ký Kênh Chủ Trọ ngay</a>
                </div>
                <div class="text-center small mt-3">
                    <a href="{{ route('tenant.login') }}" class="text-info text-decoration-none me-3">Đăng nhập Người thuê</a>
                    <a href="{{ route('admin.login') }}" class="text-danger text-decoration-none">Đăng nhập Admin</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
