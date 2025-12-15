<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RoomResource\Pages;
use App\Filament\Resources\RoomResource\RelationManagers;
use App\Models\Room;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class RoomResource extends Resource
{
    protected static ?string $model = Room::class;

     protected static ?string $navigationIcon = 'heroicon-o-key'; // Ikon Kunci
    protected static ?string $navigationLabel = 'Data Kamar';
    protected static ?string $navigationGroup = 'Data Master'; // Grup Master
    protected static ?int $navigationSort = 1; // Urutan ke-1
    
    public static function form(Form $form): Form
{
    return $form
        ->schema([
            // Card untuk mengelompokkan input
            \Filament\Forms\Components\Card::make()->schema([
                
                \Filament\Forms\Components\TextInput::make('room_number')
                    ->label('Nomor Kamar')
                    ->required()
                    ->maxLength(255),
                
                \Filament\Forms\Components\TextInput::make('floor')
                    ->label('Lantai')
                    ->numeric()
                    ->default(1),
                
                \Filament\Forms\Components\Select::make('type')
                    ->label('Tipe Kamar')
                    ->options([
                        'Standard' => 'Standard',
                        'VIP' => 'VIP',
                        'Suite' => 'Suite',
                    ]),

                \Filament\Forms\Components\TextInput::make('price')
                    ->label('Harga Sewa (Per Bulan)')
                    ->numeric()
                    ->prefix('Rp') // Menambahkan awalan Rp di form
                    ->required(),
                
                \Filament\Forms\Components\Select::make('status')
                    ->label('Status Saat Ini')
                    ->options([
                        'available' => 'Tersedia (Kosong)',
                        'occupied' => 'Terisi',
                        'maintenance' => 'Perbaikan',
                        'booked' => 'Booking',
                    ])
                    ->default('available')
                    ->required(),

                \Filament\Forms\Components\Textarea::make('description')
                    ->label('Fasilitas / Catatan')
                    ->columnSpanFull(), // Agar text area lebar penuh
            ])->columns(2), // Membagi layout jadi 2 kolom
        ]);
}


    public static function table(Table $table): Table
{
    return $table
        ->columns([
            \Filament\Tables\Columns\TextColumn::make('room_number')
                ->label('No. Kamar')
                ->sortable()
                ->searchable()
                ->weight('bold'), // Huruf tebal

            \Filament\Tables\Columns\TextColumn::make('type')
                ->label('Tipe')
                ->sortable(),

            \Filament\Tables\Columns\TextColumn::make('floor')
                ->label('Lantai')
                ->sortable(),

            \Filament\Tables\Columns\TextColumn::make('price')
                ->label('Harga')
                ->money('IDR') // Otomatis format Rp ...
                ->sortable(),

            \Filament\Tables\Columns\TextColumn::make('status')
                ->badge() // Membuat tampilan seperti lencana/tombol kecil
                ->color(fn (string $state): string => match ($state) {
                    'available' => 'success', // Hijau
                    'occupied' => 'danger',   // Merah
                    'maintenance' => 'warning', // Kuning/Oranye
                    'booked' => 'info',       // Biru
                    default => 'gray',
                }),

            \Filament\Tables\Columns\TextColumn::make('description')
                ->label('Ket.')
                ->limit(30), // Batasi teks biar tidak kepanjangan
        ])
        ->filters([
            \Filament\Tables\Filters\SelectFilter::make('status')
                ->options([
                    'available' => 'Tersedia',
                    'occupied' => 'Terisi',
                ]),
        ])
        ->actions([
            \Filament\Tables\Actions\EditAction::make(),
            \Filament\Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListRooms::route('/'),
            'create' => Pages\CreateRoom::route('/create'),
            'edit' => Pages\EditRoom::route('/{record}/edit'),
        ];
    }
}
