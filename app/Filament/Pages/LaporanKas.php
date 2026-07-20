<?php

namespace App\Filament\Pages;

use App\Models\Transaksi;
use BackedEnum;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;

class LaporanKas extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = 'Laporan Kas';

    protected static ?string $title = 'Laporan Kas Masuk / Keluar';

    protected static string|\UnitEnum|null $navigationGroup = 'Laporan';

    protected string $view = 'filament.pages.laporan-kas';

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
            'jenis' => null,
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

            Select::make('jenis')
                ->label('Jenis Kas')
                ->options([
                    'masuk' => 'Kas Masuk',
                    'keluar' => 'Kas Keluar',
                ])
                ->placeholder('Semua')
                ->live(),

        ];
    }

    protected function transaksiQuery()
    {
        return Transaksi::query()

            ->with(['akun','user'])

            ->when(
                data_get($this->data,'tanggal_awal'),
                fn($q,$v)=>$q->whereDate('tanggal','>=',$v)
            )

            ->when(
                data_get($this->data,'tanggal_akhir'),
                fn($q,$v)=>$q->whereDate('tanggal','<=',$v)
            )

            ->when(
                data_get($this->data,'jenis'),
                function($query,$value){

                    if($value=='masuk'){

                        $query->whereHas('akun',function($q){

                            $q->whereIn('jenis',[
                                'pendapatan',
                                'modal',
                            ]);

                        });

                    }

                    if($value=='keluar'){

                        $query->whereHas('akun',function($q){

                            $q->whereIn('jenis',[
                                'beban',
                                'aset',
                                'kewajiban',
                            ]);

                        });

                    }

                }
            );

    }

    public function getDataTransaksi()
    {
        return $this->transaksiQuery()

            ->latest('tanggal')

            ->get();
    }

    public function getTotalNominal(): float
    {
        return (float)

            $this->transaksiQuery()

            ->sum('total');
    }

    protected function getHeaderActions(): array
    {
        return [

            Action::make('exportPdf')

                ->label('Export PDF')

                ->icon('heroicon-o-document-arrow-down')

                ->color('danger')

                ->action(function(){

                    $pdf = Pdf::loadView(

                        'pdf.laporan-kas',

                        [

                            'data'=>$this->getDataTransaksi(),

                            'totalNominal'=>$this->getTotalNominal(),

                            'tanggalAwal'=>data_get($this->data,'tanggal_awal'),

                            'tanggalAkhir'=>data_get($this->data,'tanggal_akhir'),

                            'jenis'=>data_get($this->data,'jenis'),

                        ]

                    );

                    return response()->streamDownload(

                        fn()=>print($pdf->output()),

                        'laporan-kas.pdf'

                    );

                }),

        ];
    }
}
