@extends('layouts.admin')

@section('title', 'Pelaporan')

@section('content')
<div class="admin-head">
    <h1>Pelaporan</h1>
</div>

<div class="stats">
    <div class="stat"><div class="label">Total Gim</div><div class="value">{{ $totalGames }}</div></div>
    <div class="stat"><div class="label">Total Kategori</div><div class="value">{{ $totalCategories }}</div></div>
    <div class="stat"><div class="label">Total User</div><div class="value">{{ $totalUsers }}</div></div>
</div>

<h2>Rekap Gim per Kategori</h2>
<div class="table-wrap">
    <table class="table">
        <thead>
            <tr>
                <th style="width:100px">No</th>
                <th style="width:400px">Kategori</th>
                <th>Jumlah Gim</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($recap as $row)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $row->name }}</td>
                    <td>{{ $row->games_count }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection