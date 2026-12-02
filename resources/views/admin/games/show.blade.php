@extends('layouts.app')

@section('title', $game->nama_game . ' - Pusat Rilis')

@section('content')
@php
    $shots = collect($game->screenshots ?? [])->take(4)->values();
    $mainImage = $shots->first()?->url ?? $game->cover_url;
@endphp
<div class="mx-auto max-w-6xl px-4 py-6">
    <h1 class="text-2xl font-bold">{{ $game->nama_game }}</h1>
    <p class="mb-5 text-xs text-slate-400">{{ $game->category?->nama_category ?? '-' }} | {{ $game->pengembang }}</p>

    <div class="grid gap-6 lg:grid-cols-[1fr_320px]">
        <div class="min-w-0">
            <div id="shot-main"
                 class="flex aspect-video items-center justify-center rounded-md bg-tile bg-cover bg-center text-sm text-slate-400"
                 @if ($mainImage) style="background-image:url('{{ $mainImage }}')" @endif>
                @unless ($mainImage) Screenshot utama @endunless
            </div>

            <div class="mt-3 grid grid-cols-4 gap-3">
                @for ($i = 0; $i < 4; $i++)
                    @php $shot = $shots->get($i); @endphp
                    <div class="thumb aspect-video cursor-pointer rounded bg-tile bg-cover bg-center opacity-90 transition hover:opacity-100 hover:ring-2 hover:ring-link"
                         @if ($shot) data-src="{{ $shot->url }}" style="background-image:url('{{ $shot->url }}')" @endif></div>
                @endfor
            </div>

            <h2 class="mt-6 mb-2 text-lg font-bold text-link">Tentang Gim</h2>
            <p class="whitespace-pre-line text-sm leading-7 text-slate-300">{{ $game->deskripsi }}</p>
            @if ($game->syarat_minimum)
                <p class="mt-4 text-xs text-slate-400">Syarat minimum: {{ $game->syarat_minimum }}</p>
            @endif
        </div>

        <aside class="h-fit rounded-md bg-ink p-4 lg:sticky lg:top-20">
            <div class="aspect-video rounded bg-tile bg-cover bg-center"
                 @if ($game->cover_url) style="background-image:url('{{ $game->cover_url }}')" @endif></div>
            <p class="mt-3 mb-3 text-xs text-slate-300">{{ \Illuminate\Support\Str::limit($game->deskripsi, 70) }}</p>

            <dl class="divide-y divide-line text-xs">
                <div class="flex justify-between py-2"><dt class="text-slate-400">Pengembang</dt><dd>{{ $game->pengembang }}</dd></div>
                <div class="flex justify-between py-2">
                    <dt class="text-slate-400">Tanggal rilis</dt>
                    <dd>{{ $game->tanggal_rilis ? $game->tanggal_rilis->locale('id')->translatedFormat('d M Y') : '-' }}</dd>
                </div>
                <div class="flex justify-between py-2"><dt class="text-slate-400">Kategori</dt><dd>{{ $game->category?->nama_category ?? '-' }}</dd></div>
                <div class="flex justify-between py-2"><dt class="text-slate-400">Harga</dt><dd>{{ $game->harga_label }}</dd></div>
            </dl>

            @if ($game->link_itch_io)
                <a href="{{ $game->link_itch_io }}" target="_blank" rel="noopener" class="btn-brand mt-4 w-full">Mainkan di itch.io</a>
            @endif
        </aside>
    </div>
</div>

<script>
    document.querySelectorAll('.thumb[data-src]').forEach(function (t) {
        t.addEventListener('click', function () {
            var main = document.getElementById('shot-main');
            main.style.backgroundImage = "url('" + t.dataset.src + "')";
            main.textContent = '';
        });
    });
</script>
@endsection