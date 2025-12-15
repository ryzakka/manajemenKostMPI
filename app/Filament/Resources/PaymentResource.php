<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PaymentResource\Pages;
use App\Filament\Resources\PaymentResource\RelationManagers;
use App\Models\Payment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PaymentResource extends Resource
{
   protected static ?string $model = Payment::class;

    protected static ?string $navigationIcon = 'heroicon-o-calculator'; // Ikon Kalkulator
    protected static ?string $navigationLabel = 'Riwayat Pembayaran';
    protected static ?string $navigationGroup = 'Keuangan';
    protected static ?int $navigationSort = 5;

   public static function form(Form $form): Form
{
    return $form
        ->schema([
            \Filament\Forms\Components\Card::make()->schema([
                
                // Pilih Tagihan Mana yang Dibayar
                \Filament\Forms\Components\Select::make('invoice_id')
                    ->label('Bayar Untuk Tagihan No.')
                    ->relationship('invoice', 'invoice_number')
                    ->searchable()
                    ->preload()
                    ->required(),

                \Filament\Forms\Components\TextInput::make('amount_paid')
                    ->label('Jumlah Dibayar')
                    ->numeric()
                    ->prefix('Rp')
                    ->required(),

                \Filament\Forms\Components\DatePicker::make('paid_at')
                    ->label('Tanggal Bayar')
                    ->default(now())
                    ->required(),

                \Filament\Forms\Components\Select::make('payment_method')
                    ->label('Metode Pembayaran')
                    ->options([
                        'transfer' => 'Transfer Bank',
                        'cash' => 'Tunai',
                        'qris' => 'QRIS',
                    ])
                    ->required(),

                // Upload Bukti Bayar
                \Filament\Forms\Components\FileUpload::make('proof_image')
                    ->label('Bukti Transfer (Gambar)')
                    ->image() // Hanya boleh file gambar
                    ->directory('payments') // Disimpan di folder payments
                    ->columnSpanFull(),

                \Filament\Forms\Components\Select::make('status')
                    ->options([
                        'pending' => 'Menunggu Verifikasi',
                        'verified' => 'Diterima (Sah)',
                        'rejected' => 'Ditolak',
                    ])
                    ->default('pending')
                    ->required(),

            ])->columns(2),
        ]);
}


   public static function table(Table $table): Table
{
    return $table
        ->columns([
            \Filament\Tables\Columns\TextColumn::make('invoice.invoice_number')
                ->label('No. Tagihan')
                ->searchable(),

            \Filament\Tables\Columns\TextColumn::make('invoice.tenant.name')
                ->label('Penghuni')
                ->sortable(),

            \Filament\Tables\Columns\TextColumn::make('amount_paid')
                ->label('Masuk')
                ->money('IDR')
                ->sortable(),

            \Filament\Tables\Columns\TextColumn::make('payment_method')
                ->label('Via'),
            
            // Menampilkan Thumbnail Bukti Bayar di Tabel
            \Filament\Tables\Columns\ImageColumn::make('proof_image')
                ->label('Bukti')
                ->circular(),

            \Filament\Tables\Columns\TextColumn::make('status')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'verified' => 'success',
                    'pending' => 'warning',
                    'rejected' => 'danger',
                }),
        ])
        ->filters([
            \Filament\Tables\Filters\SelectFilter::make('status')
                ->options([
                    'pending' => 'Perlu Verifikasi',
                    'verified' => 'Sudah Diterima',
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
            'index' => Pages\ListPayments::route('/'),
            'create' => Pages\CreatePayment::route('/create'),
            'edit' => Pages\EditPayment::route('/{record}/edit'),
        ];
    }
}
