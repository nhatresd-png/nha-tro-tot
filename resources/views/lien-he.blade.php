<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liên hệ - NhaTroTot</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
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
                <a href="{{ route('lien-he') }}" class="active">Liên hệ</a>
                <a href="{{ route('tin-nhan') }}">Tin nhắn</a>
            </nav>

            @include('partials.header-account')
        </div>
    </header>

    @include('partials.auth-modals')

    <main class="contact-page">
        <div class="container">
            <div class="contact-heading">
                <h1>Liên hệ với NhaTroTot</h1>
                <p>Gửi câu hỏi cho chúng tôi, đội ngũ NhaTroTot sẽ hỗ trợ bạn sớm nhất.</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-5">
                    <section class="contact-info-card">
                        <h2>Thông tin liên hệ</h2>

                        <div class="contact-item">
                            <i class="bi bi-telephone-fill"></i>
                            <div><strong>Hotline</strong><span>0385 803 333</span></div>
                        </div>

                        <div class="contact-item">
                            <i class="bi bi-envelope-fill"></i>
                            <div><strong>Email</strong><span>support@nhatrotot.local</span></div>
                        </div>

                        <div class="contact-item">
                            <i class="bi bi-clock-fill"></i>
                            <div><strong>Thời gian hỗ trợ</strong><span>08:00 - 20:00, mỗi ngày</span></div>
                        </div>
                    </section>
                </div>

                <div class="col-lg-7">
                    <form class="contact-form">
                        <h2>Gửi tin nhắn</h2>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Họ và tên</label>
                                <input id="name" type="text" class="form-control" placeholder="Nhập họ và tên">
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Số điện thoại</label>
                                <input id="phone" type="tel" class="form-control" placeholder="Nhập số điện thoại">
                            </div>
                            <div class="col-12">
                                <label for="email" class="form-label">Email</label>
                                <input id="email" type="email" class="form-control" placeholder="Nhập email của bạn">
                            </div>
                            <div class="col-12">
                                <label for="message" class="form-label">Nội dung</label>
                                <textarea id="message" class="form-control" rows="5" placeholder="Bạn cần hỗ trợ điều gì?"></textarea>
                            </div>
                            <div class="col-12">
                                <button type="button" class="contact-submit">Gửi liên hệ <i class="bi bi-send-fill"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <h4>NhaTroTot</h4>
            <p>Website tìm kiếm phòng trọ nhanh chóng và tiện lợi.</p>
        </div>
    </footer>
    <script src="{{ asset('js/favorites.js') }}?v={{ filemtime(public_path('js/favorites.js')) }}"></script>
    @include('partials.ai-assistant-widget')
</body>
</html>
