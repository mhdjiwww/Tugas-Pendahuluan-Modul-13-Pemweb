@extends('layouts.app')

@section('title', 'Login')
@section('container-width', '460px')

@section('content')
    <h1 class="mb-4">Login</h1>

    @if (session('success'))
        <div class="alert theme-success d-flex align-items-center justify-content-between mb-4" role="alert">
            <span>{{ session('success') }}</span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('login.attempt') }}" method="POST" class="d-flex flex-column gap-3" novalidate>
                @csrf

                <div class="form-field">
                    <label for="email" class="form-label">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email') }}"
                        aria-describedby="email-error"
                    >
                    @error('email')
                        <div id="email-error" class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="password" class="form-label">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        aria-describedby="password-error"
                    >
                    @error('password')
                        <div id="password-error" class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn-solid theme-primary">Masuk</button>
            </form>

            <p class="mt-3 mb-0 fg-2 text-center">
                Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
            </p>
        </div>
    </div>
@endsection