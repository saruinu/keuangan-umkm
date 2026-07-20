<?php

namespace App\Filament\Widgets;

use App\Models\Transaksi;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class TransaksiTerbaru extends BaseWidget
{
    protected static ?string $heading = 'Transaksi Terbaru';

    protected int | string | array $columnSpan = 1;

    protected static ?int $sort = 6;

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Transaksi::query()->latest('tanggal')->latest('id')->limit(5)
            )
           ->columns([
                Tables\Columns\TextColumn::make('kode')
                    ->label('Kode')
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('akun.nama_akun')
                    ->label('Jenis Transaksi')
                    ->badge()
                    ->color('primary'),

                Tables\Columns\TextColumn::make('total')
                    ->money('IDR', locale: 'id')
                    ->label('Nominal'),

                Tables\Columns\TextColumn::make('tanggal')
                    ->date('d M Y'),
            ])
            ->striped()
            ->paginated(false);
    }
}
