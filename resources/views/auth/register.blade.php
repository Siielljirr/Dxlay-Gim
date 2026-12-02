@extends('layouts.app')

@section('title', 'Registrasi - Pusat Rilis')

@section('content')
<div class="mx-auto flex max-w-6xl justify-center px-4 py-12">
    <div class="w-full max-w-sm rounded-md bg-ink p-6">
        <h1 class="mb-1 text-center text-xl font-bold">Registrasi</h1>
        <p class="mb-5 text-center text-xs text-slate-400">Buat akun untuk mulai.</p>

        <form action="{{ route('register') }}" method="POST" class="space-y-3">
            @csrf
            <div>
                <label class="label" for="name">Nama</label>
                <input class="input" id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Nama lengkap" required>
                @error('name') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label" for="email">Email</label>
                <input class="input" id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required>
                @error('email') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label" for="password">Password</label>
                <input class="input" id="password" type="password" name="password" placeholder="••••••••" required>
                @error('password') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label" for="password_confirmation">Konfirmasi password</label>
                <input class="input" id="password_confirmation" type="password" name="password_confirmation" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-brand w-full py-3">Daftar</button>
        </form>

        <p class="mt-4 text-center text-xs text-slate-400">
            Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-link">Masuk</a>
        </p>
    </div>
</div>
@endsection