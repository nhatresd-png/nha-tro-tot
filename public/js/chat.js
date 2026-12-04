let activeConversationId = null;
let allConversations = [];
let pollTimer = null;
let lastMessageCount = 0;

function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.content
        || document.querySelector('input[name="_token"]')?.value
        || '';
}

document.addEventListener("DOMContentLoaded", () => {
    // 1. Kiểm tra URL query param (vd: ?conv=3)
    const params = new URLSearchParams(window.location.search);
    if (params.get("conv")) {
        activeConversationId = parseInt(params.get("conv"));
    }

    // 2. Nạp danh sách cuộc hội thoại ban đầu
    loadConversations();

    // 3. Xử lý gửi tin nhắn
    const form = document.querySelector("[data-message-form]");
    const input = document.querySelector("[data-message-input]");

    if (form) {
        form.addEventListener("submit", (e) => {
            e.preventDefault();
            const text = input ? input.value.trim() : '';
            if (!text) return;
            if (!activeConversationId) {
                alert("Vui lòng chọn hoặc bắt đầu một cuộc trò chuyện trước khi gửi.");
                return;
            }

            sendMessage(activeConversationId, text);
        });
    }

    // 4. Tìm kiếm cuộc trò chuyện
    const searchInput = document.querySelector("[data-conversation-search]");
    if (searchInput) {
        searchInput.addEventListener("input", (e) => {
            const query = e.target.value.toLowerCase().trim();
            if (!query) {
                renderConversationList(allConversations);
            } else {
                const filtered = allConversations.filter(c => 
                    (c.name && c.name.toLowerCase().includes(query)) ||
                    (c.room && c.room.toLowerCase().includes(query)) ||
                    (c.last_message && c.last_message.toLowerCase().includes(query))
                );
                renderConversationList(filtered);
            }
        });
    }

    // 5. Polling tự động làm mới tin nhắn mỗi 4 giây
    if (pollTimer) clearInterval(pollTimer);
    pollTimer = setInterval(() => {
        if (activeConversationId) {
            loadMessages(activeConversationId, true);
        }
    }, 4000);

    // 6. Xử lý các nút Trả lời nhanh (Quick reply chips)
    document.addEventListener("click", (e) => {
        const chip = e.target.closest(".quick-chip");
        if (chip) {
            const input = document.querySelector("[data-message-input]");
            if (input) {
                const text = chip.getAttribute("data-text") || chip.textContent.trim();
                input.value = text;
                input.focus();
            }
        }
    });
});

function loadConversations() {
    fetch('/api/chat/conversations', {
        headers: { 'Accept': 'application/json' }
    })
    .then(res => {
        if (res.status === 401) {
            const listEl = document.querySelector("[data-conversation-list]");
            if (listEl) listEl.innerHTML = '<div class="p-3 text-muted small text-center">Vui lòng đăng nhập để nhắn tin.</div>';
            return null;
        }
        return res.json();
    })
    .then(data => {
        if (!data || !data.conversations) return;
        allConversations = data.conversations;

        // Cập nhật số lượng
        const countEl = document.querySelector("[data-conversation-count]");
        if (countEl) countEl.textContent = `(${allConversations.length})`;

        renderConversationList(allConversations);

        if (allConversations.length > 0) {
            // Nếu có activeConversationId từ URL param hoặc chưa chọn -> chọn cái đầu tiên
            if (!activeConversationId || !allConversations.some(c => c.id === activeConversationId)) {
                activeConversationId = allConversations[0].id;
            }
            const activeConv = allConversations.find(c => c.id === activeConversationId);
            updateChatHeader(activeConv);
            loadMessages(activeConversationId, false);
        } else {
            const msgList = document.querySelector("[data-message-list]");
            if (msgList) {
                const isLandlord = window.chatRole === 'landlord';
                msgList.innerHTML = isLandlord ? `
                    <div class="p-5 text-center text-muted my-auto">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-teal-subtle text-teal mb-3" style="width: 72px; height: 72px; font-size: 2rem;">
                            <i class="bi bi-chat-heart"></i>
                        </div>
                        <h6 class="fw-bold text-dark mb-1">Chưa có người thuê nào gửi tin nhắn</h6>
                        <p class="small text-secondary mb-3" style="max-width: 380px; margin: 0 auto;">Khi khách bấm "Nhắn tin hỏi phòng" trên các bài đăng của bạn, cuộc trò chuyện sẽ tự động hiển thị tại đây.</p>
                        <a href="/landlord/posts" class="btn btn-sm btn-outline-info rounded-pill px-3 py-1">Xem bài đăng của tôi</a>
                    </div>
                ` : `
                    <div class="p-5 text-center text-muted my-auto">
                        <i class="bi bi-chat-dots fs-1 d-block mb-3 text-secondary opacity-50"></i>
                        <h6 class="fw-bold">Chưa có cuộc trò chuyện nào</h6>
                        <p class="small text-secondary mb-3">Bạn có thể bấm "Nhắn tin hỏi phòng" trên trang chi tiết bài viết bất kỳ để bắt đầu kết nối.</p>
                        <a href="/tim-phong" class="btn btn-sm btn-outline-info rounded-pill px-3">Tìm phòng ngay</a>
                    </div>
                `;
            }
        }
    })
    .catch(err => console.error("Lỗi nạp cuộc trò chuyện:", err));
}

