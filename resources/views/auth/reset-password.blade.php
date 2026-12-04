<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt lại mật khẩu - NhaTroTot</title>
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
        .reset-card {
            background: #ffffff;
            border-radius: 28px;
            box-shadow: 0 25px 60px -15px rgba(15, 23, 42, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.8);
            overflow: hidden;
            width: 100%;
            max-width: 480px;
        }
        .reset-header {
            background: linear-gradient(135deg, #159a9c 0%, #002333 100%);
            padding: 34px 32px 28px;
            color: #ffffff;
            text-align: center;
            position: relative;
        }
        .reset-header::after {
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
        .reset-body {
            padding: 24px 36px 36px;
        }
        .form-floating > .form-control {
            border-radius: 14px;
            border: 1.5px solid #e2e8f0;
            font-size: 0.95rem;
            height: calc(3.5rem + 2px);
        }
        .form-floating > .form-control:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 4px rgba(21, 154, 156, 0.15);
        }
        .otp-input {
            letter-spacing: 8px;
            font-size: 1.5rem;
            font-weight: 700;
            text-align: center;
            color: var(--brand-primary);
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
        .password-toggle-btn {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: #94a3b8;
            font-size: 1.2rem;
            cursor: pointer;
            z-index: 10;
            padding: 4px;
        }
        .resend-btn {
            background: none;
            border: none;
            color: var(--brand-primary);
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            text-decoration: underline;
            padding: 0;
        }
        .resend-btn:disabled {
            color: #94a3b8;
            cursor: not-allowed;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="reset-card">
        <div class="reset-header">
            <a href="{{ route('home') }}" class="text-decoration-none text-white d-inline-block mb-1">
                <div class="logo-text">NhaTro<span>Tot</span></div>
            </a>
            <p class="mb-0 opacity-75 small">Thiết Lập Mật Khẩu Mới</p>
        </div>

        <div class="reset-body">
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success rounded-circle mb-2" style="width: 58px; height: 58px;">
                    <i class="bi bi-shield-check fs-2 text-success"></i>
                </div>
                <h4 class="fw-bold text-dark mb-1">Xác minh thành công!</h4>
                <p class="text-muted small mb-0">
                    Vui lòng tạo mật khẩu mới cho tài khoản:<br>
                    <strong class="text-dark fs-6">{{ $email }}</strong>
                </p>
            </div>

            @if(session('success'))
                <div class="alert alert-success border-0 rounded-4 py-2 px-3 small d-flex align-items-center mb-3">
                    <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger border-0 rounded-3 py-2 px-3 small d-flex align-items-center mb-3">
                    <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <form action="{{ route('password.update') }}" method="POST">
                @csrf
                <input type="hidden" name="email" value="{{ $email }}">

                <div class="form-floating mb-3 position-relative">
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="newPassword" name="password" placeholder="Mật khẩu mới" required autofocus>
                    <label for="newPassword"><i class="bi bi-lock me-1 text-muted"></i> Mật khẩu mới (tối thiểu 8 ký tự)</label>
                    <button type="button" class="password-toggle-btn" onclick="togglePassword('newPassword', this)">
                        <i class="bi bi-eye"></i>
                    </button>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-floating mb-4 position-relative">
                    <input type="password" class="form-control" id="confirmPassword" name="password_confirmation" placeholder="Xác nhận mật khẩu mới" required>
                    <label for="confirmPassword"><i class="bi bi-shield-check me-1 text-muted"></i> Nhập lại mật khẩu mới</label>
                    <button type="button" class="password-toggle-btn" onclick="togglePassword('confirmPassword', this)">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>

                <button type="submit" class="btn btn-brand-submit w-100 mb-3">
                    <i class="bi bi-check2-circle me-2"></i> Lưu mật khẩu & Đăng nhập
                </button>

                <div class="text-center pt-2 border-top">
                    <a href="{{ route('tenant.login') }}" class="text-decoration-none small" style="color: var(--brand-primary); font-weight: 600;">
                        <i class="bi bi-arrow-left me-1"></i> Quay lại Đăng nhập
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            const icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        }
    </script>
</body>
</html>