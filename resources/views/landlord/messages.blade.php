@extends('layouts.landlord')

@section('title', 'Hộp thư tin nhắn người thuê | NhaTroTot Studio')
@section('page-heading', 'Hộp thư tin nhắn người thuê')

@push('styles')
<style>
    /* ==========================================================================
       LANDLORD STUDIO CHAT INTERFACE - DESIGN SYSTEM 2026
       ========================================================================== */
    .landlord-chat-wrapper {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    /* Hero Banner */
    .chat-hero-banner {
        background: linear-gradient(135deg, #159a9c 0%, #002333 100%);
        border-radius: 20px;
        padding: 22px 28px;
        color: #ffffff;
        box-shadow: 0 4px 20px rgba(0, 35, 51, 0.12);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }

    /* Main Chat Layout Container */
    .chat-card-container {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 22px;
        box-shadow: 0 10px 30px -5px rgba(15, 23, 42, 0.06);
        overflow: hidden;
        height: calc(100vh - 210px);
        min-height: 640px;
        max-height: 880px;
        display: flex;
    }

    .chat-layout {
        display: grid;
        grid-template-columns: 360px 1fr;
        width: 100%;
        height: 100%;
        overflow: hidden;
    }

    /* --------------------------------------------------------------------------
       CỘT TRÁI: SIDEBAR DANH SÁCH CUỘC HỘI THOẠI
       -------------------------------------------------------------------------- */
    .chat-sidebar {
        display: flex;
        flex-direction: column;
        height: 100%;
        border-right: 1px solid #e2e8f0;
        background: #ffffff;
        min-width: 0;
    }

    .chat-sidebar-header {
        padding: 18px 20px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid #f1f5f9;
    }

    .chat-sidebar-header h2 {
        font-size: 1.05rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .chat-count-badge {
        font-size: 0.72rem;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 20px;
        background: #e6f7f7;
        color: #159a9c;
        border: 1px solid rgba(21, 154, 156, 0.25);
    }

    /* Search Box */
    .chat-search-wrap {
        padding: 12px 18px;
        border-bottom: 1px solid #f1f5f9;
        background: #ffffff;
        position: relative;
    }

    .chat-search-input {
        width: 100%;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 8px 16px 8px 36px;
        font-size: 0.85rem;
        color: #1e293b;
        outline: none;
        transition: all 0.2s ease;
    }

    .chat-search-input:focus {
        background: #ffffff;
        border-color: #159a9c;
        box-shadow: 0 0 0 3px rgba(21, 154, 156, 0.12);
    }

    .chat-search-icon {
        position: absolute;
        left: 30px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 0.9rem;
        pointer-events: none;
    }

    /* Conversation List */
    .conversation-list {
        flex: 1;
        overflow-y: auto;
        overflow-x: hidden;
        background: #ffffff;
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 transparent;
    }

    .conversation-list::-webkit-scrollbar {
        width: 5px;
    }
    .conversation-list::-webkit-scrollbar-track {
        background: transparent;
    }
    .conversation-list::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }
    .conversation-list::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    /* Conversation Item styling */
    .conversation-item {
        display: block !important;
        width: 100% !important;
        padding: 14px 18px !important;
        border: 0 !important;
        border-bottom: 1px solid #f1f5f9 !important;
        border-left: 4px solid transparent !important;
        background: #ffffff !important;
        cursor: pointer !important;
        text-align: left !important;
        transition: all 0.18s cubic-bezier(0.16, 1, 0.3, 1) !important;
    }

    .conversation-item:hover {
        background: #f8fafc !important;
        border-left-color: #cbd5e1 !important;
    }

    .conversation-item.active {
        background: #f0fdfa !important;
        border-left-color: #159a9c !important;
    }

    /* --------------------------------------------------------------------------
       CỘT PHẢI: KHUNG TRÒ CHUYỆN CHÍNH (CHAT PANEL)
       -------------------------------------------------------------------------- */
    .chat-panel {
        display: flex;
        flex-direction: column;
        height: 100%;
        min-width: 0;
        background: #f8fafc;
        position: relative;
    }

    /* Chat Header */
    .chat-panel-header {
        background: #ffffff;
        border-bottom: 1px solid #e2e8f0;
        min-height: 72px;
        display: flex;
        align-items: center;
        z-index: 5;
    }

    /* Message Body */
    .message-list {
        flex: 1;
        overflow-y: auto;
        padding: 24px 28px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        background: #f8fafc;
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 transparent;
    }

    .message-list::-webkit-scrollbar {
        width: 6px;
    }
    .message-list::-webkit-scrollbar-track {
        background: transparent;
    }
    .message-list::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }
    .message-list::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    /* Quick Reply Chips */
    .chat-quick-replies {
        background: #ffffff;
        border-top: 1px solid #f1f5f9;
        padding: 10px 18px;
        display: flex;
        align-items: center;
        gap: 8px;
        overflow-x: auto;
        white-space: nowrap;
        scrollbar-width: none;
        -ms-overflow-style: none;
    }

    .chat-quick-replies::-webkit-scrollbar {
        display: none;
    }

    .quick-reply-label {
        font-size: 0.74rem;
        font-weight: 700;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        flex-shrink: 0;
        text-transform: uppercase;
        letter-spacing: 0.02em;
    }

    .quick-chip {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 999px;
        padding: 5px 13px;
        font-size: 0.78rem;
        color: #334155;
        cursor: pointer;
        transition: all 0.15s ease;
        flex-shrink: 0;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .quick-chip:hover {
        background: #e6f7f7;
        color: #159a9c;
        border-color: #159a9c;
        transform: translateY(-1px);
        box-shadow: 0 2px 6px rgba(21, 154, 156, 0.15);
    }

    .quick-chip:active {
        transform: translateY(0);
    }

    /* Message Input Form */
    .message-form {
        background: #ffffff;
        border-top: 1px solid #e2e8f0;
        padding: 14px 20px;
    }

    .message-input-wrapper {
        display: flex;
        align-items: center;
        gap: 12px;
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 30px;
        padding: 5px 6px 5px 20px;
        transition: all 0.2s ease;
    }

    .message-input-wrapper:focus-within {
        background: #ffffff;
        border-color: #159a9c;
        box-shadow: 0 0 0 4px rgba(21, 154, 156, 0.12);
    }

    .message-input-wrapper input {
        flex: 1;
        min-width: 0;
        border: none;
        background: transparent;
        outline: none;
        font-size: 0.92rem;
        color: #0f172a;
        padding: 7px 0;
    }

    .message-input-wrapper input::placeholder {
        color: #94a3b8;
    }

    .btn-send-message {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        border: none;
        background: linear-gradient(135deg, #159a9c 0%, #0d7f81 100%);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.18s cubic-bezier(0.16, 1, 0.3, 1);
        box-shadow: 0 3px 10px rgba(21, 154, 156, 0.3);
        flex-shrink: 0;
    }

    .btn-send-message:hover {
        transform: scale(1.06);
        box-shadow: 0 6px 16px rgba(21, 154, 156, 0.45);
    }

    .btn-send-message:active {
        transform: scale(0.96);
    }

    .btn-send-message:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none;
    }

    /* Pulse animation for online indicator */
    @keyframes pulse-ring {
        0% { transform: scale(0.95); opacity: 0.8; }
        50% { transform: scale(1.2); opacity: 0.4; }
        100% { transform: scale(0.95); opacity: 0.8; }
    }

    /* Responsive adjustments */
    @media (max-width: 991.98px) {
        .chat-card-container {
            height: auto;
            max-height: none;
            min-height: auto;
        }

        .chat-layout {
            grid-template-columns: 1fr;
        }

        .chat-sidebar {
            height: 320px;
            max-height: 320px;
            border-right: none;
            border-bottom: 1px solid #e2e8f0;
        }

        .chat-panel {
            height: 520px;
        }
    }
</style>
@endpush

@section('content')
<div class="landlord-chat-wrapper">
    <!-- Top Hero Banner -->
    <section class="chat-hero-banner">
        <div>
            <div class="d-flex align-items-center gap-2 mb-2">
                <span class="badge bg-white bg-opacity-20 text-white border border-white border-opacity-25 px-2 py-1" style="font-size: 0.72rem;">STUDIO CHỦ TRỌ</span>
                <span class="badge bg-success bg-opacity-75 text-white px-2 py-1" style="font-size: 0.72rem;">
                    <i class="bi bi-broadcast me-1"></i>KẾT NỐI KHÁCH THUÊ 24/7
                </span>
            </div>
            <h1 class="h4 fw-bold mb-1 text-white">Tin nhắn & Trao đổi với người thuê</h1>
            <p class="text-white-50 mb-0 small">Tư vấn phòng nhanh chóng, giải đáp thắc mắc và sắp xếp lịch xem phòng trực tiếp.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('landlord.posts.index') }}" class="btn btn-sm btn-light rounded-pill px-3 py-2 fw-semibold text-dark shadow-sm d-inline-flex align-items-center gap-2">
                <i class="bi bi-collection-fill text-info"></i>
                <span>Xem danh sách phòng của tôi</span>
            </a>
        </div>
    </section>

    <!-- Main Studio Chat Card Container -->
    <div class="chat-card-container">
        <section class="chat-layout" aria-label="Hộp thư với người thuê">
            <!-- CỘT TRÁI: SIDEBAR HỘI THOẠI -->
            <aside class="chat-sidebar">
                <div class="chat-sidebar-header">
                    <h2>
                        <i class="bi bi-chat-dots-fill text-info"></i>
                        <span>Người thuê</span>
                    </h2>
                    <span class="chat-count-badge" data-conversation-count>(0)</span>
                </div>

                <div class="chat-search-wrap">
                    <i class="bi bi-search chat-search-icon"></i>
                    <input type="search" class="chat-search-input" placeholder="Tìm người thuê hoặc phòng..." autocomplete="off" data-conversation-search>
                </div>

                <div class="conversation-list" data-conversation-list>
                    <div class="p-4 text-center text-muted small">
                        <div class="spinner-border spinner-border-sm text-info mb-2" role="status"></div>
                        <div>Đang tải danh sách người thuê...</div>
                    </div>
                </div>
            </aside>

            <!-- CỘT PHẢI: KHUNG TRÒ CHUYỆN CHÍNH -->
            <section class="chat-panel">
                <!-- Header thông tin người thuê đang trò chuyện -->
                <header class="chat-panel-header" data-chat-header>
                    <div class="d-flex align-items-center justify-content-between w-100 p-3">
                        <div class="d-flex align-items-center gap-2 text-muted small">
                            <i class="bi bi-shield-check text-success"></i>
                            <span>Hệ thống chat nội bộ an toàn và bảo mật NhaTroTot</span>
                        </div>
                    </div>
                </header>

                <!-- Vùng cuộn tin nhắn -->
                <div class="message-list" data-message-list aria-live="polite">
                    <div class="p-5 text-center text-muted my-auto">
                        <div class="spinner-border spinner-border-sm text-info mb-2" role="status"></div>
                        <div>Đang nạp tin nhắn...</div>
                    </div>
                </div>

                <!-- Thanh câu trả lời nhanh tiện lợi cho chủ trọ -->
                <div class="chat-quick-replies" aria-label="Mẫu trả lời nhanh">
                    <span class="quick-reply-label"><i class="bi bi-lightning-charge-fill text-warning"></i>Phản hồi nhanh:</span>
                    <button type="button" class="quick-chip" data-text="Chào bạn, phòng hiện tại vẫn còn trống nhé! Bạn có muốn hẹn qua xem phòng thực tế không?">
                        <i class="bi bi-check-circle text-success"></i>Phòng còn trống
                    </button>
                    <button type="button" class="quick-chip" data-text="Bạn muốn qua xem phòng vào khoảng mấy giờ hôm nay để mình sắp xếp đón bạn?">
                        <i class="bi bi-clock-history text-primary"></i>Hỏi giờ xem phòng
                    </button>
                    <button type="button" class="quick-chip" data-text="Điện nước và chi phí dịch vụ tính theo đúng giá niêm yết trên bài đăng bạn nhé, có hợp đồng minh bạch.">
                        <i class="bi bi-currency-dollar text-warning"></i>Chi phí điện nước
                    </button>
                    <button type="button" class="quick-chip" data-text="Bạn cứ đến đúng địa chỉ đăng trên phòng rồi gọi điện cho mình theo số trên bài, mình sẽ ra đón nhé!">
                        <i class="bi bi-geo-alt-fill text-danger"></i>Chỉ đường xem phòng
                    </button>
                    <button type="button" class="quick-chip" data-text="Phòng đã được dọn sạch sẽ, bạn có thể dọn đồ vào ở ngay hôm nay nếu ưng ý nhé!">
                        <i class="bi bi-key-fill text-info"></i>Dọn vào ở ngay
                    </button>
                </div>

                <!-- Form soạn thảo và gửi tin nhắn -->
                <form class="message-form" data-message-form>
                    <label class="visually-hidden" for="landlord-chat-message">Nội dung tin nhắn</label>
                    <div class="message-input-wrapper">
                        <input id="landlord-chat-message" type="text" placeholder="Nhập tin nhắn tư vấn cho người thuê... (Nhấn Enter để gửi)" autocomplete="off" data-message-input>
                        <button type="submit" class="btn-send-message" aria-label="Gửi tin nhắn" title="Gửi tin nhắn (Enter)">
                            <i class="bi bi-send-fill"></i>
                        </button>
                    </div>
                </form>
            </section>
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script>
    window.chatRole = 'landlord';
</script>
<script src="{{ asset('js/chat.js') }}?v={{ time() }}"></script>
@endpush
