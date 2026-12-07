<?php

namespace App\Http\Controllers;

use App\Models\PengajuanSurat;
use Illuminate\Http\Request;

class PengajuanSuratController extends Controller
{
    public function create()
    {
        return view('surat.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pemohon'    => ['required', 'string', 'max:100'],
            'nim_pemohon'     => ['required', 'string', 'max:30'],
            'fakultas_tujuan' => ['required', 'string', 'max:100'],
            'jenis_surat'     => ['required', 'string', 'max:100'],
            'keperluan'       => ['required', 'string', 'max:255'],
            'isi_surat'       => ['required', 'string'],
        ]);

        $surat = PengajuanSurat::create([
            ...$validated,
            'status'            => 'Menunggu',
            'tanggal_pengajuan' => now(),
        ]);

        return redirect()
            ->route('surat.create')
            ->with('sukses_surat', $surat);
    }

    public function cekStatus(Request $request)
    {
        $nim = $request->query('nim');
        $hasil = collect();

        if ($nim) {
            $hasil = PengajuanSurat::where('nim_pemohon', $nim)
                ->orderByDesc('tanggal_pengajuan')
                ->get();
        }

        return view('surat.cek_status', compact('nim', 'hasil'));
    }

    public function cetak($id)
    {
        $data = PengajuanSurat::findOrFail($id);
        return view('surat.cetak', compact('data'));
    }
}
