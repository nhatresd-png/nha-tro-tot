/**
 * NhaTroTot - Quản lý Phòng trọ Yêu thích (Favorites)
 * - Khách vãng lai bắt buộc phải đăng nhập để thêm và quản lý phòng yêu thích
 * - Tách biệt độc lập 100% theo từng User Account (user-scoped storage)
 * - Tự động dọn sạch bộ nhớ khi đăng xuất
 */

// 1. Lấy Storage Key độc quyền của tài khoản hiện tại (User-Scoped)
function getFavoriteStorageKey() {
    if (!window.__isAuth || !window.__currentUserId || window.__currentUserId === "guest") {
        return null;
    }
    return `nhatrotot-favs-user-${String(window.__currentUserId).trim()}`;
}

window.__favFallbackIds = window.__favFallbackIds || [];
let lastToggleTime = 0;
let lastToggleId = null;

// Lấy CSRF token cho các request POST an toàn
function getCsrfToken() {
    const metaTag = document.querySelector('meta[name="csrf-token"]');
    if (metaTag) return metaTag.getAttribute("content");
    const inputTag = document.querySelector('input[name="_token"]');
    return inputTag ? inputTag.value : "";
}

// Dọn dẹp toàn bộ bộ nhớ tạm yêu thích trên trình duyệt (khi đăng xuất hoặc tài khoản khách)
function clearAllLocalFavorites() {
    try {
        localStorage.removeItem("nhatrotot-favorite-rooms");
        localStorage.removeItem("nhatrotot-favs-user-guest");
        const keysToRemove = [];
        for (let i = 0; i < localStorage.length; i++) {
            const k = localStorage.key(i);
            if (k && k.startsWith("nhatrotot-favs-user-")) {
                keysToRemove.push(k);
            }
        }
        keysToRemove.forEach(k => localStorage.removeItem(k));
    } catch (e) {}
    window.__favFallbackIds = [];
    updateFavoriteCounters();
}
window.clearAllLocalFavorites = clearAllLocalFavorites;

// 2. Lấy danh sách ID phòng yêu thích của tài khoản hiện tại
function getFavoriteRoomIds() {
    // Khách chưa đăng nhập: Không có danh sách yêu thích
    if (!window.__isAuth) {
        try {
            localStorage.removeItem("nhatrotot-favs-user-guest");
            localStorage.removeItem("nhatrotot-favorite-rooms");
        } catch (e) {}
        return [];
    }

    const key = getFavoriteStorageKey();
    if (!key) return [];

    try {
        const data = localStorage.getItem(key);
        if (data) {
            const parsed = JSON.parse(data);
            if (Array.isArray(parsed)) {
                return parsed.map(String);
            }
        }
    } catch (e) {
        console.warn("[NhaTroTot Favorites] Lỗi đọc LocalStorage:", e);
    }
    return Array.isArray(window.__favFallbackIds) ? window.__favFallbackIds.map(String) : [];
}

// 3. Lưu danh sách ID phòng yêu thích vào LocalStorage của tài khoản hiện tại
function saveFavoriteRoomIds(roomIds) {
    if (!window.__isAuth) {
        return;
    }

    const key = getFavoriteStorageKey();
    if (!key) return;

    const uniqueIds = Array.from(new Set(roomIds.map(String)));
    window.__favFallbackIds = uniqueIds;
    try {
        localStorage.setItem(key, JSON.stringify(uniqueIds));
    } catch (e) {
        console.warn("[NhaTroTot Favorites] Không thể ghi LocalStorage:", e);
    }
    updateFavoriteCounters();
}

// 4. Kiểm tra xem phòng có nằm trong danh sách yêu thích của tài khoản không
function isRoomFavorited(roomId) {
    if (!window.__isAuth || !roomId) return false;
    return getFavoriteRoomIds().includes(String(roomId).trim());
}

