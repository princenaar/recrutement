<?php

namespace App\Filament\Exports;

use DateTimeInterface;
use Filament\Actions\ExportAction;
use Filament\Actions\Exports\Enums\ExportFormat;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Filament\Forms\Components\Radio;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Database\Eloquent\Model;

abstract class TableExporter extends Exporter
{
    public static function action(string $name): ExportAction
    {
        return ExportAction::make()
            ->label('Exporter')
            ->icon('heroicon-o-arrow-down-tray')
            ->exporter(static::class)
            ->columnMappingColumns(2)
            ->fileDisk('private')
            ->fileName(fn (Export $export): string => $name.'-'.now('Africa/Dakar')->format('Y-m-d').'-'.$export->getKey());
    }

    public static function getOptionsFormComponents(): array
    {
        return [
            Radio::make('format')->label('Format')
                ->options(['xlsx' => 'Excel (.xlsx)', 'csv' => 'CSV (.csv)'])
                ->inline()->default('xlsx')->required(),
        ];
    }

    public function getFormats(): array
    {
        return [($this->options['format'] ?? 'xlsx') === 'csv' ? ExportFormat::Csv : ExportFormat::Xlsx];
    }

    protected static function dateColumn(string $name, string $label, string $format = 'd/m/Y H:i'): ExportColumn
    {
        return ExportColumn::make($name)->label($label)
            ->formatStateUsing(fn (?DateTimeInterface $state): ?string => $state?->format($format));
    }

    protected static function enumColumn(string $name, string $label): ExportColumn
    {
        return ExportColumn::make($name)->label($label)
            ->formatStateUsing(fn (?HasLabel $state): ?string => $state?->getLabel());
    }

    public function __invoke(Model $record): array
    {
        return array_map(
            static fn (mixed $value): mixed => is_string($value) && preg_match('/^\s*[=+@-]/u', $value) ? "'".$value : $value,
            parent::__invoke($record),
        );
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        return "Lignes exportées : {$export->successful_rows} sur {$export->total_rows}.";
    }
}
