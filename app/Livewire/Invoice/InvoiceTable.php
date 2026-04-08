<?php

namespace App\Livewire\Invoice;

use Filament\Tables;
use App\Models\Invoice;
use Livewire\Component;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Illuminate\Contracts\View\View;
use Filament\Support\Icons\Heroicon;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ExportBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Contracts\HasTable;
use App\Filament\Exports\InvoiceExporter;
use Filament\Actions\ActionGroup;
use Illuminate\Database\Eloquent\Builder;
use Filament\Actions\Contracts\HasActions;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Schemas\Concerns\InteractsWithSchemas;

// use Filament\Support\Contracts\TranslatableContentDriver;
// use Filament\Support\Drivers\Concerns\TranslatableContentDriver as DefaultTranslatableContentDriver;


class InvoiceTable extends Component implements HasTable, HasActions, HasSchemas
{
    use InteractsWithTable;
    use InteractsWithActions;
    use InteractsWithSchemas;

    public function table(Table $table): Table
    {
        return $table
            ->query(Invoice::query()) // fetch data from the model
            ->columns([
                TextColumn::make('#')->rowIndex(),
                TextColumn::make('invoice_no')->label('No Invois')->sortable()->searchable()->toggleable(),
                TextColumn::make('invoice_title')->label('Tajuk')->searchable()->toggleable(),
                TextColumn::make('invoice_type')->label('Jenis')->searchable()->toggleable(),
                TextColumn::make('invoice_date')->label('Tarikh')->searchable()->toggleable()->date('d/m/y'),
                TextColumn::make('invoice_agencies')->label('Agensi')->searchable()->toggleable(),
                TextColumn::make('invoice_amount')->label('Jumlah')->searchable()->formatStateUsing(fn ($state) => 'RM ' . number_format($state, 2))->toggleable(),
                TextColumn::make('invoice_status')->label('Status')->searchable()->toggleable()->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Baharu' => 'warning',
                        'Telah dihantar' => 'success',
                    }),
            ])
            ->toolbarActions([
                ExportBulkAction::make()
                    ->exporter(InvoiceExporter::class)
                    ->fileName(fn () => 'Invoices Report_' . now()->format('d-m-y_H-i-s'))
                    ->columnMappingColumns(3)
            ])
            ->recordActions([
                DeleteBulkAction::make(),
                // Action::make('edit')
                //     ->label('Edit')
                //     ->color('primary')
                //     ->icon(Heroicon::PencilSquare)
                //     ->url(fn (Invoice $record): string => route('invoice.edit', $record->id)),
                ActionGroup::make([
                    DeleteAction::make()
                        ->label('Delete')
                        ->color('danger')
                        ->icon(Heroicon::Trash)
                        ->requiresConfirmation()
                        ->modalHeading('Delete Invoice')
                        ->action(fn (Invoice $record) => $record->delete()),
                    Action::make('edit')
                        ->label('Edit')
                        ->color('primary')
                        ->icon(Heroicon::PencilSquare)
                        ->url(fn (Invoice $record): string => route('invoice.edit', $record->id)),
                ]),
            ])
            ->paginated([5, 10, 15]);
    }

    // public function makeFilamentTranslatableContentDriver(): TranslatableContentDriver
    // {
    //     return app(DefaultTranslatableContentDriver::class);
    // }

        public function render(): View
    {
        return view('livewire.invoice.invoice-table');
    }
}
