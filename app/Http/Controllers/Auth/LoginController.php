<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        return view('auth.login', [
            'platformReady' => User::where('role', User::ROLE_SUPER_ADMIN)->exists(),
        ]);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'These credentials do not match our records.'])
                ->onlyInput('email');
        }

        $user = $request->user();

        if (! $user->isActiveAccount()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors(['email' => 'Your account is suspended. Contact support.'])->onlyInput('email');
        }

        if ($user->belongsToTenant()) {
            $tenant = $user->tenant()->first();

            if ($tenant === null || ! $tenant->canAccess()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                $message = $tenant?->isSuspended()
                    ? 'Your gym account is suspended. Contact the platform administrator.'
                    : 'Your gym free trial has ended. The platform administrator must approve it before you can continue.';

                return back()->withErrors(['email' => $message])->onlyInput('email');
            }
        }

        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
