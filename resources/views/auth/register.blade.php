@extends('layouts.app')

@section('title', 'Register')
@section('container-width', '460px')

@section('content')
    <h1 class="mb-4">Register</h1>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('register.store') }}" method="POST" class="d-flex flex-column gap-3" novalidate>
                @csrf

                <div class="form-field">
                    <label for="name" class="form-label">Nama</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name') }}"
                        aria-describedby="name-error"
                    >
                    @error('name')
                        <div id="name-error" class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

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

                <div class="form-field">
                    <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        class="form-control"
                    >
                </div>

                <button type="submit" class="btn-solid theme-primary">Daftar</button>
            </form>

            <p class="mt-3 mb-0 fg-2 text-center">
                Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
            </p>
        </div>
    </div>
@endsection