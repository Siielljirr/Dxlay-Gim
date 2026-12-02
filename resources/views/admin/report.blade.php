@extends('layouts.admin')

@section('title', 'Pelaporan')

@section('content')
<h1 class="mb-4 text-xl font-bold">Pelaporan</h1>

<div class="grid max-w-3xl gap-4 sm:grid-cols-3">
    <div class="rounded-md bg-panel p-4">
        <div class="text-xs text-slate-400">Total Gim</div>
        <div class="mt-1 text-3xl font-bold text-link">{{ $totalGames ?? 0 }}</div>
    </div>
    <div class="rounded-md bg-panel p-4">
        <div class="text-xs text-slate-400">Total Kategori</div>
        <div class="mt-1 text-3xl font-bold text-link">{{ $totalCategories ?? 0 }}</div>
    </div>
    <div class="rounded-md bg-panel p-4">
        <div class="text-xs text-slate-400">Total User</div>
        <div class="mt-1 text-3xl font-bold text-link">{{ $totalUsers ?? 0 }}</div>
    </div>
</div>

<h2 class="mt-8 mb-3 text-base font-bold text-link">Rekap Gim per Kategori</h2>
<div class="max-w-3xl overflow-x-auto rounded-md bg-panel">
    <table class="w-full border-collapse">
        <thead>
            <tr>
                <th class="th w-12">No</th>
                <th class="th">Kategori</th>
                <th class="th w-32">Jumlah Gim</th>
            </tr>
        </thead>
        <tbody>
            @forelse (($categories ?? []) as $cat)
                <tr>
                    <td class="td">{{ $loop->iteration }}</td>
                    <td class="td">{{ $cat->nama_category }}</td>
                    <td class="td">{{ $cat->games_count ?? 0 }}</td>
                </tr>
            @empty
                <tr><td class="td py-6 text-center text-slate-400" colspan="3">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection