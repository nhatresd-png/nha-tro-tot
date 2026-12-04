<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\RoomPost;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'totalPosts' => RoomPost::count(),
            'approvedPosts' => RoomPost::where('status', 'approved')->count(),
            'pendingPosts' => RoomPost::where('status', 'pending')->count(),
            'categoriesCount' => Category::count(),
            'landlords' => User::where('is_admin', false)->count(),
            'pendingPostsList' => RoomPost::with(['user', 'category'])->where('status', 'pending')->latest()->take(10)->get(),
            'popularCategories' => Category::withCount('roomPosts')->orderByDesc('room_posts_count')->take(5)->get(),
        ]);
    }
}
