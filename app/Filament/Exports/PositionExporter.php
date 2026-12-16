<?php

namespace App\Filament\Exports;

use Filament\Actions\Exports\ExportColumn;
use Illuminate\Database\Eloquent\Builder;

class PositionExporter extends TableExporter
{
    public static function modifyQuery(Builder $query): Builder
    {
        return $query->withCount('submissions');
    }

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('title')->label('Poste'),
            self::enumColumn('status', 'Statut'),
            ExportColumn::make('submissions_count')->label('Candidatures'),
        ];
    }
}
