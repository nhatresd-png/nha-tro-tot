<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\RoomPost;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $posts = RoomPost::with(['user', 'category'])
            ->when($request->filled('search'), fn ($query) => $query->where(function ($query) use ($request): void {
                $query->where('title', 'like', '%'.$request->string('search').'%')
                    ->orWhere('address', 'like', '%'.$request->string('search').'%');
            }))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('category_id'), fn ($query) => $query->where('category_id', $request->integer('category_id')))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.posts', ['posts' => $posts, 'categories' => Category::where('is_active', true)->orderBy('name')->get()]);
    }

    public function moderation(Request $request): View
    {
        $request->merge(['status' => 'pending']);

        return $this->index($request);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.posts-form', ['post' => new RoomPost, 'categories' => Category::where('is_active', true)->orderBy('name')->get()]);
    }

    public function show(RoomPost $post): View
    {
        return view('admin.post-show', ['post' => $post->load(['user', 'category', 'images'])]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->session()->get('admin_id');
        $data['status'] = 'approved';
        $data['image_path'] = $request->file('image')?->store('room-posts', 'public');
        RoomPost::create($data);

        return redirect()->route('admin.posts.index')->with('success', 'Đã thêm phòng trọ.');
    }

    /**
     * Display the specified resource.
     */
    public function edit(RoomPost $post): View
    {
        return view('admin.posts-form', ['post' => $post, 'categories' => Category::where('is_active', true)->orderBy('name')->get()]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, RoomPost $post): RedirectResponse
    {
        $data = $this->validated($request);
        if ($request->hasFile('image')) {
            if ($post->image_path) {
                Storage::disk('public')->delete($post->image_path);
            }
            $data['image_path'] = $request->file('image')->store('room-posts', 'public');
        }
        $post->update($data);

        return redirect()->route('admin.posts.index')->with('success', 'Đã cập nhật phòng trọ.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RoomPost $post): RedirectResponse
    {
        if ($post->image_path) {
            Storage::disk('public')->delete($post->image_path);
        }
        $post->delete();

        return back()->with('success', 'Đã xóa tin đăng.');
    }

    public function status(Request $request, RoomPost $post): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', 'in:pending,approved,rejected']]);
        $post->update(['status' => $data['status'], 'rejection_reason' => $data['status'] === 'rejected' ? $request->input('reason') : null]);

        return back()->with('success', 'Đã cập nhật trạng thái tin đăng.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'category_id' => ['nullable', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'address' => ['required', 'string', 'max:255'],
            'landmark_note' => ['nullable', 'string', 'max:255'],
            'location_privacy' => ['nullable', 'in:exact,approximate'],
            'price' => ['required', 'numeric', 'min:0'],
            'area' => ['nullable', 'numeric', 'min:0'],
            'image' => ['nullable', 'image', 'max:5120'],
        ]);
    }
}
