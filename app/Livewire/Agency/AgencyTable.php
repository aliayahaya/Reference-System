<?php

namespace App\Livewire\Agency;

use App\Models\Agency;
use Livewire\Component;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Illuminate\Contracts\View\View;
use Filament\Support\Icons\Heroicon;
use Filament\Actions\ExportBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Contracts\HasTable;
use App\Filament\Exports\AgencyExporter;
use Filament\Actions\Contracts\HasActions;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Actions\Concerns\InteractsWithActions;  
// use Filament\Support\Contracts\TranslatableContentDriver;
// use Filament\Support\Drivers\Concerns\TranslatableContentDriver as DefaultTranslatableContentDriver;


class AgencyTable extends Component implements HasTable, HasActions, HasSchemas
{
    use InteractsWithTable;
    use InteractsWithActions;
    use InteractsWithSchemas;

    public function table(Table $table): Table
    {
        return $table
            ->toolbarActions([
                ExportBulkAction::make()
                    ->exporter(AgencyExporter::class),
            ])
            ->query(Agency::query()) // fetch data from the model
            ->columns([
                TextColumn::make('#')->rowIndex(),
                TextColumn::make('agency_name')->label('Nama Agensi')->sortable()->searchable()->toggleable(),
                TextColumn::make('agency_phone')->label('No Telefon')->searchable()->icon(Heroicon::Phone)->iconColor('grey')->toggleable(),
            ])
            ->recordActions([
                Action::make('edit')
                    ->icon(Heroicon::PencilSquare)
                    ->label('Edit')
                    ->color('primary')
                    ->url(fn (Agency $record): string => route('agency.edit', $record->id)),
            DeleteAction::make(),
                // Action::make('delete')
                //     ->label('Padam') 
                //     ->color('danger')
                //     ->requiresConfirmation()
                //     ->action(fn (Agency $record) => $record->delete()),
            ])
            ->paginated([5, 10, 15]);
    }

    // public function makeFilamentTranslatableContentDriver(): TranslatableContentDriver
    // {
    //     return app(DefaultTranslatableContentDriver::class);
    // }

        public function render(): View
    {
        return view('livewire.agency.agency-table');
    }
}
