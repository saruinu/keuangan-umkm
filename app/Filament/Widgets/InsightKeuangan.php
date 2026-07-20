<?php

namespace App\Filament\Widgets;

use App\Models\Transaksi;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\DetailJurnal;

class InsightKeuangan extends BaseWidget
{
    protected static ?int $sort = 3;

    protected function getColumns(): int
    {
        return 4;
    }

    protected function getStats(): array
    {
        $avg = (float) Transaksi::avg('total');

        $max = (float) Transaksi::max('total');

        // KAS MASUK BULAN INI
        $bulanIniMasuk = DetailJurnal::whereHas('akun', function ($q) {
                $q->where('kode_akun', '111');
            })
            ->where('posisi', 'debit')
            ->whereHas('jurnal', function ($q) {
                $q->whereMonth('tanggal', now()->month)
                ->whereYear('tanggal', now()->year);
            })
            ->sum('nominal');

        // KAS KELUAR BULAN INI
        $bulanIniKeluar = DetailJurnal::whereHas('akun', function ($q) {
                $q->where('kode_akun', '111');
            })
            ->where('posisi', 'kredit')
            ->whereHas('jurnal', function ($q) {
                $q->whereMonth('tanggal', now()->month)
                ->whereYear('tanggal', now()->year);
            })
            ->sum('nominal');

        return [

            Stat::make(
                'Rata-rata Transaksi',
                'Rp ' . number_format($avg, 0, ',', '.')
            )
                ->description('Rata-rata nominal transaksi')
                ->descriptionIcon('heroicon-m-calculator')
                ->chart([10, 15, 12, 18, 14, 20, 22])
                ->color('info')
                ->extraAttributes([
                    'style' => 'padding: 14px 16px; min-height: 110px;',
                ]),

            Stat::make(
                'Transaksi Terbesar',
                'Rp ' . number_format($max, 0, ',', '.')
            )
                ->description('Nominal terbesar yang tercatat')
                ->descriptionIcon('heroicon-m-trophy')
                ->chart([7, 9, 6, 10, 8, 11, 12])
                ->color('warning')
                ->extraAttributes([
                    'style' => 'padding: 14px 16px; min-height: 110px;',
                ]),

            Stat::make(
                'Kas Masuk Bulan Ini',
                'Rp ' . number_format($bulanIniMasuk, 0, ',', '.')
            )
                ->description('Akumulasi kas masuk bulan berjalan')
                ->descriptionIcon('heroicon-m-arrow-up-circle')
                ->chart([7, 9, 6, 10, 8, 11, 12])
                ->color('success')
                ->extraAttributes([
                    'style' => 'padding: 14px 16px; min-height: 110px;',
                ]),

            Stat::make(
                'Kas Keluar Bulan Ini',
                'Rp ' . number_format($bulanIniKeluar, 0, ',', '.')
            )
                ->description('Akumulasi kas keluar bulan berjalan')
                ->descriptionIcon('heroicon-m-arrow-down-circle')
                ->chart([7, 9, 6, 10, 8, 11, 12])
                ->color('danger')
                ->extraAttributes([
                    'style' => 'padding: 14px 16px; min-height: 110px;',
                ]),
        ];
    }
}
