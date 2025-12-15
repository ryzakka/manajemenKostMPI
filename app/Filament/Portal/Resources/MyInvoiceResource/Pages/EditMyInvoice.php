<?php

namespace App\Filament\Portal\Resources\MyInvoiceResource\Pages;

use App\Filament\Portal\Resources\MyInvoiceResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMyInvoice extends EditRecord
{
    protected static string $resource = MyInvoiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
