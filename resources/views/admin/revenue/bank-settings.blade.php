@extends('layouts.admin')

@section('title', 'Cấu hình Ngân hàng Nhận Tiền Thật | Admin NhaTroTot')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <a href="{{ route('admin.revenue.index') }}" class="text-decoration-none text-secondary small fw-semibold">
                    <i class="bi bi-arrow-left me-1"></i>Quay lại báo cáo doanh thu
                </a>
                <h1 class="m-0 fw-bold text-dark mt-1"><i class="bi bi-bank2 text-primary me-2"></i>Cấu hình Ngân hàng Nhận Tiền Thật</h1>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            </div>
        @endif

        <div class="row g-4">
            <!-- CỘT TRÁI: FORM CẤU HÌNH -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <div class="alert alert-info py-2 px-3 small border-0 bg-info-subtle text-dark rounded-3 mb-4">
                            <i class="bi bi-info-circle-fill text-primary me-1"></i>
                            <strong>Cơ chế Chuyển khoản thật:</strong> Khi bạn lưu tài khoản ngân hàng của bạn tại đây, toàn bộ mã <strong>VietQR Napas247</strong> trên website sẽ tự động chuyển sang tài khoản này. Khách chuyển tiền là tiền sẽ về thẳng app ngân hàng của bạn!
                        </div>

                        <form action="{{ route('admin.revenue.bank_settings.update') }}" method="POST">
                            @csrf
                            
                            <!-- 1. Chọn Ngân hàng -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">Ngân hàng thụ hưởng <span class="text-danger">*</span></label>
                                <select name="bank_code" id="bankCodeSelect" class="form-select" required onchange="updateQrPreview()">
                                    @foreach($banks as $code => $name)
                                        <option value="{{ $code }}" @selected($bankCode === $code)>{{ $name }} ({{ $code }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- 2. Số tài khoản nhận tiền -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">Số tài khoản ngân hàng thật <span class="text-danger">*</span></label>
                                <input type="text" name="bank_account_no" id="accountNoInput" class="form-control form-control-lg fw-bold text-primary" value="{{ $bankAccountNo }}" required oninput="updateQrPreview()" placeholder="Ví dụ: 0901234567">
                                <small class="text-muted">Nhập chính xác số tài khoản ngân hàng bạn muốn nhận tiền nạp ví.</small>
                            </div>

                            <!-- 3. Tên chủ tài khoản -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">Tên chủ tài khoản (In hoa không dấu) <span class="text-danger">*</span></label>
                                <input type="text" name="bank_account_name" id="accountNameInput" class="form-control" value="{{ $bankAccountName }}" required oninput="updateQrPreview()" placeholder="Ví dụ: NGUYEN VAN A">
                                <small class="text-muted">Tên in hoa trên thẻ ATM của bạn.</small>
                            </div>

                            <!-- 4. Webhook Token tự động duyệt -->
                            <div class="mb-4">
                                <label class="form-label fw-bold">Mã bảo mật Webhook (SePay / PayOS / Casso)</label>
                                <input type="text" name="sepay_webhook_token" class="form-control" value="{{ $webhookToken }}">
                                <small class="text-muted">Dùng để xác thực an toàn khi cổng thanh toán gọi API thông báo biến động số dư về hệ thống.</small>
                            </div>

                            <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 fw-bold">
                                <i class="bi bi-save me-1"></i>Lưu thông tin ngân hàng thật
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- CỘT PHẢI: XEM TRƯỚC MÃ VIETQR ĐỘNG -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 text-center p-4">
                    <h5 class="fw-bold mb-3 text-dark">
                        <i class="bi bi-qr-code-scan text-teal me-2"></i>Xem trước mã VietQR thật
                    </h5>
                    <p class="text-muted small mb-3">Mã QR bên dưới được sinh trực tiếp theo chuẩn <strong>Napas247</strong>. Bạn có thể mở app ngân hàng thật trên điện thoại để quét thử ngay!</p>

                    <div class="p-3 bg-light rounded-4 border mb-3 d-inline-block">
                        <img id="qrPreviewImg" src="https://img.vietqr.io/image/{{ $bankCode }}-{{ $bankAccountNo }}-compact2.png?amount=50000&addInfo=NTT%20NAP%20DEMO&accountName={{ urlencode($bankAccountName) }}" alt="VietQR Preview" class="img-fluid rounded-3 shadow-sm border" style="max-height: 260px;">
                    </div>

                    <div class="bg-light p-3 rounded-3 small text-start border">
                        <div class="d-flex justify-content-between py-1 border-bottom">
                            <span class="text-muted">Ngân hàng:</span>
                            <strong id="previewBankName">{{ $bankCode }}</strong>
                        </div>
                        <div class="d-flex justify-content-between py-1 border-bottom">
                            <span class="text-muted">Số tài khoản:</span>
                            <strong id="previewAccNo" class="text-primary">{{ $bankAccountNo }}</strong>
                        </div>
                        <div class="d-flex justify-content-between py-1">
                            <span class="text-muted">Tên thụ hưởng:</span>
                            <strong id="previewAccName">{{ $bankAccountName }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function updateQrPreview() {
        const bankCode = document.getElementById('bankCodeSelect').value;
        const accNo = document.getElementById('accountNoInput').value.trim();
        const accName = document.getElementById('accountNameInput').value.trim();

        document.getElementById('previewBankName').innerText = bankCode;
        document.getElementById('previewAccNo').innerText = accNo;
        document.getElementById('previewAccName').innerText = accName;

        const qrUrl = `https://img.vietqr.io/image/${bankCode}-${accNo}-compact2.png?amount=50000&addInfo=NTT%20NAP%20DEMO&accountName=${encodeURIComponent(accName)}`;
        document.getElementById('qrPreviewImg').src = qrUrl;
    }
</script>
@endsection
