<?php

namespace App\Services;

use App\Models\Message;
use App\Models\MessageAudit;
use App\Models\User;

/**
 * Hệ thống giám sát giao dịch & Kiểm duyệt tin nhắn tự động thời gian thực
 * (Real-time Message Moderation & Off-platform Prevention)
 */
class MessageModerationService
{
    /**
     * Bảng từ điển ánh xạ từ chữ sang chữ số (Tiếng Việt có dấu, không dấu, viết tắt, tiếng Anh)
     */
    private static array $wordMap = [
        'khong' => '0', 'không' => '0', 'ko' => '0', 'k' => '0', 'zero' => '0', 'zezo' => '0',
        'mot' => '1', 'một' => '1', 'mốt' => '1', 'one' => '1', 'nhat' => '1', 'nhất' => '1',
        'hai' => '2', 'two' => '2', 'nhi' => '2', 'nhị' => '2',
        'ba' => '3', 'three' => '3',
        'bon' => '4', 'bốn' => '4', 'tu' => '4', 'tư' => '4', 'four' => '4',
        'nam' => '5', 'năm' => '5', 'lam' => '5', 'lăm' => '5', 'five' => '5',
        'sau' => '6', 'sáu' => '6', 'six' => '6',
        'bay' => '7', 'bảy' => '7', 'bẩy' => '7', 'seven' => '7', 'that' => '7', 'thất' => '7',
        'tam' => '8', 'tám' => '8', 'eight' => '8', 'bat' => '8', 'bát' => '8',
        'chin' => '9', 'chín' => '9', 'nine' => '9', 'cuu' => '9', 'cửu' => '9',
    ];

    /**
     * Mẫu phát hiện các ứng dụng nhắn tin ngoài nền tảng (kèm các biến thể lách chữ như z.a.l.o, tele.gram...)
     */
    private string $socialAppsPattern = '/\b(?:z[\s\.\-_*]*a[\s\.\-_*]*l[\s\.\-_*]*o|z[\s\.\-_*]*l|t[\s\.\-_*]*e[\s\.\-_*]*l[\s\.\-_*]*e(?:[\s\.\-_*]*g[\s\.\-_*]*r[\s\.\-_*]*a[\s\.\-_*]*m)?|v[\s\.\-_*]*i[\s\.\-_*]*b[\s\.\-_*]*e[\s\.\-_*]*r|w[\s\.\-_*]*h[\s\.\-_*]*a[\s\.\-_*]*t[\s\.\-_*]*s[\s\.\-_*]*a[\s\.\-_*]*p[\s\.\-_*]*p|f[\s\.\-_*]*a[\s\.\-_*]*c[\s\.\-_*]*e(?:[\s\.\-_*]*b[\s\.\-_*]*o[\s\.\-_*]*o[\s\.\-_*]*k)?|fanpage|inbox\s*riêng|nhắn\s*riêng|fb\.com|t\.me)\b/ui';

    /**
     * Mẫu phát hiện từ khóa tài khoản ngân hàng & yêu cầu cọc tiền ngoài
     */
    private string $bankingPattern = '/\b(stk|số\s*tài\s*khoản|chuyển\s*khoản|chuyển\s*tiền|chuyển\s*cọc|đặt\s*cọc\s*trước|giữ\s*chỗ|vietcombank|vcb|techcombank|mbbank|acb|tpbank|bidv|agribank|vietinbank|momo|zalopay)\b/ui';

    /**
     * Mẫu phát hiện đường link / URL ngoài
     */
    private string $urlPattern = '/(?i)\b((?:https?:\/\/|www\d{0,3}[.]|[a-z0-9.\-]+[.][a-z]{2,4}\/)(?:[^\s()<>]+|\(([^\s()<>]+|(\([^\s()<>]+\)))\))+(?:\(([^\s()<>]+|(\([^\s()<>]+\)))\)|[^\s`!()\[\]{};:\'\".,<>?«»“”‘’]))/';

