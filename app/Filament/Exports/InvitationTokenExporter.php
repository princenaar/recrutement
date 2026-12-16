<?php

namespace App\Filament\Exports;

use App\Models\InvitationToken;
use Filament\Actions\Exports\ExportColumn;

class InvitationTokenExporter extends TableExporter
{
    public static function getColumns(): array
    {
        return [
            ExportColumn::make('agent.matricule')->label('Matricule'),
            ExportColumn::make('agent.last_name')->label('Candidat')->state(fn (InvitationToken $record): string => trim($record->agent->first_name.' '.$record->agent->last_name)),
            ExportColumn::make('campaign.title')->label('Campagne'),
            self::dateColumn('expires_at', 'Expire le'),
            self::enumColumn('notification_channel', 'Canal'),
            ExportColumn::make('state')->label('État')->state(fn (InvitationToken $record): string => match (true) {
                $record->isRevoked() => 'révoqué',
                $record->isExpired() => 'expiré',
                default => 'actif',
            }),
        ];
    }
}
