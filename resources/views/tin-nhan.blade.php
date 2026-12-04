<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tin nhắn - NhaTroTot</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
    <header class="header">
        <div class="container header-content">
            <a href="/" class="logo">NhaTro<span>Tot</span></a>

            <nav class="menu">
                <a href="/">Trang chủ</a>
                <a href="{{ route('tim-phong') }}">Tìm phòng</a>
                <a href="{{ route('yeu-thich') }}">
                    Yêu thích
                    <span class="badge rounded-pill bg-danger favorite-count-badge d-none" style="font-size: 0.7rem; margin-left: 2px;">0</span>
                </a>
                <a href="{{ route('lien-he') }}">Liên hệ</a>
                <a href="{{ route('tin-nhan') }}" class="active">Tin nhắn</a>
            </nav>

            @include('partials.header-account')
        </div>
    </header>

    @include('partials.auth-modals')

    <main class="chat-page">
        <div class="container">
            <div class="chat-heading">
                <div>
                    <h1>Tin nhắn</h1>
                    <p>Trao đổi với các chủ trọ về phòng bạn quan tâm.</p>
                </div>
            </div>

            <section class="chat-layout" aria-label="Hộp thư với chủ trọ">
                <aside class="chat-sidebar">
                    <div class="chat-sidebar-header">
                        <h2>Chủ trọ</h2>
                        <span class="chat-count" data-conversation-count></span>
                    </div>
                    <label class="chat-search">
                        <i class="bi bi-search"></i>
                        <input type="search" placeholder="Tìm chủ trọ" data-conversation-search>
                    </label>
                    <div class="conversation-list" data-conversation-list></div>
                </aside>

                <section class="chat-panel">
                    <header class="chat-panel-header" data-chat-header></header>
                    <div class="message-list" data-message-list aria-live="polite"></div>
                    <form class="message-form" data-message-form>
                        <label class="visually-hidden" for="chat-message">Nội dung tin nhắn</label>
                        <input id="chat-message" type="text" placeholder="Nhập tin nhắn..." autocomplete="off" data-message-input>
                        <button type="submit" aria-label="Gửi tin nhắn"><i class="bi bi-send-fill"></i></button>
                    </form>
                </section>
            </section>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <h4>NhaTroTot</h4>
            <p>Website tìm kiếm phòng trọ nhanh chóng và tiện lợi.</p>
        </div>
    </footer>

    <script src="{{ asset('js/chat.js') }}"></script>
    <script src="{{ asset('js/favorites.js') }}?v={{ filemtime(public_path('js/favorites.js')) }}"></script>
    @include('partials.ai-assistant-widget')
</body>
</html>