    /**
     * Quét và lọc tin nhắn theo thời gian thực (Real-time Inspection & Filtering)
     */
    public function inspectAndFilter(string $content, User $sender): array
    {
        $filtered = $content;
        $violations = [];
        $hasViolation = false;

        // 1. Quét thông tin tài khoản ngân hàng dạng số STK cụ thể trước (8-18 số sau từ khóa STK / ngân hàng)
        $bankAccountRegex = '/(?:stk|số\s*tài\s*khoản|tk\s*ngân\s*hàng|vietcombank|vcb|techcombank|mbbank|acb|tpbank|bidv|agribank|vietinbank)[\s\:\.\-]*([0-9]{8,18})\b/ui';
        if (preg_match_all($bankAccountRegex, $filtered, $matches, PREG_SET_ORDER)) {
            $hasViolation = true;
            $stkMatches = [];
            foreach ($matches as $m) {
                $stkMatches[] = $m[1];
                $filtered = str_replace($m[1], '[STK ĐÃ BỊ ẨN ĐỂ BẢO VỆ GIAO DỊCH]', $filtered);
            }
            $violations[] = [
                'type' => 'banking_leak',
                'label' => 'Số tài khoản ngân hàng cụ thể',
                'matches' => array_unique($stkMatches),
            ];
        }

        // 2. Quét & che mờ số điện thoại (hỗ trợ số thuần, ký tự phân tách, số viết bằng chữ và pha trộn chữ - số)
        $phoneSpans = self::detectPhoneSpans($filtered);
        if (!empty($phoneSpans)) {
            $hasViolation = true;
            $matches = [];
            // Thay thế từ cuối chuỗi lên đầu để giữ nguyên byte offset
            usort($phoneSpans, fn($a, $b) => $b['start'] <=> $a['start']);
            foreach ($phoneSpans as $span) {
                $rawPart = substr($filtered, $span['start'], $span['end'] - $span['start']);
                $matches[] = $rawPart;
                $filtered = substr_replace($filtered, ' [SĐT ĐÃ BỊ ẨN ĐỂ BẢO VỆ GIAO DỊCH] ', $span['start'], $span['end'] - $span['start']);
            }
            $violations[] = [
                'type' => 'phone_leak',
                'label' => 'Số điện thoại cá nhân (mã hóa / viết bằng chữ)',
                'matches' => array_unique($matches),
            ];
        }

        // 3. Quét & cảnh báo ứng dụng nhắn tin ngoài (Zalo, Telegram, FB...)
        if (preg_match_all($this->socialAppsPattern, $filtered, $matches)) {
            $hasViolation = true;
            $violations[] = [
                'type' => 'social_app_leak',
                'label' => 'Kênh liên hệ bên ngoài (Zalo/Telegram/FB)',
                'matches' => array_unique($matches[0]),
            ];
            $filtered = preg_replace($this->socialAppsPattern, ' [KÊNH NGOÀI BỊ CHẶN] ', $filtered);
        }

        // 4. Quét từ khóa ngân hàng & yêu cầu cọc tiền chung
        if (preg_match_all($this->bankingPattern, $filtered, $matches)) {
            $hasViolation = true;
            $violations[] = [
                'type' => 'banking_leak',
                'label' => 'Thông tin ngân hàng / Yêu cầu chuyển cọc',
                'matches' => array_unique($matches[0]),
            ];
        }

        // 5. Quét link liên kết ngoài
        if (preg_match_all($this->urlPattern, $filtered, $matches)) {
            $hasViolation = true;
            $violations[] = [
                'type' => 'url_leak',
                'label' => 'Đường dẫn liên kết ngoài',
                'matches' => array_unique($matches[0]),
            ];
            $filtered = preg_replace($this->urlPattern, ' [LIÊN KẾT BỊ ẨN] ', $filtered);
        }

        // Nếu có vi phạm, ghi nhận xử phạt nhẹ độ uy tín
        if ($hasViolation) {
            $sender->increment('violation_count');
            if ($sender->reputation_score > 20) {
                $sender->decrement('reputation_score', 2);
            }
        }

        // Chuẩn hóa khoảng trắng dư thừa
        $cleanFiltered = preg_replace('/\s+/', ' ', trim($filtered));

        return [
            'original' => $content,
            'filtered' => $cleanFiltered,
            'has_violation' => $hasViolation,
            'violations' => $violations,
            'warning_message' => $hasViolation
                ? '⚠️ CẢNH BÁO AN TOÀN: Hệ thống phát hiện tin nhắn có dấu hiệu giao dịch ngoài nền tảng hoặc yêu cầu chuyển tiền. Bạn vui lòng chỉ đến xem phòng trực tiếp và không chuyển cọc trước để tránh nguy cơ lừa đảo chiếm đoạt tài sản!'
                : null,
        ];
    }

