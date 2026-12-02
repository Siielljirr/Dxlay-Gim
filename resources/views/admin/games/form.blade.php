@extends('layouts.admin')

@section('title', 'Tambah / Ubah Data Gim')

@section('content')
@php $editing = isset($game) && $game && $game->exists; @endphp

<h1 class="mb-4 text-xl font-bold">Tambah / Ubah Data Gim</h1>

<form action="{{ $editing ? route('admin.games.update', $game) : route('admin.games.store') }}"
      method="POST" enctype="multipart/form-data" class="max-w-3xl rounded-md bg-panel p-5">
    @csrf
    @if ($editing) @method('PUT') @endif

    <div class="grid gap-4 md:grid-cols-2">
        <div>
            <label class="label" for="nama_game">Nama gim</label>
            <input class="input" id="nama_game" type="text" name="nama_game" value="{{ old('nama_game', $game->nama_game ?? '') }}" required>
            @error('nama_game') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="label" for="id_category">Kategori</label>
            <select class="input" id="id_category" name="id_category" required>
                <option value="">Pilih kategori</option>
                @foreach (($categories ?? []) as $cat)
                    <option value="{{ $cat->id_category }}" @selected(old('id_category', $game->id_category ?? '') == $cat->id_category)>{{ $cat->nama_category }}</option>
                @endforeach
            </select>
            @error('id_category') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="label" for="harga">Harga (Rp, isi 0 jika gratis)</label>
            <input class="input" id="harga" type="number" min="0" name="harga" value="{{ old('harga', $game->harga ?? 0) }}" required>
        </div>
        <div>
            <label class="label" for="pengembang">Pengembang</label>
            <input class="input" id="pengembang" type="text" name="pengembang" value="{{ old('pengembang', $game->pengembang ?? '') }}" required>
        </div>
        <div>
            <label class="label" for="tanggal_rilis">Tanggal rilis</label>
            <input class="input" id="tanggal_rilis" type="date" name="tanggal_rilis"
                   value="{{ old('tanggal_rilis', isset($game) && $game->tanggal_rilis ? $game->tanggal_rilis->format('Y-m-d') : '') }}" required>
        </div>
        <div>
            <label class="label" for="link_itch_io">Link itch.io</label>
            <input class="input" id="link_itch_io" type="url" name="link_itch_io" value="{{ old('link_itch_io', $game->link_itch_io ?? '') }}" placeholder="https://...">
            @error('link_itch_io') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
        </div>
        <div class="md:col-span-2">
            <label class="label" for="deskripsi">Deskripsi</label>
            <textarea class="input min-h-28" id="deskripsi" name="deskripsi" placeholder="Tulis deskripsi...">{{ old('deskripsi', $game->deskripsi ?? '') }}</textarea>
        </div>
        <div class="md:col-span-2">
            <label class="label" for="syarat_minimum">Syarat minimum</label>
            <input class="input" id="syarat_minimum" type="text" name="syarat_minimum" value="{{ old('syarat_minimum', $game->syarat_minimum ?? '') }}" placeholder="Windows 10, RAM 4 GB, ...">
        </div>

        <label class="flex h-28 cursor-pointer flex-col items-center justify-center rounded border border-dashed border-line text-center text-xs text-slate-400 hover:border-link">
            <input id="cover" type="file" name="cover" accept="image/png,image/jpeg" class="hidden">
            <span id="cover-name">Unggah cover (PNG / JPG)</span>
        </label>
        <label class="flex h-28 cursor-pointer flex-col items-center justify-center rounded border border-dashed border-line text-center text-xs text-slate-400 hover:border-link">
            <input id="shots" type="file" name="screenshots[]" accept="image/png,image/jpeg" multiple class="hidden">
            <span id="shots-name">Unggah screenshot tambahan (maks. 4)</span>
        </label>
    </div>

    <div class="mt-5 flex gap-3">
        <button type="submit" class="btn-brand">Simpan</button>
        <a href="{{ route('admin.games.index') }}" class="btn-tile">Batal</a>
    </div>
</form>

<script>
    function showName(inputId, labelId, fallback) {
        document.getElementById(inputId).addEventListener('change', function () {
            document.getElementById(labelId).textContent =
                this.files.length ? Array.from(this.files).map(f => f.name).join(', ') : fallback;
        });
    }
    showName('cover', 'cover-name', 'Unggah cover (PNG / JPG)');
    showName('shots', 'shots-name', 'Unggah screenshot tambahan (maks. 4)');
</script>
@endsection