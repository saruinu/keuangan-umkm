<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\DetailJurnal;


class Akun extends Model
{
    protected $table = 'akun';

    protected $fillable = [
        'kode_akun',
        'nama_akun',
        'jenis',
        'saldo_awal',
        'saldo',
    ];

    public function detailJurnal(): HasMany
    {
        return $this->hasMany(DetailJurnal::class, 'akun_id');
    }

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class);
    }
   // public function updateSaldo(): void
   // {
    //    $saldo = (float) $this->saldo_awal;

     //   $details = DetailJurnal::where('akun_id', $this->id)->get();

     //   foreach ($details as $detail) {

       //     if (in_array($this->jenis, ['aset', 'beban'])) {

         //       $saldo += $detail->posisi === 'debit'
           //         ? $detail->nominal
             //       : -$detail->nominal;

//            } else {

  //              $saldo += $detail->posisi === 'kredit'
    //                ? $detail->nominal
      //              : -$detail->nominal;

        //    }
       // }

      //  $this->saldo = $saldo;
      //  $this->saveQuietly();
   // }

    //public static function recalculateAllSaldo(): void
    //{
    //    self::all()->each(function ($akun) {

    //        $saldo = $akun->saldo_awal;

    //        foreach ($akun->detailJurnal as $detail) {

      //          if (in_array($akun->jenis, ['aset', 'beban'])) {
        //            $saldo += $detail->posisi === 'debit'
          //              ? $detail->nominal
            //            : -$detail->nominal;
              //  } else {
                //    $saldo += $detail->posisi === 'kredit'
                  //      ? $detail->nominal
                    //    : -$detail->nominal;
              //  }
           // }

           // $akun->updateQuietly([
             //   'saldo' => $saldo,
           // ]);
        // });
    //}

    public function getSaldoSaatIniAttribute(): float
    {
        $debit = $this->detailJurnal()
            ->where('posisi', 'debit')
            ->sum('nominal');

        $kredit = $this->detailJurnal()
            ->where('posisi', 'kredit')
            ->sum('nominal');

        return match ($this->jenis) {
            'aset', 'beban' => $this->saldo_awal + $debit - $kredit,
            'kewajiban', 'modal', 'pendapatan' => $this->saldo_awal + $kredit - $debit,
            default => $this->saldo_awal,
        };
    }
}
