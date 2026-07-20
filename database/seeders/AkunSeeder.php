<?php

namespace Database\Seeders;

use App\Models\Akun;
use Illuminate\Database\Seeder;

class AkunSeeder extends Seeder
{
    public function run(): void
    {
        Akun::firstOrCreate(
            ['kode_akun' => '111'],
            [
                'nama_akun' => 'Kas',
                'jenis' => 'aset',
                'saldo_awal' => 0,
            ]
        );

        Akun::firstOrCreate(
            ['kode_akun' => '411'],
            [
                'nama_akun' => 'Pendapatan Usaha',
                'jenis' => 'pendapatan',
                'saldo_awal' => 0,
            ]
        );

        Akun::firstOrCreate(
            ['kode_akun' => '511'],
            [
                'nama_akun' => 'Beban Operasional',
                'jenis' => 'beban',
                'saldo_awal' => 0,
            ]
        );
    }
}
