<?php

namespace App\Services;

use App\Models\Akun;
use App\Models\DetailJurnal;
use App\Models\Jurnal;
use App\Models\Transaksi;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class JurnalService
{
    public static function generate(Transaksi $transaksi): Jurnal
    {
        return DB::transaction(function () use ($transaksi) {

            if ($transaksi->jurnal()->exists()) {
                return $transaksi->jurnal;
            }

            $akunTransaksi = $transaksi->akun;

            if (!$akunTransaksi) {
                throw new \Exception('Akun transaksi tidak ditemukan.');
            }

            $akunKas = Akun::where('kode_akun', '111')->first();

            if (!$akunKas) {
                throw new \Exception('Akun Kas (111) belum tersedia.');
            }

            switch ($akunTransaksi->jenis) {

                case 'pendapatan':
                    $akunDebit = $akunKas;
                    $akunKredit = $akunTransaksi;
                    break;

                case 'beban':
                    $akunDebit = $akunTransaksi;
                    $akunKredit = $akunKas;
                    break;

                case 'modal':
                    $akunDebit = $akunKas;
                    $akunKredit = $akunTransaksi;
                    break;

                case 'aset':
                    $akunDebit = $akunTransaksi;
                    $akunKredit = $akunKas;
                    break;

                case 'kewajiban':
                    $akunDebit = $akunTransaksi;
                    $akunKredit = $akunKas;
                    break;

                default:
                    throw new \Exception('Jenis akun tidak dikenali.');
            }

            $jurnal = Jurnal::create([
                'no_jurnal' => 'JR-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4)),
                'tanggal' => $transaksi->tanggal,
                'transaksi_id' => $transaksi->id,
                'keterangan' => $transaksi->keterangan,
                'status' => 'posted',
            ]);

            DetailJurnal::create([
                'jurnal_id' => $jurnal->id,
                'akun_id' => $akunDebit->id,
                'posisi' => 'debit',
                'nominal' => $transaksi->total,
            ]);

            DetailJurnal::create([
                'jurnal_id' => $jurnal->id,
                'akun_id' => $akunKredit->id,
                'posisi' => 'kredit',
                'nominal' => $transaksi->total,
            ]);

            //$akunDebit->updateSaldo();
            //$akunKredit->updateSaldo();
            //Akun::recalculateAllSaldo();
            return $jurnal;
        });
    }
}
