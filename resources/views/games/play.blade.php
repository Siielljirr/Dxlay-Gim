@extends('layouts.app')

@section('title', 'Mainkan ' . $game->nama_game)

@section('content')
<div class="container" style="display: flex; justify-content: center; align-items: center; min-height: 70vh;">
    <div style="background-color: #2c3545; padding: 40px; border-radius: 10px; text-align: center; max-width: 500px; width: 100%; border: 1px solid #3e4a5e; box-shadow: 0 10px 30px rgba(0,0,0,0.5);">
        
        <h1 style="color: #fff; margin-bottom: 10px; font-size: 24px; font-weight: bold;">{{ $game->nama_game }}</h1>
        <p style="color: #8fa0b5; margin-bottom: 30px;">Pilih link di bawah ini untuk mulai bermain:</p>

        @if ($game->link_itch_io)
            <!-- Link otomatis diambil dari kolom "Link itch.io" di panel admin -->
            <a href="{{ $game->link_itch_io }}" target="_blank" rel="noopener" class="btn btn-green" style="display: block; width: 100%; padding: 15px; font-size: 18px; font-weight: bold; text-decoration: none; border-radius: 5px; background-color: #6ea82c; color: white; transition: 0.3s; box-sizing: border-box;">
                🎮 Mainkan Sekarang
            </a>
        @else
            <p style="background-color: rgba(239,68,68,0.15); color: #fca5a5; padding: 12px 16px; border-radius: 5px; font-size: 14px;">
                Link gim ini belum diisi oleh developer.
            </p>
        @endif

        <br>
        
        <!-- Kalau mau nambah tombol lain (misal Mirror/Download), copas tag <a> di atas, taruh di sini -->

        <div style="margin-top: 30px;">
            <a href="{{ route('games.show', $game) }}" style="color: #8fa0b5; text-decoration: none; font-size: 14px;">
                &larr; Kembali ke Detail Gim
            </a>
        </div>
    </div>
</div>
@endsection