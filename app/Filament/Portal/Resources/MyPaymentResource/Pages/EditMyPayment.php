<?php

namespace App\Filament\Portal\Resources\MyPaymentResource\Pages;

use App\Filament\Portal\Resources\MyPaymentResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMyPayment extends EditRecord
{
    protected static string $resource = MyPaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
