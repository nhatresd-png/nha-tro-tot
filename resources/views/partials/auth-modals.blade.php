<div class="auth-modal-backdrop" data-auth-backdrop hidden>
    <section class="auth-modal" role="dialog" aria-modal="true" aria-labelledby="auth-modal-title">
        <button type="button" class="auth-modal-close" data-auth-close aria-label="Đóng"><i class="bi bi-x-lg"></i></button>
        <div class="auth-modal-heading">
            <span class="auth-modal-icon"><i class="bi bi-person-circle"></i></span>
            <h2 id="auth-modal-title">Đăng nhập</h2>
            <p data-auth-subtitle>Đăng nhập để trải nghiệm đầy đủ tính năng của NhaTroTot.</p>
        </div>

        <div class="auth-modal-tabs" role="tablist">
            <button type="button" class="active" data-auth-tab="login">Đăng nhập</button>
            <button type="button" data-auth-tab="register">Đăng ký</button>
        </div>

        <!-- Form Đăng nhập Thông minh -->
        <form action="{{ route('tenant.login.store') }}" method="POST" data-auth-form="login">
            @csrf
            <input type="hidden" name="auth_mode" value="login">
            <input type="hidden" name="guest_favorites" id="authModalGuestFavorites">
            
            <div class="mb-3">
                <label class="form-label small fw-semibold" for="auth-login-email">Địa chỉ Email</label>
                <input id="auth-login-email" class="form-control" type="email" name="email" value="{{ old('auth_mode') === 'login' ? old('email') : '' }}" placeholder="name@example.com" required autofocus>
            </div>
            
            <div class="mb-3 position-relative">
                <label class="form-label small fw-semibold" for="auth-login-password">Mật khẩu</label>
                <div class="input-group">
                    <input id="auth-login-password" class="form-control" type="password" name="password" placeholder="Nhập mật khẩu" required>
                    <button class="btn btn-outline-secondary" type="button" onclick="toggleModalPassword('auth-login-password', this)">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="form-check mb-0">
                    <input class="form-check-input" id="auth-remember" type="checkbox" name="remember" value="1" checked>
                    <label class="form-check-label small text-muted user-select-none" for="auth-remember">Ghi nhớ</label>
                </div>
                <a href="{{ route('password.request') }}" class="small text-decoration-none fw-semibold" style="color: #159a9c">
                    Quên mật khẩu?
                </a>
            </div>

            <button class="btn btn-auth-submit w-100 mb-3" type="submit">
                <i class="bi bi-box-arrow-in-right me-1"></i> Đăng nhập
            </button>

            <!-- Quick Demo Helper for Evaluators (3 CANONICAL ACCOUNTS) -->
            <div class="p-2 rounded-3 bg-light border border-dashed mb-2 text-center">
                <div class="small fw-bold text-secondary mb-1" style="font-size: 0.76rem;">⚡ 3 Tài khoản mẫu chính thức (1-Click):</div>
                <div class="d-flex justify-content-center gap-1">
                    <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" style="font-size: 0.72rem;" onclick="fillModalAuth('admin@nhatrotot.test', 'password')">🛡️ Admin</button>
                    <button type="button" class="btn btn-sm btn-outline-warning text-dark py-0 px-2" style="font-size: 0.72rem;" onclick="fillModalAuth('chutro@nhatrotot.test', 'password')">🏠 Chủ trọ</button>
                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 0.72rem;" onclick="fillModalAuth('nguoithue@nhatrotot.test', 'password')">👤 Khách thuê</button>
                </div>
            </div>
        </form>

        <!-- Form Đăng ký -->
        <form action="{{ route('tenant.register.store') }}" method="POST" data-auth-form="register" hidden>
            @csrf
            <input type="hidden" name="auth_mode" value="register">

            <div class="mb-2">
                <label class="form-label small fw-semibold">Vai trò:</label>
                <div class="d-flex gap-2">
                    <label class="form-check small flex-grow-1 border rounded p-2 m-0 cursor-pointer">
                        <input class="form-check-input" type="radio" name="role" value="tenant" checked>
                        <span class="fw-semibold">👤 Người thuê</span>
                    </label>
                    <label class="form-check small flex-grow-1 border rounded p-2 m-0 cursor-pointer">
                        <input class="form-check-input" type="radio" name="role" value="landlord">
                        <span class="fw-semibold">🏠 Chủ trọ</span>
                    </label>
                </div>
            </div>

            <div class="mb-2">
                <label class="form-label small fw-semibold" for="auth-register-name">Họ và tên</label>
                <input id="auth-register-name" class="form-control" type="text" name="name" value="{{ old('auth_mode') === 'register' ? old('name') : '' }}" placeholder="Nguyễn Văn A" required>
            </div>

            <div class="mb-2">
                <label class="form-label small fw-semibold" for="auth-register-email">Email</label>
                <input id="auth-register-email" class="form-control" type="email" name="email" value="{{ old('auth_mode') === 'register' ? old('email') : '' }}" placeholder="name@example.com" required>
            </div>

            <div class="mb-2">
                <label class="form-label small fw-semibold" for="auth-register-phone">Số điện thoại</label>
                <input id="auth-register-phone" class="form-control" type="tel" name="phone" placeholder="0912345678">
            </div>

            <div class="mb-2">
                <label class="form-label small fw-semibold" for="auth-register-password">Mật khẩu</label>
                <input id="auth-register-password" class="form-control" type="password" name="password" placeholder="Tối thiểu 8 ký tự" required>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold" for="auth-register-confirmation">Xác nhận mật khẩu</label>
                <input id="auth-register-confirmation" class="form-control" type="password" name="password_confirmation" placeholder="Nhập lại mật khẩu" required>
            </div>

            <button class="btn btn-auth-submit w-100" type="submit">
                <i class="bi bi-check2-circle me-1"></i> Tạo tài khoản
            </button>
        </form>
    </section>
