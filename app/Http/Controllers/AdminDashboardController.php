<?php

namespace App\Http\Controllers;

use App\Models\PengajuanSurat;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        $query = PengajuanSurat::orderByDesc('tanggal_pengajuan');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('fakultas')) {
            $query->where('fakultas_tujuan', $request->fakultas);
        }

        $daftarSurat = $query->get();

        $statistik = [
            'total'     => PengajuanSurat::count(),
            'menunggu'  => PengajuanSurat::where('status', 'Menunggu')->count(),
            'disetujui' => PengajuanSurat::where('status', 'Disetujui')->count(),
            'ditolak'   => PengajuanSurat::where('status', 'Ditolak')->count(),
        ];

        return view('admin.dashboard', compact('daftarSurat', 'statistik'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => ['required', 'in:Disetujui,Ditolak'],
        ]);

        $surat = PengajuanSurat::findOrFail($id);
        $surat->update(['status' => $request->status]);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', "Status surat milik {$surat->nama_pemohon} berhasil diperbarui menjadi {$request->status}.");
    }
}
