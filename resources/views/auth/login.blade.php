@extends('layouts.app')

@section('title', 'Login Admin Akademik - SIFAKULTAS')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center align-items-center" style="min-height: 68vh;">
        <div class="col-md-5 col-lg-4">
            <div class="card card-sifakultas p-4" style="border-top: 5px solid #996600;">
                <div class="text-center mb-4">
                    <div class="icon-box-gold mx-auto mb-3" style="width: 56px; height: 56px; font-size: 1.5rem;">
                        <i class="bi bi-shield-lock-fill"></i>
                    </div>
                    <h4 class="fw-bold mb-1">Login Admin Akademik</h4>
                    <p class="text-muted small mb-0">Khusus staf administrasi & tata usaha fakultas</p>
                </div>

                @if (session('error'))
                    <div class="alert alert-danger py-2 small text-center">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger py-2 small text-center">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="nip" class="form-label small fw-semibold">NIP Admin</label>
                        <input type="text" id="nip" name="nip" value="{{ old('nip') }}"
                               class="form-control" placeholder="Masukkan NIP Admin" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label small fw-semibold">Password</label>
                        <input type="password" id="password" name="password"
                               class="form-control" placeholder="Masukkan password Anda" required>
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label small text-muted" for="remember">
                            Ingat sesi masuk saya
                        </label>
                    </div>

                    <button type="submit" class="btn btn-gold w-100 py-2">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Masuk Dashboard Admin
                    </button>
                </form>

                <div class="text-center mt-4 pt-3 border-top">
                    <a href="{{ route('home') }}" class="text-decoration-none small text-muted">
                        <i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