// 5. Hiển thị thông báo Toast nổi
function showFavoriteToast(message, isAdded = true) {
    let toastContainer = document.getElementById("nhatrotot-toast-container");
    if (!toastContainer) {
        toastContainer = document.createElement("div");
        toastContainer.id = "nhatrotot-toast-container";
        toastContainer.style.cssText = "position: fixed; bottom: 24px; right: 24px; z-index: 999999; display: flex; flex-direction: column; gap: 8px; pointer-events: none;";
        (document.body || document.documentElement).appendChild(toastContainer);
    }

    const toast = document.createElement("div");
    toast.style.cssText = `
        background: rgba(15, 23, 42, 0.95);
        color: #ffffff;
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        padding: 12px 22px;
        border-radius: 50rem;
        box-shadow: 0 12px 32px rgba(0,0,0,0.3);
        font-size: 0.9rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        pointer-events: auto;
        opacity: 0;
        transform: translateY(16px) scale(0.95);
        transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        border: 1px solid rgba(255, 255, 255, 0.2);
    `;
    toast.innerHTML = isAdded
        ? `<i class="bi bi-heart-fill text-danger fs-5"></i><span>${message}</span>`
        : `<i class="bi bi-exclamation-circle text-warning fs-5"></i><span>${message}</span>`;

    toastContainer.appendChild(toast);

    requestAnimationFrame(() => {
        toast.style.opacity = "1";
        toast.style.transform = "translateY(0) scale(1)";
    });

    setTimeout(() => {
        toast.style.opacity = "0";
        toast.style.transform = "translateY(16px) scale(0.95)";
        setTimeout(() => toast.remove(), 250);
    }, 2400);
}

// Mở modal đăng nhập tiện lợi
function promptLoginForFavorite() {
    showFavoriteToast("Vui lòng đăng nhập để lưu phòng trọ yêu thích!", false);
    setTimeout(() => {
        if (typeof window.openAuthModal === "function") {
            window.openAuthModal("login");
        } else {
            const loginBtn = document.querySelector('[data-auth-open="login"]');
            if (loginBtn) {
                loginBtn.click();
            } else {
                const currentUrl = encodeURIComponent(window.location.pathname + window.location.search);
                window.location.href = `/dang-nhap?redirect=${currentUrl}`;
            }
        }
    }, 200);
}

// 6. Cập nhật số đếm badge Yêu thích trên header
function updateFavoriteCounters() {
    const count = window.__isAuth ? getFavoriteRoomIds().length : 0;
    document.querySelectorAll(".favorite-count-badge").forEach(badge => {
        if (count > 0) {
            badge.textContent = count;
            badge.classList.remove("d-none");
        } else {
            badge.textContent = "0";
            badge.classList.add("d-none");
        }
    });

    const countHeader = document.getElementById("favoriteCountHeader");
    if (countHeader) {
        countHeader.textContent = count;
    }
}

// 7. Cập nhật giao diện nút tim
function updateHeartButtonUI(btn, isFav) {
    if (!btn) return;
    const icon = btn.querySelector("i");
    btn.classList.toggle("is-favorite", isFav);
    btn.setAttribute("aria-pressed", isFav ? "true" : "false");
    btn.setAttribute("title", isFav ? "Bỏ yêu thích" : "Lưu phòng yêu thích");

    if (btn.classList.contains("btn-heart-box")) {
        if (isFav) {
            btn.classList.add("btn-danger", "text-white");
            btn.classList.remove("btn-outline-danger");
            if (icon) icon.className = "bi bi-heart-fill text-white";
        } else {
            btn.classList.remove("btn-danger", "text-white");
            btn.classList.add("btn-outline-danger");
            if (icon) icon.className = "bi bi-heart";
        }
        return;
    }

    if (icon) {
        icon.className = isFav ? "bi bi-heart-fill text-danger" : "bi bi-heart";
    }
}

