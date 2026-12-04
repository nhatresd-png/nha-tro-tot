<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký tài khoản - NhaTroTot</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand-primary: #159a9c;
            --brand-hover: #0d7f81;
            --brand-light: #e6f7f7;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #f0fdfa 0%, #e2e8f0 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }
        .register-card {
            background: #ffffff;
            border-radius: 28px;
            box-shadow: 0 25px 60px -15px rgba(15, 23, 42, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.8);
            overflow: hidden;
            width: 100%;
            max-width: 520px;
        }
        .register-header {
            background: linear-gradient(135deg, #159a9c 0%, #002333 100%);
            padding: 32px 32px 26px;
            color: #ffffff;
            text-align: center;
            position: relative;
        }
        .register-header::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 0;
            right: 0;
            height: 30px;
            background: #ffffff;
            border-radius: 28px 28px 0 0;
        }
        .logo-text {
            font-size: 1.75rem;
            font-weight: 800;
        }
        .logo-text span {
            color: #4df3e6;
        }
        .register-body {
            padding: 20px 36px 36px;
        }
        .form-floating > .form-control, .form-floating > .form-select {
            border-radius: 14px;
            border: 1.5px solid #e2e8f0;
            font-size: 0.95rem;
        }
        .form-floating > .form-control:focus, .form-floating > .form-select:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 4px rgba(21, 154, 156, 0.15);
        }
        .btn-brand-submit {
            background: linear-gradient(135deg, var(--brand-primary) 0%, var(--brand-hover) 100%);
            color: #ffffff;
            font-weight: 700;
            font-size: 1rem;
            padding: 14px;
            border-radius: 14px;
            border: none;
            box-shadow: 0 10px 20px -5px rgba(21, 154, 156, 0.35);
            transition: all 0.25s ease;
        }
        .btn-brand-submit:hover {
            transform: translateY(-2px);
            color: #ffffff;
        }
        .role-radio-card {
            border: 1.5px solid #e2e8f0;
            border-radius: 14px;
            padding: 12px 16px;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .role-radio-card:hover {
            border-color: var(--brand-primary);
            background: #f8fafc;
        }
        .form-check-input:checked ~ .role-label-text {
            color: var(--brand-primary);
            font-weight: 700;
        }
    </style>
</head>
<body>
    <div class="register-card">
        <div class="register-header">
            <a href="{{ route('home') }}" class="text-decoration-none text-white d-inline-block mb-1">
                <div class="logo-text">NhaTro<span>Tot</span></div>
            </a>
            <p class="mb-0 opacity-75 small">Đăng Ký Tài Khoản Mới</p>
        </div>

        <div class="register-body">
            <form action="{{ route('tenant.register.store') }}" method="POST">
                @csrf

                <!-- Role Selection -->
                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Bạn muốn tham gia với vai trò nào?</label>
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="role-radio-card w-100">
                                <input class="form-check-input mt-0" type="radio" name="role" value="tenant" {{ ($selectedRole ?? 'tenant') === 'tenant' ? 'checked' : '' }}>
                                <div>
                                    <div class="role-label-text small fw-semibold">👤 Người thuê</div>
                                    <div class="text-muted" style="font-size: 0.72rem">Tìm & thuê phòng</div>
                                </div>
                            </label>
                        </div>
                        <div class="col-6">
                            <label class="role-radio-card w-100">
                                <input class="form-check-input mt-0" type="radio" name="role" value="landlord" {{ ($selectedRole ?? '') === 'landlord' ? 'checked' : '' }}>
                                <div>
                                    <div class="role-label-text small fw-semibold">🏠 Chủ phòng trọ</div>
                                    <div class="text-muted" style="font-size: 0.72rem">Đăng tin cho thuê</div>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="form-floating mb-3">
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="regName" name="name" value="{{ old('name') }}" placeholder="Họ và tên" required autofocus>
                    <label for="regName"><i class="bi bi-person me-1 text-muted"></i> Họ và tên của bạn</label>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-floating mb-3">
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="regEmail" name="email" value="{{ old('email') }}" placeholder="name@example.com" required>
                    <label for="regEmail"><i class="bi bi-envelope me-1 text-muted"></i> Địa chỉ Email (Gmail)</label>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-floating mb-3">
                    <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="regPhone" name="phone" value="{{ old('phone') }}" placeholder="0912345678">
                    <label for="regPhone"><i class="bi bi-telephone me-1 text-muted"></i> Số điện thoại</label>
                    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-floating mb-3">
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="regPassword" name="password" placeholder="Mật khẩu" required>
                    <label for="regPassword"><i class="bi bi-lock me-1 text-muted"></i> Mật khẩu (tối thiểu 8 ký tự)</label>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-floating mb-4">
                    <input type="password" class="form-control" id="regPasswordConfirm" name="password_confirmation" placeholder="Nhập lại mật khẩu" required>
                    <label for="regPasswordConfirm"><i class="bi bi-shield-check me-1 text-muted"></i> Xác nhận mật khẩu</label>
                </div>

                <button type="submit" class="btn btn-brand-submit w-100 mb-3">
                    <i class="bi bi-check2-circle me-2"></i> Tạo tài khoản ngay
                </button>

                <div class="text-center small text-muted">
                    Đã có tài khoản?
                    <a href="{{ route('tenant.login') }}" class="fw-bold text-decoration-none" style="color: var(--brand-primary)">
                        Đăng nhập ngay
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>