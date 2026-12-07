<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['nip' => '197804122005011002'],
            [
                'nama_lengkap' => 'Drs. Ahmad Hidayat, M.Si.',
                'password'     => Hash::make('admin123'),
                'role'         => 'admin',
                'fakultas'     => 'Semua Fakultas',
            ]
        );
    }
}
