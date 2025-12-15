<?php

namespace App\Filament\Portal\Resources\MyInvoiceResource\Pages;

use App\Filament\Portal\Resources\MyInvoiceResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMyInvoices extends ListRecords
{
    protected static string $resource = MyInvoiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
