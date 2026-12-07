<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model Eloquent untuk tabel pengajuan_surat.
 */
class PengajuanSurat extends Model
{
    protected $table = 'pengajuan_surat';

    protected $primaryKey = 'id_surat';

    protected $fillable = [
        'nama_pemohon',
        'nim_pemohon',
        'fakultas_tujuan',
        'jenis_surat',
        'keperluan',
        'isi_surat',
        'status',
        'tanggal_pengajuan',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_pengajuan' => 'datetime',
        ];
    }
}
