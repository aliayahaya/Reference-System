<?php

namespace App\Filament\Exports;

use App\Models\Quotation;
use Illuminate\Support\Number;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Cell;
use OpenSpout\Writer\XLSX\Writer;
use OpenSpout\Writer\XLSX\Options;
use Illuminate\Support\Facades\Log;
use Filament\Actions\Exports\Exporter;
use OpenSpout\Common\Entity\Style\Color;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Common\Entity\Style\Border;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Models\Export;
use OpenSpout\Writer\XLSX\Options\PageSetup;
use OpenSpout\Writer\XLSX\Options\PaperSize;
use OpenSpout\Common\Entity\Style\BorderPart;
use OpenSpout\Common\Entity\Style\CellAlignment;
use OpenSpout\Writer\XLSX\Options\PageOrientation;
use OpenSpout\Writer\Common\Manager\Style\StyleMerger;
use OpenSpout\Common\Entity\Style\CellVerticalAlignment;

class QuotationExporter extends Exporter
{
    protected static ?string $model = Quotation::class;

    private array $columnProperties = [
        'id' => [
            'width' => 5
        ],
        'quote_no' => [
            'width' => 15
        ],
        'quote_title' => [
            'width' => 20
        ],
        'quote_type' => [
            'width' => 15
        ],
        'quote_date' => [
            'width' => 15
        ],
        'quote_agencies' => [
            'width' => 20
        ],
        'quote_pic' => [
            'width' => 20
        ],
    ];

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('id')->label('ID'),
            ExportColumn::make('quote_no')->label('Quotation No'),
            ExportColumn::make('quote_title')->label('Title')->enabledByDefault(false),
            ExportColumn::make('quote_type')->label('Type')->enabledByDefault(false),
            ExportColumn::make('quote_date')->label('Date')->enabledByDefault(false),
            ExportColumn::make('quote_agencies')->label('Agencies')->enabledByDefault(false),
            ExportColumn::make('quote_pic')->label('PIC')->enabledByDefault(false),
            // ExportColumn::make('quote_status'),
            // ExportColumn::make('created_at'),
            // ExportColumn::make('updated_at'),
            // ExportColumn::make('created_by'),
        ];
    }

    public function getXlsxHeaderCellStyle(): ?Style
    {
        $border = new Border(
            new BorderPart(Border::LEFT, Color::BLACK, Border::WIDTH_THIN),
            new BorderPart(Border::RIGHT, Color::BLACK, Border::WIDTH_THIN),
            new BorderPart(Border::TOP, Color::BLACK, Border::WIDTH_THIN),
            new BorderPart(Border::BOTTOM, Color::BLACK, Border::WIDTH_THIN),
        );

        return (new Style)
            ->setFontBold()
            ->setFontItalic()
            ->setFontSize(13)
            ->setBorder($border)
            ->setFontName('Consolas')
            ->setFontColor(Color::rgb(255, 255, 255))
            ->setBackgroundColor(Color::rgb(100, 99, 99))
            ->setCellAlignment(CellAlignment::CENTER)
            ->setCellVerticalAlignment(CellVerticalAlignment::CENTER);
    }

    public function getXlsxCellStyle(): ?Style
    {
        $border = new Border(
            new BorderPart(Border::LEFT, Color::BLACK, Border::WIDTH_THIN),
            new BorderPart(Border::RIGHT, Color::BLACK, Border::WIDTH_THIN),
            new BorderPart(Border::TOP, Color::BLACK, Border::WIDTH_THIN),
            new BorderPart(Border::BOTTOM, Color::BLACK, Border::WIDTH_THIN),
        );

        return (new Style)
            ->setFontSize(10)
            ->setFontName('Consolas')
            ->setBorder($border)
            ->setShouldWrapText(true)
            ->setCellAlignment(CellAlignment::LEFT);
    }

    public function makeXlsxRow(array $values, ?Style $style = null): Row
    {
        $styleMerger = new StyleMerger();

        $cells = [];

        foreach (array_keys($this->columnMap) as $columnIndex => $column) {

            $cells[] = match ($column) {
                'id' => Cell::fromValue(
                    $values[$columnIndex],
                    $styleMerger->merge(
                        (new Style())
                            ->setCellAlignment(CellAlignment::CENTER),
                        $style,
                    ),
                ),
                default => Cell::fromValue($values[$columnIndex]),
            };
        }

        return new Row($cells, $style);
    }

    public function getXlsxWriterOptions(): ?Options
    {
        $options = new Options;

        foreach (array_keys($this->columnMap) as $index => $key) {
            if (isset($this->columnProperties[$key]['width'])) {
                $options->setColumnWidth($this->columnProperties[$key]['width'], $index + 1);
            }
        }

        $options->setPageSetup(new PageSetup(
            PageOrientation::LANDSCAPE,
            PaperSize::A4,
            0, // ?int fitToHeight
            1  // ?int fitToWidth
        ));


        // $options->setColumnWidth(5, 1);
        // $options->setColumnWidth(20, 2);
        // $options->setColumnWidthForRange(30, 3, 5);
        // $options->setColumnWidthForRange(20, 6, 7);

        return $options;
    }

    public function configureXlsxWriterBeforeClose(Writer $writer): Writer
    {
        $sheet = $writer->getCurrentSheet();
        $sheet->setName('Quotation Report');

        return $writer;
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Your quotation export has completed and ' . Number::format($export->successful_rows) . ' ' . str('row')->plural($export->successful_rows) . ' exported.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to export.';
        }

        return $body;
    }
}