function refreshConversationsSilently() {
    fetch('/api/chat/conversations', {
        headers: { 'Accept': 'application/json' }
    })
    .then(res => res.json())
    .then(data => {
        if (!data || !data.conversations) return;
        allConversations = data.conversations;
        renderConversationList(allConversations);
    })
    .catch(() => {});
}

function renderConversationList(conversations) {
    const list = document.querySelector("[data-conversation-list]");
    if (!list) return;

    list.innerHTML = "";
    if (conversations.length === 0) {
        list.innerHTML = '<div class="p-4 text-muted small text-center"><i class="bi bi-inbox d-block fs-3 mb-2 opacity-50"></i>Không tìm thấy hội thoại phù hợp.</div>';
        return;
    }

    conversations.forEach(c => {
        const item = document.createElement("div");
        const isActive = c.id === activeConversationId;
        item.className = `conversation-item p-3 border-bottom ${isActive ? 'active bg-light' : ''}`;
        item.style.cursor = "pointer";
        item.style.transition = "all 0.18s ease";

        const initial = (c.name || 'N').trim().charAt(0).toUpperCase();
        const avatarBg = c.role === 'Chủ trọ' ? 'linear-gradient(135deg, #159a9c, #002333)' : (c.role === 'Admin' ? 'linear-gradient(135deg, #ef4444, #991b1b)' : 'linear-gradient(135deg, #0284c7, #0369a1)');
        const roleBadgeClass = c.role === 'Chủ trọ' ? 'bg-primary-subtle text-primary border-primary-subtle' : (c.role === 'Admin' ? 'bg-danger-subtle text-danger border-danger-subtle' : 'bg-success-subtle text-success border-success-subtle');

        item.innerHTML = `
            <div class="d-flex align-items-center gap-3 w-100">
                <div class="position-relative flex-shrink-0">
                    <div class="d-flex align-items-center justify-content-center text-white fw-bold rounded-circle shadow-sm" style="width: 42px; height: 42px; background: ${avatarBg}; font-size: 0.95rem;">
                        ${initial}
                    </div>
                    <span class="position-absolute bottom-0 end-0 rounded-circle border border-2 border-white" style="width: 10px; height: 10px; background: #10b981;"></span>
                </div>
                <div class="flex-grow-1 min-w-0" style="overflow: hidden;">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <strong class="text-dark text-truncate d-block" style="font-size: 0.9rem; max-width: 135px;">${escapeHtml(c.name)}</strong>
                        <span class="badge ${roleBadgeClass} border rounded-pill" style="font-size: 0.65rem;">${escapeHtml(c.role)}</span>
                    </div>
                    <div class="small text-muted text-truncate mb-1" style="font-size: 0.78rem;">
                        <i class="bi bi-house-door text-info me-1"></i>${escapeHtml(c.room)}
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-secondary text-truncate" style="max-width: 150px; font-size: 0.75rem;">${escapeHtml(c.last_message)}</small>
                        <small class="text-muted" style="font-size: 0.7rem;">${escapeHtml(c.time)}</small>
                    </div>
                </div>
            </div>
        `;

        item.addEventListener("click", () => {
            activeConversationId = c.id;
            document.querySelectorAll(".conversation-item").forEach(el => el.classList.remove("active", "bg-light"));
            item.classList.add("active", "bg-light");
            updateChatHeader(c);
            loadMessages(c.id, false);
        });
        list.appendChild(item);
    });
}

