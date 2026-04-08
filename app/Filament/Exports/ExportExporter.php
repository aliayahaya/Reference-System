<?php

namespace App\Filament\Exports;

use App\Models\Export as Export1;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Number;

class ExportExporter extends Exporter
{
    protected static ?string $model = Export1::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('id')
                ->label('ID'),
            ExportColumn::make('completed_at'),
            ExportColumn::make('file_disk'),
            ExportColumn::make('file_name'),
            ExportColumn::make('exporter'),
            ExportColumn::make('processed_rows'),
            ExportColumn::make('total_rows'),
            ExportColumn::make('successful_rows'),
            ExportColumn::make('user.name'),
            ExportColumn::make('created_at'),
            ExportColumn::make('updated_at'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Your export export has completed and ' . Number::format($export->successful_rows) . ' ' . str('row')->plural($export->successful_rows) . ' exported.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to export.';
        }

        return $body;
    }

    public static function getFileName(Export $export): string
    {
        return 'export-' . $export->getKey() . '.xlsx'; // ✅ ensures extension
    }
}
