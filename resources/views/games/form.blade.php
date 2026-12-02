@extends('layouts.admin')

@section('title', 'Tambah / Ubah Data Gim')

@section('content')
@php $editing = isset($game) && $game && $game->exists; @endphp

<h1 class="mb-5 text-2xl font-bold">Tambah / Ubah Data Gim</h1>

<form action="{{ $editing ? route('admin.games.update', $game) : route('admin.games.store') }}"
      method="POST" enctype="multipart/form-data" class="rounded-md bg-panel p-6">
    @csrf
    @if ($editing) @method('PUT') @endif

    <div class="grid gap-x-6 gap-y-4 md:grid-cols-2">
        <div>
            <label class="label" for="nama_game">Nama gim</label>
            <input class="input" id="nama_game" type="text" name="nama_game"
                   value="{{ old('nama_game', $game->nama_game ?? '') }}" placeholder="Judul Gim" required>
            @error('nama_game') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="label" for="id_category">Kategori</label>
            <select class="input" id="id_category" name="id_category" required>
                <option value="">Pilih kategori</option>
                @foreach (($categories ?? []) as $cat)
                    <option value="{{ $cat->id_category }}"
                        @selected(old('id_category', $game->id_category ?? '') == $cat->id_category)>
                        {{ $cat->nama_category }}
                    </option>
                @endforeach
            </select>
            @error('id_category') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="label" for="harga">Harga</label>
            <input class="input" id="harga" type="number" min="0" name="harga"
                   value="{{ old('harga', $game->harga ?? 0) }}" required>
            @error('harga') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="label" for="pengembang">Pengembang</label>
            <input class="input" id="pengembang" type="text" name="pengembang"
                   value="{{ old('pengembang', $game->pengembang ?? '') }}" placeholder="Nama Studio" required>
            @error('pengembang') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="label" for="tanggal_rilis">Tanggal rilis</label>
            <input class="input" id="tanggal_rilis" type="date" name="tanggal_rilis"
                   value="{{ old('tanggal_rilis', isset($game) && $game->tanggal_rilis ? $game->tanggal_rilis->format('Y-m-d') : '') }}" required>
            @error('tanggal_rilis') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="label" for="link_itch_io">Link itch.io</label>
            <input class="input" id="link_itch_io" type="url" name="link_itch_io"
                   value="{{ old('link_itch_io', $game->link_itch_io ?? '') }}" placeholder="https://...itch.io/...">
            @error('link_itch_io') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
        </div>

        <div class="md:col-span-2">
            <label class="label" for="deskripsi">Deskripsi</label>
            <textarea class="input min-h-32" id="deskripsi" name="deskripsi"
                      placeholder="Tulis deskripsi gim...">{{ old('deskripsi', $game->deskripsi ?? '') }}</textarea>
            @error('deskripsi') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
        </div>

        {{-- Upload cover --}}
        <div>
            <label class="dropzone" data-zone for="cover">
                <input id="cover" type="file" name="cover" accept="image/png,image/jpeg" class="hidden">
                <span data-zone-text>Upload cover (klik / seret file)</span>
            </label>
            @if ($editing && $game->cover_url)
                <p class="mt-2 text-xs text-slate-400">Cover saat ini sudah ada. Upload baru untuk menggantinya.</p>
            @endif
            @error('cover') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
        </div>

        {{-- Upload screenshot --}}
        <div>
            <label class="dropzone" data-zone for="shots">
                <input id="shots" type="file" name="screenshots[]" accept="image/png,image/jpeg" multiple class="hidden">
                <span data-zone-text>Upload screenshot (bisa banyak)</span>
            </label>
            @error('screenshots') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
            @error('screenshots.*') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="mt-6 flex gap-3">
        <button type="submit" class="btn-brand px-8">Simpan</button>
        <a href="{{ route('admin.games.index') }}" class="btn-tile px-8">Batal</a>
    </div>
</form>

<style>
    .dropzone {
        display: flex;
        height: 7rem;
        cursor: pointer;
        align-items: center;
        justify-content: center;
        padding: 0 1rem;
        text-align: center;
        font-size: 0.75rem;
        color: #94a3b8;
        border: 1px solid var(--color-line);
        border-radius: 0.25rem;
        background: var(--color-ink);
        transition: border-color .15s, color .15s;
    }
    .dropzone:hover, .dropzone.is-over { border-color: var(--color-link); color: #fff; }
</style>

<script>
    document.querySelectorAll('[data-zone]').forEach(function (zone) {
        var input = zone.querySelector('input[type=file]');
        var text = zone.querySelector('[data-zone-text]');
        var fallback = text.textContent;

        function refresh() {
            text.textContent = input.files.length
                ? Array.from(input.files).map(function (f) { return f.name; }).join(', ')
                : fallback;
        }

        input.addEventListener('change', refresh);

        ['dragenter', 'dragover'].forEach(function (ev) {
            zone.addEventListener(ev, function (e) { e.preventDefault(); zone.classList.add('is-over'); });
        });
        ['dragleave', 'drop'].forEach(function (ev) {
            zone.addEventListener(ev, function (e) { e.preventDefault(); zone.classList.remove('is-over'); });
        });
        zone.addEventListener('drop', function (e) {
            if (e.dataTransfer.files.length) {
                input.files = e.dataTransfer.files;
                refresh();
            }
        });
    });
</script>
@endsection