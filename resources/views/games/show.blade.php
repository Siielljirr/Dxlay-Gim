
@extends('layouts.app')

@section('title', $game->nama_game . ' - Pusat Rilis')

@section('content')

@php
    $game->loadMissing('screenshots');

    $shots = $game->screenshots;
    $mainImage = $shots->first()?->url ?? $game->cover_url;
@endphp

<div class="mx-auto max-w-6xl px-4 py-6">

    <h1 class="text-3xl font-bold">
        {{ $game->nama_game }}
    </h1>

    <p class="mb-5 text-xs text-slate-400">
        {{ $game->category?->nama_category ?? '-' }}
        |
        {{ $game->pengembang }}
    </p>

    <div class="grid gap-6 lg:grid-cols-[1fr_300px]">

        {{-- KOLOM KIRI --}}
        <div class="min-w-0">

            {{-- FOTO UTAMA --}}
            <div class="aspect-video overflow-hidden rounded-md bg-tile">

                @if ($mainImage)
                    <img
                        id="shot-main"
                        src="{{ $mainImage }}"
                        alt="{{ $game->nama_game }}"
                        class="h-full w-full object-cover"
                    >
                @else
                    <div class="flex h-full items-center justify-center text-slate-400">
                        Foto belum tersedia
                    </div>
                @endif

            </div>

            {{-- DAFTAR SCREENSHOT --}}
            @if ($shots->isNotEmpty())

                <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-4">

                    @foreach ($shots as $shot)

                        <div
                            class="aspect-video cursor-pointer overflow-hidden rounded bg-tile"
                            onclick="changeScreenshot('{{ $shot->url }}')"
                        >
                            <img
                                src="{{ $shot->url }}"
                                alt="Screenshot {{ $loop->iteration }}"
                                class="h-full w-full object-cover transition duration-300 hover:scale-105"
                            >
                        </div>

                    @endforeach

                </div>

            @endif

            {{-- LINK ITCH.IO --}}
            @if ($game->link_itch_io)

                <a
                    href="{{ $game->link_itch_io }}"
                    target="_blank"
                    rel="noopener"
                    class="btn-tile mt-4 px-8"
                >
                    Lihat di Itch.io
                </a>

            @endif

            {{-- DESKRIPSI --}}
            <h2 class="mt-5 mb-2 text-lg font-bold text-link">
                Tentang Gim
            </h2>

            <p class="whitespace-pre-line text-sm leading-6 text-slate-200">
                {{ $game->deskripsi }}
            </p>

            @if ($game->syarat_minimum)

                <p class="mt-5 text-xs text-slate-400">
                    Syarat minimum: {{ $game->syarat_minimum }}
                </p>

            @endif

        </div>


        {{-- PANEL KANAN --}}
        <aside class="h-fit rounded-md bg-ink p-4 lg:sticky lg:top-20">

            <div class="aspect-video overflow-hidden rounded bg-tile">

                @if ($game->cover_url)

                    <img
                        src="{{ $game->cover_url }}"
                        alt="{{ $game->nama_game }}"
                        class="h-full w-full object-cover"
                    >

                @endif

            </div>

            <p class="mt-3 mb-3 text-xs text-slate-200">
                {{ \Illuminate\Support\Str::limit($game->deskripsi, 70) }}
            </p>

            <dl class="text-xs">

                <div class="flex justify-between py-1.5">
                    <dt class="text-slate-400">Pengembang</dt>
                    <dd>{{ $game->pengembang }}</dd>
                </div>

                <div class="flex justify-between py-1.5">
                    <dt class="text-slate-400">Tanggal rilis</dt>
                    <dd>
                        {{ $game->tanggal_rilis
                            ? $game->tanggal_rilis->locale('id')->translatedFormat('d M Y')
                            : '-' }}
                    </dd>
                </div>

                <div class="flex justify-between py-1.5">
                    <dt class="text-slate-400">Kategori</dt>
                    <dd>{{ $game->category?->nama_category ?? '-' }}</dd>
                </div>

                <div class="flex justify-between py-1.5">
                    <dt class="text-slate-400">Harga</dt>
                    <dd>{{ $game->harga_label }}</dd>
                </div>

            </dl>

            @if ($game->link_itch_io)

                <a
                    href="{{ $game->link_itch_io }}"
                    target="_blank"
                    rel="noopener"
                    class="btn-brand mt-4 w-full py-3"
                >
                    Mainkan di itch.io
                </a>

            @else

                <span class="btn-tile mt-4 w-full cursor-not-allowed py-3 opacity-50">
                    Link belum tersedia
                </span>

            @endif

        </aside>

    </div>
</div>

<script>
    function changeScreenshot(url) {
        const main = document.getElementById('shot-main');

        if (main) {
            main.src = url;
        }
    }
</script>

@endsection