// 8. Bật / Tắt yêu thích phòng (Khách phải đăng nhập)
function toggleFavorite(roomId, btn = null, event = null) {
    if (event) {
        if (typeof event.preventDefault === "function") event.preventDefault();
        if (typeof event.stopPropagation === "function") event.stopPropagation();
        if (typeof event.stopImmediatePropagation === "function") event.stopImmediatePropagation();
    }

    if (!roomId && btn) {
        roomId = btn.dataset.roomId || btn.getAttribute("data-room-id");
    }

    if (!roomId) return;
    const strId = String(roomId).trim();

    // KIỂM TRA ĐĂNG NHẬP: Khách vãng lai tuyệt đối không được thêm yêu thích
    if (!window.__isAuth) {
        promptLoginForFavorite();
        return;
    }

    // Chống gọi đúp trong 350ms
    const now = Date.now();
    if (lastToggleId === strId && (now - lastToggleTime < 350)) {
        return;
    }
    lastToggleTime = now;
    lastToggleId = strId;

    let favIds = getFavoriteRoomIds();
    const isFav = favIds.includes(strId);
    const willBeFav = !isFav;

    // 1. Cập nhật ngay trên UI & LocalStorage của tài khoản (Optimistic Update)
    if (willBeFav) {
        favIds.push(strId);
        saveFavoriteRoomIds(favIds);
        showFavoriteToast("❤️ Đã lưu phòng vào danh sách yêu thích!", true);
    } else {
        favIds = favIds.filter(id => id !== strId);
        saveFavoriteRoomIds(favIds);
        showFavoriteToast("Đã bỏ phòng khỏi danh sách yêu thích", false);
    }

    // Hiệu ứng animation nút tim
    document.querySelectorAll(`.btn-favorite-heart[data-room-id="${strId}"], .btn-heart-box[data-room-id="${strId}"], [data-favorite-btn][data-room-id="${strId}"]`).forEach(b => {
        updateHeartButtonUI(b, willBeFav);
        b.style.transform = "scale(1.25)";
        setTimeout(() => { b.style.transform = ""; }, 180);
    });

    if (btn) {
        updateHeartButtonUI(btn, willBeFav);
    }

    // 2. Đồng bộ lên Server Database
    fetch("/api/favorites/toggle", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "Accept": "application/json",
            "X-CSRF-TOKEN": getCsrfToken()
        },
        body: JSON.stringify({ room_id: strId })
    })
    .then(res => res.json())
    .then(data => {
        if (data.require_login) {
            promptLoginForFavorite();
            return;
        }
        if (data.success && Array.isArray(data.ids)) {
            saveFavoriteRoomIds(data.ids);
        }
    })
    .catch(err => {
        console.warn("[NhaTroTot Favorites] Lỗi đồng bộ server:", err);
    });

    // Nếu đang ở trang Danh sách Yêu thích (/yeu-thich), render lại
    if (document.querySelector("[data-favorite-list]")) {
        renderFavoriteRooms();
    }
}

// 9. Gỡ phòng khỏi danh sách yêu thích trực tiếp theo ID
function removeFavoriteRoom(roomId) {
    toggleFavorite(roomId);
}

// 10. Khởi tạo trạng thái ban đầu cho toàn bộ nút tim trên trang
function initFavoriteButtons() {
    const favIds = getFavoriteRoomIds();

    const buttons = document.querySelectorAll(".btn-favorite-heart, .btn-heart-box, [data-favorite-btn]");
    buttons.forEach(btn => {
        const roomId = String(btn.dataset.roomId || btn.getAttribute("data-room-id") || "").trim();
        if (!roomId) return;
        const isFav = window.__isAuth && favIds.includes(roomId);
        updateHeartButtonUI(btn, isFav);
    });

    updateFavoriteCounters();
}

