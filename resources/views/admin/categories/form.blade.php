@extends('layouts.admin')

@section('title', 'Tambah / Ubah Kategori')

@section('content')
@php $editing = isset($category) && $category && $category->exists; @endphp

<h1 class="mb-4 text-xl font-bold">{{ $editing ? 'Ubah Kategori' : 'Tambah Kategori' }}</h1>

<form action="{{ $editing ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
      method="POST" class="max-w-xl space-y-4 rounded-md bg-panel p-5">
    @csrf
    @if ($editing) @method('PUT') @endif

    <div>
        <label class="label" for="nama_category">Nama kategori</label>
        <input class="input" id="nama_category" type="text" name="nama_category"
               value="{{ old('nama_category', $category->nama_category ?? '') }}" required>
        @error('nama_category') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="label" for="deskripsi">Deskripsi</label>
        <textarea class="input min-h-24" id="deskripsi" name="deskripsi">{{ old('deskripsi', $category->deskripsi ?? '') }}</textarea>
    </div>

    <div class="flex gap-3">
        <button type="submit" class="btn-brand">Simpan</button>
        <a href="{{ route('admin.categories.index') }}" class="btn-tile">Batal</a>
    </div>
</form>
@endsection