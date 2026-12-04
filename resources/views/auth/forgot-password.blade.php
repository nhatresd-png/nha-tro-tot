<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quên mật khẩu - NhaTroTot</title>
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
        .forgot-card {
            background: #ffffff;
            border-radius: 28px;
            box-shadow: 0 25px 60px -15px rgba(15, 23, 42, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.8);
            overflow: hidden;
            width: 100%;
            max-width: 480px;
        }
        .forgot-header {
            background: linear-gradient(135deg, #159a9c 0%, #002333 100%);
            padding: 34px 32px 28px;
            color: #ffffff;
            text-align: center;
            position: relative;
        }
        .forgot-header::after {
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
        .forgot-body {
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
        .demo-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 10px;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #334155;
            transition: all 0.2s;
        }
        .demo-pill:hover {
            border-color: var(--brand-primary);
            color: var(--brand-primary);
            background: var(--brand-light);
        }
    </style>
</head>
<body>
    <div class="forgot-card">
        <div class="forgot-header">
            <a href="{{ route('home') }}" class="text-decoration-none text-white d-inline-block mb-1">
                <div class="logo-text">NhaTro<span>Tot</span></div>
            </a>
            <p class="mb-0 opacity-75 small">Khôi Phục & Đặt Lại Mật Khẩu</p>
        </div>

        <div class="forgot-body">
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded-circle mb-2" style="width: 54px; height: 54px;">
                    <i class="bi bi-shield-lock fs-2" style="color: var(--brand-primary)"></i>
                </div>
                <h4 class="fw-bold text-dark mb-1">Quên mật khẩu?</h4>
                <p class="text-muted small mb-0">
                    Nhập <strong>Email (Gmail)</strong> hoặc <strong>Số điện thoại</strong> đã đăng ký. Hệ thống sẽ gửi mã xác thực OTP 6 số để bạn đặt mật khẩu mới.
                </p>
            </div>

            @if(session('error'))
                <div class="alert alert-danger border-0 rounded-3 py-2 px-3 small d-flex align-items-center mb-3">
                    <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <form action="{{ route('password.send_otp') }}" method="POST">
                @csrf
                <div class="form-floating mb-3">
                    <input type="text" class="form-control @error('account') is-invalid @enderror" id="forgotAccount" name="account" value="{{ old('account') }}" placeholder="Email hoặc Số điện thoại" required autofocus>
                    <label for="forgotAccount"><i class="bi bi-envelope-at me-1 text-muted"></i> Email (Gmail) hoặc Số điện thoại</label>
                    @error('account')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-brand-submit w-100 mb-3">
                    <i class="bi bi-send-check me-2"></i> Gửi mã OTP xác nhận
                </button>

                <div class="text-center small">
                    <a href="{{ route('tenant.login') }}" class="fw-semibold text-decoration-none" style="color: var(--brand-primary)">
                        <i class="bi bi-arrow-left me-1"></i> Quay lại Đăng nhập
                    </a>
                </div>
            </form>

            <!-- Quick Demo Helper -->
            <div class="mt-4 p-3 bg-light rounded-4 border border-dashed text-center">
                <div class="small fw-bold text-secondary mb-2">⚡ Chọn nhanh tài khoản để thử nghiệm:</div>
                <div class="d-flex flex-wrap justify-content-center gap-1">
                    <button type="button" class="demo-pill" onclick="document.getElementById('forgotAccount').value='chutro@nhatrotot.test'">
                        🏠 chutro@nhatrotot.test
                    </button>
                    <button type="button" class="demo-pill" onclick="document.getElementById('forgotAccount').value='nguoithue@nhatrotot.test'">
                        👤 nguoithue@nhatrotot.test
                    </button>
                    <button type="button" class="demo-pill" onclick="document.getElementById('forgotAccount').value='0912345678'">
                        📱 0912345678 (SĐT)
                    </button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>