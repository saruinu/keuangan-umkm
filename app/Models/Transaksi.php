<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\Akun;


class Transaksi extends Model
{
    protected $table = 'transaksi';

    protected $fillable = [
        'tanggal',
        'kode',
        'akun_id',
        'keterangan',
        'total',
        'bukti',
        'user_id',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'total' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function jurnal(): HasOne
    {
        return $this->hasOne(Jurnal::class, 'transaksi_id');
    }

    public function akun(): BelongsTo
    {
        return $this->belongsTo(Akun::class);
    }

    protected static function booted(): void
    {
        static::created(function ($transaksi) {
            \App\Services\JurnalService::generate($transaksi);
        });
    }
}
