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
                    <h1 class="fs-3 fw-bold mb-2">Masuk</h1>
                    <p class="text-body-secondary mb-0">
                        Gunakan email yang valid.
                    </p>
                </div>

                <form action="#" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label fw-medium">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" placeholder="nama@email.com" value="{{ old('email') }}" autocomplete="email" required>

                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label fw-medium">Password</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" autocomplete="current-password" required>

                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-success w-100 fw-semibold">Masuk</button>
                </form>

                <div class="text-center mt-4">
                    <span class="text-body-secondary">Belum punya akun?</span>
                    <a href="{{ route('registration') }}" class="text-success fw-semibold text-decoration-none">
                        Daftar sekarang
                    </a>
                </div>
            </div>
        </div>
    </main>
@endsection