<script>
    window.__currentUserId = @json(auth()->id() ? (string)auth()->id() : 'guest');
    window.__isAuth = @json(auth()->check());
    window.__currentUserRole = @json(auth()->user()?->role ?? (auth()->user()?->is_admin ? 'admin' : 'guest'));
    window.__purgeFavorites = @json(session('purge_favorites') ? true : false);
    @auth
        window.__initialFavoriteIds = @json(auth()->user()->favoriteRooms()->pluck('room_posts.id')->map(fn($id) => (string)$id)->values()->all());
    @else
        window.__initialFavoriteIds = [];
    @endauth
</script>
<div class="account position-relative">
    @auth
        <div class="dropdown d-inline-block">
            <button class="btn btn-sm d-flex align-items-center gap-2 py-1 px-3 rounded-pill" type="button" data-account-dropdown-toggle style="background: rgba(21, 154, 156, 0.12); border: 1.5px solid #159a9c; color: #159a9c; font-weight: 700; transition: all 0.2s;">
                <i class="bi bi-person-circle fs-5"></i>
                <span class="text-truncate" style="max-width: 130px;">{{ auth()->user()->name }}</span>
                {!! auth()->user()->role_badge !!}
                <i class="bi bi-chevron-down small ms-1" style="font-size: 0.75rem;"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4 p-2 mt-2" data-account-dropdown-menu style="min-width: 250px; position: absolute; right: 0; z-index: 1050; box-shadow: 0 20px 40px rgba(0,0,0,0.15) !important;">
                <li class="px-3 py-2 border-bottom mb-2 bg-light rounded-3">
                    <div class="fw-bold text-dark text-truncate">{{ auth()->user()->name }}</div>
                    <div class="small text-muted text-truncate" style="font-size: 0.8rem;">{{ auth()->user()->email }}</div>
                    <div class="mt-1">{!! auth()->user()->role_badge !!}</div>
                </li>
                @if(auth()->user()->isAdmin())
                    <li>
                        <a class="dropdown-item rounded-3 py-2 text-danger fw-semibold" href="{{ route('admin.dashboard') }}">
                            <i class="bi bi-speedometer2 me-2"></i> Bảng điều khiển Quản trị
                        </a>
                    </li>
                @endif
                @if(auth()->user()->isLandlord() || auth()->user()->isAdmin())
                    <li>
                        <a class="dropdown-item rounded-3 py-2 text-primary fw-semibold" href="{{ route('landlord.posts.index') }}">
                            <i class="bi bi-houses me-2"></i> Kênh Quản lý phòng trọ
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item rounded-3 py-2 text-dark" href="{{ route('landlord.posts.create') }}">
                            <i class="bi bi-plus-circle me-2 text-success"></i> Đăng tin phòng mới
                        </a>
                    </li>
                @endif
                <li>
                    <a class="dropdown-item rounded-3 py-2 text-dark d-flex align-items-center justify-content-between" href="{{ route('yeu-thich') }}">
                        <span><i class="bi bi-heart me-2 text-danger"></i> Phòng trọ đã lưu</span>
                        <span class="badge rounded-pill bg-danger favorite-count-badge d-none" style="font-size: 0.7rem;">0</span>
                    </a>
                </li>
                <li>
                    <a class="dropdown-item rounded-3 py-2 text-dark" href="{{ route('tin-nhan') }}">
                        <i class="bi bi-chat-dots me-2 text-info"></i> Tin nhắn của tôi
                    </a>
                </li>
                <li><hr class="dropdown-divider my-1"></li>
                <li>
                    <button type="button" class="dropdown-item rounded-3 py-2 text-danger fw-semibold d-flex align-items-center logout-menu-btn" data-logout-open>
                        <i class="bi bi-box-arrow-right me-2 fs-6"></i> Đăng xuất
                    </button>
                </li>
            </ul>
        </div>

        <!-- MODAL XÁC NHẬN ĐĂNG XUẤT HIỆN ĐẠI -->
        <div class="logout-modal-backdrop" id="logoutConfirmModal" hidden>
            <div class="logout-modal-card">
                <button type="button" class="logout-modal-close" data-logout-close aria-label="Đóng">
                    <i class="bi bi-x-lg"></i>
                </button>
                <div class="logout-modal-icon">
                    <i class="bi bi-box-arrow-right"></i>
                </div>
                <h3 class="logout-modal-title">Xác nhận đăng xuất</h3>
                <p class="logout-modal-desc">
                    Bạn có chắc chắn muốn đăng xuất khỏi tài khoản <strong>{{ auth()->user()->name }}</strong>?
                    <br><span class="small text-muted">Dữ liệu phòng đã lưu và tin nhắn của bạn sẽ được bảo lưu an toàn.</span>
                </p>
                <div class="logout-modal-actions">
                    <button type="button" class="btn btn-logout-cancel" data-logout-close>
                        Ở lại
                    </button>
                    <form action="{{ route('logout') }}" method="POST" class="m-0 flex-grow-1" onsubmit="if(window.clearAllLocalFavorites) clearAllLocalFavorites();">
                        @csrf
                        <button type="submit" class="btn btn-logout-confirm w-100">
                            <i class="bi bi-box-arrow-right me-1"></i> Đăng xuất ngay
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @else
        <button type="button" class="login border-0 bg-transparent" data-auth-open="login">Đăng nhập</button>
        <button type="button" class="register border-0" data-auth-open="register">Đăng ký</button>
    @endauth
</div>

<!-- THÔNG BÁO FLASH TOAST (NỔI GÓC TRÊN MÀN HÌNH) -->
@if(session('success'))
    <div id="nhatrotot-session-toast" style="position: fixed; top: 24px; right: 24px; z-index: 999999; animation: slideDownToast 0.35s cubic-bezier(0.16, 1, 0.3, 1);">
        <div style="background: rgba(15, 23, 42, 0.94); color: #ffffff; backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); padding: 12px 22px; border-radius: 50rem; box-shadow: 0 12px 32px rgba(0,0,0,0.3); font-size: 0.9rem; font-weight: 600; display: inline-flex; align-items: center; gap: 10px; border: 1px solid rgba(255, 255, 255, 0.2);">
            <i class="bi bi-check-circle-fill text-success fs-5"></i>
            <span>{{ session('success') }}</span>
        </div>
    </div>
    <script>
        setTimeout(() => {
            const t = document.getElementById('nhatrotot-session-toast');
            if (t) {
                t.style.transition = 'all 0.3s ease';
                t.style.opacity = '0';
                t.style.transform = 'translateY(-16px)';
                setTimeout(() => t.remove(), 300);
            }
        }, 3200);
    </script>
@endif

@if(session('error'))
    <div id="nhatrotot-session-error-toast" style="position: fixed; top: 24px; right: 24px; z-index: 999999; animation: slideDownToast 0.35s cubic-bezier(0.16, 1, 0.3, 1);">
        <div style="background: rgba(220, 38, 38, 0.95); color: #ffffff; backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); padding: 12px 22px; border-radius: 50rem; box-shadow: 0 12px 32px rgba(0,0,0,0.3); font-size: 0.9rem; font-weight: 600; display: inline-flex; align-items: center; gap: 10px; border: 1px solid rgba(255, 255, 255, 0.2);">
            <i class="bi bi-exclamation-triangle-fill text-warning fs-5"></i>
            <span>{{ session('error') }}</span>
        </div>
    </div>
    <script>
        setTimeout(() => {
            const t = document.getElementById('nhatrotot-session-error-toast');
            if (t) {
                t.style.transition = 'all 0.3s ease';
                t.style.opacity = '0';
                t.style.transform = 'translateY(-16px)';
                setTimeout(() => t.remove(), 300);
            }
        }, 3600);
    </script>
@endif

