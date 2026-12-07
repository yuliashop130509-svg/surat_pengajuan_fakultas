<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Surat - {{ $data->nama_pemohon }}</title>
    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 12pt;
            line-height: 1.6;
            color: #111;
            margin: 0;
            padding: 24px;
            background: #efeae0;
        }
        .bar-aksi {
            max-width: 210mm;
            margin: 0 auto 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #ffffff;
            padding: 12px 20px;
            border-radius: 8px;
            border-left: 5px solid #996600;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            font-family: Arial, sans-serif;
        }
        .btn-gold {
            background: #996600;
            color: #fff;
            border: none;
            padding: 9px 20px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-gold:hover { background: #754e00; }
        .btn-back {
            color: #555;
            text-decoration: none;
            font-size: 14px;
        }
        .kertas-a4 {
            width: 210mm;
            min-height: 297mm;
            margin: auto;
            background: #fff;
            padding: 25mm;
            box-sizing: border-box;
            box-shadow: 0 4px 18px rgba(0,0,0,0.12);
        }
        .kop-surat {
            text-align: center;
            border-bottom: 3px double #996600;
            padding-bottom: 12px;
            margin-bottom: 26px;
        }
        .kop-surat h3 { margin: 0; font-size: 12pt; letter-spacing: 0.5px; }
        .kop-surat h2 { margin: 3px 0; font-size: 15pt; color: #4a3100; text-transform: uppercase; }
        .kop-surat p { margin: 0; font-size: 10pt; color: #333; }
        .judul-surat { text-align: center; margin-bottom: 25px; }
        .judul-surat h4 { margin: 0; text-decoration: underline; text-transform: uppercase; font-size: 13pt; }
        .identitas { margin: 15px 0 22px 25px; border-collapse: collapse; }
        .identitas td { padding: 4px 12px 4px 0; vertical-align: top; }
        .isi-surat { text-align: justify; margin-bottom: 45px; }
        .ttd { width: 46%; float: right; text-align: left; }
        @media print {
            body { background: none; padding: 0; }
            .kertas-a4 { box-shadow: none; margin: 0; width: 100%; padding: 15mm; }
            .bar-aksi { display: none; }
        }
    </style>
</head>
<body>

    <div class="bar-aksi">
        <a href="{{ url()->previous() }}" class="btn-back">&larr; Kembali</a>
        <button onclick="window.print()" class="btn-gold">Cetak / Simpan sebagai PDF</button>
    </div>

    <div class="kertas-a4">
        <div class="kop-surat">
            <h3>KEMENTERIAN PENDIDIKAN TINGGI, SAINS, DAN TEKNOLOGI</h3>
            <h2>{{ $data->fakultas_tujuan ?? 'FAKULTAS ILMU KOMPUTER DAN TEKNOLOGI' }}</h2>
            <p>Jl. Akademika No. 123, Gedung Rektorat Lt. 2 | Email: akademik@fakultas.ac.id</p>
        </div>

        <div class="judul-surat">
            <h4>{{ $data->jenis_surat }}</h4>
            <span>Nomor: {{ str_pad($data->id_surat, 3, '0', STR_PAD_LEFT) }}/UN.FK/AKD/{{ $data->tanggal_pengajuan->format('Y') }}</span>
        </div>

        <p>Yang bertanda tangan di bawah ini menerangkan bahwa mahasiswa berikut:</p>

        <table class="identitas">
            <tr>
                <td width="160">Nama Lengkap</td>
                <td>: <strong>{{ $data->nama_pemohon }}</strong></td>
            </tr>
            <tr>
                <td>NIM</td>
                <td>: {{ $data->nim_pemohon }}</td>
            </tr>
            <tr>
                <td>Fakultas</td>
                <td>: {{ $data->fakultas_tujuan ?? '-' }}</td>
            </tr>
            <tr>
                <td>Perihal</td>
                <td>: {{ $data->keperluan }}</td>
            </tr>
            <tr>
                <td>Status Verifikasi</td>
                <td>: <strong>{{ $data->status }}</strong></td>
            </tr>
        </table>

        <div class="isi-surat">
            {!! nl2br(e($data->isi_surat)) !!}
        </div>

        <div class="ttd">
            <p>
                Diterbitkan pada: {{ $data->tanggal_pengajuan->translatedFormat('d F Y') }}<br>
                a.n. Dekan,<br>
                Kepala Bagian Tata Usaha Akademik
            </p>
            <br><br><br>
            <p>
                <strong><u>Drs. Ahmad Hidayat, M.Si.</u></strong><br>
                NIP. 197804122005011002
            </p>
        </div>
    </div>

</body>
</html>
