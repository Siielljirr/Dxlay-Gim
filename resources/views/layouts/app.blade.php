<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Pusat Rilis')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-base font-sans text-white antialiased">
    <header class="sticky top-0 z-40 border-b border-line bg-ink">
        <div class="mx-auto flex h-14 max-w-6xl items-center justify-between gap-4 px-4">
            <div class="flex items-center gap-6">
                <a href="{{ route('home') }}" class="flex items-center">
                    <img src="{{ asset('images/logo-dxlay-gim.svg') }}" alt="Dxlay Gim" class="h-9 w-auto">
                </a>
                <a href="{{ route('home') }}" class="text-sm text-slate-300 hover:text-white">Beranda</a>
                <a href="{{ route('catalog') }}" class="text-sm text-slate-300 hover:text-white">Katalog</a>
            </div>
            <div class="flex items-center gap-4">
                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.report') }}" class="text-sm font-semibold text-link">Panel</a>
                    @endif
                    <span class="hidden text-sm text-slate-300 sm:inline">{{ auth()->user()->nama }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="cursor-pointer text-sm text-slate-300 hover:text-white">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-link">Login</a>
                    <a href="{{ route('register') }}" class="btn-brand px-4 py-1.5 text-xs">Daftar</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1">
        @if (session('success'))
            <div class="mx-auto mt-4 max-w-6xl px-4">
                <div class="rounded bg-brand/20 px-4 py-2 text-sm text-lime-300">{{ session('success') }}</div>
            </div>
        @endif
        @if (session('error'))
            <div class="mx-auto mt-4 max-w-6xl px-4">
                <div class="rounded bg-red-500/20 px-4 py-2 text-sm text-red-300">{{ session('error') }}</div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-line bg-ink py-4 text-center text-xs text-slate-400">
        © Studio Ellshirazy – Dxlay Gim
    </footer>
</body>
</html>