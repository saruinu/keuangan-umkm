<?php

namespace App\Filament\Widgets;

use App\Models\Transaksi;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\DetailJurnal;

class StatsKeuangan extends BaseWidget
{
    protected static ?int $sort = 2;

    protected function getColumns(): int
    {
        return 4;
    }

    protected function getStats(): array
{
    // TOTAL KAS MASUK
    $totalMasuk = DetailJurnal::whereHas('akun', function ($q) {
            $q->where('kode_akun', '111');
        })
        ->where('posisi', 'debit')
        ->sum('nominal');

    // TOTAL KAS KELUAR
    $totalKeluar = DetailJurnal::whereHas('akun', function ($q) {
            $q->where('kode_akun', '111');
        })
        ->where('posisi', 'kredit')
        ->sum('nominal');

    // SALDO KAS
    $saldo = $totalMasuk - $totalKeluar;

    // JUMLAH TRANSAKSI
    $jumlah = Transaksi::count();

    return [

        Stat::make(
            'Total Kas Masuk',
            'Rp ' . number_format($totalMasuk, 0, ',', '.')
        )
            ->description('Akumulasi transaksi kas masuk')
            ->descriptionIcon('heroicon-m-arrow-trending-up')
            ->color('success')
            ->chart([7, 12, 10, 18, 16, 25, 22])
            ->extraAttributes([
                'style' => 'padding: 14px 16px; min-height: 120px;',
            ]),

        Stat::make(
            'Total Kas Keluar',
            'Rp ' . number_format($totalKeluar, 0, ',', '.')
        )
            ->description('Akumulasi transaksi kas keluar')
            ->descriptionIcon('heroicon-m-arrow-trending-down')
            ->color('danger')
            ->chart([5, 8, 6, 10, 9, 12, 11])
            ->extraAttributes([
                'style' => 'padding: 14px 16px; min-height: 120px;',
            ]),

        Stat::make(
            'Saldo Kas',
            'Rp ' . number_format($saldo, 0, ',', '.')
        )
            ->description('Selisih kas masuk dan kas keluar')
            ->descriptionIcon('heroicon-m-wallet')
            ->color('primary')
            ->chart([7, 12, 10, 18, 16, 25, 22])
            ->extraAttributes([
                'style' => 'padding: 14px 16px; min-height: 120px;',
            ]),

        Stat::make(
            'Jumlah Transaksi',
            number_format($jumlah)
        )
            ->description('Total seluruh transaksi')
            ->descriptionIcon('heroicon-m-document-text')
            ->color('warning')
            ->chart([5, 8, 6, 10, 9, 12, 11])
            ->extraAttributes([
                'style' => 'padding: 14px 16px; min-height: 120px;',
            ]),
    ];
}
}
