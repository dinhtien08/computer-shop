
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Computer Shop')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f8fafc;
            color: #0f172a;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .navbar {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 16px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 22px;
            font-weight: 800;
            color: #2563eb;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .nav-right span {
            color: #475569;
            font-size: 14px;
        }

        .logout-btn {
            border: 1px solid #e2e8f0;
            background: white;
            padding: 9px 16px;
            border-radius: 8px;
            cursor: pointer;
            color: #334155;
        }

        .logout-btn:hover {
            background: #eff6ff;
            color: #2563eb;
        }

        .container {
            max-width: 1200px;
            width: 90%;
            margin: 40px auto;
        }

        .footer {
            text-align: center;
            padding: 25px;
            color: #64748b;
            border-top: 1px solid #e2e8f0;
            margin-top: 50px;
            font-size: 14px;
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 14px 5%;
            }

            .logo {
                font-size: 18px;
            }

            .nav-right {
                gap: 10px;
            }

            .container {
                width: 92%;
                margin-top: 25px;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

    <header class="navbar">
        <a href="{{ route('home') }}" class="logo">
            COMPUTER SHOP
        </a>

        <div class="nav-right">
            <span>{{ auth()->user()->name }}</span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">
                    Đăng xuất
                </button>
            </form>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        © {{ date('Y') }} Computer Shop. All rights reserved.
    </footer>

</body>
</html>