function updateChatHeader(conv) {
    const header = document.querySelector("[data-chat-header]");
    if (!header) return;
    if (!conv) {
        header.innerHTML = '';
        return;
    }

    const initial = (conv.name || 'N').trim().charAt(0).toUpperCase();
    const avatarBg = conv.role === 'Chủ trọ' ? 'linear-gradient(135deg, #159a9c, #002333)' : (conv.role === 'Admin' ? 'linear-gradient(135deg, #ef4444, #991b1b)' : 'linear-gradient(135deg, #0284c7, #0369a1)');
    const roleBadge = conv.role === 'Chủ trọ'
        ? '<span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2 py-1" style="font-size: 0.7rem;">Chủ trọ</span>'
        : (conv.role === 'Admin'
            ? '<span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2 py-1" style="font-size: 0.7rem;">Admin</span>'
            : '<span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-1" style="font-size: 0.7rem;">Người thuê</span>');

    header.innerHTML = `
        <div class="d-flex justify-content-between align-items-center w-100 p-3 border-bottom bg-white">
            <div class="d-flex align-items-center gap-3 min-w-0">
                <div class="position-relative flex-shrink-0">
                    <div class="d-flex align-items-center justify-content-center text-white fw-bold rounded-circle shadow-sm" style="width: 44px; height: 44px; background: ${avatarBg}; font-size: 1.05rem;">
                        ${initial}
                    </div>
                    <span class="position-absolute bottom-0 end-0 rounded-circle border border-2 border-white" style="width: 11px; height: 11px; background: #10b981;"></span>
                </div>
                <div class="min-w-0">
                    <div class="d-flex align-items-center gap-2">
                        <span class="fw-bold text-dark fs-6 text-truncate">${escapeHtml(conv.name)}</span>
                        ${roleBadge}
                    </div>
                    <div class="small text-muted text-truncate mt-1" style="max-width: 420px; font-size: 0.82rem;">
                        <i class="bi bi-house-door text-info me-1"></i>
                        ${conv.room_id ? `<a href="/phong-tro/${conv.room_id}" class="text-decoration-none text-muted" target="_blank" title="${escapeHtml(conv.room)}">${escapeHtml(conv.room)} <i class="bi bi-box-arrow-up-right small text-info"></i></a>` : escapeHtml(conv.room)}
                    </div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2 flex-shrink-0 ms-2">
                <span class="badge bg-success-subtle text-success border border-success-subtle d-none d-md-inline-flex align-items-center gap-1 px-2 py-1" style="font-size: 0.75rem;">
                    <span class="d-inline-block rounded-circle bg-success" style="width: 7px; height: 7px;"></span> Trực tuyến
                </span>
                ${conv.room_id ? `<a href="/phong-tro/${conv.room_id}" target="_blank" class="btn btn-sm btn-outline-info rounded-pill px-3 py-1 fw-semibold d-inline-flex align-items-center gap-1 shadow-sm" style="font-size: 0.8rem;"><i class="bi bi-box-arrow-up-right"></i><span class="d-none d-sm-inline">Xem phòng</span></a>` : ''}
            </div>
        </div>
    `;
}

function loadMessages(conversationId, isPolling = false) {
    fetch(`/api/chat/conversations/${conversationId}/messages`, {
        headers: { 'Accept': 'application/json' }
    })
    .then(res => res.json())
    .then(data => {
        if (!data || !data.messages) return;

        // Nếu đang poll và số lượng tin nhắn không đổi -> không render lại để tránh giật giao diện
        if (isPolling && data.messages.length === lastMessageCount) {
            return;
        }

        lastMessageCount = data.messages.length;
        renderMessages(data.messages);
    })
    .catch(err => {
        if (!isPolling) console.error("Lỗi tải tin nhắn:", err);
    });
}

