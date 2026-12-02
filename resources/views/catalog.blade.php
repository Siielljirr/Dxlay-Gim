@extends('layouts.app')

@section('title', 'Katalog - Pusat Rilis')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-6">
    <h1 class="mb-4 text-2xl font-bold">Katalog Gim</h1>

    <div class="flex flex-col gap-5 md:flex-row">
        <aside class="w-full shrink-0 rounded-md bg-ink p-4 md:w-44">
            <div class="mb-2 text-sm font-bold text-link">Kategori</div>
            <ul class="space-y-1 text-sm">
                <li>
                    <a href="{{ url('/katalog') }}"
                       class="block rounded px-2 py-1 {{ request('kategori') ? 'text-slate-300 hover:bg-panel' : 'bg-tile text-white' }}">Semua</a>
                </li>
                @foreach (($categories ?? []) as $cat)
                    <li>
                        <a href="{{ url('/katalog') }}?kategori={{ $cat->id_category }}"
                           class="block rounded px-2 py-1 {{ request('kategori') == $cat->id_category ? 'bg-tile text-white' : 'text-slate-300 hover:bg-panel' }}">{{ $cat->nama_category }}</a>
                    </li>
                @endforeach
            </ul>
        </aside>

        <section class="min-w-0 flex-1">
            @if ($games->isEmpty())
                <div class="rounded-md bg-panel p-10 text-center text-sm text-slate-400">Belum ada gim.</div>
            @else
                <div class="grid grid-cols-2 gap-4 lg:grid-cols-3">
                    @foreach ($games as $game)
                        @include('partials.game-card', ['game' => $game])
                    @endforeach
                </div>

                @if (method_exists($games, 'links'))
                    <div class="mt-6 text-slate-900">{{ $games->links() }}</div>
                @endif
            @endif
        </section>
    </div>
</div>
@endsection