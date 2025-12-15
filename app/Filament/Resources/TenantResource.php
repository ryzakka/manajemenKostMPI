<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TenantResource\Pages;
use App\Filament\Resources\TenantResource\RelationManagers;
use App\Models\Tenant;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TenantResource extends Resource
{
    protected static ?string $model = Tenant::class;

     protected static ?string $navigationIcon = 'heroicon-o-users'; // Ikon Orang
    protected static ?string $navigationLabel = 'Data Penghuni';
    protected static ?string $navigationGroup = 'Data Master';
    protected static ?int $navigationSort = 2; // Urutan ke-2

    public static function form(Form $form): Form
{
    return $form
        ->schema([
            \Filament\Forms\Components\Card::make()->schema([
                
                \Filament\Forms\Components\TextInput::make('name')
                    ->label('Nama Lengkap')
                    ->required()
                    ->maxLength(255),

                \Filament\Forms\Components\TextInput::make('nik')
                    ->label('NIK (KTP)')
                    ->numeric()
                    ->maxLength(16),

                \Filament\Forms\Components\TextInput::make('phone')
                    ->label('No. HP / WhatsApp')
                    ->tel()
                    ->required(),

                \Filament\Forms\Components\TextInput::make('emergency_contact')
                    ->label('Kontak Darurat (Nama & HP)')
                    ->maxLength(255),

                \Filament\Forms\Components\Select::make('status')
                    ->options([
                        'active' => 'Aktif (Masih Ngekost)',
                        'inactive' => 'Tidak Aktif (Sudah Keluar)',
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
            \Filament\Tables\Columns\TextColumn::make('name')
                ->label('Nama Penghuni')
                ->searchable() // Bisa dicari
                ->sortable()
                ->weight('bold'),

            \Filament\Tables\Columns\TextColumn::make('phone')
                ->label('No. HP')
                ->icon('heroicon-m-phone'),

            \Filament\Tables\Columns\TextColumn::make('nik')
                ->label('NIK')
                ->toggleable(isToggledHiddenByDefault: true), // Sembunyi by default

            \Filament\Tables\Columns\TextColumn::make('status')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'active' => 'success',
                    'inactive' => 'gray',
                }),

            \Filament\Tables\Columns\TextColumn::make('created_at')
                ->label('Terdaftar')
                ->date(),
        ])
        ->filters([
            // Filter status aktif/tidak
            \Filament\Tables\Filters\SelectFilter::make('status')
                ->options([
                    'active' => 'Aktif',
                    'inactive' => 'Keluar',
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
            'index' => Pages\ListTenants::route('/'),
            'create' => Pages\CreateTenant::route('/create'),
            'edit' => Pages\EditTenant::route('/{record}/edit'),
        ];
    }
}
