<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class OtpService
{
    /**
     * Tạo mã OTP ngẫu nhiên 6 chữ số
     */
    public static function generateOtp(): string
    {
        return (string) random_int(100000, 999999);
    }

    /**
     * Gửi mã OTP xác thực đăng ký tài khoản qua Gmail
     */
    public static function sendRegistrationOtp(string $email, string $name, string $otp): array
    {
        return self::sendMail(
            toEmail: $email,
            toName: $name,
            subject: '[NhaTroTot] Mã OTP xác nhận đăng ký tài khoản của bạn',
            title: 'Xác thực tài khoản đăng ký',
            actionText: 'đăng ký tài khoản thành viên mới',
            otp: $otp
        );
    }

    /**
     * Gửi mã OTP đặt lại mật khẩu qua Gmail
     */
    public static function sendPasswordResetOtp(string $email, string $name, string $otp): array
    {
        return self::sendMail(
            toEmail: $email,
            toName: $name,
            subject: '[NhaTroTot] Mã OTP đặt lại mật khẩu của bạn',
            title: 'Yêu cầu đặt lại mật khẩu',
            actionText: 'yêu cầu khôi phục mật khẩu tài khoản',
            otp: $otp
        );
    }

    /**
     * Hàm dùng chung gửi email HTML
     */
    protected static function sendMail(string $toEmail, string $toName, string $subject, string $title, string $actionText, string $otp): array
    {
        $html = "
        <div style=\"background-color: #f8fafc; padding: 40px 15px; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;\">
            <div style=\"max-width: 520px; margin: 0 auto; background: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.06); border: 1px solid #e2e8f0;\">
                <div style=\"background: linear-gradient(135deg, #159a9c 0%, #002333 100%); padding: 32px 24px; text-align: center; color: #ffffff;\">
                    <h1 style=\"margin: 0; font-size: 26px; font-weight: 800; letter-spacing: 0.5px;\">NhaTro<span style=\"color: #4df3e6;\">Tot</span></h1>
                    <p style=\"margin: 6px 0 0; font-size: 13px; opacity: 0.85; color: #e2e8f0;\">Hệ Thống Tìm Kiếm & Đăng Tin Phòng Trọ Tốt Nhất</p>
                </div>
                <div style=\"padding: 32px 28px; color: #1e293b; line-height: 1.6;\">
                    <h2 style=\"margin: 0 0 16px; font-size: 20px; color: #0f172a; font-weight: 700;\">{$title}</h2>
                    <p style=\"margin: 0 0 14px; font-size: 15px;\">Xin chào <strong>{$toName}</strong>,</p>
                    <p style=\"margin: 0 0 20px; font-size: 14px; color: #475569;\">
                        Bạn đang thực hiện <strong>{$actionText}</strong> tại NhaTroTot. Dưới đây là mã xác thực OTP của bạn:
                    </p>
                    <div style=\"background: #f0fdfa; border: 2px dashed #159a9c; border-radius: 12px; padding: 20px; text-align: center; margin-bottom: 24px;\">
                        <div style=\"font-size: 38px; font-weight: 800; letter-spacing: 8px; color: #159a9c;\">
                            {$otp}
                        </div>
                        <div style=\"font-size: 13px; color: #64748b; margin-top: 8px;\">
                            Mã xác thực có hiệu lực trong vòng <strong>15 phút</strong>
                        </div>
                    </div>
                    <p style=\"margin: 0 0 10px; font-size: 13px; color: #64748b;\">
                        ⚠️ <strong>Lưu ý bảo mật:</strong> Tuyệt đối không chia sẻ mã này cho bất kỳ ai, kể cả nhân viên hỗ trợ của NhaTroTot.
                    </p>
                    <p style=\"margin: 0; font-size: 13px; color: #64748b;\">
                        Nếu bạn không thực hiện yêu cầu này, vui lòng bỏ qua email để giữ an toàn cho tài khoản.
                    </p>
                </div>
                <div style=\"background: #f1f5f9; padding: 18px 24px; text-align: center; font-size: 12px; color: #94a3b8; border-top: 1px solid #e2e8f0;\">
                    NhaTroTot &bull; Nền tảng kết nối phòng trọ hàng đầu TP.HCM<br>
                    Email: hotro@nhatrotot.vn &bull; Hotline: 1900 8888
                </div>
            </div>
        </div>";

        try {
            Mail::send([], [], function ($message) use ($toEmail, $toName, $subject, $html) {
                $message->to($toEmail, $toName)
                    ->subject($subject)
                    ->html($html);
            });

            return ['success' => true, 'error' => null];
        } catch (\Throwable $e) {
            Log::warning("Gửi OTP email đến {$toEmail} thất bại: " . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
}
