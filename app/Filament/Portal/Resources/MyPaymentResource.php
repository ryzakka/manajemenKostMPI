<?php

namespace App\Filament\Portal\Resources;

use App\Filament\Portal\Resources\MyPaymentResource\Pages;
use App\Models\Payment;
use App\Models\Invoice; // Jangan lupa import ini
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class MyPaymentResource extends Resource
{
    protected static ?string $model = Payment::class;

    protected static ?string $navigationIcon = 'heroicon-o-credit-card';
    protected static ?string $navigationLabel = 'Bayar / Riwayat';

    // Filter hanya payment milik sendiri
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereHas('invoice.tenant', function ($query) {
                $query->where('user_id', Auth::id());
            });
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Card::make()->schema([
                    
                    // Pilih Invoice (Hanya yang BELUM LUNAS dan MILIK SENDIRI)
                    Forms\Components\Select::make('invoice_id')
                        ->label('Bayar Tagihan Yang Mana?')
                        ->options(function () {
                            return Invoice::where('status', 'unpaid')
                                ->whereHas('tenant', fn($q) => $q->where('user_id', Auth::id()))
                                ->pluck('invoice_number', 'id');
                        })
                        ->searchable()
                        ->required(),

                    Forms\Components\TextInput::make('amount_paid')
                        ->label('Jumlah Ditransfer')
                        ->numeric()
                        ->prefix('Rp')
                        ->required(),

                    Forms\Components\DatePicker::make('paid_at')
                        ->label('Tanggal Transfer')
                        ->default(now())
                        ->required(),

                    Forms\Components\Select::make('payment_method')
                        ->label('Metode')
                        ->options([
                            'transfer' => 'Transfer Bank',
                            'qris' => 'QRIS',
                        ])
                        ->default('transfer')
                        ->required(),

                    Forms\Components\FileUpload::make('proof_image')
                        ->label('Upload Bukti Transfer')
                        ->image()
                        ->directory('payments')
                        ->required(),
                        
                ])->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('invoice.invoice_number')
                    ->label('Untuk Tagihan'),
                
                Tables\Columns\TextColumn::make('amount_paid')
                    ->label('Jumlah')
                    ->money('IDR'),
                
                Tables\Columns\TextColumn::make('paid_at')->date(),
                
                Tables\Columns\ImageColumn::make('proof_image')->label('Bukti'),
                
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'verified' => 'success',
                        'pending' => 'warning',
                        'rejected' => 'danger',
                    }),
            ])
            ->actions([
                // Penghuni bisa edit kalau status masih pending (salah upload)
                Tables\Actions\EditAction::make()
                    ->hidden(fn ($record) => $record->status == 'verified'), 
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMyPayments::route('/'),
            'create' => Pages\CreateMyPayment::route('/create'),
            'edit' => Pages\EditMyPayment::route('/{record}/edit'),
        ];
    }
}