<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xác thực mã OTP - Quên mật khẩu - NhaTroTot</title>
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
        .verify-card {
            background: #ffffff;
            border-radius: 28px;
            box-shadow: 0 25px 60px -15px rgba(15, 23, 42, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.8);
            overflow: hidden;
            width: 100%;
            max-width: 480px;
        }
        .verify-header {
            background: linear-gradient(135deg, #159a9c 0%, #002333 100%);
            padding: 34px 32px 28px;
            color: #ffffff;
            text-align: center;
            position: relative;
        }
        .verify-header::after {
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
        .verify-body {
            padding: 24px 36px 36px;
        }
        .otp-input {
            letter-spacing: 8px;
            font-size: 1.6rem;
            font-weight: 700;
            text-align: center;
            color: var(--brand-primary);
            border-radius: 14px;
            border: 2px solid #cbd5e1;
            height: calc(3.5rem + 4px);
            transition: all 0.2s;
        }
        .otp-input:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 4px rgba(21, 154, 156, 0.15);
            outline: none;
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
    <div class="verify-card">
        <div class="verify-header">
            <a href="{{ route('home') }}" class="text-decoration-none text-white d-inline-block mb-1">
                <div class="logo-text">NhaTro<span>Tot</span></div>
            </a>
            <p class="mb-0 opacity-75 small">Xác Thực Mã OTP Đặt Lại Mật Khẩu</p>
        </div>

        <div class="verify-body">
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded-circle mb-2" style="width: 58px; height: 58px;">
                    <i class="bi bi-shield-lock-fill fs-2" style="color: var(--brand-primary)"></i>
                </div>
                <h4 class="fw-bold text-dark mb-1">Kiểm tra Gmail của bạn</h4>
                <p class="text-muted small mb-0">
                    Chúng tôi đã gửi mã OTP 6 chữ số đến email:<br>
                    <strong class="text-dark fs-6">{{ $email }}</strong>
                </p>
            </div>

            @if(session('success'))
                <div class="alert alert-success border-0 rounded-3 py-2 px-3 small d-flex align-items-center mb-3">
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

            <form action="{{ route('password.verify.submit') }}" method="POST">
                @csrf
                <input type="hidden" name="email" value="{{ $email }}">
                <div class="mb-4">
                    <label for="otpInput" class="form-label small fw-bold text-secondary text-uppercase mb-2 text-center d-block">
                        Nhập mã xác thực 6 số
                    </label>
                    <input type="text" 
                           class="form-control otp-input @error('otp') is-invalid @enderror" 
                           id="otpInput" 
                           name="otp" 
                           maxlength="6" 
                           placeholder="••••••" 
                           pattern="[0-9]{6}" 
                           inputmode="numeric" 
                           autocomplete="one-time-code" 
                           required 
                           autofocus>
                    @error('otp')
                        <div class="invalid-feedback text-center mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-brand-submit w-100 mb-3">
                    <i class="bi bi-shield-check me-2"></i> Xác nhận mã OTP
                </button>
            </form>

            <div class="text-center mt-3 pt-3 border-top">
                <p class="text-muted small mb-2">Chưa nhận được mã OTP?</p>
                <form action="{{ route('password.resend_otp') }}" method="POST" id="resendForm" class="d-inline">
                    @csrf
                    <input type="hidden" name="email" value="{{ $email }}">
                    <button type="submit" class="resend-btn" id="resendBtn">
                        Gửi lại mã OTP <span id="countdownWrap">(<span id="countdown">60</span>s)</span>
                    </button>
                </form>
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <a href="{{ route('password.request') }}" class="text-decoration-none small text-muted">
                        <i class="bi bi-arrow-left me-1"></i> Đổi email khác
                    </a>
                    <a href="{{ route('tenant.login') }}" class="text-decoration-none small" style="color: var(--brand-primary); font-weight: 600;">
                        Quay lại Đăng nhập
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Tự động focus và chỉ nhận số
        const otpInput = document.getElementById('otpInput');
        if (otpInput) {
            otpInput.addEventListener('input', function(e) {
                this.value = this.value.replace(/[^0-9]/g, '');
                if (this.value.length === 6) {
                    this.form.submit();
                }
            });
        }

        // Đếm ngược 60s nút gửi lại
        let timeLeft = 60;
        const resendBtn = document.getElementById('resendBtn');
        const countdownWrap = document.getElementById('countdownWrap');
        const countdownEl = document.getElementById('countdown');

        if (resendBtn && countdownWrap && countdownEl) {
            resendBtn.disabled = true;
            const timer = setInterval(() => {
                timeLeft--;
                countdownEl.textContent = timeLeft;
                if (timeLeft <= 0) {
                    clearInterval(timer);
                    resendBtn.disabled = false;
                    countdownWrap.style.display = 'none';
                }
            }, 1000);
        }
    </script>
</body>
</html>
