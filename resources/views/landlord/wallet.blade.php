@extends('layouts.landlord')

@section('title', 'Ví & Dịch vụ VIP | NhaTroTot')
@section('page-heading', 'Ví tài khoản & Dịch vụ Quảng bá')

@section('content')
<div class="row g-4">
    <!-- CỘT TRÁI: SỐ DƯ VÍ, NẠP TIỀN & BẢNG GIÁ DỊCH VỤ -->
    <div class="col-lg-7">
        <!-- CARD SỐ DƯ TÀI KHOẢN -->
        <div class="landlord-card p-4 mb-4" style="background: linear-gradient(135deg, #159a9c 0%, #002333 100%); color: #ffffff; border: none; border-radius: 20px;">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <span class="badge bg-white text-dark rounded-pill px-3 py-1 mb-2 fw-semibold">
                        <i class="bi bi-wallet2 text-success me-1"></i>Ví NhaTroTot Pay
                    </span>
                    <div class="text-white-50 small">Số dư khả dụng hiện tại</div>
                    <div class="display-6 fw-bold mt-1 text-white">{{ number_format($balance, 0, ',', '.') }} <span class="fs-4 fw-normal">VNĐ</span></div>
                </div>
                <button type="button" class="btn btn-light rounded-pill px-4 py-2 fw-bold text-teal shadow-sm" data-bs-toggle="modal" data-bs-target="#depositModal">
                    <i class="bi bi-plus-circle-fill me-1"></i>Nạp tiền vào ví
                </button>
            </div>
            <div class="mt-4 pt-3 border-top border-white-50 d-flex flex-wrap justify-content-between align-items-center gap-2 small text-white-50">
                <div><i class="bi bi-shield-check text-success me-1"></i>Bảo mật thanh toán chuẩn Napas 24/7</div>
                <div>ID Ví: <strong class="text-white">NTT-{{ str_pad($user->id, 5, '0', STR_PAD_LEFT) }}</strong></div>
            </div>
        </div>

        <!-- BẢNG GIÁ CÁC GÓI QUẢNG BÁ (VIP & ĐẨY TIN) -->
        <div class="landlord-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 fw-bold mb-0 text-dark">
                    <i class="bi bi-rocket-takeoff-fill text-teal me-2"></i>Bảng giá dịch vụ Đẩy tin & Gói VIP
                </h2>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-1">Tăng x5 khách thuê</span>
            </div>

            <div class="row g-3">
                <!-- ĐẨY TIN LÊN TOP -->
                <div class="col-md-6">
                    <div class="p-3 rounded-4 border bg-light-subtle h-100 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-info text-white rounded-pill px-3 py-1"><i class="bi bi-lightning-charge-fill me-1"></i>Đẩy tin TOP</span>
                            <strong class="text-teal fs-6">{{ number_format($pushFee, 0, ',', '.') }}đ <small class="text-muted fw-normal">/lần</small></strong>
                        </div>
                        <p class="small text-secondary mb-3 flex-grow-1">Đưa tin đăng lên vị trí số 1 đầu danh sách tìm kiếm ngay tức thì, tiếp cận hàng ngàn người đang online tìm phòng.</p>
                        <a href="{{ route('landlord.posts.index') }}" class="btn btn-outline-info btn-sm rounded-pill fw-semibold w-100">
                            Đẩy tin ngay
                        </a>
                    </div>
                </div>

                <!-- VIP BẠC -->
                <div class="col-md-6">
                    <div class="p-3 rounded-4 border bg-light-subtle h-100 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-secondary text-white rounded-pill px-3 py-1"><i class="bi bi-award-fill me-1"></i>VIP Bạc</span>
                            <strong class="text-dark fs-6">Từ 30.000đ <small class="text-muted fw-normal">/7 ngày</small></strong>
                        </div>
                        <p class="small text-secondary mb-3 flex-grow-1">Gắn huy hiệu VIP Bạc, đường viền nổi bật nhẹ, luôn được ưu tiên hiển thị xếp trên toàn bộ tin đăng thường.</p>
                        <a href="{{ route('landlord.posts.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill fw-semibold w-100">
                            Nâng cấp Bạc
                        </a>
                    </div>
                </div>

                <!-- VIP VÀNG -->
                <div class="col-md-6">
                    <div class="p-3 rounded-4 border h-100 d-flex flex-column" style="background:#fffcf0; border-color:#fde047 !important;">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-warning text-dark rounded-pill px-3 py-1 fw-bold"><i class="bi bi-star-fill text-danger me-1"></i>VIP Vàng</span>
                            <strong class="text-dark fs-6">Từ 60.000đ <small class="text-muted fw-normal">/7 ngày</small></strong>
                        </div>
                        <p class="small text-secondary mb-3 flex-grow-1">Gắn nhãn VIP Vàng rực rỡ, viền vàng cam nổi bật, ưu tiên đứng trên VIP Bạc và ghim ghim sao trên bản đồ số.</p>
                        <a href="{{ route('landlord.posts.index') }}" class="btn btn-warning btn-sm rounded-pill fw-bold w-100 text-dark">
                            Nâng cấp Vàng
                        </a>
                    </div>
                </div>

                <!-- VIP KIM CƯƠNG (SUPER VIP) -->
                <div class="col-md-6">
                    <div class="p-3 rounded-4 border h-100 d-flex flex-column" style="background:#f0fdfa; border-color:#159a9c !important;">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge text-white rounded-pill px-3 py-1 fw-bold" style="background:linear-gradient(135deg, #159a9c 0%, #0284c7 100%)">
                                <i class="bi bi-gem me-1"></i>VIP Kim Cương
                            </span>
                            <strong class="text-teal fs-6">Từ 100.000đ <small class="text-muted fw-normal">/7 ngày</small></strong>
                        </div>
                        <p class="small text-secondary mb-3 flex-grow-1"><strong>Gói mạnh nhất!</strong> Ghim cố định TOP 1 trang chủ & trang tìm kiếm, viền ngọc lấp lánh, hiệu ứng kim cương trên bản đồ, tiếp cận gấp 5 lần.</p>
                        <a href="{{ route('landlord.posts.index') }}" class="btn btn-sm rounded-pill fw-bold text-white w-100" style="background:var(--brand-teal, #159a9c)">
                            Nâng cấp Kim Cương
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- LỊCH SỬ BIẾN ĐỘNG SỐ DƯ -->
        <div class="landlord-card p-4">
            <h2 class="h5 fw-bold mb-3 text-dark">
                <i class="bi bi-clock-history text-secondary me-2"></i>Lịch sử giao dịch ví
            </h2>

            @if($transactions->isEmpty())
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-receipt fs-1 text-secondary opacity-50 mb-2 d-block"></i>
                    Chưa có giao dịch nào được ghi nhận.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr class="small text-muted">
                                <th>Thời gian</th>
                                <th>Loại giao dịch</th>
                                <th>Nội dung</th>
                                <th class="text-end">Số tiền</th>
                                <th class="text-end">Số dư sau</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transactions as $tx)
                                <tr>
                                    <td class="small text-muted" style="white-space:nowrap">{{ $tx->created_at->format('d/m/Y H:i') }}</td>
                                    <td>{!! $tx->type_badge !!}</td>
                                    <td class="small">
                                        <div class="text-dark fw-semibold text-truncate" style="max-width:260px" title="{{ $tx->description }}">
                                            {{ $tx->description }}
                                        </div>
                                    </td>
                                    <td class="text-end fw-bold {{ $tx->amount > 0 ? 'text-success' : 'text-danger' }}" style="white-space:nowrap">
                                        {{ $tx->amount > 0 ? '+' : '' }}{{ number_format($tx->amount, 0, ',', '.') }}đ
                                    </td>
                                    <td class="text-end text-muted small" style="white-space:nowrap">
                                        {{ number_format($tx->balance_after, 0, ',', '.') }}đ
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($transactions->hasPages())
                    <div class="mt-3">{{ $transactions->links() }}</div>
                @endif
            @endif
        </div>
    </div>

    <!-- CỘT PHẢI: QUÉT MÃ VIETQR NẠP TIỀN & DANH SÁCH BÀI ĐĂNG CỦA TÔI -->
    <div class="col-lg-5">
        <!-- CARD NẠP TIỀN QUA CỔNG PAYOS CHÍNH THỨC -->
        <div class="landlord-card p-4 mb-4 border-2 shadow-sm" style="border: 2px solid #00b14f !important;">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h2 class="h5 fw-bold mb-0 text-dark d-flex align-items-center gap-2">
                    <i class="bi bi-shield-check text-success fs-4"></i>Nạp tiền vào ví tài khoản
                </h2>
                <span class="badge bg-success text-white px-2 py-1 rounded-pill">
                    <i class="bi bi-lightning-charge-fill me-1"></i>PayOS Tự động 100%
                </span>
            </div>
            <p class="small text-secondary mb-3">Thanh toán an toàn qua Cổng <strong>PayOS Napas247</strong>. Quét mã QR chuyển khoản thật trên bất kỳ App Ngân hàng nào, tiền sẽ tự động nhảy vào ví tức thì!</p>

            <form action="{{ route('landlord.wallet.payos_create') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted text-uppercase mb-1">Chọn nhanh số tiền nạp:</label>
                    <div class="d-flex flex-wrap gap-2 mb-2">
                        @foreach([50000, 100000, 200000, 500000] as $payosAmount)
                            <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-bold" onclick="document.getElementById('payosInputAmount').value = {{ $payosAmount }}">
                                {{ number_format($payosAmount / 1000, 0) }}k
                            </button>
                        @endforeach
                    </div>
                    <div class="input-group">
                        <input type="number" name="amount" id="payosInputAmount" class="form-control fw-bold text-success fs-5" value="100000" min="2000" max="50000000" step="1000" required>
                        <span class="input-group-text fw-bold text-muted">VNĐ</span>
                    </div>
                    <small class="text-muted" style="font-size:0.75rem">Tối thiểu 2.000đ - Tối đa 50.000.000đ.</small>
                </div>

                <button type="submit" class="btn btn-success w-100 rounded-pill py-2 fw-bold text-white shadow-sm" style="background:#00b14f; border-color:#00b14f">
                    <i class="bi bi-qr-code-scan me-2"></i>Mở Cổng Thanh Toán PayOS Ngay 🚀
                </button>
            </form>
        </div>

        <!-- CARD THAO TÁC VIP NHANH TRÊN BÀI ĐĂNG CỦA TÔI -->
        <div class="landlord-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 fw-bold mb-0 text-dark">
                    <i class="bi bi-building-check text-teal me-2"></i>Tin đăng của bạn ({{ $posts->count() }})
                </h2>
                <a href="{{ route('landlord.posts.index') }}" class="small text-teal text-decoration-none fw-semibold">Xem tất cả</a>
            </div>

            @if($posts->isEmpty())
                <div class="text-center py-4 text-muted small">
                    Bạn chưa có bài đăng nào được duyệt để nâng cấp VIP.
                </div>
            @else
                <div class="d-flex flex-column gap-3">
                    @foreach($posts->take(5) as $post)
                        <div class="p-3 rounded-3 border bg-light-subtle">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <strong class="small text-dark text-truncate d-block" style="max-width: 220px;" title="{{ $post->title }}">
                                    {{ $post->title }}
                                </strong>
                                @if($post->isVip())
                                    {!! $post->vip_badge !!}
                                @else
                                    <span class="badge bg-light text-muted border">Tin thường</span>
                                @endif
                            </div>

                            <div class="d-flex justify-content-between align-items-center text-muted small mb-2">
                                <span><i class="bi bi-cash me-1"></i>{{ number_format((float)$post->price, 0, ',', '.') }}đ/th</span>
                                @if($post->isVip() && $post->vip_expires_at)
                                    <span class="text-success small"><i class="bi bi-clock me-1"></i>Còn {{ now()->diffInDays($post->vip_expires_at) }} ngày</span>
                                @endif
                            </div>

                            <div class="d-flex gap-2">
                                <!-- NÚT ĐẨY TIN -->
                                <form action="{{ route('landlord.posts.push', $post) }}" method="POST" class="flex-grow-1" onsubmit="return confirm('Xác nhận sử dụng 10.000đ từ ví để đẩy tin này lên TOP đầu danh sách?');">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-info btn-sm rounded-pill w-100 fw-semibold" title="Đẩy tin lên vị trí số 1 (Phí: 10.000đ)">
                                        <i class="bi bi-rocket-takeoff me-1"></i>Đẩy tin (10k)
                                    </button>
                                </form>

                                <!-- NÚT NÂNG CẤP VIP -->
                                <button type="button" class="btn btn-warning btn-sm rounded-pill px-3 fw-bold text-dark" data-bs-toggle="modal" data-bs-target="#vipModal-{{ $post->id }}">
                                    <i class="bi bi-stars me-1"></i>Mua VIP
                                </button>
                            </div>
                        </div>

                        <!-- MODAL CHỌN GÓI VIP CHO TỪNG BÀI ĐĂNG -->
                        <div class="modal fade" id="vipModal-{{ $post->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content rounded-4 border-0 shadow">
                                    <div class="modal-header border-bottom-0 pb-0">
                                        <h5 class="modal-title fw-bold text-dark"><i class="bi bi-stars text-warning me-2"></i>Nâng cấp VIP cho bài đăng</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="{{ route('landlord.posts.buy_vip', $post) }}" method="POST">
                                        @csrf
                                        <div class="modal-body">
                                            <div class="p-2 bg-light rounded-3 small mb-3 border">
                                                <strong>Tin đăng:</strong> {{ $post->title }}
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label fw-bold small text-muted text-uppercase">Chọn gói VIP phù hợp</label>
                                                <div class="d-flex flex-column gap-2">
                                                    @foreach($packages as $key => $pkg)
                                                        <label class="d-flex justify-content-between align-items-center p-3 border rounded-3 cursor-pointer hover-shadow" style="cursor:pointer">
                                                            <div class="d-flex align-items-center gap-2">
                                                                <input type="radio" name="package" value="{{ $key }}" class="form-check-input mt-0" required {{ $key === 'gold_7' ? 'checked' : '' }}>
                                                                <div>
                                                                    <strong>{{ $pkg['name'] }}</strong>
                                                                    <div class="small text-muted">{{ $pkg['days'] }} ngày hiển thị ưu tiên cao</div>
                                                                </div>
                                                            </div>
                                                            <span class="fw-bold text-teal fs-6">{{ number_format($pkg['price'], 0, ',', '.') }}đ</span>
                                                        </label>
                                                    @endforeach
                                                </div>
                                            </div>

                                            <div class="d-flex justify-content-between align-items-center small p-2 bg-info-subtle text-info-emphasis rounded-3">
                                                <span>Số dư ví hiện tại của bạn:</span>
                                                <strong class="fs-6">{{ number_format($balance, 0, ',', '.') }}đ</strong>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-top-0 pt-0">
                                            <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Hủy</button>
                                            <button type="submit" class="btn btn-warning rounded-pill px-4 fw-bold text-dark">
                                                Xác nhận thanh toán
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

</div>

@push('scripts')
<script>
    function copyToClipboard(text, message) {
        navigator.clipboard.writeText(text).then(() => {
            alert(message);
        }).catch(() => {
            prompt('Nhấn Ctrl+C để sao chép:', text);
        });
    }
</script>
@endpush
@endsection