// 12. Render danh sách phòng trên trang /yeu-thich
function renderFavoriteRooms() {
    const container = document.querySelector("[data-favorite-list]");
    if (!container) return;

    // TRƯỜNG HỢP 1: KHÁCH CHƯA ĐĂNG NHẬP
    if (!window.__isAuth) {
        const countHeader = document.getElementById("favoriteCountHeader");
        if (countHeader) countHeader.textContent = "0";

        container.innerHTML = `
            <div class="col-12 text-center py-5">
                <div class="p-5 rounded-4 bg-white shadow-sm border mx-auto" style="max-width: 520px;">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; background: #fff1f2; color: #f43f5e; font-size: 2.2rem;">
                        <i class="bi bi-lock-fill"></i>
                    </div>
                    <h3 class="fw-bold text-dark mb-2">Vui lòng đăng nhập</h3>
                    <p class="text-muted mb-4">Tính năng lưu phòng trọ yêu thích chỉ dành cho thành viên đã đăng nhập. Vui lòng đăng nhập hoặc tạo tài khoản để bắt đầu lưu phòng bạn quan tâm nhé!</p>
                    <div class="d-flex justify-content-center gap-2 flex-wrap">
                        <button type="button" class="btn text-white rounded-pill px-4 py-2 fw-bold shadow-sm" style="background:#159a9c; border:none;" onclick="if(typeof window.openAuthModal==='function') window.openAuthModal('login'); else (document.querySelector('[data-auth-open=\\'login\\']')?.click() || (window.location.href='/dang-nhap'));">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Đăng nhập ngay
                        </button>
                        <a href="/tim-phong" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-bold">
                            <i class="bi bi-search me-1"></i>Khám phá phòng trọ
                        </a>
                    </div>
                </div>
            </div>
        `;
        return;
    }

    // TRƯỜNG HỢP 2: THÀNH VIÊN ĐÃ ĐĂNG NHẬP
    const favIds = getFavoriteRoomIds();
    const allRooms = Array.isArray(window.favoriteRooms) ? window.favoriteRooms : [];
    const roomsMap = Object.fromEntries(allRooms.map(r => [String(r.id), r]));
    const matchedRooms = favIds.map(id => roomsMap[id]).filter(Boolean);

    const countHeader = document.getElementById("favoriteCountHeader");
    if (countHeader) {
        countHeader.textContent = matchedRooms.length;
    }

    if (matchedRooms.length === 0) {
        container.innerHTML = `
            <div class="col-12 text-center py-5">
                <div class="p-5 rounded-4 bg-white shadow-sm border mx-auto" style="max-width: 520px;">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; background: #fff1f2; color: #f43f5e; font-size: 2.2rem;">
                        <i class="bi bi-heart"></i>
                    </div>
                    <h3 class="fw-bold text-dark mb-2">Chưa có phòng yêu thích nào</h3>
                    <p class="text-muted mb-4">Khi tìm phòng trọ, bạn hãy bấm vào biểu tượng <strong>trái tim</strong> ở góc ảnh phòng để lưu lại và so sánh nhé!</p>
                    <a href="/tim-phong" class="btn text-white rounded-pill px-4 py-2 fw-bold shadow-sm" style="background:#159a9c; border:none">
                        <i class="bi bi-search me-1"></i>Khám phá phòng trọ ngay
                    </a>
                </div>
            </div>
        `;
        return;
    }

    const cardsHtml = matchedRooms.map(room => {
        const vipClass = room.is_vip ? (room.vip_level === 3 ? 'vip-diamond' : (room.vip_level === 2 ? 'vip-gold' : 'vip-silver')) : '';
        const vipBadgeHtml = room.is_vip && room.vip_badge ? `<div class="position-absolute top-0 start-0 m-2" style="z-index:3">${room.vip_badge}</div>` : '';

        return `
            <div class="col-md-6 col-lg-4" id="fav-card-${room.id}">
                <article class="modern-room-card ${vipClass}">
                    <div class="card-img-wrapper position-relative">
                        <img src="${room.image}" alt="${room.title}" loading="lazy">
                        ${vipBadgeHtml}
                        <div class="card-price-badge">${room.price_formatted}</div>
                        <button type="button" class="btn-favorite-heart is-favorite" data-room-id="${room.id}" title="Bỏ yêu thích" onclick="toggleFavorite('${room.id}', this, event)">
                            <i class="bi bi-heart-fill text-danger"></i>
                        </button>
                    </div>
                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <span class="badge text-bg-light border text-secondary fw-semibold" style="font-size: 0.72rem;">${room.category_name}</span>
                            <span class="small text-muted fw-semibold"><i class="bi bi-arrows-fullscreen me-1"></i>${room.area}</span>
                        </div>
                        <h3 class="fw-bold fs-6 mb-2 text-truncate" title="${room.title}">
                            <a href="${room.url}" class="text-dark text-decoration-none">${room.title}</a>
                        </h3>
                        <div class="small text-secondary mb-3 text-truncate">
                            <i class="bi bi-geo-alt text-danger me-1"></i>${room.address}
                        </div>
                        <div class="mt-auto">
                            <a href="${room.url}" class="btn text-white rounded-pill btn-sm px-3 w-100 fw-semibold text-center" style="background:#159a9c">
                                <i class="bi bi-eye me-1"></i>Xem chi tiết
                            </a>
                        </div>
                    </div>
                </article>
            </div>
        `;
    }).join("");

    container.innerHTML = `<div class="row g-4 w-100">${cardsHtml}</div>`;
    initFavoriteButtons();
}

