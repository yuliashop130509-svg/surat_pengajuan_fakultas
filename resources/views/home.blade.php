@extends('layouts.app')

@section('title', 'SIFAKULTAS - Layanan Surat Fakultas Online')

@section('content')
    {{-- Hero Section --}}
    <header class="hero-sifakultas">
        <div class="container position-relative" style="z-index: 2;">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <div class="hero-pill mb-3">
                        <i class="bi bi-stars"></i> Layanan Administrasi Akademik Digital
                    </div>
                    <h1 class="display-5 fw-bold text-white mb-3">
                        Pengajuan Surat Fakultas Jadi Lebih Cepat & Praktis
                    </h1>
                    <p class="lead mb-4 mx-auto" style="color: #f4ead6; max-width: 640px;">
                        Mahasiswa dapat langsung mengisi formulir pengajuan surat tanpa perlu membuat akun atau login, lalu memantau status dan mengunduh PDF secara mandiri.
                    </p>
                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <a href="{{ route('surat.create') }}" class="btn btn-hero-light">
                            <i class="bi bi-file-earmark-plus me-2"></i>Ajukan Surat Sekarang
                        </a>
                        <a href="{{ route('surat.cek') }}" class="btn btn-outline-light px-4 py-3 fw-semibold rounded-3">
                            <i class="bi bi-search me-2"></i>Cek Status & Unduh PDF
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    {{-- Katalog Layanan --}}
    <section id="layanan" class="py-5">
        <div class="container py-2">
            <div class="text-center mb-5">
                <span class="text-uppercase fw-bold small text-gold" style="letter-spacing: 0.08em;">Katalog Administrasi</span>
                <h2 class="fw-bold mt-1">Layanan Surat yang Tersedia</h2>
                <p class="text-muted mx-auto" style="max-width: 560px;">
                    Pilih jenis surat akademik sesuai kebutuhan studi Anda. Pengajuan langsung diteruskan ke staf tata usaha fakultas tujuan.
                </p>
            </div>

            <div class="row g-4">
                @foreach ($layanan as $item)
                    <div class="col-md-6 col-lg-4">
                        <div class="card card-sifakultas card-layanan h-100 p-4">
                            <div class="d-flex align-items-start gap-3">
                                <div class="icon-box-gold flex-shrink-0">
                                    <i class="bi {{ $item['ikon'] }}"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-2" style="font-size: 1.05rem;">{{ $item['judul'] }}</h5>
                                    <p class="text-muted small mb-3">{{ $item['deskripsi'] }}</p>
                                    <a href="{{ route('surat.create', ['jenis' => $item['judul']]) }}" class="text-gold text-decoration-none fw-semibold small">
                                        Ajukan layanan ini <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
