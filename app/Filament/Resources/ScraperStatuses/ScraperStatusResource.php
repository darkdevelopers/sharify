<?php

declare(strict_types=1);

namespace App\Filament\Resources\ScraperStatuses;

use App\Filament\Resources\ScraperStatuses\Pages\CreateScraperStatus;
use App\Filament\Resources\ScraperStatuses\Pages\EditScraperStatus;
use App\Filament\Resources\ScraperStatuses\Pages\ListScraperStatuses;
use App\Filament\Resources\ScraperStatuses\Schemas\ScraperStatusForm;
use App\Filament\Resources\ScraperStatuses\Tables\ScraperStatusesTable;
use App\Models\ScraperStatus;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class ScraperStatusResource extends Resource
{
    protected static ?string $model = ScraperStatus::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCheckCircle;

    protected static ?string $recordTitleAttribute = 'Scraper Status';

    protected static string|UnitEnum|null $navigationGroup = 'Scraper Admin Options';

    public static function form(Schema $schema): Schema
    {
        return ScraperStatusForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ScraperStatusesTable::configure($table);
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
            'index' => ListScraperStatuses::route('/'),
            'create' => CreateScraperStatus::route('/create'),
            'edit' => EditScraperStatus::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
