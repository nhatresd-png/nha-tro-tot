<?php

namespace App\Services;

use App\Models\Report;
use App\Models\RoomPost;

/**
 * Mô hình tính điểm rủi ro theo trọng số (Weighted Risk Scoring Model)
 * & Kiểm duyệt tự động theo tập luật và ngưỡng (Rule-based Moderation with Thresholds)
 */
class SpamRiskScoringService
{
    public function evaluatePost(RoomPost $post): array
    {
        return $this->calculateRisk($post);
    }

    /**
     * Tính toán điểm rủi ro (0 - 100) cho bài đăng phòng trọ.
     */
    public function calculateRisk(RoomPost $post): array
    {
        $factors = [];
        $score = 0;

        // Trọng số 1: Bất thường về giá (Price Anomaly Weight - W1 = 30%)
        $priceAnomalyScore = $this->evaluatePriceAnomaly($post);
        $factors['price_anomaly'] = [
            'name' => 'Bất thường về giá thuê',
            'weight_max' => 30,
            'score' => $priceAnomalyScore['score'],
            'detail' => $priceAnomalyScore['detail'],
        ];
        $score += $priceAnomalyScore['score'];

        // Trọng số 2: Độ hoàn thiện & Từ khóa giục cọc/giả mạo (Content Completeness - W2 = 20%)
        $contentScore = $this->evaluateContent($post);
        $factors['content_quality'] = [
            'name' => 'Chất lượng nội dung & Từ khóa nghi vấn',
            'weight_max' => 20,
            'score' => $contentScore['score'],
            'detail' => $contentScore['detail'],
        ];
        $score += $contentScore['score'];

        // Trọng số 3: Tín nhiệm của chủ bài đăng (Author Credibility - W3 = 20%)
        $authorScore = $this->evaluateAuthor($post);
        $factors['author_credibility'] = [
            'name' => 'Độ uy tín của chủ tài khoản',
            'weight_max' => 20,
            'score' => $authorScore['score'],
            'detail' => $authorScore['detail'],
        ];
        $score += $authorScore['score'];

        // Trọng số 4: Báo cáo cộng đồng có trọng số uy tín (Crowdsourced Trust & Reputation - W4 = 30%)
        $crowdScore = $this->evaluateCrowdsourcedReports($post);
        $factors['crowdsourced_reports'] = [
            'name' => 'Báo cáo cộng đồng theo độ tín nhiệm',
            'weight_max' => 30,
            'score' => $crowdScore['score'],
            'detail' => $crowdScore['detail'],
            'report_count' => $crowdScore['count'],
        ];
        $score += $crowdScore['score'];

        // Tổng điểm chuẩn hóa (0 - 100)
        $finalScore = min(100, max(0, $score));

        // Phân loại theo ngưỡng (Rule-based Thresholds)
        $level = 'low';
        $isFlagged = false;

        if ($finalScore >= 75) {
            $level = 'high';
            $isFlagged = true;
        } elseif ($finalScore >= 40) {
            $level = 'medium';
            $isFlagged = true;
        }

        // Tự động cập nhật vào bài đăng
        $post->update([
            'risk_score' => $finalScore,
            'risk_level' => $level,
            'risk_factors' => $factors,
            'is_flagged' => $isFlagged,
        ]);

        return [
            'risk_score' => $finalScore,
            'risk_level' => $level,
            'is_flagged' => $isFlagged,
            'factors' => $factors,
        ];
    }

    /**
     * Đánh giá giá bất thường (quá rẻ đối với căn hộ hoặc phòng diện tích lớn)
     */
    private function evaluatePriceAnomaly(RoomPost $post): array
    {
        $price = (float) $post->price;
        $area = (float) ($post->area ?: 20);
        $pricePerM2 = $price / max(1, $area);

        // Mức giá trung bình tối thiểu tại HCM khoảng 70.000đ - 100.000đ/m2
        // Phòng căn hộ mini mà dưới 1.500.000đ hoặc đơn giá < 50.000đ/m2 -> Nghi vấn mồi chài cọc tiền
        if ($price < 1000000 && $area >= 25) {
            return [
                'score' => 30,
                'detail' => 'Giá cực thấp bất thường (' . number_format($price, 0, ',', '.') . 'đ cho ' . $area . 'm²). Dấu hiệu bẫy cọc phòng ảo.',
            ];
        }

        if ($pricePerM2 < 45000) {
            return [
                'score' => 20,
                'detail' => 'Đơn giá thấp hơn 50% mặt bằng chung (' . number_format($pricePerM2, 0, ',', '.') . 'đ/m²).',
            ];
        }

        if ($pricePerM2 < 70000) {
            return [
                'score' => 10,
                'detail' => 'Đơn giá tương đối thấp so với khu vực.',
            ];
        }

        return ['score' => 0, 'detail' => 'Giá thuê hợp lý theo mặt bằng chung.'];
    }

