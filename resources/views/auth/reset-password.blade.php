@extends('layouts.auth')

@section('content')
    <div class="w-full max-w-md mx-auto">
        <h1 class="text-2xl font-bold text-center mb-2">
            Đặt lại mật khẩu
        </h1>

        <p class="text-gray-500 text-center mb-6">
            Vui lòng nhập mật khẩu mới của bạn.
        </p>

        @if ($errors->any())
            <div class="mb-4 text-sm text-red-600">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            <x-auth-input
                name="email"
                label="Email"
                type="email"
                value="{{ old('email', $email) }}"
                readonly
            />

            <x-auth-input
                name="password"
                label="Mật khẩu mới"
                type="password"
                placeholder="Nhập mật khẩu mới"
                autocomplete="new-password"
            />

            <x-auth-input
                name="password_confirmation"
                label="Xác nhận mật khẩu"
                type="password"
                placeholder="Nhập lại mật khẩu mới"
                autocomplete="new-password"
            />

            <button type="submit" class="auth-button w-full mt-4">
                Đặt lại mật khẩu
            </button>
        </form>
    </div>
@endsection