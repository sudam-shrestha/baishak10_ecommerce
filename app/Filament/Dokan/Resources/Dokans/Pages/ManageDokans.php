<?php

namespace App\Filament\Dokan\Resources\Dokans\Pages;

use App\Filament\Dokan\Resources\Dokans\DokanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageDokans extends ManageRecords
{
    protected static string $resource = DokanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // CreateAction::make(),
        ];
    }
}
