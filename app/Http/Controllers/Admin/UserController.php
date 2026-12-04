<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('admin.users', ['users' => User::where('is_admin', false)->latest()->paginate(15)]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function toggleStatus(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is_admin, 403);
        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('success', $user->is_active ? 'Đã mở khóa tài khoản.' : 'Đã khóa tài khoản.');
    }
}
