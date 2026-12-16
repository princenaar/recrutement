<?php

namespace App\Filament\Exports;

use App\Models\Campaign;
use Filament\Actions\Exports\ExportColumn;

class TopCampaignExporter extends TableExporter
{
    protected static ?string $model = Campaign::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('title')->label('Campagne'),
            self::enumColumn('status', 'Statut'),
            ExportColumn::make('positions_count')->label('Postes'),
            ExportColumn::make('invitation_tokens_count')->label('Invitations'),
            ExportColumn::make('submitted_submissions_count')->label('Candidatures'),
            ExportColumn::make('average_score')->label('Score moyen (/100)'),
        ];
    }
}
