
@extends('layouts.app')

@section('title', 'Beranda - Pusat Rilis')

@section('content')

@php
    $featured = $featured ?? $games->first();
@endphp

<div class="mx-auto max-w-6xl px-4 py-6">

    {{-- Hero / Gim Unggulan --}}
    <section
        class="flex min-h-56 items-center rounded-md bg-tile bg-cover bg-center p-8"
        @if ($featured && $featured->cover_url)
            style="background-image: linear-gradient(90deg, rgba(18,26,38,.85), rgba(18,26,38,.2)), url('{{ $featured->cover_url }}')"
        @endif
    >
        <div class="max-w-md">

            <h1 class="text-3xl font-bold">
                {{ $featured->nama_game ?? 'Judul Gim Unggulan' }}
            </h1>

            <p class="mt-2 text-sm text-slate-300">
                {{ $featured
                    ? \Illuminate\Support\Str::limit($featured->deskripsi, 90)
                    : 'Deskripsi singkat gim yang menjadi rekomendasi.' }}
            </p>

            @if ($featured)
                <a
                    href="{{ url('/gim/' . $featured->id_game) }}"
                    class="btn-brand mt-4"
                >
                    Lihat Detail
                </a>
            @endif

        </div>
    </section>


    {{-- Gim Terbaru --}}
    <div class="mt-8 mb-3 flex items-center justify-between">

        <h2 class="text-lg font-bold text-link">
            Gim Terbaru
        </h2>

        <a
            href="{{ url('/katalog') }}"
            class="text-xs text-slate-400 transition hover:text-white"
        >
            Lihat Semua →
        </a>

    </div>

    @if ($games->isEmpty())

        <div class="rounded-md bg-panel p-8 text-center text-sm text-slate-400">
            Belum ada gim.
        </div>

    @else

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:grid-cols-4">

            @foreach ($games as $game)
                @include('partials.game-card', ['game' => $game])
            @endforeach

        </div>

    @endif


    {{-- Kategori --}}
    @if (isset($categories) && count($categories))

        <h2 class="mt-8 mb-3 text-lg font-bold text-link">
            Kategori
        </h2>

        <div class="flex flex-wrap gap-3">

            @foreach ($categories as $cat)

                <a
                    href="{{ url('/katalog') }}?kategori={{ $cat->id_category }}"
                    class="rounded-full bg-tile px-5 py-1.5 text-xs font-semibold transition hover:brightness-125"
                >
                    {{ $cat->nama_category }}
                </a>

            @endforeach

        </div>

    @endif

</div>

@endsection
