<?php

namespace App\Filament\Resources\Jurnals\RelationManagers;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DetailJurnalRelationManager extends RelationManager
{
    protected static string $relationship = 'detailJurnal';

    protected static ?string $title = 'Detail Jurnal';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('akun_id')
                ->label('Akun')
                ->relationship('akun', 'nama_akun')
                ->disabled(),

            Select::make('posisi')
                ->options([
                    'debit' => 'Debit',
                    'kredit' => 'Kredit',
                ])
                ->disabled(),

            TextInput::make('nominal')
                ->numeric()
                ->disabled(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('akun.kode_akun')
                    ->label('Kode Akun'),

                TextColumn::make('akun.nama_akun')
                    ->label('Nama Akun')
                    ->searchable(),

                TextColumn::make('posisi')
                    ->badge(),

                TextColumn::make('nominal')
                    ->money('IDR'),
            ])
            ->headerActions([
            ])
            ->actions([
            ])
            ->bulkActions([
            ]);
    }
}
