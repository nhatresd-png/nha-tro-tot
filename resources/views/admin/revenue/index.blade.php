@extends('layouts.admin')

@section('title', 'Báo cáo Doanh thu & Dòng tiền | Admin NhaTroTot')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row align-items-center mb-3">
            <div class="col-sm-6">
                <h1 class="m-0 fw-bold text-dark"><i class="bi bi-cash-stack text-success me-2"></i>Báo cáo Doanh thu & Dòng tiền</h1>
                <p class="text-secondary small mb-0">Theo dõi doanh thu bán gói VIP, phí dịch vụ đẩy tin và biến động số dư ví.</p>
            </div>
            <div class="col-sm-6 text-sm-end mt-3 mt-sm-0">
                <a href="{{ route('admin.revenue.bank_settings') }}" class="btn btn-outline-primary rounded-pill px-3 fw-semibold">
                    <i class="bi bi-bank me-1"></i>Cấu hình Ngân hàng nhận tiền thật
                </a>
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

        <!-- 4 THẺ THỐNG KÊ DOANH THU CHÍNH -->
        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm rounded-4 h-100" style="background: linear-gradient(135deg, #10b981 0%, #047857 100%); color: #fff;">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="text-white-50 small text-uppercase fw-bold">Tổng tiền nạp ví</span>
                            <span class="p-2 bg-white bg-opacity-25 rounded-circle"><i class="bi bi-wallet2 text-white fs-5"></i></span>
                        </div>
                        <h2 class="display-6 fw-bold mb-1">{{ number_format($totalDeposited, 0, ',', '.') }}đ</h2>
                        <small class="text-white-50">Dòng tiền chuyển khoản thực tế</small>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm rounded-4 h-100" style="background: linear-gradient(135deg, #159a9c 0%, #002333 100%); color: #fff;">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="text-white-50 small text-uppercase fw-bold">Doanh thu bán Gói VIP</span>
                            <span class="p-2 bg-white bg-opacity-25 rounded-circle"><i class="bi bi-gem text-white fs-5"></i></span>
                        </div>
                        <h2 class="display-6 fw-bold mb-1">{{ number_format($totalVipRevenue, 0, ',', '.') }}đ</h2>
                        <small class="text-white-50">Từ các gói Bạc, Vàng, Kim Cương</small>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm rounded-4 h-100" style="background: linear-gradient(135deg, #f59e0b 0%, #b45309 100%); color: #fff;">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="text-white-50 small text-uppercase fw-bold">Doanh thu Đẩy tin TOP</span>
                            <span class="p-2 bg-white bg-opacity-25 rounded-circle"><i class="bi bi-rocket-takeoff text-white fs-5"></i></span>
                        </div>
                        <h2 class="display-6 fw-bold mb-1">{{ number_format($totalPushRevenue, 0, ',', '.') }}đ</h2>
                        <small class="text-white-50">10.000đ / lần đẩy tin</small>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="text-secondary small text-uppercase fw-bold">Số dư ví lưu hành</span>
                            <span class="p-2 bg-light rounded-circle text-primary"><i class="bi bi-safe fs-5"></i></span>
                        </div>
                        <h2 class="display-6 fw-bold mb-1 text-dark">{{ number_format($totalCirculatingBalance, 0, ',', '.') }}đ</h2>
                        <small class="text-muted">Tổng tiền trong ví các chủ trọ</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- THỐNG KÊ SỐ LƯỢNG TIN VIP ĐANG HOẠT ĐỘNG -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3 text-dark"><i class="bi bi-stars text-warning me-2"></i>Các gói VIP đang chạy trên hệ thống</h5>
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="p-3 rounded-4 border d-flex align-items-center justify-content-between" style="background:#f0fdfa; border-color:#159a9c !important;">
                            <div>
                                <span class="badge text-white rounded-pill px-3 py-1 mb-1" style="background:linear-gradient(135deg, #159a9c 0%, #0284c7 100%)">
                                    <i class="bi bi-gem me-1"></i>VIP Kim Cương
                                </span>
                                <div class="text-muted small">TOP 1 trang chủ & tìm kiếm</div>
                            </div>
                            <span class="display-6 fw-bold text-teal">{{ $diamondVipCount }}</span>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="p-3 rounded-4 border d-flex align-items-center justify-content-between" style="background:#fffcf0; border-color:#fde047 !important;">
                            <div>
                                <span class="badge bg-warning text-dark rounded-pill px-3 py-1 fw-bold mb-1">
                                    <i class="bi bi-star-fill text-danger me-1"></i>VIP Vàng
                                </span>
                                <div class="text-muted small">Ghim sao bản đồ & xếp trên VIP Bạc</div>
                            </div>
                            <span class="display-6 fw-bold text-warning-emphasis">{{ $goldVipCount }}</span>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="p-3 rounded-4 border d-flex align-items-center justify-content-between bg-light">
                            <div>
                                <span class="badge bg-secondary text-white rounded-pill px-3 py-1 mb-1">
                                    <i class="bi bi-award-fill me-1"></i>VIP Bạc
                                </span>
                                <div class="text-muted small">Ưu tiên trên tin thường</div>
                            </div>
                            <span class="display-6 fw-bold text-secondary">{{ $silverVipCount }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- BẢNG DANH SÁCH TẤT CẢ GIAO DỊCH -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3 border-bottom-0">
                <form action="{{ route('admin.revenue.index') }}" method="GET" class="row g-2 align-items-center">
                    <div class="col-md-4">
                        <h5 class="fw-bold mb-0 text-dark">
                            <i class="bi bi-journal-text text-secondary me-2"></i>Lịch sử giao dịch toàn sàn
                        </h5>
                    </div>
                    <div class="col-md-3">
                        <select name="type" class="form-select form-select-sm rounded-pill" onchange="this.form.submit()">
                            <option value="">Tất cả loại giao dịch</option>
                            <option value="deposit" @selected($currentType === 'deposit')>Chỉ tiền nạp vào ví</option>
                            <option value="buy_vip" @selected($currentType === 'buy_vip')>Mua gói VIP</option>
                            <option value="push_post" @selected($currentType === 'push_post')>Đẩy tin TOP (10k)</option>
                        </select>
                    </div>
                    <div class="col-md-5">
                        <div class="input-group input-group-sm">
                            <input type="text" name="search" value="{{ $search }}" class="form-control rounded-start-pill" placeholder="Tìm theo tên chủ trọ hoặc nội dung...">
                            <button type="submit" class="btn btn-primary rounded-end-pill px-3">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr class="small text-secondary">
                                <th class="ps-4">Mã GD / Thời gian</th>
                                <th>Chủ trọ</th>
                                <th>Loại giao dịch</th>
                                <th>Nội dung chi tiết</th>
                                <th class="text-end">Số tiền</th>
                                <th class="text-end pe-4">Số dư sau GD</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $tx)
                                <tr>
                                    <td class="ps-4 small">
                                        <div class="fw-bold text-dark">#TX-{{ str_pad($tx->id, 5, '0', STR_PAD_LEFT) }}</div>
                                        <small class="text-muted">{{ $tx->created_at->format('d/m/Y H:i') }}</small>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark">{{ $tx->user?->name ?? 'Người dùng đã xóa' }}</div>
                                        <small class="text-muted">{{ $tx->user?->email }}</small>
                                    </td>
                                    <td>{!! $tx->type_badge !!}</td>
                                    <td class="small">
                                        <span class="text-dark">{{ $tx->description }}</span>
                                        @if($tx->roomPost)
                                            <div class="small">
                                                <a href="{{ route('room.show', $tx->roomPost) }}" target="_blank" class="text-decoration-none text-teal">
                                                    <i class="bi bi-box-arrow-up-right me-1"></i>Xem phòng #{{ $tx->roomPost->id }}
                                                </a>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="text-end fw-bold {{ $tx->amount > 0 ? 'text-success' : 'text-danger' }}" style="white-space:nowrap">
                                        {{ $tx->amount > 0 ? '+' : '' }}{{ number_format($tx->amount, 0, ',', '.') }}đ
                                    </td>
                                    <td class="text-end text-muted small pe-4" style="white-space:nowrap">
                                        {{ number_format($tx->balance_after, 0, ',', '.') }}đ
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary opacity-50"></i>
                                        Không tìm thấy giao dịch nào phù hợp.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($transactions->hasPages())
                <div class="card-footer bg-white py-3">
                    {{ $transactions->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
