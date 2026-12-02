@extends('layouts.app')

@section('title', 'Masuk - Pusat Rilis')

@section('content')
<div class="mx-auto flex max-w-6xl justify-center px-4 py-12">
    <div class="w-full max-w-sm rounded-md bg-ink p-6">
        <h1 class="mb-1 text-center text-xl font-bold">Masuk</h1>
        <p class="mb-5 text-center text-xs text-slate-400">Masuk untuk kelola dan lihat rilis gim.</p>

        <form action="{{ route('login') }}" method="POST" class="space-y-3">
            @csrf
            <div>
                <label class="label" for="email">Email</label>
                <input class="input" id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
                @error('email') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label" for="password">Password</label>
                <input class="input" id="password" type="password" name="password" placeholder="••••••••" required>
                @error('password') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="btn-brand w-full py-3">Masuk</button>
        </form>

        <p class="mt-4 text-center text-xs text-slate-400">
            Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-link">Daftar</a>
        </p>
    </div>
</div>
@endsection