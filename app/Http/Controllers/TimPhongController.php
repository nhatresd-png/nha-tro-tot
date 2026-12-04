<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\RoomPost;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class TimPhongController extends Controller
{
    /**
     * Danh sách các địa điểm/cụm trường đại học phổ biến tại TP.HCM (phục vụ tìm kiếm nhanh)
     */
    public static array $landmarks = [
        'dh_bach_khoa' => ['name' => 'ĐH Bách Khoa TP.HCM (Q.10)', 'lat' => 10.7721, 'lng' => 106.6579, 'aliases' => ['bk', 'bách khoa', 'bach khoa', 'đh bách khoa', 'dai hoc bach khoa']],
        'dh_quoc_gia' => ['name' => 'Làng ĐH Quốc Gia (TP. Thủ Đức)', 'lat' => 10.8700, 'lng' => 106.8030, 'aliases' => ['làng đh', 'lang dai hoc', 'đhqg', 'dhqg', 'khu đô thị đhqg']],
        'dh_kinh_te' => ['name' => 'ĐH Kinh Tế UEH (Q.3)', 'lat' => 10.7828, 'lng' => 106.6961, 'aliases' => ['ueh', 'kinh te', 'kinh tế', 'đh kinh tế', 'dai hoc kinh te']],
        'hang_xanh' => ['name' => 'Ngã Tư Hàng Xanh (Bình Thạnh)', 'lat' => 10.8016, 'lng' => 106.7118, 'aliases' => ['hàng xanh', 'hang xanh', 'ngã tư hàng xanh']],
        'cho_ben_thanh' => ['name' => 'Chợ Bến Thành (Quận 1)', 'lat' => 10.7725, 'lng' => 106.6980, 'aliases' => ['bến thành', 'ben thanh', 'chợ bến thành']],
        'dh_su_pham_kt' => ['name' => 'ĐH Sư Phạm Kỹ Thuật (Thủ Đức)', 'lat' => 10.8510, 'lng' => 106.7720, 'aliases' => ['hcmute', 'ute', 'sư phạm kỹ thuật', 'su pham ky thuat']],
        'dh_cong_nghiep' => ['name' => 'ĐH Công Nghiệp IUH (Gò Vấp)', 'lat' => 10.8222, 'lng' => 106.6875, 'aliases' => ['iuh', 'công nghiệp', 'cong nghiep', 'đh công nghiệp']],
        'dh_ton_duc_thang' => ['name' => 'ĐH Tôn Đức Thắng (Quận 7)', 'lat' => 10.7325, 'lng' => 106.6992, 'aliases' => ['tdtu', 'tôn đức thắng', 'ton duc thang']],
        'dh_khtn' => ['name' => 'ĐH Khoa Học Tự Nhiên (Quận 5)', 'lat' => 10.7628, 'lng' => 106.6825, 'aliases' => ['khtn', 'khoa học tự nhiên', 'khoa hoc tu nhien']],
        'dh_hutech' => ['name' => 'ĐH Hutech (Bình Thạnh)', 'lat' => 10.8013, 'lng' => 106.7145, 'aliases' => ['hutech', 'hutech d2', 'công nghệ tp.hcm']],
        'tan_son_nhat' => ['name' => 'Sân bay Tân Sơn Nhất (Tân Bình)', 'lat' => 10.8185, 'lng' => 106.6588, 'aliases' => ['tsn', 'sân bay', 'san bay', 'tân sơn nhất']],
        'aeon_tan_phu' => ['name' => 'Aeon Mall Tân Phú', 'lat' => 10.8011, 'lng' => 106.6166, 'aliases' => ['aeon tân phú', 'aeon tan phu', 'aeon mall']],
        'cd_cntt_itc' => ['name' => 'CĐ Công nghệ Thông tin TP.HCM (12 Trịnh Đình Thảo, Q.Tân Phú)', 'lat' => 10.77472, 'lng' => 106.63439, 'aliases' => ['itc', '12 trịnh đình thảo', '12 trinh dinh thao', 'cđ cntt', 'cao đẳng cntt']],
    ];

    /**
     * Danh sách đường phố trọng điểm TP.HCM định vị tức thì (< 1ms)
     */
    public static array $popularStreets = [
        // Tân Phú
        '12 trịnh đình thảo' => ['lat' => 10.77472, 'lng' => 106.63439, 'name' => 'Số 12 Trịnh Đình Thảo (CĐ Công nghệ Thông tin ITC), Quận Tân Phú, TP.HCM'],
        '12 trinh dinh thao' => ['lat' => 10.77472, 'lng' => 106.63439, 'name' => 'Số 12 Trịnh Đình Thảo (CĐ Công nghệ Thông tin ITC), Quận Tân Phú, TP.HCM'],
        'trịnh đình thảo' => ['lat' => 10.7748, 'lng' => 106.6357, 'name' => 'Đường Trịnh Đình Thảo, Quận Tân Phú, TP.HCM'],
        'trinh dinh thao' => ['lat' => 10.7748, 'lng' => 106.6357, 'name' => 'Đường Trịnh Đình Thảo, Quận Tân Phú, TP.HCM'],
        'lũy bán bích' => ['lat' => 10.7750, 'lng' => 106.6380, 'name' => 'Đường Lũy Bán Bích, Quận Tân Phú, TP.HCM'],
        'luy ban bich' => ['lat' => 10.7750, 'lng' => 106.6380, 'name' => 'Đường Lũy Bán Bích, Quận Tân Phú, TP.HCM'],
        'thoại ngọc hầu' => ['lat' => 10.7725, 'lng' => 106.6350, 'name' => 'Đường Thoại Ngọc Hầu, Quận Tân Phú, TP.HCM'],
        'thoai ngoc hau' => ['lat' => 10.7725, 'lng' => 106.6350, 'name' => 'Đường Thoại Ngọc Hầu, Quận Tân Phú, TP.HCM'],
        'hòa bình' => ['lat' => 10.7700, 'lng' => 106.6370, 'name' => 'Đường Hòa Bình, Quận Tân Phú, TP.HCM'],
        'hoa binh' => ['lat' => 10.7700, 'lng' => 106.6370, 'name' => 'Đường Hòa Bình, Quận Tân Phú, TP.HCM'],
        'tân hương' => ['lat' => 10.7850, 'lng' => 106.6230, 'name' => 'Đường Tân Hương, Quận Tân Phú, TP.HCM'],
        'tan huong' => ['lat' => 10.7850, 'lng' => 106.6230, 'name' => 'Đường Tân Hương, Quận Tân Phú, TP.HCM'],
        'tân kỳ tân quý' => ['lat' => 10.8030, 'lng' => 106.6210, 'name' => 'Đường Tân Kỳ Tân Quý, Quận Tân Phú, TP.HCM'],
        'tan ky tan quy' => ['lat' => 10.8030, 'lng' => 106.6210, 'name' => 'Đường Tân Kỳ Tân Quý, Quận Tân Phú, TP.HCM'],
        'lê trọng tấn' => ['lat' => 10.8080, 'lng' => 106.6250, 'name' => 'Đường Lê Trọng Tấn, Quận Tân Phú, TP.HCM'],
        'le trong tan' => ['lat' => 10.8080, 'lng' => 106.6250, 'name' => 'Đường Lê Trọng Tấn, Quận Tân Phú, TP.HCM'],
        'vườn lài' => ['lat' => 10.7800, 'lng' => 106.6270, 'name' => 'Đường Vườn Lài, Quận Tân Phú, TP.HCM'],
        'vuon lai' => ['lat' => 10.7800, 'lng' => 106.6270, 'name' => 'Đường Vườn Lài, Quận Tân Phú, TP.HCM'],
        'gò dầu' => ['lat' => 10.7930, 'lng' => 106.6250, 'name' => 'Đường Gò Dầu, Quận Tân Phú, TP.HCM'],
        'go dau' => ['lat' => 10.7930, 'lng' => 106.6250, 'name' => 'Đường Gò Dầu, Quận Tân Phú, TP.HCM'],
        'độc lập' => ['lat' => 10.7880, 'lng' => 106.6320, 'name' => 'Đường Độc Lập, Quận Tân Phú, TP.HCM'],
        'doc lap' => ['lat' => 10.7880, 'lng' => 106.6320, 'name' => 'Đường Độc Lập, Quận Tân Phú, TP.HCM'],
        'kênh tân hóa' => ['lat' => 10.7670, 'lng' => 106.6380, 'name' => 'Đường Kênh Tân Hóa, Tân Phú, TP.HCM'],
        'kenh tan hoa' => ['lat' => 10.7670, 'lng' => 106.6380, 'name' => 'Đường Kênh Tân Hóa, Tân Phú, TP.HCM'],
        'âu cơ' => ['lat' => 10.7790, 'lng' => 106.6450, 'name' => 'Đường Âu Cơ, Tân Bình / Tân Phú, TP.HCM'],
        'au co' => ['lat' => 10.7790, 'lng' => 106.6450, 'name' => 'Đường Âu Cơ, Tân Bình / Tân Phú, TP.HCM'],

        // Tân Bình
        'cộng hòa' => ['lat' => 10.8009, 'lng' => 106.6405, 'name' => 'Đường Cộng Hòa, Quận Tân Bình, TP.HCM'],
        'cong hoa' => ['lat' => 10.8009, 'lng' => 106.6405, 'name' => 'Đường Cộng Hòa, Quận Tân Bình, TP.HCM'],
        'trường chinh' => ['lat' => 10.8000, 'lng' => 106.6450, 'name' => 'Đường Trường Chinh, Quận Tân Bình, TP.HCM'],
        'truong chinh' => ['lat' => 10.8000, 'lng' => 106.6450, 'name' => 'Đường Trường Chinh, Quận Tân Bình, TP.HCM'],
        'hoàng văn thụ' => ['lat' => 10.7990, 'lng' => 106.6530, 'name' => 'Đường Hoàng Văn Thụ, Quận Tân Bình, TP.HCM'],
        'hoang van thu' => ['lat' => 10.7990, 'lng' => 106.6530, 'name' => 'Đường Hoàng Văn Thụ, Quận Tân Bình, TP.HCM'],
        'lê văn sỹ' => ['lat' => 10.7910, 'lng' => 106.6660, 'name' => 'Đường Lê Văn Sỹ, Quận 3 / Tân Bình, TP.HCM'],
        'le van sy' => ['lat' => 10.7910, 'lng' => 106.6660, 'name' => 'Đường Lê Văn Sỹ, Quận 3 / Tân Bình, TP.HCM'],
        'bảy hiền' => ['lat' => 10.7890, 'lng' => 106.6520, 'name' => 'Ngã tư Bảy Hiền, Quận Tân Bình, TP.HCM'],
        'bay hien' => ['lat' => 10.7890, 'lng' => 106.6520, 'name' => 'Ngã tư Bảy Hiền, Quận Tân Bình, TP.HCM'],
        'phổ quang' => ['lat' => 10.8070, 'lng' => 106.6660, 'name' => 'Đường Phổ Quang, Quận Tân Bình, TP.HCM'],
        'pho quang' => ['lat' => 10.8070, 'lng' => 106.6660, 'name' => 'Đường Phổ Quang, Quận Tân Bình, TP.HCM'],

        // Quận 10
        'lý thường kiệt' => ['lat' => 10.7721, 'lng' => 106.6579, 'name' => 'Đường Lý Thường Kiệt, Quận 10, TP.HCM'],
        'ly thuong kiet' => ['lat' => 10.7721, 'lng' => 106.6579, 'name' => 'Đường Lý Thường Kiệt, Quận 10, TP.HCM'],
        'sư vạn hạnh' => ['lat' => 10.7712, 'lng' => 106.6690, 'name' => 'Đường Sư Vạn Hạnh, Quận 10, TP.HCM'],
        'su van hanh' => ['lat' => 10.7712, 'lng' => 106.6690, 'name' => 'Đường Sư Vạn Hạnh, Quận 10, TP.HCM'],
        'tô hiến thành' => ['lat' => 10.7760, 'lng' => 106.6640, 'name' => 'Đường Tô Hiến Thành, Quận 10, TP.HCM'],
        'to hien thanh' => ['lat' => 10.7760, 'lng' => 106.6640, 'name' => 'Đường Tô Hiến Thành, Quận 10, TP.HCM'],
        'thành thái' => ['lat' => 10.7730, 'lng' => 106.6600, 'name' => 'Đường Thành Thái, Quận 10, TP.HCM'],
        'thanh thai' => ['lat' => 10.7730, 'lng' => 106.6600, 'name' => 'Đường Thành Thái, Quận 10, TP.HCM'],
        '3 tháng 2' => ['lat' => 10.7710, 'lng' => 106.6710, 'name' => 'Đường 3 Tháng 2, Quận 10, TP.HCM'],
        'ba tháng hai' => ['lat' => 10.7710, 'lng' => 106.6710, 'name' => 'Đường 3 Tháng 2, Quận 10, TP.HCM'],
        'ba thang hai' => ['lat' => 10.7710, 'lng' => 106.6710, 'name' => 'Đường 3 Tháng 2, Quận 10, TP.HCM'],
        'cách mạng tháng 8' => ['lat' => 10.7780, 'lng' => 106.6730, 'name' => 'Đường Cách Mạng Tháng Tám, Quận 10 / Tân Bình, TP.HCM'],
        'cach mang thang 8' => ['lat' => 10.7780, 'lng' => 106.6730, 'name' => 'Đường Cách Mạng Tháng Tám, Quận 10 / Tân Bình, TP.HCM'],
        'cmt8' => ['lat' => 10.7780, 'lng' => 106.6730, 'name' => 'Đường Cách Mạng Tháng Tám, TP.HCM'],
        'nguyễn tri phương' => ['lat' => 10.7640, 'lng' => 106.6670, 'name' => 'Đường Nguyễn Tri Phương, Quận 10, TP.HCM'],
        'nguyen tri phuong' => ['lat' => 10.7640, 'lng' => 106.6670, 'name' => 'Đường Nguyễn Tri Phương, Quận 10, TP.HCM'],

        // Bình Thạnh
        'điện biên phủ' => ['lat' => 10.8016, 'lng' => 106.7118, 'name' => 'Đường Điện Biên Phủ, Quận Bình Thạnh, TP.HCM'],
        'dien bien phu' => ['lat' => 10.8016, 'lng' => 106.7118, 'name' => 'Đường Điện Biên Phủ, Quận Bình Thạnh, TP.HCM'],
        'xô viết nghệ tĩnh' => ['lat' => 10.8026, 'lng' => 106.7118, 'name' => 'Đường Xô Viết Nghệ Tĩnh, Quận Bình Thạnh, TP.HCM'],
        'xo viet nghe tinh' => ['lat' => 10.8026, 'lng' => 106.7118, 'name' => 'Đường Xô Viết Nghệ Tĩnh, Quận Bình Thạnh, TP.HCM'],
        'nguyễn gia trí' => ['lat' => 10.8032, 'lng' => 106.7163, 'name' => 'Đường Nguyễn Gia Trí (D2), Quận Bình Thạnh, TP.HCM'],
        'nguyen gia tri' => ['lat' => 10.8032, 'lng' => 106.7163, 'name' => 'Đường Nguyễn Gia Trí (D2), Quận Bình Thạnh, TP.HCM'],
        'd2' => ['lat' => 10.8032, 'lng' => 106.7163, 'name' => 'Đường D2 (Nguyễn Gia Trí), Quận Bình Thạnh, TP.HCM'],
        'đường d2' => ['lat' => 10.8032, 'lng' => 106.7163, 'name' => 'Đường D2 (Nguyễn Gia Trí), Quận Bình Thạnh, TP.HCM'],
        'bạch đằng' => ['lat' => 10.8030, 'lng' => 106.7020, 'name' => 'Đường Bạch Đằng, Quận Bình Thạnh, TP.HCM'],
        'bach dang' => ['lat' => 10.8030, 'lng' => 106.7020, 'name' => 'Đường Bạch Đằng, Quận Bình Thạnh, TP.HCM'],
        'đinh bộ lĩnh' => ['lat' => 10.8100, 'lng' => 106.7110, 'name' => 'Đường Đinh Bộ Lĩnh, Quận Bình Thạnh, TP.HCM'],
        'dinh bo linh' => ['lat' => 10.8100, 'lng' => 106.7110, 'name' => 'Đường Đinh Bộ Lĩnh, Quận Bình Thạnh, TP.HCM'],
        'ung văn khiêm' => ['lat' => 10.8080, 'lng' => 106.7200, 'name' => 'Đường Ung Văn Khiêm, Quận Bình Thạnh, TP.HCM'],
        'ung van khiem' => ['lat' => 10.8080, 'lng' => 106.7200, 'name' => 'Đường Ung Văn Khiêm, Quận Bình Thạnh, TP.HCM'],
        'nơ trang long' => ['lat' => 10.8150, 'lng' => 106.6970, 'name' => 'Đường Nơ Trang Long, Quận Bình Thạnh, TP.HCM'],
        'no trang long' => ['lat' => 10.8150, 'lng' => 106.6970, 'name' => 'Đường Nơ Trang Long, Quận Bình Thạnh, TP.HCM'],
        'nguyễn xí' => ['lat' => 10.8134, 'lng' => 106.7103, 'name' => 'Đường Nguyễn Xí, Quận Bình Thạnh, TP.HCM'],
        'nguyen xi' => ['lat' => 10.8134, 'lng' => 106.7103, 'name' => 'Đường Nguyễn Xí, Quận Bình Thạnh, TP.HCM'],

        // Gò Vấp
        'quang trung' => ['lat' => 10.8350, 'lng' => 106.6650, 'name' => 'Đường Quang Trung, Quận Gò Vấp, TP.HCM'],
        'nguyễn oanh' => ['lat' => 10.8380, 'lng' => 106.6780, 'name' => 'Đường Nguyễn Oanh, Quận Gò Vấp, TP.HCM'],
        'nguyen oanh' => ['lat' => 10.8380, 'lng' => 106.6780, 'name' => 'Đường Nguyễn Oanh, Quận Gò Vấp, TP.HCM'],
        'nguyễn văn lượng' => ['lat' => 10.8400, 'lng' => 106.6740, 'name' => 'Đường Nguyễn Văn Lượng, Quận Gò Vấp, TP.HCM'],
        'nguyen van luong' => ['lat' => 10.8400, 'lng' => 106.6740, 'name' => 'Đường Nguyễn Văn Lượng, Quận Gò Vấp, TP.HCM'],
        'phan văn trị' => ['lat' => 10.8262, 'lng' => 106.6871, 'name' => 'Đường Phan Văn Trị, Quận Gò Vấp, TP.HCM'],
        'phan van tri' => ['lat' => 10.8262, 'lng' => 106.6871, 'name' => 'Đường Phan Văn Trị, Quận Gò Vấp, TP.HCM'],
        'lê đức thọ' => ['lat' => 10.8390, 'lng' => 106.6830, 'name' => 'Đường Lê Đức Thọ, Quận Gò Vấp, TP.HCM'],
        'le duc tho' => ['lat' => 10.8390, 'lng' => 106.6830, 'name' => 'Đường Lê Đức Thọ, Quận Gò Vấp, TP.HCM'],
        'thống nhất' => ['lat' => 10.8420, 'lng' => 106.6690, 'name' => 'Đường Thống Nhất, Quận Gò Vấp, TP.HCM'],
        'thong nhat' => ['lat' => 10.8420, 'lng' => 106.6690, 'name' => 'Đường Thống Nhất, Quận Gò Vấp, TP.HCM'],

        // Thủ Đức / Q9
        'võ văn ngân' => ['lat' => 10.8500, 'lng' => 106.7660, 'name' => 'Đường Võ Văn Ngân, TP. Thủ Đức, TP.HCM'],
        'vo van ngan' => ['lat' => 10.8500, 'lng' => 106.7660, 'name' => 'Đường Võ Văn Ngân, TP. Thủ Đức, TP.HCM'],
        'kha vạn cân' => ['lat' => 10.8540, 'lng' => 106.7580, 'name' => 'Đường Kha Vạn Cân, TP. Thủ Đức, TP.HCM'],
        'kha van can' => ['lat' => 10.8540, 'lng' => 106.7580, 'name' => 'Đường Kha Vạn Cân, TP. Thủ Đức, TP.HCM'],
        'đặng văn bi' => ['lat' => 10.8450, 'lng' => 106.7670, 'name' => 'Đường Đặng Văn Bi, TP. Thủ Đức, TP.HCM'],
        'dang van bi' => ['lat' => 10.8450, 'lng' => 106.7670, 'name' => 'Đường Đặng Văn Bi, TP. Thủ Đức, TP.HCM'],
        'đỗ xuân hợp' => ['lat' => 10.8120, 'lng' => 106.7790, 'name' => 'Đường Đỗ Xuân Hợp, TP. Thủ Đức, TP.HCM'],
        'do xuan hop' => ['lat' => 10.8120, 'lng' => 106.7790, 'name' => 'Đường Đỗ Xuân Hợp, TP. Thủ Đức, TP.HCM'],
        'lê văn việt' => ['lat' => 10.8460, 'lng' => 106.7820, 'name' => 'Đường Lê Văn Việt, TP. Thủ Đức, TP.HCM'],
        'le van viet' => ['lat' => 10.8460, 'lng' => 106.7820, 'name' => 'Đường Lê Văn Việt, TP. Thủ Đức, TP.HCM'],

        // Quận 7 / Phú Nhuận / Q3 / Q1 / Q8 / Bình Tân
        'nguyễn thị thập' => ['lat' => 10.7380, 'lng' => 106.7090, 'name' => 'Đường Nguyễn Thị Thập, Quận 7, TP.HCM'],
        'nguyen thi thap' => ['lat' => 10.7380, 'lng' => 106.7090, 'name' => 'Đường Nguyễn Thị Thập, Quận 7, TP.HCM'],
        'huỳnh tấn phát' => ['lat' => 10.7440, 'lng' => 106.7290, 'name' => 'Đường Huỳnh Tấn Phát, Quận 7, TP.HCM'],
        'huynh tan phat' => ['lat' => 10.7440, 'lng' => 106.7290, 'name' => 'Đường Huỳnh Tấn Phát, Quận 7, TP.HCM'],
        'nguyễn hữu thọ' => ['lat' => 10.7350, 'lng' => 106.7000, 'name' => 'Đường Nguyễn Hữu Thọ, Quận 7, TP.HCM'],
        'nguyen huu tho' => ['lat' => 10.7350, 'lng' => 106.7000, 'name' => 'Đường Nguyễn Hữu Thọ, Quận 7, TP.HCM'],
        'nguyễn văn linh' => ['lat' => 10.7300, 'lng' => 106.7050, 'name' => 'Đường Nguyễn Văn Linh, Quận 7, TP.HCM'],
        'nguyen van linh' => ['lat' => 10.7300, 'lng' => 106.7050, 'name' => 'Đường Nguyễn Văn Linh, Quận 7, TP.HCM'],
        'phan xích long' => ['lat' => 10.7995, 'lng' => 106.6879, 'name' => 'Đường Phan Xích Long, Quận Phú Nhuận, TP.HCM'],
        'phan xich long' => ['lat' => 10.7995, 'lng' => 106.6879, 'name' => 'Đường Phan Xích Long, Quận Phú Nhuận, TP.HCM'],
        'cao thắng' => ['lat' => 10.7690, 'lng' => 106.6815, 'name' => 'Đường Cao Thắng, Quận 3, TP.HCM'],
        'cao thang' => ['lat' => 10.7690, 'lng' => 106.6815, 'name' => 'Đường Cao Thắng, Quận 3, TP.HCM'],
        'phạm thế hiển' => ['lat' => 10.7401, 'lng' => 106.6742, 'name' => 'Đường Phạm Thế Hiển, Quận 8, TP.HCM'],
        'pham the hien' => ['lat' => 10.7401, 'lng' => 106.6742, 'name' => 'Đường Phạm Thế Hiển, Quận 8, TP.HCM'],
        'kinh dương vương' => ['lat' => 10.7402, 'lng' => 106.6262, 'name' => 'Đường Kinh Dương Vương, Quận Bình Tân, TP.HCM'],
        'kinh duong vuong' => ['lat' => 10.7402, 'lng' => 106.6262, 'name' => 'Đường Kinh Dương Vương, Quận Bình Tân, TP.HCM'],
    ];

    public function index(Request $request): View
    {
        $lat = $request->filled('lat') ? (float) $request->input('lat') : null;
        $lng = $request->filled('lng') ? (float) $request->input('lng') : null;
        $radius = (float) $request->input('radius', 5.0); // Mặc định 5km
        $landmarkKey = $request->string('landmark')->toString();
        $currentLocationName = null;

        // Nếu người dùng chọn "Vị trí hiện tại của tôi" hoặc có cờ locate=1
        if (($landmarkKey === 'current_location' && ($lat === null || $lng === null)) || ($request->boolean('locate') && $lat === null && $lng === null)) {
            $currentLoc = $this->resolveCurrentLocation();
            $lat = $currentLoc['lat'];
            $lng = $currentLoc['lng'];
            $currentLocationName = $currentLoc['name'];
            $landmarkKey = 'current_location';
        } elseif ($landmarkKey === 'current_location') {
            $currentLocationName = 'Vị trí hiện tại của tôi';
        } elseif ($landmarkKey && isset(self::$landmarks[$landmarkKey])) {
            $lat = self::$landmarks[$landmarkKey]['lat'];
            $lng = self::$landmarks[$landmarkKey]['lng'];
        }

        $query = RoomPost::with(['category', 'user'])
            ->where('status', 'approved')
            ->where('availability', 'available')
            ->where('risk_level', '!=', 'high'); // Tự động ẩn tin có rủi ro cao

        // Áp dụng công thức Haversine tính bán kính nếu có tọa độ
        if ($lat !== null && $lng !== null) {
            $haversine = "(6371 * acos(least(1.0, greatest(-1.0, cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude))))))";
            $query->select('*')
                ->selectRaw("{$haversine} AS distance", [$lat, $lng, $lat])
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->having('distance', '<=', $radius)
                ->orderByRaw('CASE WHEN vip_level > 0 AND (vip_expires_at IS NULL OR vip_expires_at > NOW()) THEN vip_level ELSE 0 END DESC')
                ->orderBy('distance', 'asc');
        } else {
            $query->prioritized();
        }

        // Lọc từ khóa
        $keyword = trim($request->string('keyword')->toString());
        if ($keyword === '' && !empty($currentLocationName)) {
            $keyword = $currentLocationName;
        }
        if ($keyword !== '') {
            if ($lat !== null && $lng !== null) {
                // Đang tìm kiếm theo tâm cắm cờ (Haversine Proximity Search)
                // Nếu người dùng nhập tiện ích phòng (gác lửng, máy lạnh, ban công...), vẫn áp dụng lọc thêm
                $roomFeatures = ['gác', 'gac', 'ban công', 'ban cong', 'máy lạnh', 'may lanh', 'nội thất', 'noi that', 'tự do', 'tu do', 'chung cư', 'chung cu', 'studio', 'full', 'toilet', 'wc', 'bếp', 'bep', 'xe', 'an ninh', 'kí túc xá', 'ktx'];
                $isFeatureKeyword = false;
                $kwLower = mb_strtolower($keyword);
                foreach ($roomFeatures as $feat) {
                    if (str_contains($kwLower, $feat)) {
                        $isFeatureKeyword = true;
                        break;
                    }
                }

                if ($isFeatureKeyword) {
                    $query->where(function ($q) use ($keyword): void {
                        $q->where('title', 'like', "%{$keyword}%")
                            ->orWhere('description', 'like', "%{$keyword}%");
                    });
                }
                // Nếu là tên đường, địa chỉ (VD: 12 Trịnh Đình Thảo, Quận Tân Phú...), không lọc LIKE tiêu đề để giữ trọn vẹn danh sách phòng xung quanh cờ!
            } else {
                // Không có cờ tọa độ: lọc theo tiêu đề và địa chỉ phòng như bình thường
                $query->where(function ($q) use ($keyword): void {
                    $q->where('title', 'like', "%{$keyword}%")
                        ->orWhere('address', 'like', "%{$keyword}%");
                });
            }
        }

        // Lọc loại phòng
        $query->when($request->filled('loai_phong'), fn ($q) => $q->where('category_id', $request->integer('loai_phong')));

        // Lọc giá
        $query->when($request->filled('gia'), fn ($q) => $q->where('price', '<=', (float) $request->input('gia')));

        // Lọc chỉ phòng VIP
        $query->when($request->boolean('vip_only'), function ($q) {
            $q->where('vip_level', '>', 0)
              ->where(function ($sub) {
                  $sub->whereNull('vip_expires_at')->orWhere('vip_expires_at', '>', now());
              });
        });

        // Danh sách phòng trên bản đồ (tối đa 100 phòng thỏa mãn điều kiện lọc và có tọa độ)
        $mapQuery = clone $query;
        $mapRooms = $mapQuery->whereNotNull('latitude')->whereNotNull('longitude')->take(100)->get()->map(function ($room) use ($lat, $lng) {
            $priceNum = (float) $room->price;
            $priceLabel = $priceNum >= 1000000
                ? rtrim(rtrim(number_format($priceNum / 1000000, 1), '0'), '.') . ' tr'
                : number_format($priceNum / 1000, 0) . 'k';

            return [
                'id' => $room->id,
                'title' => $room->title,
                'price' => $priceNum,
                'price_label' => $priceLabel,
                'price_formatted' => number_format($priceNum, 0, ',', '.') . 'đ/tháng',
                'area' => $room->area ? $room->area . ' m²' : 'Chưa cập nhật',
                'address' => $room->address,
                'category' => $room->category?->name ?? 'Phòng trọ',
                'latitude' => (float) $room->latitude,
                'longitude' => (float) $room->longitude,
                'distance' => isset($room->distance) ? round((float) $room->distance, 1) : null,
                'image_url' => $room->image_path ? asset('storage/' . $room->image_path) : null,
                'vip_level' => $room->isVip() ? (int) $room->vip_level : 0,
                'url' => route('room.show', array_merge(['post' => $room->id], ($lat && $lng) ? ['lat' => $lat, 'lng' => $lng] : [])),
            ];
        });

        $rooms = $query->paginate(12)->withQueryString();

        return view('tim-phong', [
            'rooms' => $rooms,
            'mapRooms' => $mapRooms,
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
            'keyword' => $keyword,
            'loaiPhong' => $request->integer('loai_phong'),
            'giaToiDa' => $request->input('gia'),
            'lat' => $lat,
            'lng' => $lng,
            'radius' => $radius,
            'landmark' => $landmarkKey,
            'landmarks' => self::$landmarks,
            'vipOnly' => $request->boolean('vip_only'),
        ]);
    }

    public function demo(Request $request): View
    {
        $lat = $request->filled('lat') ? (float) $request->input('lat') : null;
        $lng = $request->filled('lng') ? (float) $request->input('lng') : null;
        $radius = (float) $request->input('radius', 5.0);
        $landmarkKey = $request->string('landmark')->toString();

        if ($landmarkKey === 'current_location' || ($request->boolean('locate') && $lat === null && $lng === null)) {
            $currentLoc = $this->resolveCurrentLocation();
            $lat = $currentLoc['lat'];
            $lng = $currentLoc['lng'];
            $landmarkKey = 'current_location';
        } elseif ($landmarkKey && isset(self::$landmarks[$landmarkKey])) {
            $lat = self::$landmarks[$landmarkKey]['lat'];
            $lng = self::$landmarks[$landmarkKey]['lng'];
        }

        if ($lat === null && $lng === null) {
            $lat = 10.77472;
            $lng = 106.63439;
        }

        $query = RoomPost::with(['category', 'user'])
            ->where('status', 'approved')
            ->where('availability', 'available')
            ->where('risk_level', '!=', 'high');

        if ($lat !== null && $lng !== null) {
            $haversine = "(6371 * acos(least(1.0, greatest(-1.0, cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude))))))";
            $query->select('*')
                ->selectRaw("{$haversine} AS distance", [$lat, $lng, $lat])
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->having('distance', '<=', $radius)
                ->orderBy('distance', 'asc');
        } else {
            $query->latest();
        }

        $keyword = $request->has('keyword') ? trim($request->string('keyword')->toString()) : 'Số 12 Trịnh Đình Thảo (CĐ Công nghệ Thông tin ITC), Quận Tân Phú, TP.HCM';

        $mapQuery = clone $query;
        $mapRooms = $mapQuery->whereNotNull('latitude')->whereNotNull('longitude')->take(100)->get()->map(function ($room) use ($lat, $lng) {
            $priceNum = (float) $room->price;
            $priceLabel = $priceNum >= 1000000
                ? rtrim(rtrim(number_format($priceNum / 1000000, 1), '0'), '.') . ' tr'
                : number_format($priceNum / 1000, 0) . 'k';

            return [
                'id' => $room->id,
                'title' => $room->title,
                'price' => $priceNum,
                'price_label' => $priceLabel,
                'price_formatted' => number_format($priceNum, 0, ',', '.') . 'đ/tháng',
                'area' => $room->area ? $room->area . ' m²' : 'Chưa cập nhật',
                'address' => $room->address,
                'category' => $room->category?->name ?? 'Phòng trọ',
                'latitude' => (float) $room->latitude,
                'longitude' => (float) $room->longitude,
                'distance' => isset($room->distance) ? round((float) $room->distance, 1) : null,
                'image_url' => $room->image_path ? asset('storage/' . $room->image_path) : null,
                'url' => route('room.show', array_merge(['post' => $room->id], ($lat && $lng) ? ['lat' => $lat, 'lng' => $lng] : [])),
            ];
        });

        $rooms = $query->paginate(12)->withQueryString();

        return view('demo-tim-phong', [
            'rooms' => $rooms,
            'mapRooms' => $mapRooms,
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
            'keyword' => $keyword,
            'loaiPhong' => $request->integer('loai_phong'),
            'giaToiDa' => $request->input('gia'),
            'lat' => $lat,
            'lng' => $lng,
            'radius' => $radius,
            'landmark' => $landmarkKey,
            'landmarks' => self::$landmarks,
        ]);
    }

    public function show(RoomPost $post, Request $request): View
    {
        abort_unless($post->status === 'approved', 404);

        $lat = $request->filled('lat') ? (float) $request->input('lat') : null;
        $lng = $request->filled('lng') ? (float) $request->input('lng') : null;
        $distance = null;

        if ($lat && $lng && $post->latitude && $post->longitude) {
            $theta = $lng - (float) $post->longitude;
            $dist = sin(deg2rad($lat)) * sin(deg2rad((float) $post->latitude)) +
                    cos(deg2rad($lat)) * cos(deg2rad((float) $post->latitude)) * cos(deg2rad($theta));
            $dist = acos(min(1.0, max(-1.0, $dist)));
            $distance = round(rad2deg($dist) * 60 * 1.1515 * 1.609344, 2);
        }

        return view('room-detail', [
            'post' => $post->load(['category', 'user', 'images']),
            'distance' => $distance,
        ]);
    }

    /**
     * API Lấy vị trí hiện tại của thiết bị / mạng IP
     */
    public function currentLocation(): \Illuminate\Http\JsonResponse
    {
        return response()->json($this->resolveCurrentLocation());
    }

    /**
     * Tự động giải mã toạ độ hiện tại qua GeoIP
     */
    public function resolveCurrentLocation(): array
    {
        try {
            $res = \Illuminate\Support\Facades\Http::timeout(3)->get('https://get.geojs.io/v1/ip/geo.json');
            if ($res->successful()) {
                $data = $res->json();
                if (! empty($data['latitude']) && ! empty($data['longitude'])) {
                    return [
                        'success' => true,
                        'lat' => (float) $data['latitude'],
                        'lng' => (float) $data['longitude'],
                        'city' => $data['city'] ?? 'TP. Hồ Chí Minh',
                        'name' => 'Vị trí hiện tại của tôi (' . ($data['city'] ?? 'TP.HCM') . ')',
                        'source' => 'ip_geo',
                    ];
                }
            }
        } catch (\Throwable $e) {
            // Không ngắt ứng dụng nếu API ngoài bị lỗi mạng
        }

        // Fallback mặc định vị trí trung tâm TP.HCM (Quận Tân Phú / 12 Trịnh Đình Thảo)
        return [
            'success' => true,
            'lat' => 10.77472,
            'lng' => 106.63439,
            'city' => 'TP. Hồ Chí Minh',
            'name' => 'Vị trí hiện tại của tôi (TP.HCM)',
            'source' => 'default_hcm',
        ];
    }

    /**
     * API Geocoding: Tìm kiếm địa chỉ, tên đường, trường học tại TP.HCM
     */
    public function geocode(Request $request): \Illuminate\Http\JsonResponse
    {
        $q = trim($request->string('q')->toString());
        if (mb_strlen($q) < 2) {
            return response()->json([]);
        }

        $cacheKey = 'geocode_' . md5(mb_strtolower($q));
        $cached = Cache::get($cacheKey);
        if ($cached !== null) {
            return response()->json($cached);
        }

        $results = [];

        // Phân tích số nhà (nếu có, VD: "12 Trịnh Đình Thảo" -> số "12", đường "Trịnh Đình Thảo")
        $houseNo = '';
        $coreStreet = $q;
        if (preg_match('/^(?:số\s+|hẻm\s+|ngõ\s+)?(\d+[\w\/\-]*|\d+)\s*(?:đường\s+)?(.*)$/iu', $q, $m)) {
            if (!empty($m[1]) && !empty(trim($m[2] ?? ''))) {
                $houseNo = trim($m[1]);
                $coreStreet = trim($m[2]);
            }
        }

        $qLower = mb_strtolower($q);
        $coreLower = mb_strtolower($coreStreet);
        $cleanQ = trim(preg_replace('/,?\s*(TP\.?\s*Hồ Chí Minh|TP\.?\s*HCM|TPHCM|Sài Gòn|Hà Nội|Đà Nẵng)\b/iu', '', $q));
        $cleanLower = mb_strtolower($cleanQ);

        // 1. Tìm trong Landmark trường ĐH sẵn có (Bao gồm tên viết tắt UEH, IUH, BK...)
        foreach (self::$landmarks as $key => $lm) {
            $lmLower = mb_strtolower($lm['name']);
            $matched = str_contains($lmLower, $qLower) 
                    || str_contains($lmLower, $coreLower) 
                    || str_contains($lmLower, $cleanLower)
                    || str_contains($qLower, mb_strtolower($key))
                    || str_contains($cleanLower, mb_strtolower($key));

            if (!$matched && !empty($lm['aliases'])) {
                foreach ($lm['aliases'] as $alias) {
                    if ($alias === $cleanLower || $alias === $coreLower || $alias === $qLower
                        || str_contains($cleanLower, $alias) || str_contains($alias, $cleanLower)
                        || str_contains($qLower, $alias)) {
                        $matched = true;
                        break;
                    }
                }
            }

            if ($matched) {
                $results[] = [
                    'name' => $lm['name'],
                    'lat' => (float) $lm['lat'],
                    'lng' => (float) $lm['lng'],
                    'type' => 'landmark',
                    'icon' => '🎓',
                    'key' => $key,
                ];
            }
        }

        // 2. Tìm trong danh sách đường phố trọng điểm TP.HCM (Hỗ trợ số nhà, tức thì < 1ms)
        foreach (self::$popularStreets as $stKey => $stInfo) {
            if ($stKey === $qLower || $stKey === $coreLower || str_contains($stKey, $coreLower) || str_contains($coreLower, $stKey) || str_contains($qLower, $stKey)) {
                $displayName = $stInfo['name'];
                if ($houseNo !== '' && !str_starts_with($displayName, 'Số ') && !str_contains($displayName, $houseNo)) {
                    $displayName = 'Số ' . $houseNo . ' ' . $displayName;
                }
                $results[] = [
                    'name' => $displayName,
                    'lat' => (float) $stInfo['lat'],
                    'lng' => (float) $stInfo['lng'],
                    'type' => 'street',
                    'icon' => '📍',
                    'key' => '',
                ];
            }
        }

        // 3. Tìm trong Quận / Huyện TP.HCM
        $districts = [
            'Quận 1' => [10.7756, 106.7004],
            'Quận 3' => [10.7844, 106.6844],
            'Quận 4' => [10.7600, 106.7020],
            'Quận 5' => [10.7554, 106.6667],
            'Quận 6' => [10.7480, 106.6350],
            'Quận 7' => [10.7340, 106.7150],
            'Quận 8' => [10.7400, 106.6740],
            'Quận 10' => [10.7721, 106.6630],
            'Quận 11' => [10.7630, 106.6500],
            'Quận 12' => [10.8670, 106.6410],
            'Bình Thạnh' => [10.8016, 106.7118],
            'Thủ Đức' => [10.8510, 106.7720],
            'Gò Vấp' => [10.8350, 106.6830],
            'Tân Bình' => [10.8010, 106.6540],
            'Tân Phú' => [10.7900, 106.6280],
            'Phú Nhuận' => [10.7995, 106.6820],
            'Bình Tân' => [10.7450, 106.6080],
            'Nhà Bè' => [10.6950, 106.7290],
            'Hóc Môn' => [10.8840, 106.5920],
        ];
        foreach ($districts as $dName => $coords) {
            $dLower = mb_strtolower($dName);
            if (str_contains($dLower, $qLower) || str_contains($qLower, $dLower) || str_contains($dLower, $coreLower)) {
                $results[] = [
                    'name' => $dName . ', TP. Hồ Chí Minh',
                    'lat' => $coords[0],
                    'lng' => $coords[1],
                    'type' => 'district',
                    'icon' => '📍',
                    'key' => '',
                ];
            }
        }

        // 4. Tìm kiếm địa chỉ trực tuyến qua Photon Geocoder nếu chưa đủ kết quả
        if (count($results) < 4) {
            try {
                $searchQuery = $coreStreet !== '' ? $coreStreet : $q;
                $photonUrl = 'https://photon.komoot.io/api/?' . http_build_query([
                    'q' => $searchQuery,
                    'lat' => 10.7769,
                    'lon' => 106.7009,
                    'limit' => 6,
                ]);

                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $photonUrl);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_TIMEOUT, 6);
                curl_setopt($ch, CURLOPT_USERAGENT, 'NhaTroTot/1.0');
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                $resp = curl_exec($ch);
                curl_close($ch);

                if ($resp) {
                    $data = json_decode($resp, true);
                    if (isset($data['features']) && is_array($data['features'])) {
                        foreach ($data['features'] as $feat) {
                            $props = $feat['properties'] ?? [];
                            $coords = $feat['geometry']['coordinates'] ?? [];
                            if (count($coords) >= 2) {
                                $fLng = (float) $coords[0];
                                $fLat = (float) $coords[1];

                                // Chỉ nhận tọa độ trong khu vực TP.HCM & lân cận (Lat 10.3 - 11.2, Lng 106.3 - 107.1)
                                if ($fLat >= 10.3 && $fLat <= 11.2 && $fLng >= 106.3 && $fLng <= 107.1) {
                                    $streetName = $props['street'] ?? ($props['name'] ?? null);
                                    if ($houseNo !== '' && $streetName) {
                                        $streetName = 'Số ' . $houseNo . ' ' . $streetName;
                                    }
                                    $nameParts = array_filter([
                                        $streetName,
                                        $props['district'] ?? ($props['city'] ?? null),
                                        'TP.HCM'
                                    ]);
                                    $formattedName = implode(', ', array_unique($nameParts));

                                    $results[] = [
                                        'name' => $formattedName,
                                        'lat' => $fLat,
                                        'lng' => $fLng,
                                        'type' => 'address',
                                        'icon' => '📍',
                                        'key' => '',
                                    ];
                                }
                            }
                        }
                    }
                }
            } catch (\Throwable $e) {
                // bỏ qua nếu lỗi mạng ngoài
            }
        }

        // Khử trùng lặp tên hiển thị
        $unique = [];
        $final = [];
        foreach ($results as $item) {
            $k = $item['name'];
            if (!isset($unique[$k])) {
                $unique[$k] = true;
                $final[] = $item;
            }
        }

        $out = array_slice($final, 0, 7);
        // Cache kết quả trong 24 giờ
        Cache::put($cacheKey, $out, now()->addDay());

        return response()->json($out);
    }

    /**
     * API Reverse Geocode: Chuyển đổi tọa độ (Lat, Lng) thành địa chỉ hành chính có cấu trúc
     */
    public function reverseGeocode(Request $request): \Illuminate\Http\JsonResponse
    {
        $lat = (float) $request->input('lat');
        $lng = (float) $request->input('lng');

        if (!$lat || !$lng) {
            return response()->json(['success' => false, 'message' => 'Tọa độ không hợp lệ']);
        }

        $cacheKey = 'rev_geo_' . round($lat, 4) . '_' . round($lng, 4);
        $cached = Cache::get($cacheKey);
        if ($cached !== null) {
            return response()->json($cached);
        }

        $result = [
            'success' => true,
            'lat' => $lat,
            'lng' => $lng,
            'display_name' => '',
            'road' => '',
            'ward' => '',
            'district' => '',
            'city' => 'TP. Hồ Chí Minh',
        ];

        // 1. Thử gọi Photon Reverse Geocoding (Rất nhanh, ổn định tại Việt Nam)
        try {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, "https://photon.komoot.io/reverse?lat={$lat}&lon={$lng}");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 3);
            curl_setopt($ch, CURLOPT_USERAGENT, 'NhaTroTot/1.0');
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            $photonResp = curl_exec($ch);
            curl_close($ch);

            if ($photonResp) {
                $pData = json_decode($photonResp, true);
                if (!empty($pData['features'][0]['properties'])) {
                    $props = $pData['features'][0]['properties'];
                    $houseNo = trim($props['housenumber'] ?? '');
                    $streetName = trim($props['street'] ?? ($props['name'] ?? ''));
                    $roadCombined = trim(($houseNo ? $houseNo . ' ' : '') . $streetName);

                    if ($roadCombined) {
                        $result['road'] = $roadCombined;
                    }
                    if (!empty($props['district'])) {
                        $result['district'] = $props['district'];
                    }
                    if (!empty($props['locality'])) {
                        $result['ward'] = $props['locality'];
                    }
                    if (!empty($props['city'])) {
                        $result['city'] = $props['city'];
                    }
                }
            }
        } catch (\Throwable $e) {
            // bỏ qua nếu lỗi mạng ngoài
        }

        // 2. Thử gọi Nominatim nếu chưa tìm thấy tên đường
        if (empty($result['road'])) {
            try {
                $response = \Illuminate\Support\Facades\Http::withHeaders([
                    'User-Agent' => 'NhaTroTot/1.0 (contact@nhatrotot.test)',
                    'Accept-Language' => 'vi',
                ])->timeout(3)->get('https://nominatim.openstreetmap.org/reverse', [
                    'format' => 'json',
                    'lat' => $lat,
                    'lon' => $lng,
                    'zoom' => 18,
                    'addressdetails' => 1,
                ]);

                if ($response->successful()) {
                    $data = $response->json();
                    $addr = $data['address'] ?? [];
                    if (!empty($data['display_name'])) {
                        $result['display_name'] = $data['display_name'];
                    }
                    $result['road'] = $addr['road'] ?? ($addr['suburb'] ?? $result['road']);
                    $result['ward'] = $addr['quarter'] ?? ($addr['suburb'] ?? ($addr['neighbourhood'] ?? $result['ward']));
                    $result['district'] = $addr['city_district'] ?? ($addr['district'] ?? ($addr['county'] ?? $result['district']));
                    $result['city'] = $addr['city'] ?? ($addr['state'] ?? $result['city']);
                }
            } catch (\Throwable $e) {
                // fallback
            }
        }

        // 3. Chuẩn hóa Quận/Huyện từ danh sách 22 quận huyện TP.HCM theo tọa độ
        $districts = [
            'Quận 1' => [10.7756, 106.7004],
            'Quận 3' => [10.7844, 106.6844],
            'Quận 4' => [10.7600, 106.7020],
            'Quận 5' => [10.7554, 106.6667],
            'Quận 6' => [10.7480, 106.6350],
            'Quận 7' => [10.7340, 106.7150],
            'Quận 8' => [10.7400, 106.6740],
            'Quận 10' => [10.7721, 106.6630],
            'Quận 11' => [10.7630, 106.6500],
            'Quận 12' => [10.8670, 106.6410],
            'Bình Thạnh' => [10.8016, 106.7118],
            'TP. Thủ Đức' => [10.8510, 106.7720],
            'Gò Vấp' => [10.8350, 106.6830],
            'Tân Bình' => [10.8010, 106.6540],
            'Tân Phú' => [10.7900, 106.6280],
            'Phú Nhuận' => [10.7995, 106.6820],
            'Bình Tân' => [10.7450, 106.6080],
            'Hóc Môn' => [10.8840, 106.5920],
            'Bình Chánh' => [10.7100, 106.5800],
            'Nhà Bè' => [10.6950, 106.7290],
            'Củ Chi' => [11.0060, 106.4940],
            'Cần Giờ' => [10.4100, 106.9500],
        ];

        // Khớp district nếu tên trả về chứa từ khóa quận
        $matchedDistrict = null;
        if (!empty($result['district'])) {
            foreach ($districts as $dName => $dCoords) {
                if (mb_stripos($result['district'], $dName) !== false || mb_stripos($dName, $result['district']) !== false) {
                    $matchedDistrict = $dName;
                    break;
                }
            }
        }

        // Nếu chưa khớp quận, tìm quận gần nhất theo khoảng cách tâm tọa độ
        if (!$matchedDistrict) {
            $minDist = 9999;
            foreach ($districts as $dName => $dCoords) {
                $d = hypot($lat - $dCoords[0], $lng - $dCoords[1]);
                if ($d < $minDist) {
                    $minDist = $d;
                    $matchedDistrict = $dName;
                }
            }
        }
        $result['district'] = $matchedDistrict ?: 'Quận 10';

        // 4. Fallback đường phố gần nhất từ self::$popularStreets nếu chưa có tên đường
        if (empty($result['road'])) {
            $minDist = 9999;
            $closestStreet = null;
            foreach (self::$popularStreets as $stKey => $stInfo) {
                $d = hypot($lat - $stInfo['lat'], $lng - $stInfo['lng']);
                if ($d < $minDist) {
                    $minDist = $d;
                    $closestStreet = $stInfo;
                }
            }

            if ($closestStreet && $minDist < 0.02) {
                $parts = explode(',', $closestStreet['name']);
                $result['road'] = trim($parts[0] ?? $closestStreet['name']);
            }
        }

        // Tạo chuỗi display_name rõ ràng, sạch sẽ
        $displayParts = array_filter([
            $result['road'],
            $result['ward'],
            $result['district'],
            'TP. Hồ Chí Minh'
        ]);
        $result['display_name'] = implode(', ', array_unique($displayParts));

        Cache::put($cacheKey, $result, now()->addDay());
        return response()->json($result);
    }

    /**
     * AI Tìm phòng thông minh: Phân tích câu nói tự nhiên tiếng Việt & truy vấn phòng trọ phù hợp tức thì
     */
    public function aiSearch(Request $request)
    {
        $prompt = trim($request->input('prompt') ?? $request->input('q') ?? '');
        if ($prompt === '') {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng nhập câu hỏi hoặc yêu cầu tìm phòng của bạn!'
            ], 422);
        }

        $pLower = mb_strtolower($prompt, 'UTF-8');

        // 🌟 0. Tích hợp Google Gemini AI (nếu cấu hình GEMINI_API_KEY)
        $geminiApiKey = config('services.gemini.api_key') ?: env('GEMINI_API_KEY');
        $geminiAdvice = null;
        $isGeminiUsed = false;
        $geminiExtracted = [];

        if (!empty($geminiApiKey)) {
            try {
                $geminiModel = config('services.gemini.model', 'gemini-1.5-flash');
                $response = \Illuminate\Support\Facades\Http::timeout(5)
                    ->withHeaders(['Content-Type' => 'application/json'])
                    ->post("https://generativelanguage.googleapis.com/v1beta/models/{$geminiModel}:generateContent?key={$geminiApiKey}", [
                        'contents' => [
                            [
                                'parts' => [
                                    [
                                        'text' => "Bạn là Trợ lý AI NhaTroTot. Người dùng vừa nhắn: '{$prompt}'.\n" .
                                                  "Hãy phân loại:\n" .
                                                  "1. Nếu người dùng chỉ chào hỏi, nói chuyện xã giao, hỏi thông tin về bot, hỏi kinh nghiệm thuê phòng, hợp đồng, cọc, giá điện nước, lừa đảo, đăng tin: đặt \"intent\": \"chat\", và trả lời tự nhiên, thân thiện, hữu ích vào trường \"reply\" (dùng thẻ HTML <strong>, <br>, <ul>, <li>).\n" .
                                                  "2. Nếu người dùng muốn tìm phòng trọ: đặt \"intent\": \"search\", trích xuất:\n" .
                                                  "   - location: tên trường, đường hoặc quận huyện (hoặc null)\n" .
                                                  "   - max_price: số VND nguyên (hoặc null)\n" .
                                                  "   - category_id: 1 (phòng trọ), 2 (căn hộ mini/chung cư), 3 (ở ghép) hoặc null\n" .
                                                  "   - amenities: [\"Gác lửng\", \"Máy lạnh\", ...]\n" .
                                                  "   - gemini_advice: 1-2 câu nhận xét / lời khuyên ngắn gọn về tiêu chí tìm này\n" .
                                                  "Chỉ trả về JSON thuần không kèm dấu ```json hay markdown:\n" .
                                                  "{\"intent\": \"chat\"/\"search\", \"reply\": \"...\", \"location\": \"...\", \"max_price\": ..., \"category_id\": ..., \"amenities\": [...], \"gemini_advice\": \"...\"}"
                                    ]
                                ]
                            ]
                        ]
                    ]);

                if ($response->successful()) {
                    $jsonResult = $response->json();
                    $rawText = $jsonResult['candidates'][0]['content']['parts'][0]['text'] ?? '';
                    $cleanJson = trim(preg_replace('/^```(?:json)?\s*|\s*```$/m', '', $rawText));
                    $parsed = json_decode($cleanJson, true);
                    if (is_array($parsed)) {
                        $isGeminiUsed = true;
                        $geminiExtracted = $parsed;
                        if (($parsed['intent'] ?? '') === 'chat' && !empty($parsed['reply'])) {
                            return response()->json([
                                'success' => true,
                                'prompt' => $prompt,
                                'summary' => '',
                                'ai_message' => "✨ <strong>Google Gemini 1.5</strong>: " . $parsed['reply'],
                                'ai_engine' => 'Google Gemini 1.5 Flash',
                                'rooms' => [],
                                'redirect_url' => route('tim-phong'),
                                'total_found' => 0,
                                'suggestions' => [
                                    ['label' => '🎓 Gần ĐH Bách Khoa < 3.5tr', 'prompt' => 'Tìm phòng trọ gần ĐH Bách Khoa dưới 3.5 triệu'],
                                    ['label' => '📍 Tân Phú / Trịnh Đình Thảo', 'prompt' => 'Tìm phòng gần 12 Trịnh Đình Thảo Tân Phú dưới 3 triệu'],
                                    ['label' => '❄️ Căn hộ mini có máy lạnh', 'prompt' => 'Tìm căn hộ mini có máy lạnh dưới 4 triệu'],
                                    ['label' => '💡 Kinh nghiệm đặt cọc phòng trọ', 'prompt' => 'Kinh nghiệm thuê phòng trọ và lưu ý đặt cọc']
                                ]
                            ]);
                        }
                        if (!empty($parsed['gemini_advice'])) {
                            $geminiAdvice = $parsed['gemini_advice'];
                        }
                    }
                }
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('Gemini AI API request error: ' . $e->getMessage());
            }
        }

        // 1. Phân tích Địa điểm / Trường học / Tuyến đường
        $detectedLocation = null;
        $lat = null;
        $lng = null;
        $radius = 5.0;
        $district = null;

        // A. Kiểm tra danh sách trường ĐH / Landmark
        $landmarkKeywords = [
            'itc' => 'cd_cntt_itc',
            'cao đẳng cntt' => 'cd_cntt_itc',
            'cd cntt' => 'cd_cntt_itc',
            'trịnh đình thảo' => 'cd_cntt_itc',
            'trinh dinh thao' => 'cd_cntt_itc',
            'bách khoa' => 'dh_bach_khoa',
            'bach khoa' => 'dh_bach_khoa',
            'kinh tế' => 'dh_kinh_te',
            'ueh' => 'dh_kinh_te',
            'hutech' => 'dh_hutech',
            'hàng xanh' => 'hang_xanh',
            'hang xanh' => 'hang_xanh',
            'bến thành' => 'cho_ben_thanh',
            'ben thanh' => 'cho_ben_thanh',
            'sư phạm kỹ thuật' => 'dh_su_pham_kt',
            'spkt' => 'dh_su_pham_kt',
            'công nghiệp' => 'dh_cong_nghiep',
            'iuh' => 'dh_cong_nghiep',
            'tôn đức thắng' => 'dh_ton_duc_thang',
            'tdtu' => 'dh_ton_duc_thang',
            'khoa học tự nhiên' => 'dh_khtn',
            'khtn' => 'dh_khtn',
            'tân sơn nhất' => 'tan_son_nhat',
            'aeon tân phú' => 'aeon_tan_phu',
            'làng đại học' => 'dh_quoc_gia',
            'quốc gia' => 'dh_quoc_gia',
        ];

        foreach ($landmarkKeywords as $kw => $lmKey) {
            if (str_contains($pLower, $kw) && isset(self::$landmarks[$lmKey])) {
                $lm = self::$landmarks[$lmKey];
                $lat = $lm['lat'];
                $lng = $lm['lng'];
                $detectedLocation = $lm['name'];
                break;
            }
        }

        // B. Nếu chưa tìm thấy landmark, kiểm tra tuyến đường trọng điểm
        if (!$detectedLocation) {
            foreach (self::$popularStreets as $stKey => $stData) {
                if (str_contains($pLower, $stKey)) {
                    $lat = $stData['lat'];
                    $lng = $stData['lng'];
                    $detectedLocation = $stData['name'];
                    break;
                }
            }
        }

        // C. Kiểm tra các quận/huyện TP.HCM (Quận 1 -> 12 và các quận/huyện tên chữ)
        if (!$detectedLocation || !$district) {
            // Kiểm tra các quận đánh số: Quận 1 -> Quận 12 (kèm q1..q12, q.1..q.12, quan 1..quan 12)
            if (preg_match('/(?:quận|quan|\bq\.?)\s*([1-9]|1[0-2])\b/iu', $pLower, $m)) {
                $qNum = (int) $m[1];
                $district = "Quận {$qNum}";
                if (!$detectedLocation) {
                    $detectedLocation = "Quận {$qNum}, TP.HCM";
                }
            } else {
                // Kiểm tra các quận/huyện theo tên chữ
                $namedDistricts = [
                    'bình thạnh' => 'Quận Bình Thạnh',
                    'binh thanh' => 'Quận Bình Thạnh',
                    'tân phú' => 'Quận Tân Phú',
                    'tan phu' => 'Quận Tân Phú',
                    'tân bình' => 'Quận Tân Bình',
                    'tan binh' => 'Quận Tân Bình',
                    'gò vấp' => 'Quận Gò Vấp',
                    'go vap' => 'Quận Gò Vấp',
                    'phú nhuận' => 'Quận Phú Nhuận',
                    'phu nhuan' => 'Quận Phú Nhuận',
                    'bình tân' => 'Quận Bình Tân',
                    'binh tan' => 'Quận Bình Tân',
                    'thủ đức' => 'TP. Thủ Đức',
                    'thu duc' => 'TP. Thủ Đức',
                    'bình chánh' => 'Huyện Bình Chánh',
                    'binh chanh' => 'Huyện Bình Chánh',
                    'hóc môn' => 'Huyện Hóc Môn',
                    'hoc mon' => 'Huyện Hóc Môn',
                    'củ chi' => 'Huyện Củ Chi',
                    'cu chi' => 'Huyện Củ Chi',
                    'nhà bè' => 'Huyện Nhà Bè',
                    'nha be' => 'Huyện Nhà Bè',
                    'cần giờ' => 'Huyện Cần Giờ',
                    'can gio' => 'Huyện Cần Giờ',
                    'cầu giấy' => 'Cầu Giấy',
                    'cau giay' => 'Cầu Giấy',
                ];

                foreach ($namedDistricts as $dk => $dv) {
                    if (str_contains($pLower, $dk)) {
                        $district = $dv;
                        if (!$detectedLocation) {
                            $detectedLocation = $dv . ', TP.HCM';
                        }
                        break;
                    }
                }
            }
        }

        // 2. Phân tích Mức giá (Price extraction)
        $maxPrice = null;
        $priceLabel = null;

        if (preg_match('/(?:dưới|duoi|<|khoảng|khoang|tầm|tam|tối đa|toi da)\s*(\d+(?:[\.,]\d+)?)\s*(?:triệu|trieu|\btr\b)/iu', $pLower, $m)) {
            $num = (float) str_replace(',', '.', $m[1]);
            $maxPrice = (int) ($num * 1000000);
            $priceLabel = 'Dưới ' . $num . ' triệu';
        } elseif (preg_match('/(?:dưới|duoi|<|khoảng|khoang|tầm|tam)\s*(\d+)\s*(?:k|\bk\b)/iu', $pLower, $m)) {
            $maxPrice = (int) $m[1] * 1000;
            $priceLabel = 'Dưới ' . number_format($maxPrice, 0, ',', '.') . 'đ';
        } elseif (preg_match('/(?<!\w)(\d+(?:[\.,]\d+)?)\s*(?:triệu|trieu|\btr\b)/iu', $pLower, $m)) {
            $num = (float) str_replace(',', '.', $m[1]);
            $maxPrice = (int) ($num * 1000000);
            $priceLabel = 'Khoảng ' . $num . ' triệu';
        }

        // 3. Phân tích Loại phòng (Category extraction)
        $categoryId = null;
        $categoryName = null;
        if (str_contains($pLower, 'ghép') || str_contains($pLower, 'ghep') || str_contains($pLower, 'ở ghép') || str_contains($pLower, 'o ghep') || str_contains($pLower, 'share')) {
            $categoryId = 3;
            $categoryName = 'Tìm người ở ghép';
        } elseif (str_contains($pLower, 'căn hộ') || str_contains($pLower, 'can ho') || str_contains($pLower, 'chung cư') || str_contains($pLower, 'chung cu') || str_contains($pLower, 'studio')) {
            $categoryId = 2;
            $categoryName = 'Chung cư mini / Căn hộ';
        } elseif (str_contains($pLower, 'phòng trọ') || str_contains($pLower, 'phong tro') || str_contains($pLower, 'nhà trọ') || str_contains($pLower, 'nha tro')) {
            $categoryId = 1;
            $categoryName = 'Cho thuê phòng trọ';
        }

        // 4. Phân tích Tiện ích (Amenities)
        $amenities = [];
        if (str_contains($pLower, 'gác') || str_contains($pLower, 'gac')) $amenities[] = 'Gác lửng';
        if (str_contains($pLower, 'máy lạnh') || str_contains($pLower, 'may lanh') || str_contains($pLower, 'điều hòa') || str_contains($pLower, 'dieu hoa') || preg_match('/\b(?:a\/c|ac)\b/i', $pLower)) $amenities[] = 'Máy lạnh';
        if (str_contains($pLower, 'wc') || str_contains($pLower, 'toilet') || str_contains($pLower, 'vệ sinh riêng') || str_contains($pLower, 've sinh rieng')) $amenities[] = 'WC riêng';
        if (str_contains($pLower, 'xe') || str_contains($pLower, 'chỗ để xe') || str_contains($pLower, 'cho de xe')) $amenities[] = 'Chỗ để xe';
        if (str_contains($pLower, 'ban công') || str_contains($pLower, 'ban cong')) $amenities[] = 'Ban công';
        if (str_contains($pLower, 'nội thất') || str_contains($pLower, 'noi that')) $amenities[] = 'Full nội thất';
        if (str_contains($pLower, 'tự do') || str_contains($pLower, 'tu do')) $amenities[] = 'Giờ giấc tự do';

        // 🌟 5. NHẬN DIỆN Ý ĐỊNH TRÒ CHUYỆN XÃ GIAO / TƯ VẤN (INTENT CLASSIFICATION)
        $hasLocation = ($detectedLocation !== null || $district !== null || $lat !== null);
        $hasPrice = ($maxPrice !== null);
        $hasCategory = ($categoryId !== null);
        $hasAmenities = (!empty($amenities));

        // Kiểm tra xem câu chat có thực sự chứa tiêu chí tìm phòng cụ thể không:
        $hasSearchCriteria = ($hasLocation || $hasPrice || ($hasCategory && $hasAmenities));

        $pClean = trim(preg_replace('/[[:punct:]]+/u', ' ', $pLower));
        $pClean = preg_replace('/\s+/u', ' ', $pClean);

        // Nhận diện lời chào:
        $isGreeting = (bool) preg_match('/^(?:hello|hi|hey|alo|chào|xin\s*chào|chào\s*bạn|chào\s*bot|chào\s*ad|chào\s*bồ|chao|xin\s*chao|helo|hé\s*lô|alo\s*bot|bạn\s*ơi|ad\s*ơi|bot\s*ơi|good\s*morning|good\s*afternoon|good\s*evening)(?:\s.*)?$/iu', $pClean);

        // Nếu người dùng KHÔNG nhập tiêu chí tìm kiếm cụ thể, xử lý thông minh theo ngữ cảnh:
        if (!$hasSearchCriteria) {
            // A. Lời chào hỏi đơn thuần (hello, hi, chào bạn...)
            if ($isGreeting) {
                return response()->json([
                    'success' => true,
                    'prompt' => $prompt,
                    'summary' => '',
                    'ai_message' => "Dạ xin chào bạn! 👋 Tôi là <strong>NhaTro AI Assistant</strong> – Trợ lý tìm kiếm phòng trọ thông minh tại TP.HCM.<br><br>Bạn đang muốn tìm phòng ở <strong>khu vực nào</strong> (Quận, tên đường hoặc gần trường ĐH nào), <strong>mức giá bao nhiêu</strong> và cần những <strong>tiện ích gì</strong>? Hãy nhắn cho tôi hoặc chọn nhanh gợi ý bên dưới nhé! 😊",
                    'ai_engine' => 'NhaTro AI Assistant',
                    'rooms' => [],
                    'redirect_url' => route('tim-phong'),
                    'total_found' => 0,
                    'suggestions' => [
                        ['label' => '🎓 Gần ĐH Bách Khoa < 3.5tr', 'prompt' => 'Tìm phòng trọ gần ĐH Bách Khoa dưới 3.5 triệu'],
                        ['label' => '📍 12 Trịnh Đình Thảo (ITC) Tân Phú', 'prompt' => 'Tìm phòng gần 12 Trịnh Đình Thảo Tân Phú dưới 3 triệu có gác'],
                        ['label' => '❄️ Bình Thạnh có máy lạnh < 4tr', 'prompt' => 'Tìm phòng trọ Quận Bình Thạnh có máy lạnh dưới 4 triệu'],
                        ['label' => '💡 Kinh nghiệm thuê trọ & đặt cọc', 'prompt' => 'Kinh nghiệm thuê phòng trọ và lưu ý đặt cọc']
                    ]
                ]);
            }

            // B. Hỏi thông tin bot / Bạn là ai
            $isBotIntro = (bool) preg_match('/(?:bạn\s*là\s*ai|mày\s*là\s*ai|who\s*are\s*you|bạn\s*tên\s*gì|ban\s*la\s*ai|bot\s*là\s*gì|giới\s*thiệu\s*bản\s*thân|tính\s*năng|bạn\s*làm\s*được\s*gì|trợ\s*lý\s*ai)/iu', $pLower);
            if ($isBotIntro) {
                return response()->json([
                    'success' => true,
                    'prompt' => $prompt,
                    'summary' => '',
                    'ai_message' => "Tôi là <strong>NhaTro AI Assistant</strong> – Trợ lý trí tuệ nhân tạo chuyên biệt của <strong>NhaTroTot</strong>! 🚀<br><br>Tôi có thể giúp bạn:
                    <ul class='mb-2 ps-3'>
                        <li>🔍 <strong>Tìm phòng bằng ngôn ngữ tự nhiên:</strong> Bạn chỉ cần gõ yêu cầu như trò chuyện thông thường (ví dụ: <em>'Cần phòng trọ gần ĐH Bách Khoa có gác lửng dưới 3.5tr'</em>).</li>
                        <li>🗺️ <strong>Bản đồ cự ly chuẩn xác:</strong> Tự động tính khoảng cách km đến trường học hay nơi làm việc của bạn.</li>
                        <li>🛡️ <strong>Tư vấn an toàn & pháp lý:</strong> Nhận biết bẫy đặt cọc, cảnh báo tin giả và hướng dẫn làm hợp đồng thuê phòng chuẩn.</li>
                    </ul>
                    Bạn muốn tôi tìm phòng ở khu vực nào giúp bạn?",
                    'ai_engine' => 'NhaTro AI Assistant',
                    'rooms' => [],
                    'redirect_url' => route('tim-phong'),
                    'total_found' => 0,
                    'suggestions' => [
                        ['label' => '🔍 Tìm phòng sinh viên giá rẻ', 'prompt' => 'Tìm phòng trọ sinh viên giá rẻ dưới 2.5 triệu'],
                        ['label' => '🏢 Căn hộ mini đầy đủ nội thất', 'prompt' => 'Tìm căn hộ mini full nội thất dưới 5 triệu'],
                        ['label' => '🛡️ Lưu ý khi đặt cọc phòng trọ', 'prompt' => 'Kinh nghiệm thuê phòng trọ và lưu ý đặt cọc']
                    ]
                ]);
            }

            // C. Kinh nghiệm thuê trọ, Hợp đồng, Đặt cọc, Tránh lừa đảo
            $isRentalTips = (bool) preg_match('/(?:kinh\s*nghiệm|lừa\s*đảo|lua\s*dao|tránh\s*(?:bị\s*)?lừa|đặt\s*cọc|dat\s*coc|tiền\s*cọc|tien\s*coc|hợp\s*đồng|hop\s*dong|lưu\s*ý|luu\s*y|chú\s*ý|giá\s*điện\s*nước|quyền\s*lợi|bẫy\s*cọc)/iu', $pLower);
            if ($isRentalTips) {
                return response()->json([
                    'success' => true,
                    'prompt' => $prompt,
                    'summary' => '',
                    'ai_message' => "💡 <strong>Cẩm nang thuê phòng trọ an toàn & Lưu ý tránh bẫy đặt cọc:</strong><br><br>
                    <ol class='mb-2 ps-3'>
                        <li><strong>Tuyệt đối không chuyển cọc online</strong> khi chưa đến xem phòng trực tiếp và chưa gặp mặt chủ trọ/quản lý tòa nhà.</li>
                        <li><strong>Kiểm tra tính pháp lý:</strong> Đề nghị người cho thuê xuất trình CCCD và giấy tờ chứng minh quyền sở hữu hoặc hợp đồng ủy quyền quản lý.</li>
                        <li><strong>Hợp đồng chi tiết:</strong> Ghi rõ tiền cọc (thường là 1 tháng), điều kiện hoàn cọc, thời hạn báo trước khi trả phòng (ít nhất 30 ngày), giá điện (chuẩn nhà nước ~2.500 - 3.500đ/kWh), nước, rác, wifi và phí giữ xe.</li>
                        <li><strong>Kiểm tra hiện trạng thiết bị:</strong> Thử nước, công tắc, bóng đèn, máy lạnh; chụp ảnh hiện trạng trước khi dọn vào để không bị trừ tiền oan khi trả phòng.</li>
                    </ol>
                    <em>🛡️ NhaTroTot luôn kiểm duyệt số điện thoại và đánh giá mức độ rủi ro tin giả cho từng bài đăng để bảo vệ bạn tối đa!</em>",
                    'ai_engine' => 'NhaTro AI Assistant',
                    'rooms' => [],
                    'redirect_url' => route('tim-phong'),
                    'total_found' => 0,
                    'suggestions' => [
                        ['label' => '📍 Tìm phòng trọ an ninh Quận Tân Phú', 'prompt' => 'Tìm phòng trọ an ninh Quận Tân Phú dưới 3 triệu'],
                        ['label' => '🎓 Tìm phòng gần trường ĐH dưới 3.5tr', 'prompt' => 'Tìm phòng trọ gần trường ĐH dưới 3.5 triệu'],
                        ['label' => '🏢 Căn hộ mini có bảo vệ 24/7', 'prompt' => 'Tìm căn hộ mini có bảo vệ 24/7']
                    ]
                ]);
            }

            // D. Hướng dẫn Chủ trọ đăng tin
            $isLandlordGuide = (bool) preg_match('/(?:đăng\s*tin|dang\s*tin|đăng\s*bài|dang\s*bai|cho\s*thuê|cho\s*thue|tôi\s*là\s*chủ|chủ\s*trọ|làm\s*sao\s*để\s*đăng|cách\s*đăng|gói\s*vip|goi\s*vip|nạp\s*tiền)/iu', $pLower);
            if ($isLandlordGuide) {
                return response()->json([
                    'success' => true,
                    'prompt' => $prompt,
                    'summary' => '',
                    'ai_message' => "🏠 <strong>Hướng dẫn đăng tin cho thuê phòng trên NhaTroTot:</strong><br><br>
                    <ol class='mb-2 ps-3'>
                        <li>Đăng ký hoặc đăng nhập tài khoản Chủ trọ tại: <strong><a href='/landlord/dang-nhap' target='_blank'>Cổng Chủ Trọ</a></strong>.</li>
                        <li>Vào trang Quản lý bài đăng, bấm <strong>'Đăng tin mới'</strong>, nhập địa chỉ (hệ thống sẽ tự định vị tọa độ lên bản đồ), giá thuê, diện tích và tải ảnh phòng thật.</li>
                        <li>Tin sau khi duyệt sẽ hiển thị trực tiếp trên Bản đồ và danh sách tìm kiếm của hàng ngàn khách thuê.</li>
                    </ol>
                    <em>🌟 Mẹo: Bạn có thể nâng cấp các gói <strong>VIP Kim Cương / VIP Vàng</strong> để tin luôn nổi bật đầu trang và tiếp cận khách nhanh gấp 5 lần!</em>",
                    'ai_engine' => 'NhaTro AI Assistant',
                    'rooms' => [],
                    'redirect_url' => route('landlord.login'),
                    'total_found' => 0,
                    'suggestions' => [
                        ['label' => '🔐 Đăng ký tài khoản Chủ trọ', 'prompt' => 'Tôi muốn mở trang đăng ký chủ trọ'],
                        ['label' => '💎 Lợi ích các gói VIP chủ trọ', 'prompt' => 'Gói VIP chủ trọ có lợi ích gì']
                    ]
                ]);
            }

            // E. Liên hệ chủ trọ
            $isContactGuide = (bool) preg_match('/(?:liên\s*hệ\s*chủ|gọi\s*chủ|nhắn\s*tin\s*chủ|số\s*điện\s*thoại\s*chủ|xem\s*số|sđt\s*chủ|chat\s*với\s*chủ)/iu', $pLower);
            if ($isContactGuide) {
                return response()->json([
                    'success' => true,
                    'prompt' => $prompt,
                    'summary' => '',
                    'ai_message' => "📞 <strong>Cách thức liên hệ với chủ trọ trên NhaTroTot:</strong><br><br>
                    <ul class='mb-2 ps-3'>
                        <li><strong>Gọi điện trực tiếp:</strong> Tại trang chi tiết phòng trọ, bạn bấm vào nút <strong>'Hiện số điện thoại'</strong> hoặc <strong>'Gọi ngay'</strong> để kết nối trực tiếp với chủ trọ.</li>
                        <li><strong>Nhắn tin nội bộ an toàn:</strong> Bấm nút <strong>'Nhắn tin với chủ trọ'</strong> để chat trực tiếp trên hệ thống mà không cần chia sẻ số điện thoại cá nhân.</li>
                    </ul>",
                    'ai_engine' => 'NhaTro AI Assistant',
                    'rooms' => [],
                    'redirect_url' => route('tim-phong'),
                    'total_found' => 0,
                    'suggestions' => [
                        ['label' => '🔍 Tìm phòng trọ đang còn trống < 3tr', 'prompt' => 'Tìm phòng trọ giá dưới 3 triệu còn phòng']
                    ]
                ]);
            }

            // F. Tư vấn khu vực sinh viên / giá rẻ
            $isAreaAdvice = (bool) preg_match('/(?:nên\s*ở\s*quận\s*nào|quận\s*nào\s*rẻ|khu\s*nào\s*an\s*ninh|khu\s*sinh\s*viên|quận\s*nào\s*tiện|khu\s*vực\s*nào)/iu', $pLower);
            if ($isAreaAdvice) {
                return response()->json([
                    'success' => true,
                    'prompt' => $prompt,
                    'summary' => '',
                    'ai_message' => "📍 <strong>Gợi ý chọn khu vực trọ tại TP.HCM phù hợp với nhu cầu:</strong><br><br>
                    <ul class='mb-2 ps-3'>
                        <li><strong>Ngân sách tiết kiệm & Sinh viên (2 - 3.5 triệu/tháng):</strong> Quận Tân Phú, Bình Tân, Quận 12, Gò Vấp, Thủ Đức. Nhiều phòng rộng, có gác lửng, giá cả sinh hoạt mềm.</li>
                        <li><strong>Gần trung tâm & Các trường ĐH lớn (3.5 - 5.5 triệu/tháng):</strong> Quận 10, Tân Bình, Bình Thạnh, Phú Nhuận. Rất thuận tiện sang Q.1, Q.3 và đến các trường ĐH Bách Khoa, Hutech, UEH, Ngoại Thương.</li>
                        <li><strong>Căn hộ dịch vụ & Chung cư mini (5.5 - 10 triệu/tháng):</strong> Quận 7, Quận 2 (Thủ Đức), Bình Thạnh, Quận 1. Không gian sống văn minh, bảo vệ 24/7, full tiện nghi.</li>
                    </ul>
                    Bạn muốn tôi tìm phòng ở khu vực nào kể trên?",
                    'ai_engine' => 'NhaTro AI Assistant',
                    'rooms' => [],
                    'redirect_url' => route('tim-phong'),
                    'total_found' => 0,
                    'suggestions' => [
                        ['label' => '📍 Phòng trọ Quận Tân Phú < 3tr', 'prompt' => 'Tìm phòng trọ Quận Tân Phú dưới 3 triệu'],
                        ['label' => '🎓 Phòng trọ Quận 10 < 4tr', 'prompt' => 'Tìm phòng trọ Quận 10 dưới 4 triệu'],
                        ['label' => '❄️ Phòng trọ Bình Thạnh có máy lạnh', 'prompt' => 'Tìm phòng trọ Quận Bình Thạnh có máy lạnh']
                    ]
                ]);
            }

            // G. Cảm ơn / Tạm biệt
            $isThanksOrBye = (bool) preg_match('/(?:cảm\s*ơn|cam\s*on|thank|thanks|cmon|tạm\s*biệt|tam\s*biet|bye|tốt\s*lắm|hay\s*quá|ok\s*bot|good\s*job)/iu', $pLower);
            if ($isThanksOrBye) {
                return response()->json([
                    'success' => true,
                    'prompt' => $prompt,
                    'summary' => '',
                    'ai_message' => "Không có gì đâu nè! 😊 Rất vui được đồng hành cùng bạn. Chúc bạn sớm tìm được căn phòng trọ thật ưng ý, ấm cúng và an ninh tại NhaTroTot nhé! 🏠✨ Cần gì bạn cứ nhắn tôi nha!",
                    'ai_engine' => 'NhaTro AI Assistant',
                    'rooms' => [],
                    'redirect_url' => route('tim-phong'),
                    'total_found' => 0,
                    'suggestions' => [
                        ['label' => '🔍 Tìm phòng mới đăng hôm nay', 'prompt' => 'Tìm phòng trọ mới nhất']
                    ]
                ]);
            }

            // H. Fallback khi người dùng nhập câu chung chung / chưa có tiêu chí cụ thể
            return response()->json([
                'success' => true,
                'prompt' => $prompt,
                'summary' => '',
                'ai_message' => "Tôi đã nhận được tin nhắn của bạn! 🤔 Tuy nhiên để tìm được phòng trọ đúng ý nhất, bạn hãy chia sẻ cụ thể hơn giúp tôi nhé:<br><br>
                • 📍 <strong>Khu vực:</strong> Bạn muốn thuê ở Quận nào, tên đường hoặc gần trường ĐH nào?<br>
                • 💰 <strong>Ngân sách:</strong> Mức giá tối đa bạn dự kiến chi trả (VD: dưới 3 triệu)?<br>
                • ✨ <strong>Tiện ích:</strong> Bạn có cần gác lửng, máy lạnh, WC riêng hay giờ giấc tự do không?<br><br>
                <em>Bạn có thể chọn nhanh các mẫu gợi ý bên dưới hoặc gõ lại cho tôi nhé!</em>",
                'ai_engine' => 'NhaTro AI Assistant',
                'rooms' => [],
                'redirect_url' => route('tim-phong'),
                'total_found' => 0,
                'suggestions' => [
                    ['label' => '🎓 Gần ĐH Bách Khoa < 3.5tr', 'prompt' => 'Tìm phòng trọ gần ĐH Bách Khoa dưới 3.5 triệu'],
                    ['label' => '📍 Tân Phú / Trịnh Đình Thảo < 3tr', 'prompt' => 'Tìm phòng trọ gần 12 Trịnh Đình Thảo Tân Phú dưới 3 triệu'],
                    ['label' => '❄️ Căn hộ mini có máy lạnh', 'prompt' => 'Tìm căn hộ mini có máy lạnh dưới 4.5 triệu'],
                    ['label' => '💡 Kinh nghiệm đặt cọc phòng trọ', 'prompt' => 'Kinh nghiệm thuê phòng trọ và lưu ý đặt cọc']
                ]
            ]);
        }

        // 🌟 6. TIẾN HÀNH TRUY VẤN CSDL KHI ĐÃ CÓ TIÊU CHÍ TÌM KIẾM CỤ THỂ
        $query = RoomPost::with(['category', 'user'])
            ->where('status', 'approved')
            ->where('availability', 'available');

        // Hàm helper lọc theo địa bàn quận (chuẩn hóa ranh giới số để Quận 1 không dính vào Quận 10, 11, 12)
        $applyDistrictFilter = function($q) use ($district) {
            $q->where(function($sub) use ($district) {
                if (preg_match('/Quận\s*(\d+)/i', $district, $dm)) {
                    $dn = $dm[1];
                    $sub->whereRaw("(district REGEXP 'Quận {$dn}([^0-9]|$)' OR district REGEXP 'q\\\\.?{$dn}([^0-9]|$)' OR address REGEXP 'Quận {$dn}([^0-9]|$)' OR address REGEXP 'q\\\\.?{$dn}([^0-9]|$)')");
                } else {
                    $sub->where('district', 'like', "%{$district}%")
                        ->orWhere('address', 'like', "%{$district}%");
                }
            });
        };

        if ($lat !== null && $lng !== null) {
            $haversine = "(6371 * acos(least(1.0, greatest(-1.0, cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude))))))";
            $query->select('*')
                ->selectRaw("{$haversine} AS distance", [$lat, $lng, $lat])
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->having('distance', '<=', $radius)
                ->orderBy('distance', 'asc');
        } elseif ($district) {
            $applyDistrictFilter($query);
        }

        if ($maxPrice) {
            $query->where('price', '<=', $maxPrice);
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        if (!empty($amenities)) {
            $query->where(function($q) use ($amenities) {
                foreach ($amenities as $am) {
                    $q->orWhere('description', 'like', "%{$am}%")
                      ->orWhere('title', 'like', "%{$am}%");
                }
            });
        }

        $rooms = $query->take(4)->get();
        $aiSource = $isGeminiUsed ? 'Google Gemini 1.5' : 'NhaTro AI Assistant';
        $aiMessage = null;

        // Xử lý trung thực khi không có hoặc quá ít kết quả:
        if ($district && $rooms->isEmpty()) {
            $sameDistrictOtherRooms = RoomPost::with(['category', 'user'])
                ->where('status', 'approved')
                ->where('availability', 'available');
            $applyDistrictFilter($sameDistrictOtherRooms);
            $sameDistrictOtherRooms = $sameDistrictOtherRooms->orderBy('price', 'asc')->take(4)->get();

            if ($sameDistrictOtherRooms->isNotEmpty()) {
                $rooms = $sameDistrictOtherRooms;
                $aiMessage = "✨ <strong>{$aiSource}</strong>: Chưa tìm thấy bài đăng khớp 100% tiêu chí tại <strong>{$detectedLocation}</strong>. Dưới đây là các phòng trọ / căn hộ hiện có tại {$detectedLocation} để bạn tham khảo:";
            } else {
                $rooms = collect();
                $aiMessage = "✨ <strong>{$aiSource}</strong>: Rất tiếc, hiện tại hệ thống chưa có bài đăng phòng trọ nào tại <strong>{$detectedLocation}</strong>. Bạn vui lòng quay lại sau hoặc thử tìm kiếm ở các khu vực lân cận nhé!";
            }
        } elseif ($lat !== null && $lng !== null && $rooms->isEmpty()) {
            $rooms = collect();
            $aiMessage = "✨ <strong>{$aiSource}</strong>: Rất tiếc, hiện tại chưa tìm thấy phòng trọ nào trong bán kính {$radius}km quanh <strong>{$detectedLocation}</strong>. Bạn có thể bấm nút bên dưới để mở rộng tìm kiếm trên bản đồ nhé!";
        } elseif (!$detectedLocation && $rooms->isEmpty()) {
            $rooms = collect();
            $aiMessage = "✨ <strong>{$aiSource}</strong>: Rất tiếc, hiện tại không tìm thấy phòng trọ nào thỏa mãn đầy đủ các tiêu chí bạn yêu cầu. Hãy thử nới lỏng ngân sách hoặc giảm bớt điều kiện lọc nhé!";
        }

        $roomResults = $rooms->map(function ($r) use ($lat, $lng) {
            $p = (float) $r->price;
            return [
                'id' => $r->id,
                'title' => $r->title,
                'price' => $p,
                'price_formatted' => number_format($p, 0, ',', '.') . 'đ/tháng',
                'area' => $r->area ? $r->area . ' m²' : 'Chưa cập nhật',
                'address' => $r->address,
                'category' => $r->category?->name ?? 'Phòng trọ',
                'distance' => isset($r->distance) ? round((float) $r->distance, 1) : null,
                'image_url' => $r->image_path ? asset('storage/' . $r->image_path) : 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=600&auto=format&fit=crop&q=80',
                'url' => route('room.show', array_merge(['post' => $r->id], ($lat && $lng) ? ['lat' => $lat, 'lng' => $lng] : [])),
            ];
        });

        // 7. Xây dựng URL chuyển hướng bản đồ
        $searchParams = [];
        if ($detectedLocation) $searchParams['keyword'] = $detectedLocation;
        if ($lat && $lng) {
            $searchParams['lat'] = $lat;
            $searchParams['lng'] = $lng;
            $searchParams['radius'] = $radius;
        }
        if ($maxPrice) $searchParams['gia'] = $maxPrice;
        if ($categoryId) $searchParams['loai_phong'] = $categoryId;
        $redirectUrl = route('tim-phong', $searchParams);

        // 8. Tạo tóm tắt và câu trả lời tự nhiên
        $summaryParts = [];
        if ($detectedLocation) $summaryParts[] = "📍 {$detectedLocation}";
        if ($priceLabel) $summaryParts[] = "💰 {$priceLabel}";
        if ($categoryName) $summaryParts[] = "🏠 {$categoryName}";
        if (!empty($amenities)) $summaryParts[] = "✨ " . implode(', ', $amenities);

        $summaryText = implode(' • ', $summaryParts);
        $count = $roomResults->count();

        if ($aiMessage === null) {
            $greetingPrefix = $isGreeting ? "Dạ chào bạn! " : "";
            if ($geminiAdvice) {
                $aiMessage = "{$greetingPrefix}✨ <strong>{$aiSource}</strong>: {$geminiAdvice}<br><span class='text-muted small'>Đã tìm thấy {$count} phòng trọ phù hợp nhất:</span>";
            } else {
                $aiMessage = "{$greetingPrefix}✨ <strong>{$aiSource}</strong> đã phân tích yêu cầu của bạn và tìm thấy <strong>{$count} phòng trọ phù hợp nhất</strong>:";
            }
        }

        $suggestions = [];
        if ($detectedLocation) {
            $suggestions[] = ['label' => "📍 Xem thêm quanh {$detectedLocation}", 'prompt' => "Tìm phòng trọ tại {$detectedLocation}"];
        }
        $suggestions[] = ['label' => '💡 Kinh nghiệm đặt cọc phòng', 'prompt' => 'Kinh nghiệm thuê phòng trọ và lưu ý đặt cọc'];

        return response()->json([
            'success' => true,
            'prompt' => $prompt,
            'summary' => $summaryText,
            'ai_message' => $aiMessage,
            'ai_engine' => $isGeminiUsed ? 'Google Gemini 1.5 Flash' : 'NhaTro AI Assistant',
            'criteria' => [
                'location' => $detectedLocation,
                'lat' => $lat,
                'lng' => $lng,
                'radius' => $radius,
                'max_price' => $maxPrice,
                'category_id' => $categoryId,
                'amenities' => $amenities
            ],
            'rooms' => $roomResults,
            'redirect_url' => $redirectUrl,
            'total_found' => $count,
            'suggestions' => $suggestions
        ]);
    }
}