<?php

namespace App\Filament\Resources\Jurnals;

use App\Filament\Resources\Jurnals\Pages\EditJurnal;
use App\Filament\Resources\Jurnals\Pages\ListJurnals;
use App\Models\Jurnal;
use BackedEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class JurnalResource extends Resource
{
    protected static ?string $model = Jurnal::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'Jurnal Umum';
    protected static ?string $modelLabel = 'Jurnal';
    protected static ?string $pluralModelLabel = 'Jurnal';
    protected static string|\UnitEnum|null $navigationGroup = 'Akuntansi';

    protected static ?string $recordTitleAttribute = 'no_jurnal';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('no_jurnal')
                ->label('No Jurnal')
                ->disabled(),

            DatePicker::make('tanggal')
                ->disabled(),

            Textarea::make('keterangan')
                ->disabled(),

            TextInput::make('status')
                ->disabled(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('no_jurnal')->label('No Jurnal')->searchable(),
                TextColumn::make('tanggal')->date(),
                TextColumn::make('transaksi.kode')->label('Kode Transaksi'),
                TextColumn::make('keterangan')->limit(30),
                TextColumn::make('status')->badge(),
            ])
            ->actions([
                \Filament\Actions\EditAction::make(),
            ])
            ->bulkActions([]);
    }

    public static function getRelations(): array
    {
        return [
            \App\Filament\Resources\Jurnals\RelationManagers\DetailJurnalRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListJurnals::route('/'),
            'edit' => EditJurnal::route('/{record}/edit'),
        ];
    }
}
