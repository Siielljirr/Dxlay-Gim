<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Dxlay Gim</title>
    <link rel="icon" href="{{ asset('images/logo-dxlay-gim.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-base font-sans text-white antialiased">
<div class="flex min-h-screen">
    <aside class="sticky top-0 h-screen w-44 shrink-0 bg-ink">
        <div class="px-5 py-5">
            <a href="{{ route('home') }}" class="block">
                <img src="{{ asset('images/logo-dxlay-gim.svg') }}" alt="Dxlay Gim" class="h-auto w-full">
            </a>
            <div class="mt-1 text-[10px] text-slate-400">Panel Admin</div>
        </div>
        <nav class="space-y-1 px-3">
            <a href="{{ route('admin.games.index') }}"
               class="block rounded px-3 py-2 text-xs {{ request()->routeIs('admin.games.*') ? 'bg-tile text-white' : 'text-slate-300 hover:bg-panel' }}">Gim</a>
            <a href="{{ route('admin.categories.index') }}"
               class="block rounded px-3 py-2 text-xs {{ request()->routeIs('admin.categories.*') ? 'bg-tile text-white' : 'text-slate-300 hover:bg-panel' }}">Kategori</a>
            <a href="{{ route('admin.report') }}"
               class="block rounded px-3 py-2 text-xs {{ request()->routeIs('admin.report') ? 'bg-tile text-white' : 'text-slate-300 hover:bg-panel' }}">Pelaporan</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="block w-full cursor-pointer rounded px-3 py-2 text-left text-xs text-slate-300 hover:bg-panel">Logout</button>
            </form>
        </nav>
    </aside>

    <main class="min-w-0 flex-1 p-6">
        @if (session('success'))
            <div class="mb-4 rounded bg-brand/20 px-4 py-2 text-sm text-lime-300">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 rounded bg-red-500/20 px-4 py-2 text-sm text-red-300">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>
</div>
</body>
</html>