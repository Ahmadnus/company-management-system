<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /**
     * عرض صفحة تسجيل الدخول
     */
    public function showLogin()
    {
        // إذا كان المستخدم مسجلاً بالفعل، حوّله لوحة التحكم
        if (auth()->check()) {
            return $this->redirectAuthenticated();
        }

        return view('auth.login');
    }

    /**
     * معالجة طلب تسجيل الدخول
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required'    => 'البريد الإلكتروني مطلوب.',
            'email.email'       => 'أدخل بريداً إلكترونياً صحيحاً.',
            'password.required' => 'كلمة المرور مطلوبة.',
        ]);

        // محاولة تسجيل الدخول
        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة.',
            ]);
        }

        $user = auth()->user();

        // التحقق من أن الحساب نشط
        if (! $user->is_active) {
            Auth::logout();
            throw ValidationException::withMessages([
                'email' => 'تم تعطيل حسابك. تواصل مع المدير.',
            ]);
        }

        // تجديد الجلسة (حماية من CSRF)
        $request->session()->regenerate();

        return $this->redirectAuthenticated();
    }

    /**
     * تسجيل الخروج
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'تم تسجيل الخروج بنجاح.');
    }

    /**
     * توجيه المستخدم بحسب دوره
     */
    private function redirectAuthenticated()
    {
        return match (auth()->user()->role) {
            'manager'  => redirect()->route('manager.dashboard'),
            'employee' => redirect()->route('employee.dashboard'),
            default    => redirect()->route('login'),
        };
    }
}
