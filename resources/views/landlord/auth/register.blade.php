@extends('layouts.landlord')

@section('title', 'Đăng ký tài khoản Chủ Trọ - Nhà Trọ Tốt')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-12 col-md-8 col-lg-5">
        <div class="card shadow-sm border-0 p-4">
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-10 text-danger rounded-circle mb-3" style="width: 64px; height: 64px;">
                    <i class="bi bi-person-plus-fill fs-2"></i>
                </div>
                <h4 class="fw-bold text-dark">Đăng Ký Kênh Chủ Trọ</h4>
                <p class="text-muted small">Tạo tài khoản để bắt đầu đăng tin và tiếp cận khách thuê phòng</p>
            </div>

            <form action="{{ route('landlord.register.store') }}" method="POST">
                @csrf

                <!-- Họ và tên -->
                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">Họ và tên <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Nguyễn Văn A" required autofocus>
                    </div>
                    @error('name')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Số điện thoại -->
                <div class="mb-3">
                    <label for="phone" class="form-label fw-semibold">Số điện thoại liên hệ <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-telephone"></i></span>
                        <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}" placeholder="0912345678" required>
                    </div>
                    <div class="form-text small text-muted">Số điện thoại này sẽ hiển thị trên bài đăng để khách thuê liên lạc.</div>
                    @error('phone')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Địa chỉ Email <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="chutro@example.com" required>
                    </div>
                    @error('email')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Mật khẩu -->
                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">Mật khẩu <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Ít nhất 6 ký tự" required>
                    </div>
                    @error('password')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Xác nhận mật khẩu -->
                <div class="mb-4">
                    <label for="password_confirmation" class="form-label fw-semibold">Nhập lại mật khẩu <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-lock-fill"></i></span>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Nhập lại mật khẩu trên" required>
                    </div>
                </div>

                <!-- Nút Submit -->
                <button type="submit" class="btn btn-brand w-100 py-2 fs-6 rounded-pill mb-3">
                    <i class="bi bi-check-circle-fill me-1"></i> Tạo tài khoản Chủ trọ
                </button>

                <!-- Đã có tài khoản -->
                <div class="text-center small text-muted">
                    Bạn đã có tài khoản? 
                    <a href="{{ route('landlord.login') }}" class="text-primary fw-semibold text-decoration-none">Đăng nhập ngay</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