@once
<style>
    .logout-menu-btn:hover {
        background-color: #fff1f2 !important;
        color: #ef4444 !important;
    }
    .logout-modal-backdrop {
        position: fixed;
        inset: 0;
        z-index: 108000;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(15, 23, 42, 0.65);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        animation: fadeInModal 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .logout-modal-backdrop[hidden] {
        display: none !important;
    }
    .logout-modal-card {
        position: relative;
        width: 100%;
        max-width: 420px;
        background: #ffffff;
        border-radius: 24px;
        padding: 32px 28px 24px;
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.25);
        text-align: center;
        animation: scaleInModal 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    }
    @keyframes fadeInModal {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    @keyframes scaleInModal {
        from { opacity: 0; transform: scale(0.92) translateY(12px); }
        to { opacity: 1; transform: scale(1) translateY(0); }
    }
    @keyframes slideDownToast {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .logout-modal-close {
        position: absolute;
        top: 16px;
        right: 16px;
        width: 32px;
        height: 32px;
        border: none;
        border-radius: 50%;
        background: #f1f5f9;
        color: #64748b;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s;
    }
    .logout-modal-close:hover {
        background: #e2e8f0;
        color: #0f172a;
    }
    .logout-modal-icon {
        width: 68px;
        height: 68px;
        border-radius: 20px;
        background: #fff1f2;
        color: #ef4444;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        margin-bottom: 16px;
        box-shadow: 0 8px 20px rgba(239, 68, 68, 0.15);
    }
    .logout-modal-title {
        font-size: 1.3rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 8px;
    }
    .logout-modal-desc {
        color: #64748b;
        font-size: 0.9rem;
        line-height: 1.5;
        margin-bottom: 24px;
    }
    .logout-modal-actions {
        display: flex;
        gap: 12px;
        align-items: center;
    }
    .btn-logout-cancel {
        flex: 1;
        padding: 10px 18px;
        border-radius: 50rem;
        border: 1.5px solid #e2e8f0;
        background: #ffffff;
        color: #475569;
        font-weight: 700;
        font-size: 0.92rem;
        transition: all 0.2s;
    }
    .btn-logout-cancel:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
        color: #0f172a;
    }
    .btn-logout-confirm {
        padding: 10px 20px;
        border-radius: 50rem;
        background: #ef4444;
        border: none;
        color: #ffffff;
        font-weight: 700;
        font-size: 0.92rem;
        box-shadow: 0 4px 14px rgba(239, 68, 68, 0.3);
        transition: all 0.2s;
    }
    .btn-logout-confirm:hover {
        background: #dc2626;
        color: #ffffff;
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(239, 68, 68, 0.4);
    }
</style>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Điều khiển Dropdown Menu tài khoản
    document.addEventListener('click', function(e) {
        const toggle = e.target.closest('[data-account-dropdown-toggle]');
        const allMenus = document.querySelectorAll('[data-account-dropdown-menu]');
        if (toggle) {
            e.preventDefault();
            e.stopPropagation();
            const menu = toggle.nextElementSibling;
            const isOpen = menu && menu.classList.contains('show');
            allMenus.forEach(m => m.classList.remove('show'));
            if (!isOpen && menu) menu.classList.add('show');
        } else if (!e.target.closest('[data-account-dropdown-menu]')) {
            allMenus.forEach(m => m.classList.remove('show'));
        }
    });

    // 2. Điều khiển Modal Xác nhận Đăng xuất
    const modal = document.getElementById('logoutConfirmModal');
    if (modal) {
        function openLogoutModal() {
            modal.hidden = false;
            document.body.style.overflow = 'hidden';
            document.querySelectorAll('[data-account-dropdown-menu]').forEach(m => m.classList.remove('show'));
        }

        function closeLogoutModal() {
            modal.hidden = true;
            document.body.style.overflow = '';
        }

        document.querySelectorAll('[data-logout-open]').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                openLogoutModal();
            });
        });

        document.querySelectorAll('[data-logout-close]').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                closeLogoutModal();
            });
        });

        modal.addEventListener('click', function(e) {
            if (e.target === modal) closeLogoutModal();
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && !modal.hidden) closeLogoutModal();
        });
    }
});
</script>
@endonce