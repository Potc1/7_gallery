<!DOCTYPE html>
<html lang="ru">
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Полотно')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="styles/app.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500&family=PT+Serif&display=swap" rel="stylesheet">
    <style>

        header {
            overflow: hidden;
        }
        @media screen and (max-width: 1023px) {
            header
            {
                gap: 25px;
            }

            header nav {
                gap: 16px;
            }    
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #111211;
            color: #f2f0ea;
        }
        .serif {
            font-family: 'PT Serif', serif;
        }
        .painting-card:hover .painting-overlay {
            opacity: 1;
        }
    </style>
</head>
<body class="page min-h-screen flex flex-col">
    <!-- Nav -->
    <header class="header border-b border-[#353731] h-[96px] flex items-center justify-between px-6 lg:px-[64px] w-full shrink-0">
        <div class="logo__wrap serif text-[20px] lg:text-[28px] leading-none">
            <a href="/" class="logo__link hover:opacity-80 transition-opacity">полотно.</a>
        </div>
        <nav class="flex gap-[20px] lg:gap-[36px] items-center">
            <a href="{{ route('authors.index') }}" class="{{ Request::is('authors*') ? 'text-[#f2f0ea]' : 'text-[#adada5]' }} text-[13px] hover:text-[#f2f0ea] transition-colors">Авторы</a>
            <a href="{{ route('gallery') }}" class="{{ Request::is('gallery*') ? 'text-[#f2f0ea]' : 'text-[#adada5]' }} text-[13px] hover:text-[#f2f0ea] transition-colors">Галерея</a>

            @guest
                <div class="flex items-center gap-4">
                    <a href="{{ route('login') }}" class="text-[#adada5] text-[13px] hover:text-[#f2f0ea] transition-colors">Войти</a>
                    <a href="{{ route('register') }}" class="px-4 py-1.5 bg-[#f2f0ea] text-[#111211] text-[13px] font-medium rounded-[4px] hover:bg-white/90 transition-colors">Регистрация</a>
                </div>
            @else
                <div class="flex items-center gap-4">
                    <a href="{{ route('pictures.index') }}" class="{{ Request::is('my-pictures*') ? 'text-[#f2f0ea]' : 'text-[#adada5]' }} text-[13px] hover:text-[#f2f0ea] transition-colors">Мои работы</a>
                    <a href="{{ route('profile.edit') }}" class="{{ Request::is('profile*') ? 'text-[#f2f0ea]' : 'text-[#adada5]' }} text-[13px] hover:text-[#f2f0ea] transition-colors">Профиль</a>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="text-[#adada5] text-[13px] hover:text-[#f2f0ea] transition-colors">Админка</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-[#adada5] text-[13px] hover:text-[#f2f0ea] transition-colors">Выйти</button>
                    </form>
                </div>
            @endguest

            <div class="w-px h-[16px] bg-[#353731]"></div>
            <span class="hidden lg:block text-[12px] text-[#75786f]">Независимая онлайн-галерея</span>
        </nav>
    </header>

    <!-- Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Global Footer -->
    <footer class="border-t border-[#353731] py-6 px-6 lg:px-[64px] flex flex-col sm:flex-row justify-between items-start gap-4 text-[11px] text-[#75786f]">
        <p>© Полотно, 2026</p>
        <p>Место для внимательного взгляда</p>
    </footer>
</body>
</html>
