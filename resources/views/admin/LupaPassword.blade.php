@extends('layouts.auth')

@section('judul', 'Lupa Password')

@section('konten')
    <div class="login-card">

        <div class="d-flex align-items-center gap-3 mb-4">
            <div class="login-icon">
                <i class="bi bi-key"></i>
            </div>

            <div>
                <h1 class="judul mb-1">Lupa Password</h1>
                <div class="small text-body-secondary">
                    Atur ulang lewat email
                </div>
            </div>
        </div>

        <p class="login-description mb-4">
            Masukkan email akun admin Anda. Kami akan mengirimkan link untuk membuat password baru.
        </p>

        @if (session('status'))
            <div class="alert alert-success alert-dismissible alert-login" role="alert">
                <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                <div>{{ session('status') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @if (session('error') || $errors->any())
            <div class="alert alert-danger alert-dismissible alert-login" role="alert">
                <i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>
                <div>{{ session('error') ?? $errors->first() }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>

                <input
                    type="email"
                    class="form-control"
                    id="email"
                    name="email"
                    placeholder="nama@contoh.com"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    required
                    autofocus
                >
            </div>

            <button type="submit" class="btn btn-emas w-100 mt-2">
                <i class="bi bi-envelope me-2"></i>
                Kirim Link Reset
            </button>
        </form>

        <div class="text-center mt-4 small">
            <a href="{{ route('login') }}" class="text-body-secondary text-decoration-none">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali ke login
            </a>
        </div>

    </div>
@endsection
