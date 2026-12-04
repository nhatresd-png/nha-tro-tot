@extends('layouts.admin')

@section('title', 'Nhật ký Giám sát Giao dịch & Tin nhắn | NhaTroTot')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Giám sát Giao dịch &amp; Chống giao dịch ngoài (Audit Trail)</h1>
        <p class="text-secondary mb-0">Tự động phát hiện và che mờ thông tin lôi kéo khách giao dịch ngoài nền tảng hoặc lừa đảo cọc.</p>
    </div>
</div>

<!-- THỐNG KÊ VI PHẠM THEO LOẠI -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3">
            <small class="text-muted">Tổng phát hiện</small>
            <div class="fs-3 fw-bold text-dark">{{ $counts['all'] }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3">
            <small class="text-danger fw-semibold">Lộ số điện thoại</small>
            <div class="fs-3 fw-bold text-danger">{{ $counts['phone_leak'] }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3">
            <small class="text-warning fw-semibold">Ứng dụng ngoài (Zalo/FB)</small>
            <div class="fs-3 fw-bold text-warning">{{ $counts['social_app_leak'] }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3">
            <small class="text-info fw-semibold">Yêu cầu cọc / STK ngân hàng</small>
            <div class="fs-3 fw-bold text-info">{{ $counts['banking_leak'] }}</div>
        </div>
    </div>
</div>

<!-- BẢNG NHẬT KÝ AUDIT TRAIL -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <div class="d-flex gap-2">
            <a href="{{ route('admin.audit.index') }}" class="btn btn-sm {{ empty($currentType) ? 'btn-primary' : 'btn-outline-secondary' }}">Tất cả vi phạm</a>
            <a href="{{ route('admin.audit.index', ['type' => 'phone_leak']) }}" class="btn btn-sm {{ $currentType === 'phone_leak' ? 'btn-danger' : 'btn-outline-secondary' }}">SĐT cá nhân</a>
            <a href="{{ route('admin.audit.index', ['type' => 'social_app_leak']) }}" class="btn btn-sm {{ $currentType === 'social_app_leak' ? 'btn-warning' : 'btn-outline-secondary' }}">Kênh Zalo / FB</a>
            <a href="{{ route('admin.audit.index', ['type' => 'banking_leak']) }}" class="btn btn-sm {{ $currentType === 'banking_leak' ? 'btn-info' : 'btn-outline-secondary' }}">STK / Chuyển tiền</a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Thời gian</th>
                    <th>Tài khoản vi phạm</th>
                    <th>Loại vi phạm</th>
                    <th>Ký tự / Mẫu phát hiện</th>
                    <th>Nội dung nguyên bản (Gốc)</th>
                    <th>Nội dung hiển thị (Đã che mờ)</th>
                    <th>Biện pháp xử lý</th>
                </tr>
            </thead>
            <tbody>
                @forelse($audits as $audit)
                    <tr>
                        <td class="small text-muted">{{ $audit->created_at->format('H:i:s d/m/Y') }}</td>
                        <td>
                            <strong>{{ $audit->user?->name }}</strong>
                            <small class="d-block text-danger">Vi phạm: {{ $audit->user?->violation_count }} lần (Uy tín: {{ $audit->user?->reputation_score }})</small>
                        </td>
                        <td>
                            @if($audit->violation_type === 'phone_leak')
                                <span class="badge bg-danger">Lộ số điện thoại</span>
                            @elseif($audit->violation_type === 'social_app_leak')
                                <span class="badge bg-warning text-dark">Kênh ngoài (Zalo/FB)</span>
                            @elseif($audit->violation_type === 'banking_leak')
                                <span class="badge bg-info text-dark">STK / Cọc tiền</span>
                            @else
                                <span class="badge bg-secondary">Link ngoài</span>
                            @endif
                        </td>
                        <td>
                            <code class="text-danger fw-bold">{{ $audit->detected_pattern }}</code>
                        </td>
                        <td style="max-width:240px">
                            <small class="text-danger font-monospace">{{ $audit->message?->original_content }}</small>
                        </td>
                        <td style="max-width:240px">
                            <small class="text-success font-monospace">{{ $audit->message?->filtered_content }}</small>
                        </td>
                        <td>
                            <span class="badge bg-success-subtle text-success border border-success-subtle">
                                <i class="bi bi-shield-lock me-1"></i>Đã che mờ &amp; Cảnh báo
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Chưa ghi nhận vi phạm giao dịch nào trong khoảng thời gian này.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($audits->hasPages())
        <div class="card-footer bg-white">{{ $audits->links() }}</div>
    @endif
</div>
@endsection