@extends('layout.app')

@section('title', 'Login - BookBadmin')

@section('navbar')
    @include('layout.navbar-alt')
@endsection

@section('content')
    <main class="d-flex justify-content-center bg-body-tertiary px-3 px-md-5 py-5">
        <div class="card border-0 shadow-sm w-100" style="max-width: 450px;">
            <div class="card-body p-4 p-md-5">

                <div class="text-center mb-4">
                    <h1 class="fs-3 fw-bold mb-2">Daftar</h1>
                    <p class="text-body-secondary mb-0">
                        Buat akun baru.
                    </p>
                </div>


            <form action="{{ route('registration.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label fw-medium">Nama</label>
                    <input
                        type="text"
                        class="form-control @error('name') is-invalid @enderror"
                        id="name"
                        name="name"
                        placeholder="Masukkan nama"
                        value="{{ old('name') }}"
                        autocomplete="name"
                        required
                    >
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label fw-medium">Email</label>
                    <input
                        type="email"
                        class="form-control @error('email') is-invalid @enderror"
                        id="email"
                        name="email"
                        placeholder="nama@email.com"
                        value="{{ old('email') }}"
                        autocomplete="email"
                        required
                    >
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label fw-medium">Nomor Telepon</label>
                    <input
                        type="tel"
                        class="form-control @error('phone') is-invalid @enderror"
                        id="phone"
                        name="phone"
                        placeholder="08xxxxxxxxxx"
                        value="{{ old('phone') }}"
                        autocomplete="tel"
                        required
                    >
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-medium">Password</label>
                    <input
                        type="password"
                        class="form-control @error('password') is-invalid @enderror"
                        id="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        autocomplete="new-password"
                        required
                    >
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label fw-medium">
                        Konfirmasi Password
                    </label>
                    <input
                        type="password"
                        class="form-control"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-success w-100 fw-semibold">
                    Daftar
                </button>
            </form>


                <div class="text-center mt-4">
                    <span class="text-body-secondary">
                        Sudah punya akun?
                    </span>
                    <a href="/login" class="text-success fw-semibold text-decoration-none">
                        Masuk
                    </a>
                </div>
            </div>
        </div>
    </main>
@endsection