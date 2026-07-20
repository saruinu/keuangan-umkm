<?php

namespace App\Filament\Pages;

use App\Models\Akun;
use App\Models\DetailJurnal;
use BackedEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;
use Illuminate\Support\Collection;
use Filament\Actions\Action;
use Barryvdh\DomPDF\Facade\Pdf;

class BukuBesar extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-book-open';
    protected static ?string $navigationLabel = 'Buku Besar';
    protected static ?string $title = 'Laporan Buku Besar';
    protected static string|\UnitEnum|null $navigationGroup = 'Laporan';

    protected string $view = 'filament.pages.buku-besar';

    public ?array $data = [];

    public static function canAccess(): bool
    {
        return auth()->user()?->hasAnyRole(['owner', 'admin']) ?? false;
    }


    public static function shouldRegisterNavigation(): bool
{
    return false;
}
    public function mount(): void
    {
        $this->form->fill([
            'akun_id' => null,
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
            Select::make('akun_id')
                ->label('Akun')
                ->options(Akun::query()->orderBy('kode_akun')->pluck('nama_akun', 'id'))
                ->searchable()
                ->preload()
                ->placeholder('Pilih akun')
                ->live(),

            DatePicker::make('tanggal_awal')
                ->label('Tanggal Awal')
                ->live(),

            DatePicker::make('tanggal_akhir')
                ->label('Tanggal Akhir')
                ->live(),
        ];
    }

    public function getAkunTerpilih(): ?Akun
    {
        $akunId = data_get($this->data, 'akun_id');

        if (! $akunId) {
            return null;
        }

        return Akun::find($akunId);
    }

    public function getDataBukuBesar(): \Illuminate\Support\Collection
    {
        $akun = $this->getAkunTerpilih();

        if (! $akun) {
            return collect();
        }

        $details = DetailJurnal::query()
            ->with(['jurnal.transaksi', 'akun'])
            ->where('akun_id', $akun->id)
            ->whereHas('jurnal', function ($query) {
                $query
                    ->when(data_get($this->data, 'tanggal_awal'), fn ($q, $value) => $q->whereDate('tanggal', '>=', $value))
                    ->when(data_get($this->data, 'tanggal_akhir'), fn ($q, $value) => $q->whereDate('tanggal', '<=', $value));
            })
            ->get()
            ->sortBy(function ($item) {
                return ($item->jurnal?->tanggal?->format('Y-m-d') ?? '') . '|' . ($item->jurnal?->no_jurnal ?? '');
            })
            ->values();

        $saldo = (float) $akun->saldo_awal;

        return $details->map(function ($item) use (&$saldo) {
            $debit = $item->posisi === 'debit' ? (float) $item->nominal : 0;
            $kredit = $item->posisi === 'kredit' ? (float) $item->nominal : 0;

            if (in_array($item->akun->jenis, ['aset', 'beban'])) {
                $saldo += $debit;
                $saldo -= $kredit;
            } else {
                $saldo -= $debit;
                $saldo += $kredit;
            }

            return (object) [
                'tanggal' => $item->jurnal->tanggal,
                'no_jurnal' => $item->jurnal->no_jurnal,
                'kode_transaksi' => $item->jurnal->transaksi->kode ?? '-',
                'keterangan' => $item->jurnal->keterangan ?? '-',
                'debit' => $debit,
                'kredit' => $kredit,
                'saldo' => $saldo,
            ];
        });
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportPdf')
                ->label('Export PDF')
                ->color('danger')
                ->action(function () {
                    $akun = $this->getAkunTerpilih();

                    if (! $akun) {
                        return;
                    }

                    $pdf = Pdf::loadView('pdf.buku-besar', [
                        'akun' => $akun,
                        'rows' => $this->getDataBukuBesar(),
                        'tanggalAwal' => data_get($this->data, 'tanggal_awal'),
                        'tanggalAkhir' => data_get($this->data, 'tanggal_akhir'),
                    ]);

                    return response()->streamDownload(
                        fn () => print($pdf->output()),
                        'buku-besar-' . $akun->kode_akun . '.pdf'
                    );
                }),
        ];
    }
}
