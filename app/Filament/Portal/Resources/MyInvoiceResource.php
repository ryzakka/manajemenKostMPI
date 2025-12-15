<?php

namespace App\Filament\Portal\Resources;

use App\Filament\Portal\Resources\MyInvoiceResource\Pages;
use App\Models\Invoice;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class MyInvoiceResource extends Resource
{
    protected static ?string $model = Invoice::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-currency-dollar';
    protected static ?string $navigationLabel = 'Tagihan Saya';
    
    // ✨ LOGIKA PENTING: Filter data agar cuma punya sendiri yang muncul
    public static function getEloquentQuery(): Builder
    {
        // Cari tenant yang user_id-nya sama dengan user yang login
        return parent::getEloquentQuery()
            ->whereHas('tenant', function ($query) {
                $query->where('user_id', Auth::id());
            });
    }

    // Penghuni cuma boleh lihat, tidak boleh tambah/hapus tagihan
    public static function canCreate(): bool { return false; }
    public static function canDeleteAny(): bool { return false; }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('invoice_number')
                    ->label('No. Tagihan')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('amount')
                    ->label('Nominal')
                    ->money('IDR')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('due_date')
                    ->label('Jatuh Tempo')
                    ->date()
                    ->color(fn ($record) => $record->due_date < now() && $record->status == 'unpaid' ? 'danger' : 'gray'),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'unpaid' => 'danger',
                        'paid' => 'success',
                        'overdue' => 'warning',
                    }),
            ])
            ->actions([
                // Aksi cuma lihat detail (View)
                // Tables\Actions\ViewAction::make(), 
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMyInvoices::route('/'),
        ];
    }
}