function renderMessages(messages) {
    const list = document.querySelector("[data-message-list]");
    if (!list) return;

    list.innerHTML = "";
    if (messages.length === 0) {
        list.innerHTML = `
            <div class="p-5 text-center text-muted m-auto">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light border text-info mb-3" style="width: 56px; height: 56px; font-size: 1.5rem;">
                    <i class="bi bi-chat-heart"></i>
                </div>
                <h6 class="fw-bold text-dark mb-1">Chưa có tin nhắn nào</h6>
                <p class="small text-secondary mb-0">Bắt đầu cuộc trò chuyện bằng cách nhập tin nhắn hoặc bấm câu trả lời mẫu bên dưới.</p>
            </div>
        `;
        return;
    }

    messages.forEach(m => {
        const msgDiv = document.createElement("div");
        
        // Tin nhắn CẢNH BÁO BẢO MẬT TỰ ĐỘNG CỦA HỆ THỐNG
        if (m.is_system_warning) {
            msgDiv.className = "alert alert-warning border-warning border-opacity-50 d-flex align-items-center gap-2 my-2 py-2 px-3 small rounded-3 shadow-sm mx-auto";
            msgDiv.style.maxWidth = "88%";
            msgDiv.style.background = "#fff8e6";
            msgDiv.innerHTML = `
                <i class="bi bi-shield-exclamation fs-4 text-warning flex-shrink-0"></i>
                <div class="text-dark" style="font-size: 0.82rem;"><strong>Cảnh báo bảo mật hệ thống:</strong> ${escapeHtml(m.text)}</div>
            `;
        } else {
            msgDiv.className = `d-flex my-2 ${m.is_me ? 'justify-content-end' : 'justify-content-start'}`;
            const bubbleBg = m.is_me 
                ? 'linear-gradient(135deg, #159a9c 0%, #0d7f81 100%)' 
                : '#ffffff';
            const bubbleColor = m.is_me ? '#ffffff' : '#0f172a';
            const bubbleBorder = m.is_me ? 'none' : '1px solid #e2e8f0';
            const bubbleRadius = m.is_me ? '18px 18px 4px 18px' : '18px 18px 18px 4px';
            const shadowStyle = m.is_me ? 'box-shadow: 0 4px 12px rgba(21, 154, 156, 0.22);' : 'box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);';

            msgDiv.innerHTML = `
                <div class="p-3 shadow-sm" style="max-width: 75%; background: ${bubbleBg}; color: ${bubbleColor}; border: ${bubbleBorder}; border-radius: ${bubbleRadius}; ${shadowStyle}">
                    <div style="word-break: break-word; font-size: 0.92rem; line-height: 1.5;">${escapeHtml(m.text)}</div>
                    <small class="d-block text-end mt-1 ${m.is_me ? 'text-white-50' : 'text-muted'}" style="font-size: 0.7rem; font-weight: 500;">${m.time}</small>
                </div>
            `;
        }
        list.appendChild(msgDiv);
    });

    list.scrollTop = list.scrollHeight;
}

function sendMessage(conversationId, text) {
    const input = document.querySelector("[data-message-input]");
    const submitBtn = document.querySelector("[data-message-form] button[type='submit']");
    if (submitBtn) submitBtn.disabled = true;

    fetch('/api/chat/send', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': getCsrfToken(),
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            conversation_id: conversationId,
            content: text
        })
    })
    .then(async res => {
        if (!res.ok) {
            const errData = await res.json().catch(() => ({}));
            throw new Error(errData.message || errData.error || `HTTP ${res.status}`);
        }
        return res.json();
    })
    .then(data => {
        if (submitBtn) submitBtn.disabled = false;
        if (data.success) {
            if (input) {
                input.value = "";
                input.focus();
            }
            loadMessages(conversationId, false);
            refreshConversationsSilently();
        } else if (data.error) {
            alert(data.error);
        }
    })
    .catch(err => {
        if (submitBtn) submitBtn.disabled = false;
        console.error("Lỗi gửi tin nhắn:", err);
        alert("Không thể gửi tin nhắn: " + err.message);
    });
}

function escapeHtml(string) {
    const entityMap = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;',
    };
    return String(string).replace(/[&<>"']/g, function (s) {
        return entityMap[s];
    });
}