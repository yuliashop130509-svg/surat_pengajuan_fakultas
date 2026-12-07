@extends('layouts.app')

@section('title', 'Dashboard Admin Akademik - SIFAKULTAS')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
        <div>
            <span class="badge bg-gold-soft text-gold mb-1">Panel Verifikasi Akademik</span>
            <h3 class="fw-bold mb-0">Dashboard Admin SIFAKULTAS</h3>
        </div>
        <div class="text-muted small">
            Admin aktif: <strong>{{ Auth::user()->nama_lengkap }}</strong> (NIP: {{ Auth::user()->nip }})
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card card-sifakultas p-3" style="border-top: 4px solid #996600;">
                <div class="small text-muted">Total Pengajuan</div>
                <div class="fs-3 fw-bold text-dark">{{ $statistik['total'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-sifakultas p-3" style="border-top: 4px solid #d97706;">
                <div class="small text-muted">Menunggu Verifikasi</div>
                <div class="fs-3 fw-bold text-warning">{{ $statistik['menunggu'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-sifakultas p-3" style="border-top: 4px solid #16a34a;">
                <div class="small text-muted">Disetujui</div>
                <div class="fs-3 fw-bold text-success">{{ $statistik['disetujui'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-sifakultas p-3" style="border-top: 4px solid #dc2626;">
                <div class="small text-muted">Ditolak</div>
                <div class="fs-3 fw-bold text-danger">{{ $statistik['ditolak'] }}</div>
            </div>
        </div>
    </div>

    <div class="card card-sifakultas">
        <div class="card-header bg-white py-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
            <span class="fw-bold text-gold"><i class="bi bi-inbox-fill me-1"></i> Daftar Pengajuan Surat Mahasiswa</span>

           <form method="GET" action="{{ route('admin.dashboard') }}" class="d-flex gap-2">
    <select name="fakultas" class="form-select form-select-sm" onchange="this.form.submit()">
        <option value="">Semua Fakultas</option>
        <option value="Fakultas Ilmu Pendidikan (FIP)" {{ request('fakultas') == 'Fakultas Ilmu Pendidikan (FIP)' ? 'selected' : '' }}>FIP</option>
        <option value="Fakultas Pendidikan Bahasa (FPB)" {{ request('fakultas') == 'Fakultas Pendidikan Bahasa (FPB)' ? 'selected' : '' }}>FPB</option>
        <option value="Fakultas Pendidikan Matematika dan Sains (FPMS)" {{ request('fakultas') == 'Fakultas Pendidikan Matematika dan Sains (FPMS)' ? 'selected' : '' }}>FPMS</option>
        <option value="Fakultas Pendidikan Ekonomi dan Bisnis (FPEB)" {{ request('fakultas') == 'Fakultas Pendidikan Ekonomi dan Bisnis (FPEB)' ? 'selected' : '' }}>FPEB</option>
    </select>

    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
        <option value="">Semua Status</option>
        <option value="Menunggu" {{ request('status') == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
        <option value="Disetujui" {{ request('status') == 'Disetujui' ? 'selected' : '' }}>Disetujui</option>
        <option value="Ditolak" {{ request('status') == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
    </select>
</form>

        <div class="card-body p-0 table-responsive">
            <table class="table table-sifakultas mb-0">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Pemohon</th>
                        <th>Fakultas</th>
                        <th>Jenis & Perihal</th>
                        <th>Pratinjau</th>
                        <th>Status</th>
                        <th class="text-end">Verifikasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarSurat as $row)
                        <tr>
                            <td class="small text-muted">{{ $row->tanggal_pengajuan->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $row->nama_pemohon }}</div>
                                <div class="small text-muted">NIM: {{ $row->nim_pemohon }}</div>
                            </td>
                            <td class="small">{{ $row->fakultas_tujuan ?? '-' }}</td>
                            <td>
                                <div class="fw-semibold text-gold">{{ $row->jenis_surat }}</div>
                                <div class="small text-muted">{{ $row->keperluan }}</div>
                            </td>
                            <td>
                                <a href="{{ route('surat.cetak', $row->id_surat) }}" target="_blank" class="btn btn-sm btn-outline-gold">
                                    <i class="bi bi-file-earmark-pdf"></i> Lihat PDF
                                </a>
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
                                @if ($row->status === 'Menunggu')
                                    <div class="d-inline-flex gap-1">
                                        <form action="{{ route('admin.surat.status', $row->id_surat) }}" method="POST" onsubmit="return confirm('Setujui pengajuan surat ini?')">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="Disetujui">
                                            <button type="submit" class="btn btn-sm btn-success">Setujui</button>
                                        </form>
                                        <form action="{{ route('admin.surat.status', $row->id_surat) }}" method="POST" onsubmit="return confirm('Tolak pengajuan surat ini?')">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="Ditolak">
                                            <button type="submit" class="btn btn-sm btn-danger">Tolak</button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-muted small"><i class="bi bi-check2-all"></i> Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada pengajuan surat masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
