<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Brute-force protection:
        //  - max 5 tries per minute for the same email + IP
        //  - max 20 tries per minute from one IP (stops trying many emails)
        $emailKey = 'admin-login:' . mb_strtolower((string) $credentials['email']) . '|' . $request->ip();
        $ipKey = 'admin-login-ip:' . $request->ip();

        if (RateLimiter::tooManyAttempts($emailKey, 5) || RateLimiter::tooManyAttempts($ipKey, 20)) {
            $seconds = max(RateLimiter::availableIn($emailKey), RateLimiter::availableIn($ipKey));

            return back()
                ->withErrors(['email' => 'تلاش‌های ورود بیش از حد مجاز است. لطفاً ' . max(1, $seconds) . ' ثانیه دیگر دوباره امتحان کنید.'])
                ->onlyInput('email');
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            if (! Auth::user()->is_admin) {
                Auth::logout();
                RateLimiter::hit($emailKey, 60);
                RateLimiter::hit($ipKey, 60);

                return back()->withErrors(['email' => 'این حساب دسترسی مدیر ندارد.']);
            }

            RateLimiter::clear($emailKey);
            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'));
        }

        RateLimiter::hit($emailKey, 60);
        RateLimiter::hit($ipKey, 60);

        return back()->withErrors(['email' => 'ایمیل یا رمز عبور درست نیست.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    public function showPassword()
    {
        return view('admin.password');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', 'different:current_password', Password::min(10)->letters()->numbers()],
        ], [], [
            'current_password' => 'رمز عبور فعلی',
            'password' => 'رمز عبور جدید',
        ]);

        $user = $request->user();
        $user->password = $data['password']; // hashed automatically by the User model cast
        $user->save();

        $request->session()->regenerate();

        return back()->with('status', 'رمز عبور با موفقیت تغییر کرد.');
    }
}
