<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class LandlordAuthenticate
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('tenant.login', ['role' => 'landlord', 'redirect' => $request->fullUrl()])
                ->with('error', 'Vui lòng đăng nhập tài khoản Chủ trọ.');
        }

        $user = Auth::user();
        if (! $user->isLandlord() && ! $user->isAdmin()) {
            return redirect()->route('tenant.login', ['role' => 'landlord', 'redirect' => $request->fullUrl()])
                ->with('error', 'Tài khoản của bạn không có quyền truy cập Kênh Chủ trọ. Vui lòng đăng nhập tài khoản Chủ trọ.');
        }

        return $next($request);
    }
}