    /**
     * Tìm tất cả các khoảng vị trí [start, end] trong chuỗi văn bản bị nhận diện là SĐT
     */
    public static function detectPhoneSpans(string $text): array
    {
        $spans = [];

        // 1. Quét regex cho các số dạng chữ số thông thường (kèm ký tự phân tách: khoảng trắng, dấu chấm, gạch ngang, v.v.)
        $digitRegex = '/(?<![\w\d])(?:\+?84|0)(?:[\s\.\-_*\/]*\d){9,10}(?![\w\d])/u';
        if (preg_match_all($digitRegex, $text, $matches, PREG_OFFSET_CAPTURE)) {
            foreach ($matches[0] as $m) {
                $raw = $m[0];
                $offset = $m[1];
                $clean = preg_replace('/[^\d]/', '', $raw);
                if (self::isValidPhoneDigits($clean)) {
                    $spans[] = [
                        'start' => $offset,
                        'end' => $offset + strlen($raw),
                        'raw' => $raw,
                        'digits' => $clean,
                    ];
                }
            }
        }

        // 2. Quét chữ 'o' hoặc 'O' được dùng thay thế số 0 (ví dụ: o845009975, O901234567, 09o1234567)
        $oRegex = '/(?<![\w\d])(?:[oO]|\+?84|0)(?:[\s\.\-_*\/]*[\doO]){9,10}(?![\w\d])/u';
        if (preg_match_all($oRegex, $text, $matches, PREG_OFFSET_CAPTURE)) {
            foreach ($matches[0] as $m) {
                $raw = $m[0];
                $offset = $m[1];
                $normalized = str_ireplace('o', '0', $raw);
                $clean = preg_replace('/[^\d]/', '', $normalized);
                if (self::isValidPhoneDigits($clean)) {
                    $spans[] = [
                        'start' => $offset,
                        'end' => $offset + strlen($raw),
                        'raw' => $raw,
                        'digits' => $clean,
                    ];
                }
            }
        }

        // 3. Quét giải mã số bằng chữ / số pha trộn chữ (như "0 tám 4 năm 00 9975", "không chín không tám...")
        $tokenSpans = self::detectWordNumberSpans($text);
        foreach ($tokenSpans as $s) {
            $spans[] = $s;
        }

        // 4. Hợp nhất các spans trùng nhau hoặc lồng nhau
        return self::mergeSpans($spans);
    }

    /**
     * Kiểm tra chuỗi chữ số có đúng định dạng SĐT Việt Nam hay không
     */
    private static function isValidPhoneDigits(string $digits): bool
    {
        // Bắt đầu bằng 84 (độ dài 11 ký tự): 843x, 845x, 847x, 848x, 849x, 842x
        if (str_starts_with($digits, '84') && strlen($digits) === 11) {
            $prefix = substr($digits, 2, 1);
            return in_array($prefix, ['3', '5', '7', '8', '9', '2']);
        }

        // Bắt đầu bằng 0 (độ dài 10 ký tự): 03x, 05x, 07x, 08x, 09x, 02x
        if (str_starts_with($digits, '0') && strlen($digits) === 10) {
            $prefix = substr($digits, 1, 1);
            return in_array($prefix, ['3', '5', '7', '8', '9', '2']);
        }

        // Số bàn cố định 11 số (024, 028...)
        if (str_starts_with($digits, '02') && strlen($digits) === 11) {
            return true;
        }

        return false;
    }

