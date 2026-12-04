<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\MessageAudit;
use App\Models\Report;
use App\Models\RoomPost;
use App\Models\User;
use App\Services\SpamRiskScoringService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // 1. Quản trị viên
        $admin = User::updateOrCreate(['email' => 'admin@nhatrotot.test'], [
            'name' => 'Quản trị viên',
            'password' => 'password',
            'role' => 'admin',
            'is_admin' => true,
            'is_active' => true,
            'reputation_score' => 100,
            'wallet_balance' => 1000000.00,
        ]);

        // 2. Danh mục
        $categories = collect(['Cho thuê phòng trọ', 'Chung cư mini / Căn hộ', 'Tìm người ở ghép'])
            ->mapWithKeys(fn (string $name): array => [$name => Category::firstOrCreate(
                ['name' => $name],
                ['is_active' => true],
            )]);

        // 3. Người dùng mẫu (Chủ trọ & Người thuê)
        $users = collect([
            ['name' => 'Trần Văn Chủ Trọ', 'email' => 'chutro@nhatrotot.test', 'role' => 'landlord', 'reputation' => 95, 'wallet' => 500000],
            ['name' => 'Nguyễn Minh Anh', 'email' => 'minhanh@nhatrotot.test', 'role' => 'landlord', 'reputation' => 95, 'wallet' => 200000],
            ['name' => 'Trần Quốc Bảo', 'email' => 'quocbao@nhatrotot.test', 'role' => 'landlord', 'reputation' => 85, 'wallet' => 150000],
            ['name' => 'Lê Thu Hà', 'email' => 'thuha@nhatrotot.test', 'role' => 'landlord', 'reputation' => 90, 'wallet' => 300000],
            ['name' => 'Hoàng Văn Nam', 'email' => 'nguoithue@nhatrotot.test', 'role' => 'tenant', 'reputation' => 80, 'wallet' => 100000],
        ])->mapWithKeys(function (array $u): array {
            return [$u['email'] => User::updateOrCreate(
                ['email' => $u['email']],
                [
                    'name' => $u['name'],
                    'password' => 'password',
                    'role' => $u['role'],
                    'is_admin' => false,
                    'is_active' => true,
                    'reputation_score' => $u['reputation'],
                    'wallet_balance' => $u['wallet'],
                ],
            )];
        });

        // 4. Danh sách phòng trọ (kèm tọa độ GPS thực tế tại TP.HCM)
        $posts = [
            [
                'user' => 'chutro@nhatrotot.test',
                'category' => 'Cho thuê phòng trọ',
                'title' => 'Phòng trọ đầy đủ nội thất gần Đại học Bách Khoa',
                'description' => 'Phòng thoáng, có máy lạnh, máy giặt chung và chỗ để xe an toàn. Giờ giấc tự do, an ninh tốt.',
                'address' => '268 Lý Thường Kiệt, Phường 14, Quận 10, TP.HCM',
                'latitude' => 10.7721000,
                'longitude' => 106.6579000,
                'price' => 3500000,
                'area' => 25,
                'status' => 'approved',
                'availability' => 'available',
                'image' => 'tro1.jpg',
                'vip_level' => 3,
                'vip_expires_at' => now()->addDays(30),
            ],
            [
                'user' => 'chutro@nhatrotot.test',
                'category' => 'Chung cư mini / Căn hộ',
                'title' => 'Căn hộ mini ban công rộng gần Ngã Tư Hàng Xanh',
                'description' => 'Căn hộ có bếp riêng, ban công thoáng mát, thang máy và bảo vệ 24/7. Thích hợp sinh viên hoặc người đi làm.',
                'address' => 'Điện Biên Phủ, Phường 25, Quận Bình Thạnh, TP.HCM',
                'latitude' => 10.8016000,
                'longitude' => 106.7118000,
                'price' => 6500000,
                'area' => 42,
                'status' => 'approved',
                'availability' => 'available',
                'image' => 'photo1.png',
                'vip_level' => 2,
                'vip_expires_at' => now()->addDays(30),
            ],
            [
                'user' => 'quocbao@nhatrotot.test',
                'category' => 'Cho thuê phòng trọ',
                'title' => 'Phòng mới xây gần Làng Đại học Quốc Gia Thủ Đức',
                'description' => 'Khu trọ yên tĩnh, giờ giấc tự do, có camera an ninh, gần trạm xe buýt và các trường ĐH Khoa học Tự nhiên, Bách khoa cơ sở 2.',
                'address' => 'Khu phố 6, Linh Trung, TP. Thủ Đức, TP.HCM',
                'latitude' => 10.8700000,
                'longitude' => 106.8030000,
                'price' => 2800000,
                'area' => 20,
                'status' => 'approved',
                'availability' => 'available',
                'image' => 'tro2.jpg',
            ],
            [
                'user' => 'quocbao@nhatrotot.test',
                'category' => 'Tìm người ở ghép',
                'title' => 'Tìm bạn nữ ở ghép căn hộ 2 phòng ngủ Quận 7',
                'description' => 'Căn hộ sạch sẽ, view đẹp, ưu tiên người đi làm, chia sẻ chi phí điện nước minh bạch.',
                'address' => 'Nguyễn Thị Thập, Phường Tân Phú, Quận 7, TP.HCM',
                'latitude' => 10.7320000,
                'longitude' => 106.7150000,
                'price' => 2200000,
                'area' => 65,
                'status' => 'approved',
                'availability' => 'available',
                'image' => 'photo2.png',
            ],
            [
                'user' => 'thuha@nhatrotot.test',
                'category' => 'Chung cư mini / Căn hộ',
                'title' => 'Studio nội thất cơ bản gần ĐH Kinh Tế UEH Quận 3',
                'description' => 'Studio có cửa sổ lớn đón ánh sáng tự nhiên, khu dân cư văn minh và nhiều tiện ích xung quanh.',
                'address' => 'Nguyễn Đình Chiểu, Phường Võ Thị Sáu, Quận 3, TP.HCM',
                'latitude' => 10.7828000,
                'longitude' => 106.6961000,
                'price' => 5200000,
                'area' => 35,
                'status' => 'approved',
                'availability' => 'available',
                'image' => 'photo3.jpg',
            ],
            [
                'user' => 'thuha@nhatrotot.test',
                'category' => 'Cho thuê phòng trọ',
                'title' => 'Phòng trọ giá tốt gần sân bay Tân Sơn Nhất',
                'description' => 'Phòng có gác lửng đúc, lối đi riêng, camera an ninh, gần chợ Phạm Văn Hai.',
                'address' => 'Hoàng Văn Thụ, Phường 2, Quận Tân Bình, TP.HCM',
                'latitude' => 10.7990000,
                'longitude' => 106.6530000,
                'price' => 2400000,
                'area' => 18,
                'status' => 'approved',
                'availability' => 'available',
                'image' => 'photo4.jpg',
            ],
            // Bài đăng có dấu hiệu tin ảo / bẫy cọc để test Mô hình tính điểm rủi ro
            [
                'user' => 'quocbao@nhatrotot.test',
                'category' => 'Chung cư mini / Căn hộ',
                'title' => 'Căn hộ luxury Quận 1 siêu rẻ chuyển cọc trước giữ chỗ ngay',
                'description' => 'Căn hộ full nội thất cao cấp giá rẻ bất ngờ. Chuyển khoản gấp chuyển cọc trước giữ chỗ ngay hôm nay đang có nhiều người hỏi.',
                'address' => 'Đồng Khởi, Phường Bến Nghé, Quận 1, TP.HCM',
                'latitude' => 10.7750000,
                'longitude' => 106.7020000,
                'price' => 800000, // Giá rẻ bất thường cho 50m2 Q1
                'area' => 50,
                'status' => 'pending',
                'availability' => 'available',
                'image' => 'tro1.jpg',
            ],
        ];

        Storage::disk('public')->makeDirectory('room-posts');
        $riskService = new SpamRiskScoringService();
        $seededPosts = [];

        foreach ($posts as $postData) {
            $imagePath = 'room-posts/' . $postData['image'];
            $sourceImage = public_path('assets/img/' . $postData['image']);
            if (is_file($sourceImage) && !Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->put($imagePath, file_get_contents($sourceImage));
            }

            $post = RoomPost::updateOrCreate(
                ['title' => $postData['title']],
                [
                    'user_id' => $users[$postData['user']]->id,
                    'category_id' => $categories[$postData['category']]->id,
                    'description' => $postData['description'],
                    'address' => $postData['address'],
                    'latitude' => $postData['latitude'],
                    'longitude' => $postData['longitude'],
                    'price' => $postData['price'],
                    'area' => $postData['area'],
                    'status' => $postData['status'],
                    'availability' => $postData['availability'],
                    'image_path' => $imagePath,
                    'vip_level' => $postData['vip_level'] ?? 0,
                    'vip_expires_at' => $postData['vip_expires_at'] ?? null,
                    'pushed_at' => now(),
                ]
            );

            \App\Models\RoomPostImage::firstOrCreate(
                ['room_post_id' => $post->id, 'image_path' => $imagePath],
                ['is_primary' => true]
            );

            // Chạy thuật toán tính điểm rủi ro
            $riskService->calculateRisk($post);
            $seededPosts[] = $post;
        }

        // 5. Tạo báo cáo mẫu (Report) để kiểm tra tính năng Crowdsourced Reputation
        $suspiciousPost = end($seededPosts);
        Report::updateOrCreate(
            ['room_post_id' => $suspiciousPost->id, 'reason' => 'scam_deposit'],
            [
                'reporter_id' => $users['nguoithue@nhatrotot.test']->id,
                'description' => 'Chủ trọ yêu cầu mình chuyển khoản đặt cọc 500k trước khi cho xem phòng, nói rằng đang có người khác muốn thuê.',
                'reporter_reputation' => 80,
                'weight_applied' => 15,
                'status' => 'pending',
            ]
        );

        // Chạy lại thuật toán cho bài này để tính trọng số báo cáo
        $riskService->calculateRisk($suspiciousPost);

        // 6. Tạo hội thoại & Tin nhắn mẫu (kèm tin nhắn vi phạm bị che mờ và cảnh báo an toàn)
        $firstPost = $seededPosts[0];
        $tenantUser = $users['nguoithue@nhatrotot.test'];
        $landlordUser = $users['chutro@nhatrotot.test'];

        $conv = Conversation::updateOrCreate(
            ['tenant_id' => $tenantUser->id, 'landlord_id' => $landlordUser->id, 'room_post_id' => $firstPost->id],
            ['last_message_at' => now()]
        );

        // Tin nhắn 1: Bình thường
        Message::create([
            'conversation_id' => $conv->id,
            'sender_id' => $tenantUser->id,
            'original_content' => 'Chào anh Minh Anh, phòng trọ gần ĐH Bách Khoa này còn trống không ạ?',
            'filtered_content' => 'Chào anh Minh Anh, phòng trọ gần ĐH Bách Khoa này còn trống không ạ?',
            'has_violation' => false,
            'is_system_warning' => false,
        ]);

        // Tin nhắn 2: Chủ trọ trả lời có vi phạm số điện thoại & Zalo (bị che mờ tự động)
        $violationMsg = Message::create([
            'conversation_id' => $conv->id,
            'sender_id' => $landlordUser->id,
            'original_content' => 'Chào em, phòng còn nhé. Em kết bạn qua Zalo 0908123456 để anh gửi thêm ảnh và vị trí nhé.',
            'filtered_content' => 'Chào em, phòng còn nhé. Em kết bạn qua [KÊNH NGOÀI BỊ CHẶN] [SĐT ĐÃ BỊ ẨN ĐỂ BẢO VỆ GIAO DỊCH] để anh gửi thêm ảnh và vị trí nhé.',
            'has_violation' => true,
            'violation_types' => ['phone_leak', 'social_app_leak'],
            'is_system_warning' => false,
        ]);

        // Ghi Audit Trail
        MessageAudit::create([
            'message_id' => $violationMsg->id,
            'user_id' => $landlordUser->id,
            'violation_type' => 'phone_leak',
            'detected_pattern' => '0908123456',
            'action_taken' => 'masked_and_warned',
        ]);

        MessageAudit::create([
            'message_id' => $violationMsg->id,
            'user_id' => $landlordUser->id,
            'violation_type' => 'social_app_leak',
            'detected_pattern' => 'Zalo',
            'action_taken' => 'masked_and_warned',
        ]);

        // Tin nhắn 3: Cảnh báo an toàn hệ thống (In-chat Warning)
        Message::create([
            'conversation_id' => $conv->id,
            'sender_id' => $landlordUser->id,
            'original_content' => '⚠️ CẢNH BÁO AN TOÀN: Hệ thống phát hiện tin nhắn có dấu hiệu giao dịch ngoài nền tảng hoặc yêu cầu chuyển tiền. Bạn vui lòng chỉ đến xem phòng trực tiếp và không chuyển cọc trước để tránh nguy cơ lừa đảo chiếm đoạt tài sản!',
            'filtered_content' => '⚠️ CẢNH BÁO AN TOÀN: Hệ thống phát hiện tin nhắn có dấu hiệu giao dịch ngoài nền tảng hoặc yêu cầu chuyển tiền. Bạn vui lòng chỉ đến xem phòng trực tiếp và không chuyển cọc trước để tránh nguy cơ lừa đảo chiếm đoạt tài sản!',
            'has_violation' => false,
            'is_system_warning' => true,
        ]);

        // 7. Đồng bộ danh sách phòng trọ TP.HCM & Tạo đầy đủ bộ ảnh chi tiết (tối thiểu 4-5 ảnh thực tế)
        $this->call([
            HcmcRoomPostsSeeder::class,
        ]);
    }
}