<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => ['required','email'],
        'password' => ['required','string'],
    ]);

    $remember = $request->boolean('remember');

    if (Auth::attempt($credentials, $remember)) {
        $request->session()->regenerate();

        /** @var User $user */
        $user = auth()->user();

        // update last_login_at
        $user->forceFill(['last_login_at' => now()])->save();

        // activity log
        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'login',
            'description' => 'User login',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Login berhasil.');
    }

    // gagal login: kirim errors + flash error (biar pasti tampil)
    return back()
        ->withInput($request->only('email'))
        ->with('error', 'Email atau password salah.') // untuk partial flash (jika kamu pakai session('error'))
        ->withErrors([
            'email' => 'Email atau password salah.',
        ]);
}

    public function logout(Request $request)
    {
        // activity log sebelum logout
        if (auth()->check()) {
            ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => 'logout',
                'description' => 'User logout',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logout berhasil.');
    }
}
