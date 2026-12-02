@extends('layouts.admin')

@section('title', 'Kelola Data Gim')

@section('content')
<div class="mb-4 flex items-center justify-between gap-4">
    <h1 class="text-2xl font-bold">Kelola Data Gim</h1>
    <a href="{{ route('admin.games.create') }}" class="btn-brand px-8">+ Tambah Gim</a>
</div>

<form action="{{ route('admin.games.index') }}" method="GET" class="mb-4 w-full max-w-52">
    <input class="input" type="text" name="q" value="{{ request('q') }}" placeholder="Cari gim...">
</form>

<div class="overflow-hidden rounded-md">
    <table class="w-full border-collapse">
        <thead>
            <tr>
                <th class="th w-14">No</th>
                <th class="th w-24">Cover</th>
                <th class="th">Nama Gim</th>
                <th class="th">Kategori</th>
                <th class="th">Harga</th>
                <th class="th"></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($games as $game)
                <tr class="odd:bg-ink even:bg-panel">
                    <td class="td">{{ $games->firstItem() + $loop->index }}</td>
                    <td class="td">
                        @if ($game->cover_url)
                            <div class="h-8 w-12 rounded bg-tile bg-cover bg-center"
                                 style="background-image:url('{{ $game->cover_url }}')"></div>
                        @else
                            <span class="text-slate-400">[img]</span>
                        @endif
                    </td>
                    <td class="td">{{ $game->nama_game }}</td>
                    <td class="td">{{ $game->category?->nama_category ?? '-' }}</td>
                    <td class="td">{{ $game->harga_label }}</td>
                    <td class="td">
                        <div class="flex justify-end gap-2">
                            <a class="btn-edit" href="{{ route('admin.games.edit', $game) }}">Edit</a>
                            <form action="{{ route('admin.games.destroy', $game) }}" method="POST"
                                  onsubmit="return confirm('Hapus gim ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr class="bg-ink"><td class="td py-8 text-center text-slate-400" colspan="6">Belum ada gim.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($games->hasPages())
    <div class="mt-4">{{ $games->links() }}</div>
@endif
@endsection