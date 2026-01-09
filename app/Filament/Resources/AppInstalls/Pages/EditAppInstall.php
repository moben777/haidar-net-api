<?php

namespace App\Filament\Resources\AppInstalls\Pages;

use App\Filament\Resources\AppInstalls\AppInstallResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAppInstall extends EditRecord
{
    protected static string $resource = AppInstallResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
