<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\RoomPost;
use App\Services\SpamRiskScoringService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function store(Request $request, RoomPost $post, SpamRiskScoringService $riskService): JsonResponse|RedirectResponse
    {
        // 1. Bắt buộc đăng nhập để xác thực danh tính (Chống Bot/Clone ẩn danh)
        if (! Auth::check()) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Vui lòng đăng nhập để gửi báo cáo vi phạm.'], 401);
            }
            return back()->with('error', 'Vui lòng đăng nhập tài khoản trước khi gửi báo cáo tin phòng.');
        }

        $user = Auth::user();

        // 2. Không cho phép chủ phòng tự báo cáo bài của mình
        if ($post->user_id === $user->id) {
            return back()->with('error', 'Bạn không thể tự gửi báo cáo vi phạm cho bài đăng của chính mình.');
        }

        // 3. Cơ chế Chống Spam Báo Cáo (Idempotency): Mỗi tài khoản chỉ báo cáo 1 lần / bài
        $existingReport = Report::where('room_post_id', $post->id)
            ->where('reporter_id', $user->id)
            ->whereIn('status', ['pending', 'resolved_valid'])
            ->first();

        if ($existingReport) {
            $msg = 'Bạn đã gửi báo cáo cho bài đăng này rồi (Trạng thái: Đang được Ban quản trị thẩm định).';
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return back()->with('info', $msg);
        }

        // 4. Validate dữ liệu
        $validated = $request->validate([
            'reason' => ['required', 'string', 'in:fake_price,non_existent,misleading_photos,scam_deposit,unreachable_phone,other'],
            'description' => ['nullable', 'string', 'max:1000'],
            'proof_image' => ['nullable', 'image', 'max:4096'],
        ]);

        // Upload ảnh bằng chứng (nếu có)
        $proofImagePath = null;
        if ($request->hasFile('proof_image')) {
            $file = $request->file('proof_image');
            $filename = 'report_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('reports', $filename, 'public');
            $proofImagePath = 'storage/reports/' . $filename;
        }

        // 5. RÀO CẢN TƯƠNG TÁC XÁC THỰC (Proof of Interaction - Giống Shopee "Đã mua hàng"):
        // Kiểm tra xem người thuê đã từng nhắn tin hoặc liên hệ với chủ phòng trên nền tảng hay chưa
        $isVerifiedInteraction = \App\Models\Conversation::where('room_post_id', $post->id)
            ->where('tenant_id', $user->id)
            ->exists();

        // 6. PHÁT HIỆN XUNG ĐỘT LỢI ÍCH ĐỐI THỦ (Competitor Conflict Detection):
        // Nếu người báo cáo là một Chủ trọ khác -> Gắn cờ đối thủ cạnh tranh
        $isCompetitor = $user->isLandlord();

        // Trọng số cơ sở theo mức độ nghiêm trọng của lý do
        $baseWeights = [
            'scam_deposit' => 15,
            'fake_price' => 10,
            'non_existent' => 12,
            'misleading_photos' => 8,
            'unreachable_phone' => 5,
            'other' => 5,
        ];

        $baseWeight = $baseWeights[$validated['reason']] ?? 8;
        $reputation = (int) ($user->reputation_score ?? 70);

        // 7. CƠ CHẾ TÍNH TOÁN TRỌNG SỐ BẢO VỆ TIN ĐĂNG (Reputation-Guarded Weighting):
        if ($isCompetitor) {
            // Đối thủ cạnh tranh báo cáo -> Trọng số tự động = 0 (BẢO VỆ CHỦ NHÀ, CHUYỂN ADMIN XEM XÉT TAY)
            $appliedWeight = 0;
        } elseif ($isVerifiedInteraction) {
            // Đã từng tương tác/nhắn tin (Verified) -> Giữ 100% trọng số cơ sở (+ thưởng thêm nếu có ảnh bằng chứng)
            $appliedWeight = $proofImagePath ? min(20, $baseWeight + 3) : $baseWeight;
        } else {
            // Khách vãng lai xem lướt qua chưa từng liên hệ -> Giảm 65% trọng số để ngăn dìm hàng vô cớ
            $appliedWeight = (int) max(1, round($baseWeight * 0.35));
        }

        // Tạo bản ghi Báo cáo
        $report = Report::create([
            'room_post_id' => $post->id,
            'reporter_id' => $user->id,
            'ip_address' => $request->ip(),
            'reason' => $validated['reason'],
            'description' => $validated['description'] ?? null,
            'proof_image' => $proofImagePath,
            'reporter_reputation' => $reputation,
            'is_verified_interaction' => $isVerifiedInteraction,
            'is_competitor' => $isCompetitor,
            'weight_applied' => $appliedWeight,
            'status' => 'pending',
        ]);

        // Kích hoạt tính lại Điểm Rủi Ro (Risk Score) theo thời gian thực
        $riskResult = $riskService->calculateRisk($post->fresh());

        $feedbackMsg = $isCompetitor
            ? 'Báo cáo của bạn đã được ghi nhận vào hệ thống để Quản trị viên thẩm định độc lập.'
            : ($isVerifiedInteraction
                ? 'Cảm ơn phản hồi xác thực của bạn! Báo cáo đã được ưu tiên thẩm định.'
                : 'Báo cáo của bạn đã được tiếp nhận và chuyển đến Ban quản trị kiểm duyệt.');

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $feedbackMsg,
                'is_verified' => $isVerifiedInteraction,
                'new_risk_score' => $riskResult['risk_score'],
                'risk_level' => $riskResult['risk_level'],
            ]);
        }

        return back()->with('success', $feedbackMsg);
    }
}