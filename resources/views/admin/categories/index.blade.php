@extends('layouts.admin')

@section('title', 'Kelola Data Kategori')

@section('content')
<div class="mb-4 flex items-center justify-between gap-4">
    <h1 class="text-xl font-bold">Kelola Data Kategori</h1>
    <a href="{{ route('admin.categories.create') }}" class="btn-brand">+ Tambah Kategori</a>
</div>

<div class="overflow-x-auto rounded-md bg-panel">
    <table class="w-full border-collapse">
        <thead>
            <tr>
                <th class="th w-12">No</th>
                <th class="th">Nama Kategori</th>
                <th class="th">Deskripsi</th>
                <th class="th w-40"></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categories as $cat)
                <tr>
                    <td class="td">{{ $loop->iteration }}</td>
                    <td class="td">{{ $cat->nama_category }}</td>
                    <td class="td">{{ $cat->deskripsi ?? '-' }}</td>
                    <td class="td">
                        <div class="flex gap-2">
                            <a class="btn-edit" href="{{ route('admin.categories.edit', $cat) }}">Edit</a>
                            <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST"
                                  onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td class="td py-6 text-center text-slate-400" colspan="4">Belum ada kategori.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection