<?php

namespace Database\Seeders;

use App\Models\RoomPost;
use App\Models\RoomPostImage;
use App\Services\SpamRiskScoringService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class RoomPostImagesSeeder extends Seeder
{
    /**
     * Danh sách các file rác / không phải ảnh phòng trọ cần xóa bỏ hoàn toàn
     */
    protected array $junkNonRoomFiles = [
        'room-posts/AbAAgMysvJ4xhWzIfreCsdoWGXMiayhwX8AINAMh.png',
        'room-posts/A3h01kp190WP2yF28MfGuTJdahE70yhGn4ypZFtW.png',
        'room-posts/s3H95Qoqek2nu2hxfvOyaQROMskXalIxKSeqo6Pf.png',
        'room-posts/jBMQy6Zx1GFFTifu5XvfcURUzC5T6IycSTqBi0Nx.png',
        'room-posts/jptXNdNk4gMiSpeen6HZlDnXIYQOq9FGP4FZthrY.png',
        'room-posts/gRLOJz84rt7wESTmDMLrTlzOXKEBYN9sj0lfR92C.jpg',
    ];

    /**
     * 12 bộ ảnh phòng trọ thực tế chất lượng cao do người dùng tải về
     */
    protected array $realRoomSets = [
        1 => [
            'main' => ['src' => '1.webp', 'dst' => 'room_1_main.webp'],
            'subs' => [
                ['src' => '1.1.webp', 'dst' => 'room_1_sub1.webp', 'caption' => 'Phòng ngủ & Giường đệm'],
                ['src' => '1.2.webp', 'dst' => 'room_1_sub2.webp', 'caption' => 'Khu vực bếp & Tủ lạnh'],
                ['src' => '1.3.webp', 'dst' => 'room_1_sub3.webp', 'caption' => 'Nhà vệ sinh sạch sẽ khép kín'],
                ['src' => '1.4.webp', 'dst' => 'room_1_sub4.webp', 'caption' => 'Ban công & Cửa sổ thoáng mát'],
            ]
        ],
        2 => [
            'main' => ['src' => '2.webp', 'dst' => 'room_2_main.webp'],
            'subs' => [
                ['src' => '2.1.webp', 'dst' => 'room_2_sub1.webp', 'caption' => 'Góc làm việc & Học tập'],
                ['src' => '2.2.webp', 'dst' => 'room_2_sub2.webp', 'caption' => 'Nội thất & Tủ quần áo'],
                ['src' => '2.3.webp', 'dst' => 'room_2_sub3.webp', 'caption' => 'Khu vệ sinh riêng biệt'],
                ['src' => '2.4.webp', 'dst' => 'room_2_sub4.webp', 'caption' => 'Lối đi & Hành lang an ninh'],
            ]
        ],
        3 => [
            'main' => ['src' => '3.jpg', 'dst' => 'room_3_main.jpg'],
            'subs' => [
                ['src' => '3.1.webp', 'dst' => 'room_3_sub1.webp', 'caption' => 'Không gian phòng ngủ tiện nghi'],
                ['src' => '3.2.webp', 'dst' => 'room_3_sub2.webp', 'caption' => 'Kệ bếp nấu ăn riêng'],
                ['src' => '3.3.webp', 'dst' => 'room_3_sub3.webp', 'caption' => 'Toilet đầy đủ thiết bị'],
                ['src' => '3.4.webp', 'dst' => 'room_3_sub4.webp', 'caption' => 'Ánh sáng tự nhiên ban ngày'],
            ]
        ],
        4 => [
            'main' => ['src' => '4.webp', 'dst' => 'room_4_main.webp'],
            'subs' => [
                ['src' => '4.1.webp', 'dst' => 'room_4_sub1.webp', 'caption' => 'Gác lửng cao ráo kiên cố'],
                ['src' => '4.2.webp', 'dst' => 'room_4_sub2.webp', 'caption' => 'Tầng trệt phòng khách mini'],
                ['src' => '4.3.webp', 'dst' => 'room_4_sub3.webp', 'caption' => 'Bếp nấu gọn gàng'],
                ['src' => '4.4.webp', 'dst' => 'room_4_sub4.webp', 'caption' => 'Phòng tắm có vòi sen nóng lạnh'],
            ]
        ],
        5 => [
            'main' => ['src' => '5.webp', 'dst' => 'room_5_main.webp'],
            'subs' => [
                ['src' => '5.1.webp', 'dst' => 'room_5_sub1.webp', 'caption' => 'Phòng ngủ ấm cúng hiện đại'],
                ['src' => '5.2.webp', 'dst' => 'room_5_sub2.webp', 'caption' => 'Bàn làm việc & Máy lạnh mới'],
                ['src' => '5.3.webp', 'dst' => 'room_5_sub3.webp', 'caption' => 'Bếp từ & Bồn rửa inox'],
                ['src' => '5.4.webp', 'dst' => 'room_5_sub4.webp', 'caption' => 'WC ốp gạch men cao cấp'],
            ]
        ],
        6 => [
            'main' => ['src' => '6.jpg', 'dst' => 'room_6_main.jpg'],
            'subs' => [
                ['src' => '6.1.jpg', 'dst' => 'room_6_sub1.jpg', 'caption' => 'Toàn cảnh căn hộ mini'],
                ['src' => '6.2.jpg', 'dst' => 'room_6_sub2.jpg', 'caption' => 'Giường nệm & Đèn ngủ'],
                ['src' => '6.3.jpg', 'dst' => 'room_6_sub3.jpg', 'caption' => 'Bếp nấu rộng rãi'],
                ['src' => '6.4.jpg', 'dst' => 'room_6_sub4.jpg', 'caption' => 'Phòng tắm sang trọng'],
                ['src' => '6.5.jpg', 'dst' => 'room_6_sub5.jpg', 'caption' => 'View cửa sổ thoáng mát'],
            ]
        ],
        7 => [
            'main' => ['src' => '7.webp', 'dst' => 'room_7_main.webp'],
            'subs' => [
                ['src' => '7.1.webp', 'dst' => 'room_7_sub1.webp', 'caption' => 'Phòng ngủ thoáng sáng'],
                ['src' => '7.2.webp', 'dst' => 'room_7_sub2.webp', 'caption' => 'Góc bếp tiện dụng'],
                ['src' => '7.3.webp', 'dst' => 'room_7_sub3.webp', 'caption' => 'Nhà vệ sinh sạch sẽ'],
                ['src' => '7.4.webp', 'dst' => 'room_7_sub4.webp', 'caption' => 'Khu giặt phơi quần áo'],
            ]
        ],
        8 => [
            'main' => ['src' => '8.webp', 'dst' => 'room_8_main.webp'],
            'subs' => [
                ['src' => '8.1.webp', 'dst' => 'room_8_sub1.webp', 'caption' => 'Gác lửng ngủ riêng tư'],
                ['src' => '8.2.webp', 'dst' => 'room_8_sub2.webp', 'caption' => 'Không gian sinh hoạt chung'],
                ['src' => '8.3.webp', 'dst' => 'room_8_sub3.webp', 'caption' => 'Khu bếp riêng biệt'],
                ['src' => '8.4.webp', 'dst' => 'room_8_sub4.webp', 'caption' => 'Phòng tắm khép kín'],
                ['src' => '8.5.webp', 'dst' => 'room_8_sub5.webp', 'caption' => 'Cửa khóa vân tay an toàn'],
            ]
        ],
        9 => [
            'main' => ['src' => '9.jpg', 'dst' => 'room_9_main.jpg'],
            'subs' => [
                ['src' => '9.1.webp', 'dst' => 'room_9_sub1.webp', 'caption' => 'Phòng studio full nội thất'],
                ['src' => '9.2.webp', 'dst' => 'room_9_sub2.webp', 'caption' => 'Bàn làm việc cạnh ban công'],
                ['src' => '9.3.webp', 'dst' => 'room_9_sub3.webp', 'caption' => 'Khu bếp nấu hiện đại'],
                ['src' => '9.4.webp', 'dst' => 'room_9_sub4.webp', 'caption' => 'Nhà vệ sinh kính cao cấp'],
            ]
        ],
        10 => [
            'main' => ['src' => '10.webp', 'dst' => 'room_10_main.webp'],
            'subs' => [
                ['src' => '10.1.webp', 'dst' => 'room_10_sub1.webp', 'caption' => 'Phòng ngủ tone sáng tinh tế'],
                ['src' => '10.2.webp', 'dst' => 'room_10_sub2.webp', 'caption' => 'Tủ quần áo âm tường'],
                ['src' => '10.3.webp', 'dst' => 'room_10_sub3.webp', 'caption' => 'Bếp từ & Kệ chén đĩa'],
                ['src' => '10.4.webp', 'dst' => 'room_10_sub4.webp', 'caption' => 'WC riêng sạch đẹp'],
            ]
        ],
        11 => [
            'main' => ['src' => '11.jpg', 'dst' => 'room_11_main.jpg'],
            'subs' => [
                ['src' => 'images.jpg', 'dst' => 'room_11_sub1.jpg', 'caption' => 'Toàn cảnh căn phòng'],
                ['src' => 'images (1).jpg', 'dst' => 'room_11_sub2.jpg', 'caption' => 'Không gian nghỉ ngơi'],
                ['src' => 'images (2).jpg', 'dst' => 'room_11_sub3.jpg', 'caption' => 'Khu bếp nhỏ xinh'],
                ['src' => 'images (3).jpg', 'dst' => 'room_11_sub4.jpg', 'caption' => 'WC trang bị đầy đủ'],
            ]
        ],
        12 => [
            'main' => ['src' => 'images (4).jpg', 'dst' => 'room_12_main.jpg'],
            'subs' => [
                ['src' => 'images (5).jpg', 'dst' => 'room_12_sub1.jpg', 'caption' => 'Góc phòng thoáng mát'],
                ['src' => 'images (6).jpg', 'dst' => 'room_12_sub2.jpg', 'caption' => 'Khu vực nấu nướng'],
                ['src' => 'images (7).jpg', 'dst' => 'room_12_sub3.jpg', 'caption' => 'Nhà tắm khép kín sạch sẽ'],
            ]
        ],
    ];

    public function run(): void
    {
        $this->command?->info('1. Đang dọn dẹp các hình ảnh không phải phòng trọ (ảnh rác)...');

        // 1.1 Xóa các bản ghi ảnh rác
        RoomPostImage::whereIn('image_path', $this->junkNonRoomFiles)->delete();
        foreach ($this->junkNonRoomFiles as $junkFile) {
            RoomPostImage::where('image_path', 'like', '%' . basename($junkFile))->delete();
        }

        // 1.2 Xóa các file vật lý ảnh rác
        foreach ($this->junkNonRoomFiles as $junk) {
            $base = basename($junk);
            if (Storage::disk('public')->exists("room-posts/{$base}")) {
                Storage::disk('public')->delete("room-posts/{$base}");
            }
            $pubPath = public_path("storage/room-posts/{$base}");
            if (file_exists($pubPath)) {
                @unlink($pubPath);
            }
        }

        // 1.3 Sao chép các tệp ảnh thực tế mới từ thư mục hinh nếu có
        $srcDir = base_path('hinh');
        $destStorage = storage_path('app/public/room-posts');
        File::ensureDirectoryExists($destStorage);

        if (File::exists($srcDir)) {
            foreach ($this->realRoomSets as $set) {
                $mainSrc = $srcDir . '/' . $set['main']['src'];
                if (File::exists($mainSrc)) {
                    File::copy($mainSrc, $destStorage . '/' . $set['main']['dst']);
                }
                foreach ($set['subs'] as $sub) {
                    $subSrc = $srcDir . '/' . $sub['src'];
                    if (File::exists($subSrc)) {
                        File::copy($subSrc, $destStorage . '/' . $sub['dst']);
                    }
                }
            }
        }

        $this->command?->info('2. Đang gán 12 bộ ảnh phòng trọ thực tế mới cho toàn bộ bài đăng...');

        $posts = RoomPost::orderBy('id', 'desc')->get();
        $setKeys = array_keys($this->realRoomSets);
        $totalSets = count($setKeys);
        $riskService = new SpamRiskScoringService();

        foreach ($posts as $idx => $post) {
            $setKey = $setKeys[$idx % $totalSets];
            $setData = $this->realRoomSets[$setKey];

            $mainPath = 'room-posts/' . $setData['main']['dst'];
            $post->image_path = $mainPath;
            $post->save();

            // Xóa ảnh cũ
            RoomPostImage::where('room_post_id', $post->id)->delete();

            // Thêm ảnh chính
            RoomPostImage::create([
                'room_post_id' => $post->id,
                'image_path' => $mainPath,
                'is_primary' => true,
                'caption' => 'Ảnh tổng quan phòng trọ',
                'sort_order' => 0,
            ]);

            // Thêm các ảnh góc chụp chi tiết
            $order = 1;
            foreach ($setData['subs'] as $sub) {
                RoomPostImage::create([
                    'room_post_id' => $post->id,
                    'image_path' => 'room-posts/' . $sub['dst'],
                    'is_primary' => false,
                    'caption' => $sub['caption'],
                    'sort_order' => $order++,
                ]);
            }

            // Tính toán lại điểm an toàn rủi ro (đủ ảnh => rủi ro thấp)
            $risk = $riskService->evaluatePost($post);
            $post->update([
                'risk_score' => $risk['risk_score'],
                'risk_factors' => $risk['factors'],
            ]);
        }

        $this->command?->info('Hoàn tất cập nhật hình ảnh phòng trọ thực tế cho ' . $posts->count() . ' bài đăng.');
    }
}