    /**
     * Thuật toán phân tích chuỗi hỗn hợp chữ cái và số để tìm cụm SĐT
     */
    private static function detectWordNumberSpans(string $text): array
    {
        preg_match_all('/[\p{L}\p{N}]+/u', $text, $matches, PREG_OFFSET_CAPTURE);
        if (empty($matches[0])) {
            return [];
        }

        $tokens = [];
        foreach ($matches[0] as $m) {
            $word = $m[0];
            $offset = $m[1];
            $len = strlen($word);
            $lower = mb_strtolower($word, 'UTF-8');

            $digits = null;
            if (ctype_digit($word)) {
                $digits = $word;
            } elseif (isset(self::$wordMap[$lower])) {
                $digits = self::$wordMap[$lower];
            } elseif (preg_match('/^[oO]+$/', $word)) {
                // Nhóm chữ o hoặc O (ví dụ: 'oo' -> '00')
                $digits = str_repeat('0', strlen($word));
            }

            $tokens[] = [
                'raw' => $word,
                'offset' => $offset,
                'len' => $len,
                'digits' => $digits,
            ];
        }

        $detected = [];
        $n = count($tokens);

        for ($i = 0; $i < $n; $i++) {
            if ($tokens[$i]['digits'] === null) {
                continue;
            }

            $accumDigits = '';
            $startOffset = $tokens[$i]['offset'];
            $endOffset = $tokens[$i]['offset'] + $tokens[$i]['len'];
            $lastOffset = $endOffset;

            for ($j = $i; $j < $n; $j++) {
                if ($tokens[$j]['digits'] === null) {
                    break;
                }

                if ($j > $i) {
                    $gap = $tokens[$j]['offset'] - $lastOffset;
                    $between = substr($text, $lastOffset, $gap);
                    // Nếu khoảng cách lớn hơn 8 ký tự hoặc chứa chữ cái/số thì không thuộc cùng một cụm SĐT
                    if ($gap > 8 || preg_match('/[\p{L}\p{N}]/u', $between)) {
                        break;
                    }
                }

                $accumDigits .= $tokens[$j]['digits'];
                $lastOffset = $tokens[$j]['offset'] + $tokens[$j]['len'];
                $endOffset = $lastOffset;

                if (self::isValidPhoneDigits($accumDigits)) {
                    $detected[] = [
                        'start' => $startOffset,
                        'end' => $endOffset,
                        'raw' => substr($text, $startOffset, $endOffset - $startOffset),
                        'digits' => $accumDigits,
                    ];
                }
            }
        }

        return $detected;
    }

    /**
     * Hợp nhất các span vị trí bị trùng hoặc giao nhau
     */
    private static function mergeSpans(array $spans): array
    {
        if (empty($spans)) {
            return [];
        }

        usort($spans, function ($a, $b) {
            if ($a['start'] === $b['start']) {
                return ($b['end'] - $b['start']) <=> ($a['end'] - $a['start']);
            }
            return $a['start'] <=> $b['start'];
        });

        $merged = [];
        $cur = $spans[0];

        for ($i = 1; $i < count($spans); $i++) {
            $next = $spans[$i];
            if ($next['start'] <= $cur['end']) {
                $cur['end'] = max($cur['end'], $next['end']);
                $cur['raw'] = $cur['raw'] . ' / ' . $next['raw'];
                $cur['digits'] = $cur['digits'] . ' / ' . $next['digits'];
            } else {
                $merged[] = $cur;
                $cur = $next;
            }
        }
        $merged[] = $cur;

        return $merged;
    }

    /**
     * Ghi nhật ký kiểm duyệt vào Audit Trail
     */
    public function logAudit(Message $message, array $violations, User $user): void
    {
        foreach ($violations as $v) {
            MessageAudit::create([
                'message_id' => $message->id,
                'user_id' => $user->id,
                'violation_type' => $v['type'],
                'detected_pattern' => implode(', ', (array) $v['matches']),
                'action_taken' => 'masked_and_warned',
            ]);
        }
    }
}