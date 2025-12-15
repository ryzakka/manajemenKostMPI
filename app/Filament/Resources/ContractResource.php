<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContractResource\Pages;
use App\Filament\Resources\ContractResource\RelationManagers;
use App\Models\Contract;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ContractResource extends Resource
{
    protected static ?string $model = Contract::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text'; // Ikon Dokumen
    protected static ?string $navigationLabel = 'Kontrak Sewa';
    protected static ?string $navigationGroup = 'Data Master';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
{
    return $form
        ->schema([
            \Filament\Forms\Components\Card::make()->schema([
                
                // Dropdown Pilih Penghuni
                \Filament\Forms\Components\Select::make('tenant_id')
                    ->label('Nama Penghuni')
                    ->relationship('tenant', 'name') // Mengambil nama dari tabel tenants
                    ->searchable()
                    ->preload()
                    ->required(),

                // Dropdown Pilih Kamar
                \Filament\Forms\Components\Select::make('room_id')
                    ->label('Pilih Kamar')
                    ->relationship('room', 'room_number') // Mengambil nomor kamar
                    ->searchable()
                    ->preload()
                    ->required(),

                \Filament\Forms\Components\DatePicker::make('start_date')
                    ->label('Mulai Sewa')
                    ->required(),

                \Filament\Forms\Components\DatePicker::make('end_date')
                    ->label('Berakhir Sewa')
                    ->required(),

                \Filament\Forms\Components\TextInput::make('price_per_month')
                    ->label('Harga Deal (Per Bulan)')
                    ->numeric()
                    ->prefix('Rp')
                    ->required(),

                \Filament\Forms\Components\Select::make('status')
                    ->options([
                        'active' => 'Aktif Berjalan',
                        'finished' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                        'booked' => 'Booking Dulu',
                    ])
                    ->default('active')
                    ->required(),
            ])->columns(2),
        ]);
}


    public static function table(Table $table): Table
{
    return $table
        ->columns([
            // Menampilkan Nama Penghuni (Relasi)
            \Filament\Tables\Columns\TextColumn::make('tenant.name')
                ->label('Penghuni')
                ->searchable()
                ->weight('bold'),

            // Menampilkan Nomor Kamar (Relasi)
            \Filament\Tables\Columns\TextColumn::make('room.room_number')
                ->label('Kamar')
                ->badge()
                ->color('info'),

            \Filament\Tables\Columns\TextColumn::make('start_date')
                ->label('Mulai')
                ->date(),

            \Filament\Tables\Columns\TextColumn::make('end_date')
                ->label('Selesai')
                ->date(),

            \Filament\Tables\Columns\TextColumn::make('status')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'active' => 'success',
                    'finished' => 'gray',
                    'booked' => 'warning',
                    'cancelled' => 'danger',
                }),
        ])
        ->filters([
            \Filament\Tables\Filters\SelectFilter::make('status')
                ->options([
                    'active' => 'Aktif',
                    'finished' => 'Selesai',
                ]),
        ])
        ->actions([
            \Filament\Tables\Actions\EditAction::make(),
        ])
        ->bulkActions([
            \Filament\Tables\Actions\BulkActionGroup::make([
                \Filament\Tables\Actions\DeleteBulkAction::make(),
            ]),
        ]);
}


    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListContracts::route('/'),
            'create' => Pages\CreateContract::route('/create'),
            'edit' => Pages\EditContract::route('/{record}/edit'),
        ];
    }
}
