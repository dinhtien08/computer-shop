
@extends('layouts.auth')

@section('title', 'Quên mật khẩu')

@section('content')

    <div class="mb-6 text-center">
        <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center
                    rounded-2xl bg-blue-50 text-blue-600">
            <svg xmlns="http://www.w3.org/2000/svg"
                 width="28" height="28" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round"
                 stroke-linejoin="round">
                <rect x="3" y="11" width="18" height="11" rx="2"/>
                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
            </svg>
        </div>

        <p class="text-sm leading-6 text-slate-500">
            Đừng lo lắng! Hãy nhập địa chỉ email đã đăng ký.
            Chúng tôi sẽ gửi liên kết giúp bạn đặt lại mật khẩu.
        </p>
    </div>

    {{-- Thông báo thành công --}}
    @if (session('success'))
        <div role="status"
             class="mb-5 rounded-xl border border-emerald-200
                    bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    {{-- Form gửi email --}}
    <form method="POST"
          action="{{ route('password.email') }}"
          class="space-y-5"
          novalidate>

        @csrf

        <x-auth-input
            name="email"
            label="Email đăng ký"
            type="email"
            placeholder="Nhập địa chỉ email"
            autocomplete="email"
        />

        <button type="submit" class="auth-button">
            Gửi liên kết đặt lại mật khẩu
        </button>

        <p class="text-center text-sm text-slate-600">
            Nhớ mật khẩu rồi?
            <a href="{{ route('login') }}" class="auth-link">
                Đăng nhập
            </a>
        </p>

    </form>

@endsection
