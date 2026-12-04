<!-- 🤖 COMPACT CIRCULAR FLOATING AI ASSISTANT WIDGET -->
<style>
    /* Nút tròn trợ lý AI nổi bật */
    .ai-circle-launcher {
        position: fixed;
        bottom: 24px;
        right: 24px;
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: linear-gradient(135deg, #159a9c 0%, #6366f1 100%);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        box-shadow: 0 8px 25px rgba(21, 154, 156, 0.45);
        cursor: pointer;
        z-index: 9999;
        user-select: none;
        transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.25s;
        border: 2px solid rgba(255, 255, 255, 0.35);
    }
    .ai-circle-launcher:hover {
        transform: scale(1.12) translateY(-3px);
        box-shadow: 0 12px 32px rgba(99, 102, 241, 0.55);
    }

    /* Hiệu ứng sóng radar tỏa ra */
    .ai-circle-pulse {
        position: absolute;
        inset: -4px;
        border-radius: 50%;
        background: linear-gradient(135deg, #159a9c, #6366f1);
        z-index: -1;
        opacity: 0.5;
        animation: ai-pulse-ring 2.2s infinite ease-out;
    }
    @keyframes ai-pulse-ring {
        0% { transform: scale(0.95); opacity: 0.7; }
        50% { transform: scale(1.25); opacity: 0; }
        100% { transform: scale(0.95); opacity: 0; }
    }

    /* Chấm xanh online */
    .ai-circle-online-dot {
        position: absolute;
        top: 2px;
        right: 2px;
        width: 13px;
        height: 13px;
        background: #10b981;
        border: 2px solid #ffffff;
        border-radius: 50%;
    }

    /* Tooltip khi rê chuột */
    .ai-launcher-tooltip {
        position: absolute;
        right: 68px;
        background: #0f172a;
        color: #ffffff;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        white-space: nowrap;
        pointer-events: none;
        opacity: 0;
        transform: translateX(8px);
        transition: all 0.2s ease;
        box-shadow: 0 4px 14px rgba(0,0,0,0.2);
    }
    .ai-circle-launcher:hover .ai-launcher-tooltip {
        opacity: 1;
        transform: translateX(0);
    }

    /* Khung Chat AI Window */
    .ai-popup-chat-window {
        position: fixed;
        bottom: 92px;
        right: 24px;
        width: 385px;
        max-width: calc(100vw - 36px);
        height: 540px;
        max-height: calc(100vh - 110px);
        background: #ffffff;
        border-radius: 24px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.22);
        border: 1px solid #e2e8f0;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        z-index: 10000;
        animation: ai-chat-open 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    @keyframes ai-chat-open {
        from { opacity: 0; transform: translateY(25px) scale(0.92); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    .ai-popup-header {
        background: linear-gradient(135deg, #002333 0%, #159a9c 100%);
        padding: 15px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        color: #ffffff;
    }
    .ai-popup-avatar {
        width: 38px;
        height: 38px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
    }
    .ai-popup-header-btn {
        background: rgba(255, 255, 255, 0.15);
        border: none;
        color: #ffffff;
        font-size: 0.95rem;
        cursor: pointer;
        width: 30px;
        height: 30px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
    }
    .ai-popup-header-btn:hover {
        background: rgba(239, 68, 68, 0.85);
        color: #ffffff;
        transform: scale(1.05);
    }
    .ai-popup-close-btn {
        background: transparent;
        border: none;
        color: #ffffff;
        font-size: 1.25rem;
        cursor: pointer;
        opacity: 0.8;
        transition: opacity 0.2s;
        line-height: 1;
    }
    .ai-popup-close-btn:hover { opacity: 1; }

    .ai-popup-body {
        flex-grow: 1;
        padding: 16px;
        overflow-y: auto;
        background: #f8fafc;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
    .ai-popup-bubble {
        display: flex;
        gap: 10px;
        max-width: 88%;
    }
    .ai-popup-bubble.bot {
        align-self: flex-start;
    }
    .ai-popup-bubble.user {
        align-self: flex-end;
        flex-direction: row-reverse;
    }
    .ai-popup-bot-icon {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: #e6f7f7;
        color: #159a9c;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.95rem;
        flex-shrink: 0;
    }
    .ai-popup-msg-content {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 10px 14px;
        font-size: 0.88rem;
        color: #1e293b;
        line-height: 1.5;
        box-shadow: 0 2px 6px rgba(0,0,0,0.03);
    }
    .ai-popup-bubble.user .ai-popup-msg-content {
        background: #159a9c;
        color: #ffffff;
        border-color: #159a9c;
        border-top-right-radius: 4px;
    }
    .ai-popup-bubble.bot .ai-popup-msg-content {
        border-top-left-radius: 4px;
    }

    .ai-popup-suggestions {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 8px;
    }
    .ai-popup-suggestions button {
        background: #ffffff;
        border: 1px solid #b4e1e2;
        color: #159a9c;
        font-size: 0.78rem;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.2s;
    }
    .ai-popup-suggestions button:hover {
        background: #e6f7f7;
    }

    .ai-popup-footer {
        padding: 12px 14px;
        background: #ffffff;
        border-top: 1px solid #e2e8f0;
        display: flex;
        gap: 8px;
        align-items: center;
    }
    .ai-popup-footer input {
        flex-grow: 1;
        border: 1.5px solid #e2e8f0;
        border-radius: 20px;
        padding: 8px 14px;
        font-size: 0.88rem;
        outline: none;
        transition: border-color 0.2s;
    }
    .ai-popup-footer input:focus {
        border-color: #159a9c;
    }
    .ai-popup-send-btn {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #159a9c;
        color: #ffffff;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: transform 0.2s;
    }
    .ai-popup-send-btn:hover {
        transform: scale(1.1);
    }

    .ai-mini-card-item {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        display: flex;
        gap: 10px;
        padding: 8px;
        margin-top: 8px;
        text-decoration: none;
        color: inherit;
        transition: all 0.2s;
    }
    .ai-mini-card-item:hover {
        border-color: #159a9c;
        box-shadow: 0 4px 12px rgba(0,0,0,0.06);
        transform: translateY(-2px);
    }
    .ai-mini-card-item img {
        width: 65px;
        height: 65px;
        object-fit: cover;
        border-radius: 8px;
        flex-shrink: 0;
    }
    .ai-mini-card-title {
        font-size: 0.82rem;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.3;
        margin-bottom: 2px;
    }
    .ai-mini-card-price {
        font-size: 0.82rem;
        font-weight: 800;
        color: #159a9c;
    }
    .ai-mini-card-addr {
        font-size: 0.72rem;
        color: #64748b;
    }
</style>

<!-- Nút tròn nổi trợ lý AI -->
<div class="ai-circle-launcher" id="aiCircleLauncher" onclick="toggleGlobalAiChat()">
    <div class="ai-circle-pulse"></div>
    <span class="ai-circle-icon">✨</span>
    <span class="ai-circle-online-dot"></span>
    <span class="ai-launcher-tooltip">Trợ lý AI Tìm Phòng (24/7)</span>
</div>

<!-- Cửa sổ Chat Trợ lý AI -->
<div class="ai-popup-chat-window d-none" id="aiGlobalChatWindow">
    <div class="ai-popup-header">
        <div class="d-flex align-items-center gap-2">
            <div class="ai-popup-avatar">🤖</div>
            <div>
                <div class="fw-bold text-white fs-6">NhaTro AI Assistant</div>
                <div class="small text-light opacity-75" style="font-size:0.75rem">Trực tuyến • Hỗ trợ tìm phòng 24/7</div>
            </div>
        </div>
        <div class="d-flex align-items-center gap-1">
            <button type="button" class="ai-popup-header-btn" onclick="clearGlobalAiChat()" title="Xóa lịch sử đoạn chat với AI">
                <i class="bi bi-trash3"></i>
            </button>
            <button type="button" class="ai-popup-close-btn" onclick="toggleGlobalAiChat()" title="Đóng cửa sổ chat">✕</button>
        </div>
    </div>
    
    <div class="ai-popup-body" id="aiGlobalChatMessages">
        <div class="ai-popup-bubble bot">
            <div class="ai-popup-bot-icon">🤖</div>
            <div class="ai-popup-msg-content">
                Xin chào! 👋 Tôi là <strong>Trợ lý AI của NhaTroTot</strong>. Bạn đang tìm phòng trọ ở khu vực nào, gần trường gì và ngân sách bao nhiêu? Hãy nhắn cho tôi nhé!
                <div class="ai-popup-suggestions mt-2">
                    <button type="button" onclick="sendGlobalChatPrompt('Tìm phòng trọ gần 12 Trịnh Đình Thảo dưới 3 triệu có gác lửng')">
                        📍 12 Trịnh Đình Thảo &lt; 3tr
                    </button>
                    <button type="button" onclick="sendGlobalChatPrompt('Cần tìm căn hộ mini gần ĐH Bách Khoa Quận 10 dưới 5 triệu')">
                        🎓 ĐH Bách Khoa Q.10
                    </button>
                    <button type="button" onclick="sendGlobalChatPrompt('Tìm phòng trọ Quận Bình Thạnh gần Hutech có máy lạnh')">
                        ❄️ Bình Thạnh có máy lạnh
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="ai-popup-footer">
        <input type="text" id="aiGlobalChatInput" placeholder="Hỏi AI bất kỳ điều gì (tiếng Việt)..." onkeydown="if(event.key==='Enter') sendGlobalChatMessage()">
        <button type="button" class="ai-popup-send-btn" onclick="sendGlobalChatMessage()">
            <i class="bi bi-send-fill"></i>
        </button>
    </div>
</div>

<script>
    const AI_CHAT_STORAGE_KEY = 'nhatrotot_ai_chat_history_v1';

    function getAiChatHistory() {
        try {
            const raw = localStorage.getItem(AI_CHAT_STORAGE_KEY);
            return raw ? JSON.parse(raw) : [];
        } catch (e) {
            return [];
        }
    }

    function saveAiChatHistory(history) {
        try {
            localStorage.setItem(AI_CHAT_STORAGE_KEY, JSON.stringify(history.slice(-30)));
        } catch (e) {
            console.warn('Cannot save AI chat history:', e);
        }
    }

    function renderInitialAiChat() {
        const chatMessages = document.getElementById('aiGlobalChatMessages');
        if (!chatMessages) return;
        chatMessages.innerHTML = `
            <div class="ai-popup-bubble bot">
                <div class="ai-popup-bot-icon">🤖</div>
                <div class="ai-popup-msg-content">
                    Xin chào! 👋 Tôi là <strong>Trợ lý AI của NhaTroTot</strong>. Bạn đang tìm phòng trọ ở khu vực nào, gần trường gì và ngân sách bao nhiêu? Hãy nhắn cho tôi nhé!
                    <div class="ai-popup-suggestions mt-2">
                        <button type="button" onclick="sendGlobalChatPrompt('Tìm phòng trọ gần 12 Trịnh Đình Thảo dưới 3 triệu có gác lửng')">
                            📍 12 Trịnh Đình Thảo &lt; 3tr
                        </button>
                        <button type="button" onclick="sendGlobalChatPrompt('Cần tìm căn hộ mini gần ĐH Bách Khoa Quận 10 dưới 5 triệu')">
                            🎓 ĐH Bách Khoa Q.10
                        </button>
                        <button type="button" onclick="sendGlobalChatPrompt('Tìm phòng trọ Quận Bình Thạnh gần Hutech có máy lạnh')">
                            ❄️ Bình Thạnh có máy lạnh
                        </button>
                    </div>
                </div>
            </div>
        `;
    }

    function renderBotBubbleHtml(item) {
        let roomsHtml = '';
        if (item.rooms && item.rooms.length > 0) {
            roomsHtml = item.rooms.map(room => `
                <a href="${room.url}" target="_blank" class="ai-mini-card-item">
                    <img src="${room.image_url}" alt="${room.title}">
                    <div class="overflow-hidden">
                        <div class="ai-mini-card-title text-truncate">${room.title}</div>
                        <div class="ai-mini-card-price">${room.price_formatted} ${room.distance ? '<span class="badge text-bg-danger ms-1" style="font-size:0.65rem">' + room.distance + ' km</span>' : ''}</div>
                        <div class="ai-mini-card-addr text-truncate">${room.address}</div>
                    </div>
                </a>
            `).join('');
        }

        let summaryHtml = (item.summary && item.summary.trim() !== '') ? `<div class="small fw-semibold text-primary mb-2">${item.summary}</div>` : '';

        let mapLinkHtml = '';
        if (item.rooms && item.rooms.length > 0 && item.redirect_url) {
            mapLinkHtml = `
                <div class="mt-2 text-end">
                    <a href="${item.redirect_url}" class="btn btn-sm btn-dark rounded-pill py-0 px-2" style="font-size:0.75rem">
                        Xem trên bản đồ <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            `;
        }

        let suggestionsHtml = '';
        if (item.suggestions && item.suggestions.length > 0) {
            suggestionsHtml = `
                <div class="ai-popup-suggestions mt-2">
                    ${item.suggestions.map(s => `<button type="button" onclick="sendGlobalChatPrompt('${s.prompt.replace(/'/g, "\\'")}')">${s.label}</button>`).join('')}
                </div>
            `;
        }

        return `
            <div class="ai-popup-bubble bot">
                <div class="ai-popup-bot-icon">🤖</div>
                <div class="ai-popup-msg-content">
                    <div class="mb-1">${item.ai_message}</div>
                    ${summaryHtml}
                    ${roomsHtml}
                    ${mapLinkHtml}
                    ${suggestionsHtml}
                </div>
            </div>
        `;
    }

    function restoreAiChatHistory() {
        const history = getAiChatHistory();
        if (!history || history.length === 0) {
            renderInitialAiChat();
            return;
        }

        const chatMessages = document.getElementById('aiGlobalChatMessages');
        if (!chatMessages) return;
        chatMessages.innerHTML = '';

        history.forEach(item => {
            if (item.role === 'user') {
                const userMsgEl = document.createElement('div');
                userMsgEl.className = 'ai-popup-bubble user';
                userMsgEl.innerHTML = `<div class="ai-popup-msg-content">${item.content}</div>`;
                chatMessages.appendChild(userMsgEl);
            } else if (item.role === 'bot') {
                const wrapper = document.createElement('div');
                wrapper.innerHTML = renderBotBubbleHtml(item);
                chatMessages.appendChild(wrapper.firstElementChild);
            }
        });

        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    function clearGlobalAiChat() {
        if (confirm('Bạn có muốn xóa toàn bộ lịch sử trò chuyện với AI để làm mới cuộc hội thoại không?')) {
            localStorage.removeItem(AI_CHAT_STORAGE_KEY);
            renderInitialAiChat();
        }
    }

    function toggleGlobalAiChat() {
        const chatWin = document.getElementById('aiGlobalChatWindow');
        if (!chatWin) return;
        if (chatWin.classList.contains('d-none')) {
            chatWin.classList.remove('d-none');
            const input = document.getElementById('aiGlobalChatInput');
            if (input) input.focus();
            const chatMessages = document.getElementById('aiGlobalChatMessages');
            if (chatMessages) chatMessages.scrollTop = chatMessages.scrollHeight;
        } else {
            chatWin.classList.add('d-none');
        }
    }

    function sendGlobalChatPrompt(prompt) {
        sendGlobalChatMessage(prompt);
    }

    async function sendGlobalChatMessage(customPrompt = '') {
        const chatInput = document.getElementById('aiGlobalChatInput');
        const prompt = customPrompt || (chatInput ? chatInput.value.trim() : '');
        if (!prompt) return;

        const chatMessages = document.getElementById('aiGlobalChatMessages');
        if (!chatMessages) return;

        // 1. Thêm tin nhắn user vào giao diện
        const userMsgEl = document.createElement('div');
        userMsgEl.className = 'ai-popup-bubble user';
        userMsgEl.innerHTML = `<div class="ai-popup-msg-content">${prompt}</div>`;
        chatMessages.appendChild(userMsgEl);

        // Lưu vào localStorage
        const history = getAiChatHistory();
        history.push({
            role: 'user',
            content: prompt,
            timestamp: Date.now()
        });
        saveAiChatHistory(history);

        if (!customPrompt && chatInput) chatInput.value = '';

        // 2. Thêm indicator bot đang gõ
        const typingEl = document.createElement('div');
        typingEl.className = 'ai-popup-bubble bot typing-indicator';
        typingEl.innerHTML = `
            <div class="ai-popup-bot-icon">🤖</div>
            <div class="ai-popup-msg-content text-muted small">
                <span class="spinner-grow spinner-grow-sm me-1 text-primary"></span> Đang phân tích dữ liệu phòng...
            </div>
        `;
        chatMessages.appendChild(typingEl);
        chatMessages.scrollTop = chatMessages.scrollHeight;

        try {
            const res = await fetch('/api/ai-search', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ prompt: prompt })
            });

            const data = await res.json();
            typingEl.remove();

            if (data.success) {
                const botBubbleHtml = renderBotBubbleHtml(data);
                const wrapper = document.createElement('div');
                wrapper.innerHTML = botBubbleHtml;
                chatMessages.appendChild(wrapper.firstElementChild);

                // Lưu phản hồi bot vào localStorage
                const currentHistory = getAiChatHistory();
                currentHistory.push({
                    role: 'bot',
                    ai_message: data.ai_message,
                    summary: data.summary || '',
                    rooms: data.rooms || [],
                    redirect_url: data.redirect_url || '',
                    suggestions: data.suggestions || [],
                    timestamp: Date.now()
                });
                saveAiChatHistory(currentHistory);
            } else {
                const botMsgEl = document.createElement('div');
                botMsgEl.className = 'ai-popup-bubble bot';
                botMsgEl.innerHTML = `
                    <div class="ai-popup-bot-icon">🤖</div>
                    <div class="ai-popup-msg-content text-danger small">
                        ${data.message || 'Xin lỗi, tôi chưa hiểu rõ yêu cầu này. Bạn hãy thử nhập tên trường hoặc tên đường nhé!'}
                    </div>
                `;
                chatMessages.appendChild(botMsgEl);
            }
        } catch (err) {
            typingEl.remove();
            const botMsgEl = document.createElement('div');
            botMsgEl.className = 'ai-popup-bubble bot';
            botMsgEl.innerHTML = `
                <div class="ai-popup-bot-icon">🤖</div>
                <div class="ai-popup-msg-content text-danger small">
                    Lỗi kết nối máy chủ. Bạn vui lòng thử lại sau giây lát!
                </div>
            `;
            chatMessages.appendChild(botMsgEl);
        }

        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    // Tự động phục hồi lịch sử trò chuyện khi tải trang
    document.addEventListener('DOMContentLoaded', function() {
        restoreAiChatHistory();
    });
</script>
