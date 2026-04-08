<?php

namespace App\Livewire\Quotation;

use App\Models\Type;
use Livewire\Component;
use App\Models\Quotation;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\ExportAction;
use Illuminate\Contracts\View\View;
use Filament\Support\Icons\Heroicon;
use Filament\Actions\ExportBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Contracts\HasTable;
use Filament\Actions\Contracts\HasActions;
use Filament\Schemas\Contracts\HasSchemas;
use App\Filament\Exports\QuotationExporter;
use Filament\Actions\ActionGroup;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\DeleteBulkAction;
use Filament\Schemas\Concerns\InteractsWithSchemas;

// use Filament\Support\Contracts\TranslatableContentDriver;
// use Filament\Support\Drivers\Concerns\TranslatableContentDriver as DefaultTranslatableContentDriver;

class QuotationTable extends Component implements HasActions, HasSchemas, HasTable
{
    use InteractsWithActions;
    use InteractsWithSchemas;
    use InteractsWithTable;

    public function table(Table $table): Table
    {
        return $table
            ->query(Quotation::with('type')) // fetch data from the model
            ->columns([
                TextColumn::make('#')->rowIndex(),
                TextColumn::make('quote_no')->label('No Sebut Harga')->sortable()->searchable()->toggleable(),
                TextColumn::make('quote_title')->label('Tajuk')->searchable()->toggleable(),
                TextColumn::make('quote_type')->label('Jenis')->searchable()->toggleable(),
                TextColumn::make('quote_pic')->label('PIC')->searchable()->toggleable(),
                TextColumn::make('quote_date')->label('Tarikh')->searchable()->toggleable()->date('d/m/y'),
                TextColumn::make('quote_agencies')->label('Agensi')->searchable()->toggleable()->icon(Heroicon::BuildingOffice),
                TextColumn::make('quote_status')->label('Status')->searchable()->toggleable()->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Baharu' => 'warning',
                        'Dalam Proses' => 'primary',
                        'Telah dihantar' => 'success',
                    }),
                TextColumn::make('template_file_path')->label('Template')->toggleable()->badge()
                    ->icon(Heroicon::ArrowDownTray)
                    ->color('info')
                    ->url(fn ($record): string => route('quotation.downloadTemplate', $record->id))
                    ->openUrlInNewTab()
                    ->tooltip('Download Excel File')
                    ->state('Download') ,  
                
            ])
            ->toolbarActions([
                ExportBulkAction::make()
                    ->exporter(QuotationExporter::class)
                    ->fileName(fn () => 'Quotation Report_' . now()->format('d-m-y_H-i-s'))
                    ->columnMappingColumns(3)
                    
            ])
            ->recordActions([
                DeleteBulkAction::make(),
                // Action::make('edit')
                //     ->label('Edit')
                //     ->color('primary')
                //     ->icon(Heroicon::PencilSquare)
                //     ->url(fn (Quotation $record): string => route('quotation.edit', $record->id)),
                // DeleteAction::make(),
                ActionGroup::make([
                    Action::make('edit')
                        ->label('Edit')
                        ->color('primary')
                        ->icon(Heroicon::PencilSquare)
                        ->url(fn (Quotation $record): string => route('quotation.edit', $record->id)),
                    DeleteAction::make(),
                ]),
                
            ])
            
            ->paginated([5, 10, 15]);
    }

    // public function makeFilamentTranslatableContentDriver(): TranslatableContentDriver
    // {
    //     return app(DefaultTranslatableContentDriver::class);
    // }

    // protected function getTemplateFilePath($record): ?string
    // {
    //     $type = Type::where('name', $record->quote_type)->first();

    //     return $type?->template_file_path;
    // }

    public function render(): View
    {
        return view('livewire.quotation.quotation-table');
    }
}
