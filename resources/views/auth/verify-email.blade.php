@extends('layouts.auth')

@section('content')
    <div class="w-full max-w-md mx-auto text-center">
        <div class="mb-5">
            <div class="text-5xl">📧</div>
        </div>

        <h1 class="text-2xl font-bold text-gray-800 mb-3">
            Xác thực địa chỉ email
        </h1>

        <p class="text-gray-600 mb-6">
            Chúng tôi đã gửi một liên kết xác thực đến email
            <strong>{{ session('email') }}</strong>.

            Vui lòng kiểm tra hộp thư và nhấn vào liên kết
            để kích hoạt tài khoản.
        </p>

        <p class="text-sm text-gray-500">
            Nếu không tìm thấy email, hãy kiểm tra cả thư mục Spam.
        </p>

        <a href="{{ route('login') }}"
           class="auth-link mt-5 inline-block">
            Quay lại đăng nhập
        </a>
    </div>
@endsection