// 13. Bắt sự kiện click toàn cục
document.addEventListener("click", function(e) {
    const btn = e.target.closest(".btn-favorite-heart, .btn-heart-box, [data-favorite-btn]");
    if (!btn) return;
    e.preventDefault();
    e.stopPropagation();
    const roomId = btn.dataset.roomId || btn.getAttribute("data-room-id");
    toggleFavorite(roomId, btn, e);
});

// 14. Khởi tạo và nạp dữ liệu khi tải trang
function setupUserFavorites() {
    // Nếu có cờ purgeFavorites (vừa đăng xuất) hoặc là khách: dọn dẹp bộ nhớ tạm khách
    if (window.__purgeFavorites || !window.__isAuth) {
        try {
            localStorage.removeItem("nhatrotot-favorite-rooms");
            localStorage.removeItem("nhatrotot-favs-user-guest");
        } catch (e) {}
    }

    // Nếu là thành viên đã đăng nhập:
    if (window.__isAuth) {
        if (Array.isArray(window.__initialFavoriteIds)) {
            saveFavoriteRoomIds(window.__initialFavoriteIds);
        } else {
            fetch("/api/favorites/ids", { headers: { "Accept": "application/json" } })
                .then(r => r.json())
                .then(data => {
                    if (data.auth && Array.isArray(data.ids)) {
                        saveFavoriteRoomIds(data.ids);
                        initFavoriteButtons();
                        if (document.querySelector("[data-favorite-list]")) renderFavoriteRooms();
                    }
                })
                .catch(() => {});
        }
    } else {
        // Là khách: Đảm bảo IDs luôn rỗng
        window.__favFallbackIds = [];
    }

    initFavoriteButtons();
    if (document.querySelector("[data-favorite-list]")) {
        renderFavoriteRooms();
    }
}

window.toggleFavorite = toggleFavorite;
window.removeFavoriteRoom = removeFavoriteRoom;
window.getFavoriteRoomIds = getFavoriteRoomIds;
window.saveFavoriteRoomIds = saveFavoriteRoomIds;
window.isRoomFavorited = isRoomFavorited;
window.initFavoriteButtons = initFavoriteButtons;
window.renderFavoriteRooms = renderFavoriteRooms;
window.updateFavoriteCounters = updateFavoriteCounters;

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", setupUserFavorites);
} else {
    setupUserFavorites();
}
window.addEventListener("load", setupUserFavorites);
