<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\RoomPost;
use App\Services\SpamRiskScoringService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $reports = Report::with(['roomPost.user', 'reporter'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = [
            'all' => Report::count(),
            'pending' => Report::where('status', 'pending')->count(),
            'resolved' => Report::where('status', 'resolved_valid')->count(),
            'dismissed' => Report::where('status', 'dismissed')->count(),
        ];

        return view('admin.reports.index', [
            'reports' => $reports,
            'counts' => $counts,
            'currentStatus' => $status,
        ]);
    }

    public function resolve(Request $request, Report $report, SpamRiskScoringService $riskService): RedirectResponse
    {
        $action = $request->string('action')->toString(); // valid, dismiss
        $note = $request->string('admin_note')->toString();

        if ($action === 'valid') {
            $report->update([
                'status' => 'resolved_valid',
                'admin_note' => $note ?: 'Báo cáo hợp lệ. Đã xử lý bài đăng vi phạm.',
            ]);

            // Thưởng điểm uy tín cho người báo cáo đúng (+5 điểm)
            if ($report->reporter) {
                $report->reporter->increment('reputation_score', 5);
            }

            // Phạt chủ trọ gian lận (-15 điểm uy tín)
            $post = $report->roomPost;
            if ($post && $post->user) {
                $post->user->decrement('reputation_score', 15);
                $post->user->increment('violation_count');
            }

            // Tạm khóa tin đăng hoặc chuyển sang rejected
            if ($post) {
                $post->update(['status' => 'rejected', 'rejection_reason' => 'Bị người dùng báo cáo vi phạm xác thực: ' . $report->reason]);
                $riskService->calculateRisk($post);
            }

            return back()->with('success', 'Đã xác nhận báo cáo hợp lệ, trừ điểm uy tín chủ phòng và từ chối tin đăng vi phạm.');
        }

        // Bỏ qua báo cáo (báo cáo sai)
        $report->update([
            'status' => 'dismissed',
            'admin_note' => $note ?: 'Báo cáo không đủ cơ sở hoặc không chính xác.',
        ]);

        // Trừ nhẹ điểm người báo cáo khống (-5 điểm)
        if ($report->reporter) {
            $report->reporter->decrement('reputation_score', 5);
        }

        if ($report->roomPost) {
            $riskService->calculateRisk($report->roomPost);
        }

        return back()->with('success', 'Đã bỏ qua báo cáo và cập nhật lại điểm tín nhiệm.');
    }
}