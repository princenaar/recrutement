<?php

namespace App\Filament\Exports;

use App\Support\CommunicationCall;
use Filament\Actions\Exports\ExportColumn;

class CommunicationApplicationExporter extends TableExporter
{
    public static function getColumns(): array
    {
        return [
            ExportColumn::make('full_name')->label('Candidat'),
            ExportColumn::make('email')->label('E-mail'),
            ExportColumn::make('position')->label('Poste')->formatStateUsing(fn (string $state): string => CommunicationCall::positionOptions()[$state] ?? $state),
            ExportColumn::make('current_structure')->label('Structure d’affectation'),
            self::dateColumn('created_at', 'Déposée le'),
        ];
    }
}
