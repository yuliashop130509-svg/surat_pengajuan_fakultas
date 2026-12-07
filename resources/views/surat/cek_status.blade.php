@extends('layouts.app')

@section('title', 'Cek Status Pengajuan Surat - SIFAKULTAS')

@section('content')
<div class="container py-5" style="max-width: 860px;">
    <div class="card card-sifakultas p-4 p-md-5 mb-4" style="border-top: 6px solid #996600;">
        <div class="text-center mb-4">
            <span class="badge bg-gold-soft text-gold mb-2">Lacak Pengajuan Tanpa Login</span>
            <h3 class="fw-bold mb-1">Cek Status & Unduh PDF Surat</h3>
            <p class="text-muted small mb-0">Masukkan NIM Anda untuk melihat status verifikasi admin dan mengunduh surat.</p>
        </div>

        <form action="{{ route('surat.cek') }}" method="GET" class="row g-2 justify-content-center">
            <div class="col-md-7">
                <input type="text" name="nim" value="{{ $nim }}" class="form-control form-control-lg"
                       placeholder="Masukkan NIM Anda, contoh: 202401001" required>
            </div>
            <div class="col-md-auto">
                <button type="submit" class="btn btn-gold btn-lg w-100">
                    <i class="bi bi-search me-1"></i>Cari Surat
                </button>
            </div>
        </form>
    </div>

    @if ($nim)
        <div class="card card-sifakultas">
            <div class="card-header bg-white py-3 fw-bold text-gold">
                Hasil Pencarian untuk NIM: {{ $nim }}
            </div>
            <div class="card-body p-0 table-responsive">
                <table class="table table-sifakultas mb-0">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Nama & Fakultas</th>
                            <th>Jenis Surat</th>
                            <th>Status</th>
                            <th class="text-end">Dokumen</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($hasil as $row)
                            <tr>
                                <td class="small text-muted">{{ $row->tanggal_pengajuan->format('d/m/Y H:i') }}</td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $row->nama_pemohon }}</div>
                                    <div class="small text-muted">{{ $row->fakultas_tujuan }}</div>
                                </td>
                                <td>
                                    <div class="fw-semibold text-gold">{{ $row->jenis_surat }}</div>
                                    <div class="small text-muted">{{ $row->keperluan }}</div>
                                </td>
                                <td>
                                    @if ($row->status === 'Disetujui')
                                        <span class="badge-disetujui">Disetujui</span>
                                    @elseif ($row->status === 'Ditolak')
                                        <span class="badge-ditolak">Ditolak</span>
                                    @else
                                        <span class="badge-menunggu">Menunggu</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('surat.cetak', $row->id_surat) }}" target="_blank" class="btn btn-sm btn-outline-gold">
                                        <i class="bi bi-file-earmark-pdf"></i> Cetak PDF
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Tidak ditemukan riwayat pengajuan surat untuk NIM <strong>{{ $nim }}</strong>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
