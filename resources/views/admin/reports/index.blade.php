@extends('layouts.admin')

@section('title', 'Quản lý Báo cáo & Phát hiện Tin giả | NhaTroTot')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Hệ thống Báo cáo &amp; Phát hiện Tin giả</h1>
        <p class="text-secondary mb-0">Mô hình tính điểm rủi ro theo trọng số &amp; Cơ chế tín nhiệm cộng đồng (Crowdsourced Reputation).</p>
    </div>
</div>

<!-- THỐNG KÊ 4 CHỈ SỐ -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3">
            <small class="text-muted">Tổng báo cáo</small>
            <div class="fs-3 fw-bold text-dark">{{ $counts['all'] }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3">
            <small class="text-warning fw-semibold">Chờ xác minh</small>
            <div class="fs-3 fw-bold text-warning">{{ $counts['pending'] }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3">
            <small class="text-danger fw-semibold">Xác nhận vi phạm</small>
            <div class="fs-3 fw-bold text-danger">{{ $counts['resolved'] }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3">
            <small class="text-secondary fw-semibold">Báo cáo bị hủy</small>
            <div class="fs-3 fw-bold text-secondary">{{ $counts['dismissed'] }}</div>
        </div>
    </div>
</div>

<!-- BẢNG DANH SÁCH BÁO CÁO -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <div class="d-flex gap-2">
            <a href="{{ route('admin.reports.index') }}" class="btn btn-sm {{ empty($currentStatus) ? 'btn-primary' : 'btn-outline-secondary' }}">Tất cả</a>
            <a href="{{ route('admin.reports.index', ['status' => 'pending']) }}" class="btn btn-sm {{ $currentStatus === 'pending' ? 'btn-warning' : 'btn-outline-secondary' }}">Chờ xử lý</a>
            <a href="{{ route('admin.reports.index', ['status' => 'resolved_valid']) }}" class="btn btn-sm {{ $currentStatus === 'resolved_valid' ? 'btn-danger' : 'btn-outline-secondary' }}">Đã xử phạt</a>
            <a href="{{ route('admin.reports.index', ['status' => 'dismissed']) }}" class="btn btn-sm {{ $currentStatus === 'dismissed' ? 'btn-secondary' : 'btn-outline-secondary' }}">Đã bỏ qua</a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Bài đăng bị báo cáo</th>
                    <th>Lý do vi phạm</th>
                    <th>Người báo cáo</th>
                    <th>Độ tín nhiệm</th>
                    <th>Điểm rủi ro bài viết</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reports as $report)
                    <tr>
                        <td style="max-width:250px">
                            @if($report->roomPost)
                                <a href="{{ route('admin.posts.show', $report->roomPost) }}" class="fw-bold text-dark text-decoration-none d-block text-truncate">
                                    {{ $report->roomPost->title }}
                                </a>
                                <small class="text-muted">Chủ trọ: {{ $report->roomPost->user?->name }}</small>
                            @else
                                <span class="text-muted">Bài đăng đã bị xóa</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle">
                                {{ \App\Models\Report::$reasonLabels[$report->reason] ?? $report->reason }}
                            </span>
                            @if($report->description)
                                <small class="d-block text-secondary mt-1" style="max-width:260px">
                                    "{{ Str::limit($report->description, 70) }}"
                                </small>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $report->reporter?->name ?? 'Người dùng' }}</div>
                            <small class="d-block text-muted">{{ $report->created_at->format('H:i d/m/Y') }}</small>
                            <div class="mt-1 d-flex flex-wrap gap-1">
                                @if($report->is_competitor)
                                    <span class="badge bg-warning-subtle text-dark border border-warning" title="Người báo cáo là một Chủ trọ khác - Đã cách ly chống dìm hàng">
                                        <i class="bi bi-exclamation-triangle-fill text-warning me-1"></i>Đối thủ (Chủ trọ)
                                    </span>
                                @elseif($report->is_verified_interaction)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle" title="Đã từng trao đổi/nhắn tin trên hệ thống">
                                        <i class="bi bi-patch-check-fill me-1"></i>Đã tương tác thực
                                    </span>
                                @else
                                    <span class="badge bg-light text-secondary border" title="Khách lướt xem, chưa từng liên hệ">
                                        <i class="bi bi-eye me-1"></i>Khách quan sát
                                    </span>
                                @endif

                                @if($report->proof_image)
                                    <a href="{{ asset($report->proof_image) }}" target="_blank" class="badge bg-primary-subtle text-primary border border-primary-subtle text-decoration-none">
                                        <i class="bi bi-image me-1"></i>Xem ảnh bằng chứng
                                    </a>
                                @endif
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-info-subtle text-info border">
                                ⭐ {{ $report->reporter_reputation }}/100
                            </span>
                            <small class="d-block text-muted mt-1">
                                @if($report->is_competitor)
                                    <span class="text-danger fw-semibold">Trọng số 0đ (Cách ly)</span>
                                @else
                                    Phạt: +{{ $report->weight_applied }}đ
                                @endif
                            </small>
                        </td>
                        <td>
                            @php
                                $rScore = $report->roomPost?->risk_score ?? 0;
                                $badgeClass = $rScore >= 75 ? 'bg-danger' : ($rScore >= 40 ? 'bg-warning text-dark' : 'bg-success');
                            @endphp
                            <span class="badge {{ $badgeClass }} fs-6">
                                {{ $rScore }} / 100
                            </span>
                        </td>
                        <td>
                            @if($report->status === 'pending')
                                <span class="badge bg-warning text-dark">Chờ xác minh</span>
                            @elseif($report->status === 'resolved_valid')
                                <span class="badge bg-danger">Đã phạt &amp; gỡ</span>
                            @else
                                <span class="badge bg-secondary">Bỏ qua</span>
                            @endif
                        </td>
                        <td>
                            @if($report->status === 'pending')
                                <div class="d-flex gap-1">
                                    <form action="{{ route('admin.reports.resolve', $report) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="action" value="valid">
                                        <button class="btn btn-sm btn-danger" onclick="return confirm('Xác nhận báo cáo ĐÚNG: Phạt chủ trọ (-15 uy tín) và từ chối bài đăng?')">
                                            <i class="bi bi-check-circle me-1"></i>Phạt vi phạm
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.reports.resolve', $report) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="action" value="dismiss">
                                        <button class="btn btn-sm btn-outline-secondary" onclick="return confirm('Bỏ qua báo cáo này?')">
                                            Bỏ qua
                                        </button>
                                    </form>
                                </div>
                            @else
                                <small class="text-muted">{{ $report->admin_note ?? 'Đã hoàn tất' }}</small>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Không có báo cáo nào trong mục này.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($reports->hasPages())
        <div class="card-footer bg-white">{{ $reports->links() }}</div>
    @endif
</div>
@endsection