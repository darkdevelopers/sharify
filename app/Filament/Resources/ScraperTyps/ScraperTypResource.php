<?php

declare(strict_types=1);

namespace App\Filament\Resources\ScraperTyps;

use App\Filament\Resources\ScraperTyps\Pages\CreateScraperTyp;
use App\Filament\Resources\ScraperTyps\Pages\EditScraperTyp;
use App\Filament\Resources\ScraperTyps\Pages\ListScraperTyps;
use App\Filament\Resources\ScraperTyps\Schemas\ScraperTypForm;
use App\Filament\Resources\ScraperTyps\Tables\ScraperTypsTable;
use App\Models\ScraperTyp;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class ScraperTypResource extends Resource
{
    protected static ?string $model = ScraperTyp::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static ?string $recordTitleAttribute = 'Scraper Typ';

    protected static string|UnitEnum|null $navigationGroup = 'Scraper Admin Options';

    public static function form(Schema $schema): Schema
    {
        return ScraperTypForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ScraperTypsTable::configure($table);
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
            'index' => ListScraperTyps::route('/'),
            'create' => CreateScraperTyp::route('/create'),
            'edit' => EditScraperTyp::route('/{record}/edit'),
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
