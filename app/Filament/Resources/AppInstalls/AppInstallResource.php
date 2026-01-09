<?php

namespace App\Filament\Resources\AppInstalls;


use App\Filament\Resources\AppInstalls\Pages\ListAppInstalls;
use App\Filament\Resources\AppInstalls\Tables\AppInstallsTable;
use App\Models\AppInstall;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AppInstallResource extends Resource
{
    protected static ?string $model = AppInstall::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
{
    return $schema->schema([]);
}


    public static function table(Table $table): Table
    {
        return AppInstallsTable::configure($table);
    }

public static function getPages(): array
{
    return [
        'index' => ListAppInstalls::route('/'),
    ];
}
public static function canCreate(): bool
{
    return false;
}

public static function canEdit($record): bool
{
    return false;
}

public static function canDelete($record): bool
{
    return false;
}
public static function canDeleteAny(): bool
{
    return false;
}
}
