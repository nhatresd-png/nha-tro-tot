<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin(Request $request): RedirectResponse
    {
        if (Auth::check() && Auth::user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('tenant.login', [
            'redirect' => route('admin.dashboard'),
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        return app(\App\Http\Controllers\AuthController::class)->store($request);
    }

    public function logout(Request $request): RedirectResponse
    {
        return app(\App\Http\Controllers\AuthController::class)->destroy($request);
    }
}