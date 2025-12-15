<?php

namespace App\Filament\Portal\Resources;

use App\Filament\Portal\Resources\AvailableRoomResource\Pages;
use App\Models\Room;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\View; // ✨ Penting: Import View

class AvailableRoomResource extends Resource
{
    protected static ?string $model = Room::class;

    protected static ?string $navigationIcon = 'heroicon-o-home-modern'; 
    protected static ?string $navigationLabel = 'Kamar Tersedia';
    
    // ✨ Filter & Sort: Hanya kamar kosong, urutkan VIP paling atas
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('status', 'available')
            ->orderByRaw("CASE 
                WHEN type = 'VIP' THEN 1 
                WHEN type = 'Suite' THEN 2 
                ELSE 3 
            END");
    }

    // Penghuni hanya boleh melihat (Read Only)
    public static function canCreate(): bool { return false; }
    public static function canEdit($record): bool { return false; }
    public static function canDelete($record): bool { return false; }

    public static function table(Table $table): Table
    {
        return $table
            // ✨ UBAH GRID JADI 1 KOLOM (Agar kartu memanjang horizontal seperti di gambar)
            ->contentGrid([
                'md' => 1,
                'xl' => 1,
            ])
            // ✨ FITUR GROUPING (PISAH PER KATEGORI)
            ->groups([
                Tables\Grouping\Group::make('type')
                    ->label('Kategori Kamar')
                    ->collapsible(),
            ])
            ->defaultGroup('type') // Secara default langsung dikelompokkan
            ->columns([
                // ✨ GUNAKAN KARTU MEWAH (CUSTOM VIEW) ✨
                // Pastikan path view sesuai dengan lokasi file blade Anda
                View::make('filament.portal.components.room-card')
            ])
            ->filters([
                // Filter Tipe Kamar
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'Standard' => 'Standard',
                        'VIP' => 'VIP',
                        'Suite' => 'Suite',
                    ]),
            ])
            ->actions([
                // Tombol Lihat Detail (Modal Popup)
                Tables\Actions\ViewAction::make()
                    ->label('Lihat Detail')
                    ->modalHeading('Detail Kamar')
                    ->color('warning') 
                    // ✨ SEMBUNYIKAN TOMBOL BAWAAN AGAR TAMPILAN BERSIH ✨
                    // Tombol ini tetap ada secara logika agar modal bisa dipanggil, tapi tidak tampil merusak kartu
                    ->extraAttributes(['style' => 'display: none !important;']), 
            ])
            // ✨ BUAT SELURUH KARTU BISA DIKLIK ✨
            // Saat kartu diklik, jalankan action 'view'
            ->recordAction('view');
    }

    // Tampilan Detail saat tombol/kartu diklik (Popup)
    public static function infolist(\Filament\Infolists\Infolist $infolist): \Filament\Infolists\Infolist
    {
        return $infolist
            ->schema([
                \Filament\Infolists\Components\Section::make()
                    ->schema([
                        \Filament\Infolists\Components\ImageEntry::make('image')
                            ->hiddenLabel()
                            ->height(300)
                            ->columnSpanFull()
                            ->extraImgAttributes(['class' => 'rounded-lg object-cover'])
                            // Gunakan Placeholder Online agar gambar tidak broken jika kosong
                            ->defaultImageUrl('https://placehold.co/600x400/1e293b/D4AF37?text=Room+Preview'),
                        
                        \Filament\Infolists\Components\TextEntry::make('room_number')
                            ->label('Nomor Kamar')
                            ->weight(FontWeight::Bold)
                            ->size(\Filament\Infolists\Components\TextEntry\TextEntrySize::Large),

                        \Filament\Infolists\Components\TextEntry::make('price')
                            ->label('Harga Sewa')
                            ->money('IDR')
                            ->weight(FontWeight::Bold)
                            ->color('warning'), // Warna Emas/Kuning

                        \Filament\Infolists\Components\TextEntry::make('type')
                            ->label('Tipe Kamar')
                            ->badge(),

                        \Filament\Infolists\Components\TextEntry::make('floor')
                            ->label('Lantai'),

                        \Filament\Infolists\Components\TextEntry::make('description')
                            ->label('Fasilitas & Deskripsi')
                            ->columnSpanFull()
                            ->markdown(),
                    ])->columns(2)
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAvailableRooms::route('/'),
        ];
    }
}