@extends('layouts.app')

@section('title', 'Pengelola - SIFAKULTAS')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center align-items-center" style="min-height: 72vh;">
        <div class="col-md-6 col-lg-5">
            <div class="card card-sifakultas overflow-hidden shadow-sm">
                {{-- Header Pengelola --}}
                <div class="p-4 text-white text-center" style="background: linear-gradient(135deg, #2a1c03 0%, #5c3d00 55%, #996600 100%);">
                    <div class="mx-auto mb-2 d-inline-flex align-items-center justify-content-center rounded-circle fw-bold"
                         style="width: 52px; height: 52px; background: linear-gradient(135deg, #fff8eb, #f3e2be); color: #4a3100; font-size: 1.25rem;">
                        SF
                    </div>
                    <h4 class="fw-bold mb-1">Pengelola SIFAKULTAS</h4>
                    <p class="small mb-0" style="color: #f5e6c8;">Akses Khusus Pengelola Pusat & Pengelola Fakultas</p>
                </div>

                <div class="card-body p-4 p-md-5 bg-white">
                    @if (session('error'))
                        <div class="alert alert-danger small">
                            <i class="bi bi-exclamation-circle me-1"></i> {{ session('error') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger small">
                            <i class="bi bi-exclamation-circle me-1"></i> {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('login.post') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="nip" class="form-label fw-semibold">NIP Pengelola</label>
                            <div class="input-group">
                                <span class="input-group-text bg-gold-soft text-gold">
                                    <i class="bi bi-person-badge"></i>
                                </span>
                                <input type="text"
                                       name="nip"
                                       id="nip"
                                       class="form-control"
                                       value="{{ old('nip') }}"
                                       placeholder="Masukkan NIP Pengelola"
                                       required
                                       autofocus>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">Kata Sandi</label>
                            <div class="input-group">
                                <span class="input-group-text bg-gold-soft text-gold">
                                    <i class="bi bi-lock-fill"></i>
                                </span>
                                <input type="password"
                                       name="password"
                                       id="password"
                                       class="form-control"
                                       placeholder="Masukkan kata sandi"
                                       required>
                            </div>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label small text-muted" for="remember">
                                Ingat sesi masuk saya
                            </label>
                        </div>

                        <button type="submit" class="btn btn-gold w-100 py-2 fw-semibold">
                            <i class="bi bi-shield-lock-fill me-1"></i> Masuk sebagai Pengelola
                        </button>
                    </form>

                    <div class="text-center mt-4 pt-3 border-top">
                        <a href="{{ route('home') }}" class="text-decoration-none small text-muted">
                            <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda Mahasiswa
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection