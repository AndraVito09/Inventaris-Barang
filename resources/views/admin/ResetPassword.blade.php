@extends('layouts.auth')

@section('judul', 'Reset Password')

@section('konten')
    <div class="login-card">

        <div class="d-flex align-items-center gap-3 mb-4">
            <div class="login-icon">
                <i class="bi bi-shield-lock"></i>
            </div>

            <div>
                <h1 class="judul mb-1">Password Baru</h1>
                <div class="small text-body-secondary">
                    Buat password baru untuk akun Anda
                </div>
            </div>
        </div>

        @if (session('error') || $errors->any())
            <div class="alert alert-danger alert-dismissible alert-login" role="alert">
                <i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>
                <div>{{ session('error') ?? $errors->first() }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>

                <input
                    type="email"
                    class="form-control"
                    id="email"
                    name="email"
                    value="{{ old('email', $email) }}"
                    autocomplete="email"
                    required
                    readonly
                >
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password baru</label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        class="form-control"
                        id="password"
                        name="password"
                        placeholder="Minimal 6 karakter"
                        autocomplete="new-password"
                        required
                        autofocus
                    >

                    <button type="button" class="btn-lihat-password" data-target="password"
                            aria-label="Lihat password" title="Lihat password">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Konfirmasi password baru</label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        class="form-control"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password baru"
                        autocomplete="new-password"
                        required
                    >

                    <button type="button" class="btn-lihat-password" data-target="password_confirmation"
                            aria-label="Lihat password" title="Lihat password">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-emas w-100 mt-2">
                <i class="bi bi-check2-circle me-2"></i>
                Simpan Password Baru
            </button>
        </form>

        <div class="text-center mt-4 small">
            <a href="{{ route('password.request') }}" class="text-body-secondary text-decoration-none">
                Minta link baru
            </a>
            <span class="text-body-secondary mx-1">&middot;</span>
            <a href="{{ route('login') }}" class="text-body-secondary text-decoration-none">
                Kembali ke login
            </a>
        </div>

    </div>
@endsection

@push('skrip')
    <script>
        document.querySelectorAll('.btn-lihat-password').forEach(function (tombol) {
            tombol.addEventListener('click', function () {
                const input = document.getElementById(tombol.dataset.target);
                const ikon = tombol.querySelector('i');
                const tampil = input.type === 'password';

                input.type = tampil ? 'text' : 'password';
                ikon.classList.toggle('bi-eye', !tampil);
                ikon.classList.toggle('bi-eye-slash', tampil);

                const label = tampil ? 'Sembunyikan password' : 'Lihat password';
                tombol.setAttribute('aria-label', label);
                tombol.setAttribute('title', label);
            });
        });
    </script>
@endpush
