<?php

namespace App\Filament\Widgets;

use App\Models\DetailJurnal;
use Filament\Widgets\ChartWidget;

class GrafikTransaksi extends ChartWidget
{
    protected ?string $heading = 'Grafik Arus Kas Bulanan';

    protected int | string | array $columnSpan = 1;

    protected ?string $maxHeight = '220px';

    protected static ?int $sort = 5;

    public function getDescription(): ?string
    {
        return 'Perbandingan kas masuk dan kas keluar per bulan (' . now()->year . ')';
    }

    protected function getData(): array
    {
        $dataMasuk = [];
        $dataKeluar = [];

        $labels = [
            'Jan', 'Feb', 'Mar', 'Apr',
            'Mei', 'Jun', 'Jul', 'Agu',
            'Sep', 'Okt', 'Nov', 'Des'
        ];

        for ($bulan = 1; $bulan <= 12; $bulan++) {

            // KAS MASUK
            $kasMasuk = DetailJurnal::whereHas('akun', function ($q) {
                    $q->where('kode_akun', '111');
                })
                ->where('posisi', 'debit')
                ->whereMonth('created_at', $bulan)
                ->sum('nominal');

            // KAS KELUAR
            $kasKeluar = DetailJurnal::whereHas('akun', function ($q) {
                    $q->where('kode_akun', '111');
                })
                ->where('posisi', 'kredit')
                ->whereMonth('created_at', $bulan)
                ->sum('nominal');

            $dataMasuk[] = $kasMasuk;
            $dataKeluar[] = $kasKeluar;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Kas Masuk',
                    'data' => $dataMasuk,
                    'borderWidth' => 3,
                    'tension' => 0.35,
                ],
                [
                    'label' => 'Kas Keluar',
                    'data' => $dataKeluar,
                    'borderWidth' => 3,
                    'tension' => 0.35,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
