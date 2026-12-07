<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $layanan = [
            [
                'judul' => 'Surat Keterangan Aktif Kuliah',
                'deskripsi' => 'Untuk keperluan tunjangan orang tua, pengajuan beasiswa, atau administrasi perbankan.',
                'ikon' => 'bi-mortarboard-fill',
            ],
            [
                'judul' => 'Surat Izin Penelitian Skripsi',
                'deskripsi' => 'Pengantar resmi dari fakultas untuk pengambilan data tugas akhir, tesis, atau skripsi.',
                'ikon' => 'bi-journal-bookmark-fill',
            ],
            [
                'judul' => 'Surat Pengantar Magang / PKL',
                'deskripsi' => 'Permohonan kerja praktik atau magang industri ke instansi pemerintah maupun swasta.',
                'ikon' => 'bi-briefcase-fill',
            ],
            [
                'judul' => 'Surat Keterangan Alumni',
                'deskripsi' => 'Keterangan resmi status kelulusan dan alumni fakultas untuk kebutuhan melamar kerja.',
                'ikon' => 'bi-award-fill',
            ],
            [
                'judul' => 'Surat Izin Observasi Lapangan',
                'deskripsi' => 'Izin kunjungan dan observasi mata kuliah ke sekolah, perusahaan, atau lembaga terkait.',
                'ikon' => 'bi-binoculars-fill',
            ],
            [
                'judul' => 'Surat Rekomendasi Beasiswa',
                'deskripsi' => 'Rekomendasi akademik dari pimpinan fakultas untuk pendaftaran beasiswa internal maupun eksternal.',
                'ikon' => 'bi-patch-check-fill',
            ],
            [
                'judul' => 'Surat Keterangan Berkelakuan Baik',
                'deskripsi' => 'Pernyataan tidak pernah melakukan pelanggaran tata tertib akademik selama masa studi.',
                'ikon' => 'bi-shield-check',
            ],
            [
                'judul' => 'Surat Permohonan Cuti Akademik',
                'deskripsi' => 'Pengajuan penundaan studi sementara sesuai kalender dan ketentuan akademik fakultas.',
                'ikon' => 'bi-calendar2-check-fill',
            ],
            [
                'judul' => 'Surat Keterangan Lulus (SKL)',
                'deskripsi' => 'Bukti kelulusan sementara setelah yudisium sebelum ijazah resmi diterbitkan.',
                'ikon' => 'bi-file-earmark-check-fill',
            ],
        ];

        return view('home', compact('layanan'));
    }
}
