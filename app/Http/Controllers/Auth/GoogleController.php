<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            // البحث عن مستخدم موجود أو إنشاء جديد
            $user = User::where('email', $googleUser->email)->first();

            if (!$user) {
                $user = User::create([
                    'name' => $googleUser->name,
                    'email' => $googleUser->email,
                    'provider' => 'google', // لحفظ طريقة التسجيل
                    'provider_id' => $googleUser->id,
                    'password' => bcrypt(uniqid()), // كلمة مرور عشوائية (لن تستخدم)
                ]);
            }

            Auth::login($user);
            return redirect('/'); // توجيه المستخدم بعد تسجيل الدخول

        } catch (\Exception $e) {
            return redirect('/login')->with('error', 'حدث خطأ أثناء تسجيل الدخول عبر Google');
        }
    }
}
