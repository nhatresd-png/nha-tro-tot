<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin(): RedirectResponse
    {
        if (Auth::check()) {
            if (Auth::user()->isLandlord() || Auth::user()->isAdmin()) {
                return redirect()->route('landlord.posts.index');
            }
            return redirect()->route('home');
        }

        return redirect()->route('tenant.login', [
            'role' => 'landlord',
            'redirect' => route('landlord.posts.index'),
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        return app(\App\Http\Controllers\AuthController::class)->store($request);
    }

    public function showRegister(): RedirectResponse
    {
        return redirect()->route('tenant.register', ['role' => 'landlord']);
    }

    public function register(Request $request): RedirectResponse
    {
        return app(\App\Http\Controllers\AuthController::class)->storeRegistration($request);
    }

    public function logout(Request $request): RedirectResponse
    {
        return app(\App\Http\Controllers\AuthController::class)->destroy($request);
    }
}