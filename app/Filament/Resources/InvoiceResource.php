<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InvoiceResource\Pages;
use App\Filament\Resources\InvoiceResource\RelationManagers;
use App\Models\Invoice;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class InvoiceResource extends Resource
{
    protected static ?string $model = Invoice::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes'; // Ikon Uang
    protected static ?string $navigationLabel = 'Tagihan (Invoice)';
    protected static ?string $navigationGroup = 'Keuangan'; // Grup Baru: Keuangan
    protected static ?int $navigationSort = 4;

   public static function form(Form $form): Form
{
    return $form
        ->schema([
            \Filament\Forms\Components\Card::make()->schema([
                
                // Nomor Invoice Otomatis (INV-TahunBulan-Random)
                \Filament\Forms\Components\TextInput::make('invoice_number')
                    ->label('Nomor Tagihan')
                    ->default('INV-' . date('Ymd') . '-' . rand(100, 999))
                    ->required()
                    ->readOnly(), // Agar tidak diubah manual

                // Pilih Penghuni
                \Filament\Forms\Components\Select::make('tenant_id')
                    ->label('Nama Penghuni')
                    ->relationship('tenant', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                // Nominal Tagihan
                \Filament\Forms\Components\TextInput::make('amount')
                    ->label('Total Tagihan')
                    ->numeric()
                    ->prefix('Rp')
                    ->required(),

                // Tanggal Jatuh Tempo
                \Filament\Forms\Components\DatePicker::make('due_date')
                    ->label('Jatuh Tempo')
                    ->default(now()->addDays(7)) // Default seminggu dari sekarang
                    ->required(),

                // Status Pembayaran
                \Filament\Forms\Components\Select::make('status')
                    ->options([
                        'unpaid' => 'Belum Dibayar',
                        'paid' => 'Lunas',
                        'overdue' => 'Telat',
                    ])
                    ->default('unpaid')
                    ->required(),
                
                \Filament\Forms\Components\Textarea::make('description')
                    ->label('Catatan (Misal: Uang Kebersihan)')
                    ->columnSpanFull(),

            ])->columns(2),
        ]);
}


   public static function table(Table $table): Table
{
    return $table
        ->columns([
            \Filament\Tables\Columns\TextColumn::make('invoice_number')
                ->label('No. Tagihan')
                ->searchable()
                ->sortable(),

            \Filament\Tables\Columns\TextColumn::make('tenant.name')
                ->label('Penghuni')
                ->searchable()
                ->weight('bold'),

            \Filament\Tables\Columns\TextColumn::make('amount')
                ->label('Nominal')
                ->money('IDR')
                ->sortable(),

            \Filament\Tables\Columns\TextColumn::make('due_date')
                ->label('Jatuh Tempo')
                ->date()
                ->sortable(),

            \Filament\Tables\Columns\TextColumn::make('status')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'unpaid' => 'danger',   // Merah
                    'paid' => 'success',    // Hijau
                    'overdue' => 'warning', // Kuning
                }),
        ])
        ->filters([
            \Filament\Tables\Filters\SelectFilter::make('status')
                ->options([
                    'unpaid' => 'Belum Lunas',
                    'paid' => 'Lunas',
                ]),
        ])
        ->actions([
            \Filament\Tables\Actions\EditAction::make(),
            \Filament\Tables\Actions\Action::make('pdf') 
        ->label('Cetak PDF')
        ->color('success')
        ->icon('heroicon-o-printer')
        ->action(function (Invoice $record) {
            // Logika generate PDF
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.invoice', ['invoice' => $record]);
            return response()->streamDownload(function () use ($pdf) {
                echo $pdf->stream();
            }, 'invoice-' . $record->invoice_number . '.pdf');
        }),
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
            'index' => Pages\ListInvoices::route('/'),
            'create' => Pages\CreateInvoice::route('/create'),
            'edit' => Pages\EditInvoice::route('/{record}/edit'),
        ];
    }
}
