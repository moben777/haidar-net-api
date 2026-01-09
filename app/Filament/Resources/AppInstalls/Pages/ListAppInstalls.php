<?php

namespace App\Filament\Resources\AppInstalls\Pages;

use App\Filament\Resources\AppInstalls\AppInstallResource;
use Filament\Resources\Pages\ListRecords;

class ListAppInstalls extends ListRecords
{
    protected static string $resource = AppInstallResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
