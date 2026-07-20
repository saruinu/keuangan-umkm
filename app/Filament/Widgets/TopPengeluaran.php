<?php

namespace App\Filament\Widgets;

use App\Models\Transaksi;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class TopPengeluaran extends TableWidget
{
    protected static ?string $heading = 'Top Pengeluaran';

    protected int | string | array $columnSpan = 1;

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Transaksi::query()
                    ->whereHas('akun', function ($query) {
                        $query->where('jenis', 'beban');
                    })
                    ->orderByDesc('total')
                    ->limit(5)
            )
            ->columns([

                Tables\Columns\TextColumn::make('kode')
                    ->label('Kode')
                    ->searchable(),

                Tables\Columns\TextColumn::make('akun.nama_akun')
                    ->label('Jenis Transaksi')
                    ->badge()
                    ->color('danger'),

                Tables\Columns\TextColumn::make('keterangan')
                    ->limit(30),

                Tables\Columns\TextColumn::make('total')
                    ->money('IDR', locale: 'id')
                    ->sortable(),

                Tables\Columns\TextColumn::make('tanggal')
                    ->date('d M Y'),

            ])
            ->paginated(false);
    }
}
