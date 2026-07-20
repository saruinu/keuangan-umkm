<?php

namespace App\Filament\Resources\Akuns;

use App\Filament\Resources\Akuns\Pages\CreateAkun;
use App\Filament\Resources\Akuns\Pages\EditAkun;
use App\Filament\Resources\Akuns\Pages\ListAkuns;
use App\Models\Akun;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AkunResource extends Resource
{
    protected static ?string $model = Akun::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'Akun';
    protected static ?string $modelLabel = 'Akun';
    protected static ?string $pluralModelLabel = 'Akun';
    protected static string|\UnitEnum|null $navigationGroup = 'Master Data';

    protected static ?string $recordTitleAttribute = 'nama_akun';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('kode_akun')
                ->label('Kode Akun')
                ->required()
                ->unique(ignoreRecord: true),

            TextInput::make('nama_akun')
                ->label('Nama Akun')
                ->required(),

            Select::make('jenis')
                ->options([
                    'aset' => 'Aset',
                    'kewajiban' => 'Kewajiban',
                    'modal' => 'Modal',
                    'pendapatan' => 'Pendapatan',
                    'beban' => 'Beban',
                ])
                ->required(),

            TextInput::make('saldo_awal')
                ->label('Saldo Awal')
                ->numeric()
                ->default(0)
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kode_akun')
                    ->label('Kode Akun')
                    ->searchable(),

                TextColumn::make('nama_akun')
                    ->label('Nama Akun')
                    ->searchable(),

                TextColumn::make('jenis')
                    ->badge(),

                //TextColumn::make('saldo_awal')
                  //  ->label('Saldo Awal')
                    //->money('IDR'),
                TextColumn::make('saldo_saat_ini')
                    ->label('Saldo Saat Ini')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.')),
            ])
            ->actions([
                \Filament\Actions\EditAction::make(),
            ])
            ->bulkActions([
                \Filament\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAkuns::route('/'),
            'create' => CreateAkun::route('/create'),
            'edit' => EditAkun::route('/{record}/edit'),
        ];
    }
}
