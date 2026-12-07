<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Support\Facades\Password;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }


    public function login(Request $request): RedirectResponse
    {
        // 1. Validate dữ liệu
        $credentials = $request->validate([
            'email' => ['bail', 'required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.string' => 'Mật khẩu không hợp lệ.',
        ]);

        // 2. Kiểm tra thông tin đăng nhập
        if (!Auth::attempt($credentials)) {
            return back()->withErrors([
                'email' => 'Email hoặc mật khẩu không chính xác.',
            ])->onlyInput('email');
        }

        // 3. Tạo lại session
        $request->session()->regenerate();

        // 4. Lấy thông tin User
        $user = $request->user();

        if (!$user instanceof User) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Không tìm thấy thông tin tài khoản hợp lệ.',
                ]);
        }

        // 5. Admin: chuyển đến trang quản trị
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // 6. Customer: kiểm tra email đã xác thực chưa
        if ($user->role === 'customer') {

            if (!$user->hasVerifiedEmail()) {
                $email = $user->email;

                // Đăng xuất customer chưa xác thực
                Auth::logout();

                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('verification.notice')
                    ->with('email', $email)
                    ->with('warning', 'Tài khoản chưa xác thực email. Vui lòng kiểm tra hộp thư của bạn.');
            }

            return redirect()->route('home');
        }

        // 7. Role không hợp lệ
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->withErrors([
                'email' => 'Tài khoản không có quyền truy cập hợp lệ.',
            ]);
    }


    public function showRegister(): View
    {
        return view('auth.register');
    }

    // public function register(Request $request): RedirectResponse
    // {
    //     $validated = $request->validate([
    //         'name' => ['bail', 'required', 'string', 'max:255'],
    //         'email' => ['bail', 'required', 'email', 'max:255', 'unique:users,email'],
    //         'password' => ['bail', 'required', 'string', 'min:8'],
    //         'password_confirmation' => ['bail', 'required', 'same:password'],
    //     ], [
    //         'name.required' => 'Vui lòng nhập họ tên.',
    //         'name.string' => 'Họ tên không hợp lệ.',
    //         'name.max' => 'Họ tên tối đa 255 ký tự.',

    //         'email.required' => 'Vui lòng nhập email.',
    //         'email.email' => 'Email không đúng định dạng.',
    //         'email.max' => 'Email tối đa 255 ký tự.',
    //         'email.unique' => 'Email này đã được đăng ký.',

    //         'password.required' => 'Vui lòng nhập mật khẩu.',
    //         'password.string' => 'Mật khẩu không hợp lệ.',
    //         'password.min' => 'Mật khẩu phải có ít nhất 8 ký tự.',

    //         'password_confirmation.required' => 'Vui lòng nhập lại mật khẩu.',
    //         'password_confirmation.same' => 'Mật khẩu xác nhận không khớp.',
    //     ]);

    //     User::create([
    //         'name' => $validated['name'],
    //         'email' => $validated['email'],
    //         'password' => $validated['password'],
    //     ]);

    //     return redirect()->route('login')
    //         ->with('success', 'Đăng ký thành công. Bạn có thể đăng nhập ngay.');
    // }


    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['bail', 'required', 'string', 'max:255'],
            'email' => ['bail', 'required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['bail', 'required', 'string', 'min:8'],
            'password_confirmation' => ['bail', 'required', 'same:password'],
        ], [
            'name.required' => 'Vui lòng nhập họ tên.',
            'name.string' => 'Họ tên không hợp lệ.',
            'name.max' => 'Họ tên tối đa 255 ký tự.',
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
            'email.max' => 'Email tối đa 255 ký tự.',
            'email.unique' => 'Email này đã được đăng ký.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.string' => 'Mật khẩu không hợp lệ.',
            'password.min' => 'Mật khẩu phải có ít nhất 8 ký tự.',
            'password_confirmation.required' => 'Vui lòng nhập lại mật khẩu.',
            'password_confirmation.same' => 'Mật khẩu xác nhận không khớp.',
        ]);

        $user = User::create([
    'name' => $validated['name'],
    'email' => $validated['email'],
    'password' => Hash::make($validated['password']),
    'role' => 'customer',
]);

        event(new Registered($user));

        // Đảm bảo người dùng không còn trạng thái đăng nhập
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('verification.notice')
            ->with('email', $user->email);
    }
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function showForgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        // Validate email
        $request->validate([
            'email' => ['bail', 'required', 'email'],
        ], [
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
        ]);

        // Gửi email chứa liên kết đặt lại mật khẩu
        $status = Password::sendResetLink(
            $request->only('email')
        );

        // Kiểm tra kết quả
        if ($status === Password::RESET_LINK_SENT) {
            return back()->with(
                'success',
                'Liên kết đặt lại mật khẩu đã được gửi đến email của bạn.'
            );
        }

        return back()->withErrors([
            'email' => 'Không thể gửi liên kết. Vui lòng kiểm tra lại email hoặc thử lại sau.',
        ])->onlyInput('email');
    }
    public function showResetForm(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }
    public function resetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.required' => 'Vui lòng nhập mật khẩu mới.',
            'password.min' => 'Mật khẩu phải có ít nhất 8 ký tự.',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp.',
        ]);

        $status = Password::reset(
            $request->only(
                'email',
                'password',
                'password_confirmation',
                'token'
            ),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route('login')
                ->with('success', 'Đặt lại mật khẩu thành công. Vui lòng đăng nhập lại.');
        }

        return back()
            ->withErrors([
                'email' => 'Liên kết đặt lại mật khẩu không hợp lệ hoặc đã hết hạn.',
            ])
            ->withInput($request->only('email'));
    }
}
