<?php

namespace App\Filament\Exports;

use Filament\Actions\Exports\ExportColumn;
use Illuminate\Database\Eloquent\Builder;

class CampaignExporter extends TableExporter
{
    public static function modifyQuery(Builder $query): Builder
    {
        return $query->withCount('positions');
    }

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('title')->label('Campagne'),
            self::enumColumn('status', 'Statut'),
            ExportColumn::make('positions_count')->label('Postes'),
            self::dateColumn('starts_at', 'Début', 'd/m/Y'),
            self::dateColumn('ends_at', 'Fin', 'd/m/Y'),
            self::dateColumn('created_at', 'Créée le'),
        ];
    }
}
