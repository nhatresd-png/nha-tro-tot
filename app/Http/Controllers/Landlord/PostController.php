<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\RoomPost;
use App\Services\SpamRiskScoringService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $ownerId = $this->userId($request);
        $query = RoomPost::query()->where('user_id', $ownerId)->with(['category', 'images'])
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->when($request->filled('search'), fn ($query) => $query->where(function ($query) use ($request): void {
                $search = $request->string('search')->toString();
                $query->where('title', 'like', "%{$search}%")->orWhere('address', 'like', "%{$search}%");
            }));
        $baseQuery = RoomPost::query()->where('user_id', $ownerId);

        return view('landlord.index', ['posts' => $query->latest()->paginate(9)->withQueryString(), 'counts' => [
            'all' => (clone $baseQuery)->count(),
            'approved' => (clone $baseQuery)->where('status', 'approved')->count(),
            'pending' => (clone $baseQuery)->where('status', 'pending')->count(),
            'rejected' => (clone $baseQuery)->where('status', 'rejected')->count(),
        ]]);
    }

    public function create(): View
    {
        return view('landlord.create', ['categories' => $this->categories()]);
    }

    public function store(Request $request, SpamRiskScoringService $riskService): RedirectResponse
    {
        $data = $this->validated($request, false);
        $data['user_id'] = $this->userId($request);
        $data['status'] = 'pending';
        $data['location_privacy'] = $request->input('location_privacy', 'exact') ?: 'exact';

        // Lấy danh sách ảnh đã upload (đã được validate tối thiểu 3 ảnh)
        $uploadedFiles = $request->file('images', []);
        
        // Ảnh đầu tiên làm ảnh đại diện chính của phòng
        $firstPath = $uploadedFiles[0]->store('room-posts', 'public');
        $data['image_path'] = $firstPath;

        $post = RoomPost::create($data);

        // Lưu ảnh đại diện vào bảng room_post_images
        $post->images()->create([
            'image_path' => $firstPath,
            'is_primary' => true,
        ]);

        // Lưu tất cả các ảnh chi tiết còn lại vào bảng room_post_images
        for ($i = 1; $i < count($uploadedFiles); $i++) {
            $path = $uploadedFiles[$i]->store('room-posts', 'public');
            $post->images()->create([
                'image_path' => $path,
                'is_primary' => false,
            ]);
        }

        // Tính điểm rủi ro và phát hiện tin giả tự động
        $riskService->calculateRisk($post);

        return redirect()->route('landlord.posts.index')->with('success', 'Tin đăng đã được tải đủ hình ảnh chi tiết và gửi cho Admin phê duyệt.');
    }

    public function edit(Request $request, RoomPost $post): View
    {
        $this->ensureOwnership($request, $post);

        return view('landlord.edit', [
            'post' => $post->load('images'),
            'categories' => $this->categories(),
        ]);
    }

    public function updateAvailability(Request $request, RoomPost $post): RedirectResponse
    {
        $this->ensureOwnership($request, $post);
        $data = $request->validate(['availability' => ['required', 'in:available,unavailable']]);
        $post->update($data);

        return back()->with('success', $data['availability'] === 'available' ? 'Đã cập nhật: phòng còn trống.' : 'Đã cập nhật: phòng đã hết.');
    }

    public function update(Request $request, RoomPost $post, SpamRiskScoringService $riskService): RedirectResponse
    {
        $this->ensureOwnership($request, $post);
        $data = $this->validated($request, true);

        $deleteIds = $request->input('delete_images', []);
        $existingCount = $post->images()->count();
        if ($existingCount === 0 && !empty($post->image_path)) {
            $existingCount = 1;
        }

        $deleteCount = count($deleteIds);
        $newFiles = $request->file('images', []);
        $newCount = count($newFiles);

        $finalCount = max(0, $existingCount - $deleteCount) + $newCount;

        // Bắt buộc phải duy trì tối thiểu 3 ảnh chi tiết
        if ($finalCount < 3) {
            return back()->withInput()->withErrors([
                'images' => "Chủ trọ buộc phải duy trì tối thiểu 3 hình ảnh chi tiết để bài đăng đủ điều kiện cho Admin duyệt (Hiện tại chỉ còn {$finalCount} ảnh).",
            ]);
        }

        // Xóa các ảnh được chủ trọ chọn xóa
        if (!empty($deleteIds)) {
            $imagesToDelete = $post->images()->whereIn('id', $deleteIds)->get();
            foreach ($imagesToDelete as $img) {
                Storage::disk('public')->delete($img->image_path);
                $img->delete();
            }
        }

        // Tải lên các ảnh chi tiết mới
        foreach ($newFiles as $file) {
            $path = $file->store('room-posts', 'public');
            $post->images()->create([
                'image_path' => $path,
                'is_primary' => false,
            ]);
        }

        // Đảm bảo luôn có 1 ảnh đại diện chính
        $primaryImage = $post->images()->where('is_primary', true)->first() ?? $post->images()->first();
        if ($primaryImage) {
            $primaryImage->update(['is_primary' => true]);
            $data['image_path'] = $primaryImage->image_path;
        }

        $data['location_privacy'] = $request->input('location_privacy', 'exact') ?: 'exact';
        $data['status'] = 'pending';
        $data['rejection_reason'] = null;
        $post->update($data);

        // Đánh giá lại rủi ro sau khi cập nhật nội dung
        $riskService->calculateRisk($post);

        return redirect()->route('landlord.posts.index')->with('success', 'Tin đăng đã được cập nhật đủ ảnh chi tiết và gửi duyệt lại.');
    }

    public function destroy(Request $request, RoomPost $post): RedirectResponse
    {
        $this->ensureOwnership($request, $post);
        if ($post->image_path) {
            Storage::disk('public')->delete($post->image_path);
        }
        foreach ($post->images as $img) {
            Storage::disk('public')->delete($img->image_path);
            $img->delete();
        }
        $post->delete();

        return redirect()->route('landlord.posts.index')->with('success', 'Đã xóa tin đăng.');
    }

    /** @return Collection<int, Category> */
    private function categories(): Collection
    {
        return Category::query()->where('is_active', true)->orderBy('name')->get();
    }

    /** @return array<string, mixed> */
    private function validated(Request $request, bool $isUpdate = false): array
    {
        $rules = [
            'category_id' => ['nullable', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'district' => ['nullable', 'string', 'max:100'],
            'ward' => ['nullable', 'string', 'max:100'],
            'street_address' => ['nullable', 'string', 'max:255'],
            'landmark_note' => ['nullable', 'string', 'max:255'],
            'location_privacy' => ['nullable', 'in:exact,approximate'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'price' => ['required', 'numeric', 'min:0'],
            'area' => ['nullable', 'numeric', 'min:0'],
        ];

        if ($isUpdate) {
            $rules['images'] = ['nullable', 'array', 'max:10'];
            $rules['images.*'] = ['image', 'mimes:jpeg,png,jpg,webp', 'max:5120'];
            $rules['delete_images'] = ['nullable', 'array'];
            $rules['delete_images.*'] = ['integer'];
        } else {
            // Chủ trọ buộc phải tải lên đủ ảnh (tối thiểu 3 ảnh chi tiết) mới được gửi bài cho admin duyệt
            $rules['images'] = ['required', 'array', 'min:3', 'max:10'];
            $rules['images.*'] = ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'];
        }

        $messages = [
            'title.required' => 'Vui lòng nhập tiêu đề bài đăng phòng trọ.',
            'address.required' => 'Vui lòng cung cấp địa chỉ cụ thể của phòng trọ.',
            'price.required' => 'Vui lòng nhập giá thuê mỗi tháng.',
            'price.numeric' => 'Giá thuê phải là một số hợp lệ.',
            'images.required' => 'Chủ trọ bắt buộc phải tải lên hình ảnh chi tiết của phòng trọ.',
            'images.min' => 'Chủ trọ buộc phải tải lên tối thiểu :min hình ảnh chi tiết (ví dụ: phòng ngủ, nhà vệ sinh, ban công/bếp...) mới được gửi duyệt bài.',
            'images.max' => 'Bạn chỉ được tải lên tối đa :max hình ảnh.',
            'images.*.image' => 'Mỗi tệp tải lên phải là hình ảnh hợp lệ.',
            'images.*.mimes' => 'Hình ảnh phải có định dạng JPG, JPEG, PNG hoặc WEBP.',
            'images.*.max' => 'Mỗi hình ảnh không được vượt quá dung lượng 5MB.',
        ];

        return $request->validate($rules, $messages);
    }

    private function userId(Request $request): int
    {
        return (int) Auth::id();
    }

    private function ensureOwnership(Request $request, RoomPost $post): void
    {
        abort_unless($post->user_id === $this->userId($request), 404);
    }
}
