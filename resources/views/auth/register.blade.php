@extends('layouts.login')

@section('title', 'Daftar SPMB')
@section('form-label', 'Form pendaftaran')

@section('content')
<div class="mb-6 h-1 w-10 rounded-full bg-accent" aria-hidden="true"></div>
<h1 class="text-3xl font-extrabold text-ink">Daftar SPMB</h1>
<p class="mt-3 text-sm leading-6 text-slate-500">Buat akun untuk melengkapi dan memantau pendaftaran calon murid.</p>

<form class="mt-6 grid gap-4 sm:grid-cols-2" method="POST" action="{{ route('register.store') }}">
    @csrf
    @foreach ([
        ['name', 'Nama lengkap', 'text', 'name', 'Nama orang tua atau wali'],
        ['email', 'Email', 'email', 'email', 'nama@email.com'],
        ['phone', 'Nomor WhatsApp', 'tel', 'tel', '08xxxxxxxxxx'],
        ['password', 'Kata sandi', 'password', 'new-password', 'Minimal 8 karakter'],
        ['password_confirmation', 'Konfirmasi kata sandi', 'password', 'new-password', 'Ulangi kata sandi'],
    ] as [$field, $label, $type, $autocomplete, $placeholder])
        <div @class(['min-w-0', 'sm:col-span-2' => $field === 'name'])>
            <label for="register-{{ $field }}" class="text-sm font-bold text-slate-700">{{ $label }}</label>
            <input
                id="register-{{ $field }}"
                name="{{ $field }}"
                type="{{ $type }}"
                autocomplete="{{ $autocomplete }}"
                placeholder="{{ $placeholder }}"
                @if ($type !== 'password') value="{{ old($field) }}" @else minlength="8" @endif
                @error($field) aria-invalid="true" aria-describedby="register-{{ $field }}-error" @enderror
                required
                class="mt-2 block min-h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-base transition focus:border-primary focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20"
            >
            @error($field)
                <p id="register-{{ $field }}-error" role="alert" class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    @endforeach

    <button type="submit" class="mt-2 flex min-h-12 w-full items-center justify-center gap-3 rounded-xl bg-primary px-4 py-3 text-sm font-extrabold text-white shadow-sm transition hover:bg-primary-dark focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 sm:col-span-2">
        BUAT AKUN <span aria-hidden="true">&rarr;</span>
    </button>
</form>

<div class="mt-5 border-t border-slate-100 pt-3 text-center text-sm text-slate-500">
    Sudah punya akun? <a href="{{ route('login') }}" class="inline-flex min-h-11 items-center font-bold text-primary hover:underline">Masuk</a>
</div>
@endsection
