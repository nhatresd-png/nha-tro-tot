<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EnrichDescriptionsSeeder extends Seeder
{
    public function run(): void
    {
        $posts = DB::table('room_posts')->get();

        foreach ($posts as $post) {
            // Nếu bài đăng đã có mô tả dài đầy đủ thì bỏ qua
            if (mb_strlen($post->description ?? '') >= 250) {
                continue;
            }

            $priceNum = (float)$post->price;
            $priceFmt = number_format($priceNum, 0, ',', '.') . 'đ/tháng';
            $deposit = number_format($priceNum, 0, ',', '.') . 'đ (1 tháng)';
            $area = $post->area ? $post->area . ' m²' : '24 m²';
            $district = $post->district ?: 'TP.HCM';
            $address = $post->address;
            $title = $post->title;

            // Xây dựng mô tả chi tiết chuẩn chuyên nghiệp
            $desc = "🌟 TỔNG QUAN & KHÔNG GIAN PHÒNG:\n"
                  . "- Diện tích sử dụng rộng rãi: {$area}, thiết kế hiện đại, vuông vắn, không gian sống thoáng mát, sạch sẽ.\n"
                  . "- Trang bị đầy đủ tiện nghi thiết yếu: Máy lạnh Inverter tiết kiệm điện, toilet/WC riêng khép kín trong phòng, kệ bếp nấu ăn có bồn rửa chén chống ám mùi.\n"
                  . "- Có gác lửng đúc cao ráo không đụng đầu, sàn gác và sàn nhà ốp gạch men cao cấp sáng bóng.\n"
                  . "- Cửa sổ lớn đón gió và ánh sáng tự nhiên, không gian lúc nào cũng thông thoáng.\n\n"
                  . "📍 VỊ TRÍ ĐẮC ĐỊA & KẾT NỐI KHU VỰC:\n"
                  . "- Tọa lạc tại: {$address}.\n"
                  . "- Khu vực sầm uất thuộc {$district}, giao thông thuận lợi, dễ dàng di chuyển sang các quận lân cận và trung tâm thành phố.\n"
                  . "- Xung quanh bán kính 500m đầy đủ tiện ích: Chợ dân sinh, siêu thị mini (WinMart, Bách Hóa Xanh), cửa hàng tiện lợi 24/7, trạm xe buýt, hiệu thuốc và nhiều quán ăn ngon giá sinh viên.\n\n"
                  . "💡 BẢNG CHI PHÍ DỊCH VỤ MINH BẠCH:\n"
                  . "• Giá thuê phòng: {$priceFmt}\n"
                  . "• Tiền cọc: {$deposit}\n"
                  . "• Tiền điện: 3.500đ / kWh (đồng hồ điện riêng từng phòng, minh bạch)\n"
                  . "• Tiền nước: 20.000đ / m³ (nước máy thủy cục sạch sẽ)\n"
                  . "• Internet / Wifi: Tốc độ cao, phủ sóng từng tầng (Miễn phí)\n"
                  . "• Chỗ để xe máy: Miễn phí tại tầng trệt, có camera giám sát\n"
                  . "• Phí vệ sinh & rác: 30.000đ / phòng / tháng\n\n"
                  . "🔒 AN NINH & NỘI QUY TÒA NHÀ:\n"
                  . "- Giờ giấc hoàn toàn tự do 24/7, bạn bè người thân đến chơi thoải mái.\n"
                  . "- Không chung chủ nhà, ra vào tự do bằng khóa vân tay bảo mật cao.\n"
                  . "- Hệ thống camera giám sát an ninh 24/24 từ cổng chính đến các tầng.\n"
                  . "- Môi trường sống văn minh, yên tĩnh, người thuê chủ yếu là sinh viên và nhân viên văn phòng có học thức.";

            DB::table('room_posts')->where('id', $post->id)->update([
                'description' => $desc,
                'updated_at' => now(),
            ]);
        }
    }
}
