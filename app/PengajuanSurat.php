<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengajuanSurat extends Model
{
    protected $table = 'pengajuan_surat';

    protected $fillable = [
        'jenis_surat',
        'keperluan',
        'isi_surat',
        'status',
        'tanggal_pengajuan',
    ];
}