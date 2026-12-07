@extends('layouts.app')

@section('title', 'Formulir Pengajuan Surat - SIFAKULTAS')

@section('content')
<div class="container py-4" style="max-width: 720px;">

    <div class="gform-banner mb-3">
        <div class="d-flex align-items-center gap-2 text-gold fw-semibold small mb-1">
            <i class="bi bi-file-earmark-text-fill"></i> LAYANAN SURAT DARING
        </div>
        <h2 class="fw-bold mb-2">Formulir Pengajuan Surat Fakultas</h2>
        <p class="text-muted small mb-0">
            Isi formulir berikut tanpa perlu login. Pengajuan Anda akan langsung masuk ke dashboard admin fakultas tujuan.
        </p>
    </div>

    @if (session('sukses_surat'))
        @php $surat = session('sukses_surat'); @endphp
        <div class="gform-section text-center py-5">
            <div class="icon-box-gold mx-auto mb-3" style="width: 64px; height: 64px; font-size: 1.8rem;">
                <i class="bi bi-check-circle-fill"></i>
            </div>
            <h4 class="fw-bold mb-2">Pengajuan Berhasil Dikirim!</h4>
            <p class="text-muted mb-4 mx-auto" style="max-width: 500px;">
                Surat atas nama <strong>{{ $surat->nama_pemohon }}</strong> (NIM: <strong>{{ $surat->nim_pemohon }}</strong>)
                telah diteruskan ke admin <strong class="text-gold">{{ $surat->fakultas_tujuan }}</strong> untuk diverifikasi.
            </p>

            <div class="d-flex justify-content-center gap-2 flex-wrap">
                <a href="{{ route('surat.cetak', $surat->id_surat) }}" target="_blank" class="btn btn-gold">
                    <i class="bi bi-printer-fill me-1"></i>Unduh / Cetak PDF Sekarang
                </a>
                <a href="{{ route('surat.cek', ['nim' => $surat->nim_pemohon]) }}" class="btn btn-outline-gold">
                    Pantau Status Verifikasi
                </a>
                <a href="{{ route('home') }}" class="btn btn-light border">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    @else
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 small">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('surat.store') }}" method="POST">
            @csrf

            <div class="gform-section">
                <label class="form-label fw-semibold">Nama Lengkap Mahasiswa <span class="text-danger">*</span></label>
                <input type="text" name="nama_pemohon" value="{{ old('nama_pemohon') }}"
                       class="form-control" placeholder="Masukkan nama lengkap sesuai KTM" required>
            </div>

            <div class="gform-section">
                <label class="form-label fw-semibold">Nomor Induk Mahasiswa (NIM) <span class="text-danger">*</span></label>
                <input type="text" name="nim_pemohon" value="{{ old('nim_pemohon') }}"
                       class="form-control" placeholder="Masukkan NIM Anda (digunakan untuk cek status)" required>
            </div>

            <div class="gform-section">
                <label class="form-label fw-semibold">Fakultas Tujuan <span class="text-danger">*</span></label>
                <p class="text-muted small mb-2">Pengajuan akan diarahkan ke staf akademik fakultas yang dipilih.</p>
                <select name="fakultas_tujuan" class="form-select" required>
                    <option value="">-- Pilih Fakultas Tujuan --</option>
                    @foreach (['Fakultas Ilmu Komputer', 'Fakultas Ekonomi dan Bisnis', 'Fakultas Teknik', 'Fakultas Ilmu Pendidikan', 'Fakultas Bahasa'] as $fak)
                        <option value="{{ $fak }}" {{ old('fakultas_tujuan') == $fak ? 'selected' : '' }}>{{ $fak }}</option>
                    @endforeach
                </select>
            </div>

            <div class="gform-section">
                <label class="form-label fw-semibold">Jenis Surat yang Diajukan <span class="text-danger">*</span></label>
                @php
                    $daftarJenis = [
                        'Surat Keterangan Aktif Kuliah',
                        'Surat Izin Penelitian Skripsi',
                        'Surat Pengantar Magang / PKL',
                        'Surat Rekomendasi Beasiswa',
                        'Surat Permohonan Cuti Akademik',
                        'Surat Keterangan Lulus (SKL)',
                        'Surat Keterangan Alumni',
                        'Surat Izin Observasi Lapangan',
                        'Surat Keterangan Berkelakuan Baik',
                    ];
                    $selectedJenis = old('jenis_surat', request('jenis'));
                @endphp
                <select name="jenis_surat" class="form-select" required>
                    <option value="">-- Pilih Jenis Surat --</option>
                    @foreach ($daftarJenis as $jenis)
                        <option value="{{ $jenis }}" {{ $selectedJenis == $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
                    @endforeach
                </select>
            </div>

            <div class="gform-section">
                <label class="form-label fw-semibold">Perihal / Instansi Tujuan <span class="text-danger">*</span></label>
                <input type="text" name="keperluan" value="{{ old('keperluan') }}"
                       class="form-control" placeholder="Contoh: Pengambilan data penelitian di Dinas Pendidikan" required>
            </div>

            <div class="gform-section">
                <label class="form-label fw-semibold">Isi / Redaksi Surat <span class="text-danger">*</span></label>
                <p class="text-muted small mb-2">Tuliskan isi paragraf permohonan surat Anda. Kop surat, nomor, dan tanda tangan pejabat akan disusun otomatis.</p>
                <textarea name="isi_surat" class="form-control" rows="5"
                          placeholder="Dengan hormat, bersama surat ini saya mengajukan permohonan..." required>{{ old('isi_surat') }}</textarea>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-4 mb-5">
                <a href="{{ route('home') }}" class="text-decoration-none text-muted small">
                    <i class="bi bi-arrow-left me-1"></i>Batal & Kembali
                </a>
                <button type="submit" class="btn btn-gold px-4 py-2">
                    <i class="bi bi-send-fill me-1"></i>Kirim & Buat PDF
                </button>
            </div>
        </form>
    @endif

</div>
@endsection