    /**
     * Đánh giá độ hoàn thiện và từ khóa nghi vấn
     */
    private function evaluateContent(RoomPost $post): array
    {
        $score = 0;
        $details = [];

        // Kiểm tra số lượng ảnh chi tiết (tiêu chuẩn tối thiểu 3 ảnh thực tế)
        $imgCount = $post->images()->count();
        if ($imgCount === 0 && empty($post->image_path)) {
            $score += 15;
            $details[] = 'Không có ảnh phòng thực tế';
        } elseif ($imgCount < 3 && ($imgCount > 0 || !empty($post->image_path))) {
            $actualCount = max($imgCount, !empty($post->image_path) ? 1 : 0);
            $score += 8;
            $details[] = "Chưa đủ tối thiểu 3 ảnh chi tiết theo quy định (hiện có {$actualCount}/3 ảnh)";
        }

        // Kiểm tra độ dài mô tả
        if (mb_strlen((string) $post->description) < 30) {
            $score += 5;
            $details[] = 'Mô tả quá ngắn (< 30 ký tự)';
        }

        // Kiểm tra từ khóa nghi ngờ bẫy cọc / giục chuyển tiền
        $suspiciousKeywords = [
            'cọc gấp', 'chuyển cọc trước', 'giữ chỗ ngay', 'cho thuê lỗ',
            'chuyển khoản gấp', 'đang có nhiều người hỏi', 'đặt cọc qua mạng',
        ];

        $matched = [];
        $text = mb_strtolower($post->title . ' ' . $post->description);
        foreach ($suspiciousKeywords as $kw) {
            if (str_contains($text, $kw)) {
                $matched[] = $kw;
            }
        }

        if (!empty($matched)) {
            $score += 10;
            $details[] = 'Chứa từ khóa giục cọc: ' . implode(', ', $matched);
        }

        return [
            'score' => min(20, $score),
            'detail' => !empty($details) ? implode('; ', $details) : 'Nội dung đầy đủ, không có từ khóa nhạy cảm.',
        ];
    }

    /**
     * Đánh giá uy tín chủ tài khoản
     */
    private function evaluateAuthor(RoomPost $post): array
    {
        $user = $post->user;
        if (!$user) {
            return ['score' => 20, 'detail' => 'Không xác định được chủ tài khoản.'];
        }

        $score = 0;
        $details = [];

        // Tài khoản mới tạo trong vòng 24 giờ
        if ($user->created_at && $user->created_at->diffInHours(now()) < 24) {
            $score += 10;
            $details[] = 'Tài khoản mới tạo dưới 24h';
        }

        // Điểm tín nhiệm thấp
        if ($user->reputation_score < 60) {
            $score += 10;
            $details[] = 'Điểm uy tín tài khoản thấp (' . $user->reputation_score . '/100)';
        } elseif ($user->reputation_score < 75) {
            $score += 5;
            $details[] = 'Điểm uy tín trung bình (' . $user->reputation_score . '/100)';
        }

        // Lịch sử vi phạm
        if ($user->violation_count > 2) {
            $score += 10;
            $details[] = 'Tài khoản đã có ' . $user->violation_count . ' lần bị cảnh báo';
        }

        return [
            'score' => min(20, $score),
            'detail' => !empty($details) ? implode('; ', $details) : 'Chủ tài khoản có lịch sử uy tín tốt (' . $user->reputation_score . ' điểm).',
        ];
    }

    /**
     * Đánh giá báo cáo cộng đồng có trọng số tín nhiệm (Crowdsourced Reputation)
     */
    private function evaluateCrowdsourcedReports(RoomPost $post): array
    {
        $reports = $post->reports()->where('status', '!=', 'dismissed')->get();
        if ($reports->isEmpty()) {
            return ['score' => 0, 'detail' => 'Chưa có báo cáo vi phạm nào từ người dùng.', 'count' => 0];
        }

        $totalWeightedScore = 0;
        $verifiedCount = 0;
        $competitorCount = 0;

        foreach ($reports as $report) {
            if ($report->is_competitor) {
                $competitorCount++;
                // Báo cáo từ đối thủ cạnh tranh: KHÔNG phạt điểm tự động, cách ly để Admin thẩm định
                continue;
            }

            if ($report->is_verified_interaction) {
                $verifiedCount++;
            }

            // Tỷ lệ tín nhiệm: người báo cáo có điểm 90 -> hệ số 0.9
            $reputationFactor = max(0.1, min(1.0, $report->reporter_reputation / 100));
            $weighted = $report->weight_applied * $reputationFactor;
            $totalWeightedScore += $weighted;
        }

        $finalScore = min(30, (int) round($totalWeightedScore));

        $breakdown = [];
        if ($verifiedCount > 0) $breakdown[] = "{$verifiedCount} đã tương tác thực tế";
        if ($competitorCount > 0) $breakdown[] = "{$competitorCount} từ chủ trọ khác (đã cách ly chống dìm hàng)";
        $unverifiedCount = $reports->count() - $verifiedCount - $competitorCount;
        if ($unverifiedCount > 0) $breakdown[] = "{$unverifiedCount} khách vãng lai (giảm trừ trọng số)";

        $detailStr = 'Có ' . $reports->count() . ' báo cáo [' . implode(', ', $breakdown) . ']. Tổng điểm rủi ro cộng dồn: +' . $finalScore . ' điểm.';

        return [
            'score' => $finalScore,
            'detail' => $detailStr,
            'count' => $reports->count(),
            'verified_count' => $verifiedCount,
            'competitor_count' => $competitorCount,
        ];
    }
}