</div>

@once
    <style>
        .auth-modal-backdrop{position:fixed;inset:0;z-index:1080;display:grid;place-items:center;padding:20px;background:rgba(7,27,28,.6);backdrop-filter:blur(4px)}.auth-modal-backdrop[hidden]{display:none}.auth-modal{position:relative;width:min(100%,440px);max-height:calc(100vh - 40px);overflow:auto;padding:28px 30px;border-radius:24px;background:#fff;box-shadow:0 25px 70px rgba(7,27,28,.3)}.auth-modal-close{position:absolute;top:18px;right:18px;width:34px;height:34px;border:0;border-radius:50%;background:#f1f5f6;color:#526466;display:flex;align-items:center;justify-content:center;transition:background 0.2s}.auth-modal-close:hover{background:#e2e8f0;color:#0f172a}.auth-modal-heading{text-align:center}.auth-modal-icon{display:grid;width:52px;height:52px;margin:0 auto 10px;place-items:center;border-radius:16px;background:#e3f7f6;color:#159a9c;font-size:1.6rem}.auth-modal h2{margin:0;color:#172033;font-size:1.35rem;font-weight:800}.auth-modal-heading p{margin:6px 0 18px;color:#71808a;font-size:.84rem}.auth-modal-tabs{display:grid;grid-template-columns:1fr 1fr;gap:4px;margin-bottom:18px;padding:4px;border-radius:12px;background:#f1f5f6}.auth-modal-tabs button{padding:8px;border:0;border-radius:9px;background:transparent;color:#71808a;font-weight:700;font-size:.9rem;transition:all 0.2s}.auth-modal-tabs button.active{background:#fff;color:#159a9c;box-shadow:0 2px 8px rgba(7,27,28,.08)}.auth-modal .form-control{border-radius:11px;padding:.65rem .85rem;font-size:.9rem}.auth-modal .form-control:focus{border-color:#159a9c;box-shadow:0 0 0 .2rem rgba(21,154,156,.14)}.btn-auth-submit{padding:.72rem;border:0;border-radius:11px;background:#159a9c;color:#fff;font-weight:700;font-size:.95rem;transition:all 0.2s}.btn-auth-submit:hover{background:#087f81;color:#fff;transform:translateY(-1px)}
    </style>
    <script>
        (() => {
            const backdrop = document.querySelector('[data-auth-backdrop]');
            if (!backdrop) return;
            const title = backdrop.querySelector('#auth-modal-title');
            const subtitle = backdrop.querySelector('[data-auth-subtitle]');
            const tabs = backdrop.querySelectorAll('[data-auth-tab]');
            const forms = backdrop.querySelectorAll('[data-auth-form]');
            const open = (mode = 'login') => {
                backdrop.hidden = false;
                document.body.style.overflow = 'hidden';
                tabs.forEach((tab) => tab.classList.toggle('active', tab.dataset.authTab === mode));
                forms.forEach((form) => { form.hidden = form.dataset.authForm !== mode; });
                title.textContent = mode === 'login' ? 'Đăng nhập' : 'Tạo tài khoản';
                subtitle.textContent = mode === 'login' ? 'Đăng nhập để trải nghiệm đầy đủ tính năng của NhaTroTot.' : 'Tạo tài khoản để bắt đầu tìm hoặc đăng phòng.';
                (backdrop.querySelector(`[data-auth-form="${mode}"] input:not([type="hidden"])`))?.focus();
            };
            window.openAuthModal = open;
            const close = () => { backdrop.hidden = true; document.body.style.overflow = ''; };
            document.querySelectorAll('[data-auth-open]').forEach((button) => button.addEventListener('click', () => open(button.dataset.authOpen)));
            tabs.forEach((tab) => tab.addEventListener('click', () => open(tab.dataset.authTab)));
            backdrop.querySelector('[data-auth-close]').addEventListener('click', close);
            backdrop.addEventListener('click', (event) => { if (event.target === backdrop) close(); });
            document.addEventListener('keydown', (event) => { if (event.key === 'Escape') close(); });

            const loginForm = backdrop.querySelector('[data-auth-form="login"]');
            if (loginForm) {
                loginForm.addEventListener('submit', function() {
                    try {
                        localStorage.removeItem('nhatrotot-favs-user-guest');
                        localStorage.removeItem('nhatrotot-favorite-rooms');
                    } catch(e) {}
                });
            }

            @if($errors->any()) open(@json(old('auth_mode', 'login'))); @elseif(session('auth_modal')) open(@json(session('auth_modal'))); @endif
        })();

        function toggleModalPassword(inputId, btn) {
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

        function fillModalAuth(email, password) {
            const emailInput = document.getElementById('auth-login-email');
            const passInput = document.getElementById('auth-login-password');
            if (emailInput && passInput) {
                emailInput.value = email;
                passInput.value = password;
                passInput.focus();
            }
        }
    </script>
@endonce