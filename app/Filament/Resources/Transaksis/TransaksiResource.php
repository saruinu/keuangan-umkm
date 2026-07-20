<?php

namespace App\Filament\Resources\Transaksis;

use App\Filament\Resources\Transaksis\Pages\CreateTransaksi;
use App\Filament\Resources\Transaksis\Pages\EditTransaksi;
use App\Filament\Resources\Transaksis\Pages\ListTransaksis;
use App\Models\Transaksi;
use BackedEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;


class TransaksiResource extends Resource
{
    protected static ?string $model = Transaksi::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'Transaksi';
    protected static ?string $modelLabel = 'Transaksi';
    protected static ?string $pluralModelLabel = 'Transaksi';
    protected static string|\UnitEnum|null $navigationGroup = 'Transaksi';

    protected static ?string $recordTitleAttribute = 'kode';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            DatePicker::make('tanggal')
                ->required(),

            TextInput::make('kode')
                ->label('Kode Transaksi')
                ->disabled()
                ->dehydrated(false),

//akun ID dari tbl akun
            Select::make('akun_id')
                ->label('Jenis Transaksi')
                ->relationship(
                    name: 'akun',
                    titleAttribute: 'nama_akun'
                )
                ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->kode_akun} - {$record->nama_akun}")
                ->searchable()
                ->preload()
                ->required(),

            Textarea::make('keterangan')
                ->rows(3),

            TextInput::make('total')
                ->label('Nominal')
                ->numeric()
                ->prefix('Rp')
                ->required(),

            FileUpload::make('bukti')
                ->image()
                ->directory('bukti-transaksi')
                ->imagePreviewHeight('150')
                ->nullable(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('tanggal')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('kode')->searchable(),
                TextColumn::make('akun.nama_akun')
                    ->label('Jenis Transaksi')
                    ->badge()
                    ->searchable()
                    ->sortable(),
                TextColumn::make('keterangan')->limit(30),
                TextColumn::make('total')
                    ->money('IDR', locale: 'id')
                    ->sortable(),
                TextColumn::make('user.name')
                    ->label('Input Oleh')
                    ->icon('heroicon-m-user')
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
            'index' => ListTransaksis::route('/'),
            'create' => CreateTransaksi::route('/create'),
            'edit' => EditTransaksi::route('/{record}/edit'),
        ];
    }
}
