<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminAuthenticate
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            if ($adminId = $request->session()->get('admin_id')) {
                Auth::loginUsingId($adminId);
            }
        }

        if (! Auth::check()) {
            return redirect()->route('tenant.login', ['redirect' => $request->fullUrl()])
                ->with('error', 'Vui lòng đăng nhập với tài khoản Quản trị viên để truy cập trang này.');
        }

        if (! Auth::user()->isAdmin()) {
            return redirect()->route('tenant.login', ['redirect' => $request->fullUrl()])
                ->with('error', 'Tài khoản hiện tại không có quyền Quản trị viên. Vui lòng đăng nhập tài khoản Quản trị.');
        }

        return $next($request);
    }
}