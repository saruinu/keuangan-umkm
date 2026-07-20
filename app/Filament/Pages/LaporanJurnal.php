<?php

namespace App\Filament\Pages;

use App\Models\Jurnal;
use BackedEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;
use Filament\Actions\Action;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanJurnal extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'Laporan Jurnal Umum';
    protected static ?string $title = 'Laporan Jurnal Umum';
    protected static string|\UnitEnum|null $navigationGroup = 'Laporan';

    protected string $view = 'filament.pages.laporan-jurnal';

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

    public function getDataJurnal()
    {
        return Jurnal::query()
            ->with(['transaksi', 'detailJurnal.akun'])
            ->when(data_get($this->data, 'tanggal_awal'), fn ($query, $value) => $query->whereDate('tanggal', '>=', $value))
            ->when(data_get($this->data, 'tanggal_akhir'), fn ($query, $value) => $query->whereDate('tanggal', '<=', $value))
            ->orderBy('tanggal', 'desc')
            ->get();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportPdf')
                ->label('Export PDF')
                ->color('danger')
                ->action(function () {
                    $pdf = Pdf::loadView('pdf.laporan-jurnal', [
                        'data' => $this->getDataJurnal(),
                        'tanggalAwal' => data_get($this->data, 'tanggal_awal'),
                        'tanggalAkhir' => data_get($this->data, 'tanggal_akhir'),
                    ]);

                    return response()->streamDownload(
                        fn () => print($pdf->output()),
                        'laporan-jurnal-umum.pdf'
                    );
                }),
        ];
    }
}
