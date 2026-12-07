
<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Customer\ProductController as CustomerProductController;
use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\Route;

// Guest: đăng nhập, đăng ký
Route::middleware('guest')->group(function () {
    Route::middleware('guest')->group(function () {
        // Login
        Route::get('/login', [AuthController::class, 'showLogin'])
            ->name('login');

        Route::post('/login', [AuthController::class, 'login'])
            ->name('login.submit');

        // Register
        Route::get('/register', [AuthController::class, 'showRegister'])
            ->name('register');

        Route::post('/register', [AuthController::class, 'register'])
            ->name('register.submit');

        // Forgot password
        Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])
            ->name('password.request');

        Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
            ->name('password.email');

        // Reset password
        Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])
            ->name('password.reset');

        Route::post('/reset-password', [AuthController::class, 'resetPassword'])
            ->name('password.update');
    });
});

// Trang thông báo xác thực email
// Không sử dụng middleware auth
Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->name('verification.notice');

// Xử lý liên kết xác thực email từ Gmail
// Không yêu cầu người dùng đăng nhập
Route::get('/email/verify/{id}/{hash}', function (
    string $id,
    string $hash
) {
    $user = User::findOrFail($id);

    // Kiểm tra chữ ký và hash email
    if (!hash_equals(
        sha1($user->getEmailForVerification()),
        $hash
    )) {
        abort(403, 'Liên kết xác thực không hợp lệ.');
    }

    // Xác thực email nếu chưa xác thực
    if (!$user->hasVerifiedEmail()) {
        $user->markEmailAsVerified();

        event(new Verified($user));
    }

    return redirect()->route('login')
        ->with('success', 'Xác thực email thành công! Bạn có thể đăng nhập ngay.');

})->middleware(['signed', 'throttle:6,1'])
  ->name('verification.verify');

// Đăng xuất
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});

// Customer: yêu cầu đăng nhập, đúng role và xác thực email
Route::middleware(['auth', 'role:customer', 'verified'])->group(function () {
    Route::get('/', [CustomerProductController::class, 'index'])->name('home');
    Route::get('/products/{product}', [CustomerProductController::class, 'show'])
        ->name('customer.products.show');

    // Các route Customer khác đặt tại đây
});

// Admin: không bắt buộc xác thực email
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::view('/', 'admin.dashboard')->name('dashboard');

        Route::resource('categories', CategoryController::class);
        Route::resource('products', AdminProductController::class);
    });
