<?php

namespace App\Filament\Pages;

use App\Models\DetailJurnal;
use BackedEnum;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;

class LabaRugi extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $navigationLabel = 'Laba Rugi';

    protected static ?string $title = 'Laporan Laba Rugi';

    protected static string|\UnitEnum|null $navigationGroup = 'Laporan';

    protected string $view = 'filament.pages.laba-rugi';

    public ?array $data = [];

    public static function canAccess(): bool
    {
        return auth()->user()?->hasAnyRole(['owner', 'admin']) ?? false;
    }

    public function mount(): void
    {
        $this->form->fill([
            'tanggal_awal' => now()->startOfMonth()->toDateString(),
            'tanggal_akhir' => now()->endOfMonth()->toDateString(),
        ]);
    }

    protected function getFormStatePath(): string
    {
        return 'data';
    }

    protected function getFormSchema(): array
    {
        return [
            DatePicker::make('tanggal_awal')
                ->label('Tanggal Awal')
                ->live(),

            DatePicker::make('tanggal_akhir')
                ->label('Tanggal Akhir')
                ->live(),
        ];
    }

    protected function detailJurnalQuery()
    {
        return DetailJurnal::query()
            ->with(['akun', 'jurnal'])
            ->whereHas('jurnal', function ($query) {
                $query
                    ->where('status', 'posted')
                    ->when(
                        data_get($this->data, 'tanggal_awal'),
                        fn($q, $value) => $q->whereDate('tanggal', '>=', $value)
                    )
                    ->when(
                        data_get($this->data, 'tanggal_akhir'),
                        fn($q, $value) => $q->whereDate('tanggal', '<=', $value)
                    );
            });
    }

    public function getPendapatanItems()
    {
        return $this->detailJurnalQuery()

            ->whereHas('akun', fn($q) => $q->where('jenis', 'pendapatan'))

            ->get()

            ->groupBy('akun_id')

            ->map(function ($rows) {

                return (object)[
                    'akun' => $rows->first()->akun,

                    'total' => $rows->sum(function ($detail) {

                        return $detail->posisi === 'kredit'
                            ? $detail->nominal
                            : -$detail->nominal;

                    }),
                ];
            })

            ->values();
    }

    public function getBebanItems()
    {
        return $this->detailJurnalQuery()

            ->whereHas('akun', fn($q) => $q->where('jenis', 'beban'))

            ->get()

            ->groupBy('akun_id')

            ->map(function ($rows) {

                return (object)[
                    'akun' => $rows->first()->akun,

                    'total' => $rows->sum(function ($detail) {

                        return $detail->posisi === 'debit'
                            ? $detail->nominal
                            : -$detail->nominal;

                    }),
                ];
            })

            ->values();
    }

    public function getTotalPendapatan(): float
    {
        return $this->getPendapatanItems()->sum('total');
    }

    public function getTotalBeban(): float
    {
        return $this->getBebanItems()->sum('total');
    }

    public function getLabaBersih(): float
    {
        return $this->getTotalPendapatan() - $this->getTotalBeban();
    }

    protected function getHeaderActions(): array
    {
        return [

            Action::make('exportPdf')

                ->label('Export PDF')

                ->icon('heroicon-o-document-arrow-down')

                ->color('danger')

                ->action(function () {

                    $pdf = Pdf::loadView('pdf.laba-rugi', [

                        'pendapatanItems' => $this->getPendapatanItems(),

                        'bebanItems' => $this->getBebanItems(),

                        'totalPendapatan' => $this->getTotalPendapatan(),

                        'totalBeban' => $this->getTotalBeban(),

                        'labaBersih' => $this->getLabaBersih(),

                        'tanggalAwal' => data_get($this->data, 'tanggal_awal'),

                        'tanggalAkhir' => data_get($this->data, 'tanggal_akhir'),

                    ]);

                    return response()->streamDownload(

                        fn() => print($pdf->output()),

                        'laporan-laba-rugi.pdf'

                    );
                }),
        ];
    }
}
