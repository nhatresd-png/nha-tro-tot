<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\RoomPost;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class FavoriteController extends Controller
{
    /**
     * Hiển thị trang danh sách phòng trọ yêu thích
     */
    public function index(): View
    {
        $user = Auth::user();

        if ($user) {
            // Lấy danh sách phòng yêu thích riêng của tài khoản này từ Database
            $rooms = $user->favoriteRooms()
                ->with(['category', 'user'])
                ->where('status', 'approved')
                ->latest('favorites.created_at')
                ->get();
            $initialIds = $rooms->pluck('id')->map(fn ($id) => (string) $id)->values()->all();
        } else {
            // Khách chưa đăng nhập: Không cấp danh sách phòng yêu thích, bắt buộc phải đăng nhập
            $rooms = collect();
            $initialIds = [];
        }

        $favoriteRooms = $rooms->map(function (RoomPost $room): array {
            return [
                'id' => (string) $room->id,
                'title' => $room->title,
                'address' => $room->address,
                'category_name' => $room->category?->name ?? 'Phòng trọ',
                'location' => ($room->category?->name ?? 'Phòng trọ').' • '.$room->address,
                'price' => number_format((float) $room->price, 0, ',', '.').'đ/tháng',
                'price_raw' => (float) $room->price,
                'price_formatted' => number_format((float) $room->price, 0, ',', '.').' đ/th',
                'area' => $room->area ? $room->area.' m²' : 'Đang cập nhật',
                'details' => $room->area ? $room->area.' m²' : 'Chưa cập nhật diện tích',
                'image' => $room->image_path ? asset('storage/'.$room->image_path) : 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=600&auto=format&fit=crop&q=80',
                'availability' => $room->availability,
                'is_vip' => $room->isVip(),
                'vip_level' => (int) $room->vip_level,
                'vip_badge' => $room->vip_badge,
                'url' => route('room.show', $room),
            ];
        })->values()->all();

        return view('yeu-thich', [
            'favoriteRooms' => $favoriteRooms,
            'initialIds' => $initialIds,
            'isAuth' => Auth::check(),
            'currentUserId' => Auth::id() ?? 'guest',
            'currentUserRole' => $user ? ($user->role ?? ($user->is_admin ? 'admin' : 'tenant')) : 'guest',
        ]);
    }

    /**
     * API Bật / Tắt yêu thích cho 1 phòng
     */
    public function toggle(Request $request): JsonResponse
    {
        $request->validate([
            'room_id' => ['required'],
        ]);

        $roomId = (int) $request->input('room_id');
        $room = RoomPost::find($roomId);

        if (! $room) {
            return response()->json([
                'success' => false,
                'message' => 'Phòng trọ không tồn tại hoặc đã bị xóa.',
            ], 404);
        }

        if (! Auth::check()) {
            return response()->json([
                'success' => false,
                'require_login' => true,
                'message' => 'Vui lòng đăng nhập để lưu phòng trọ vào danh sách yêu thích.',
            ], 401);
        }

        $userId = Auth::id();
        $fav = Favorite::where('user_id', $userId)->where('room_post_id', $roomId)->first();

        if ($fav) {
            $fav->delete();
            $isFavorited = false;
            $message = 'Đã bỏ phòng khỏi danh sách yêu thích.';
        } else {
            Favorite::create([
                'user_id' => $userId,
                'room_post_id' => $roomId,
            ]);
            $isFavorited = true;
            $message = 'Đã thêm phòng vào danh sách yêu thích!';
        }

        $count = Favorite::where('user_id', $userId)->count();

        return response()->json([
            'success' => true,
            'guest' => false,
            'favorited' => $isFavorited,
            'count' => $count,
            'message' => $message,
            'ids' => Auth::user()->favoriteRooms()->pluck('room_posts.id')->map(fn ($id) => (string) $id)->values()->all(),
        ]);
    }

    /**
     * API Lấy danh sách ID phòng yêu thích của tài khoản hiện tại
     */
    public function getIds(): JsonResponse
    {
        if (! Auth::check()) {
            return response()->json([
                'auth' => false,
                'ids' => [],
                'count' => 0,
            ]);
        }

        $ids = Auth::user()->favoriteRooms()->pluck('room_posts.id')->map(fn ($id) => (string) $id)->values()->all();

        return response()->json([
            'auth' => true,
            'ids' => $ids,
            'count' => count($ids),
        ]);
    }

    /**
     * API Đồng bộ danh sách yêu thích từ khách sang tài khoản khi vừa đăng nhập
     */
    public function sync(Request $request): JsonResponse
    {
        if (! Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Chưa đăng nhập'], 401);
        }

        $user = Auth::user();
        $roomIds = $request->input('room_ids', []);
        $userId = $user->id;

        // Chỉ đồng bộ vào tài khoản Người thuê (Tenant), không đồng bộ vào Admin hay Chủ trọ
        if (! $user->isAdmin() && ! $user->isLandlord()) {
            if (is_array($roomIds) && count($roomIds) > 0) {
                foreach ($roomIds as $id) {
                    $cleanId = (int) $id;
                    if ($cleanId > 0 && RoomPost::where('id', $cleanId)->exists()) {
                        Favorite::firstOrCreate([
                            'user_id' => $userId,
                            'room_post_id' => $cleanId,
                        ]);
                    }
                }
            }
        }

        $ids = $user->favoriteRooms()->pluck('room_posts.id')->map(fn ($id) => (string) $id)->values()->all();

        return response()->json([
            'success' => true,
            'ids' => $ids,
            'count' => count($ids),
        ]);
    }
}
