<?php

namespace Tests\Feature;

use App\Models\PengajuanSurat;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PengajuanSuratFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_publik_dapat_diakses(): void
    {
        $this->get(route('home'))->assertOk();
        $this->get(route('surat.create'))->assertOk();
        $this->get(route('surat.cek'))->assertOk();
        $this->get(route('login'))->assertOk();
    }

    public function test_mahasiswa_dapat_mengajukan_cek_dan_cetak_surat(): void
    {
        $response = $this->post(route('surat.store'), [
            'nama_pemohon' => 'Budi Santoso',
            'nim_pemohon' => '202401001',
            'fakultas_tujuan' => 'Fakultas Ilmu Komputer',
            'jenis_surat' => 'Surat Keterangan Aktif Kuliah',
            'keperluan' => 'Beasiswa Unggulan',
            'isi_surat' => 'Dengan hormat, saya mengajukan surat aktif kuliah.',
        ]);

        $response->assertRedirect(route('surat.create'));
        $response->assertSessionHas('sukses_surat');

        $surat = PengajuanSurat::first();
        $this->assertNotNull($surat);
        $this->assertSame('Budi Santoso', $surat->nama_pemohon);
        $this->assertSame('Menunggu', $surat->status);

        $this->get(route('surat.cek', ['nim' => '202401001']))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('Menunggu');

        $this->get(route('surat.cetak', $surat->id_surat))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('Surat Keterangan Aktif Kuliah');
    }

    public function test_admin_dapat_login_dan_memverifikasi_surat(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));

        $this->post(route('login.post'), [
            'nip' => '197804122005011002',
            'password' => 'admin123',
        ])->assertRedirect(route('admin.dashboard'));

        $surat = PengajuanSurat::create([
            'nama_pemohon' => 'Siti Aminah',
            'nim_pemohon' => '202401002',
            'fakultas_tujuan' => 'Fakultas Teknik',
            'jenis_surat' => 'Surat Pengantar Magang / PKL',
            'keperluan' => 'Magang Industri',
            'isi_surat' => 'Permohonan surat pengantar magang.',
            'status' => 'Menunggu',
            'tanggal_pengajuan' => now(),
        ]);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Siti Aminah');

        $this->patch(route('admin.surat.status', $surat->id_surat), [
            'status' => 'Disetujui',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertSame('Disetujui', $surat->fresh()->status);
    }

    public function test_user_non_admin_ditolak_di_dashboard_admin(): void
    {
        $nonAdmin = User::factory()->create(['role' => 'mahasiswa']);

        $this->actingAs($nonAdmin)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));
    }
}
