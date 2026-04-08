<?php

namespace App\Livewire\Type;

use App\Models\Type;
use Filament\Tables;
use Livewire\Component;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Illuminate\Contracts\View\View;
use Filament\Support\Icons\Heroicon;
use App\Filament\Exports\TypeExporter;
use Filament\Actions\ExportBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Database\Eloquent\Builder;
use Filament\Actions\Contracts\HasActions;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Actions\Concerns\InteractsWithActions;  
// use Filament\Support\Contracts\TranslatableContentDriver;
// use Filament\Support\Drivers\Concerns\TranslatableContentDriver as DefaultTranslatableContentDriver;


class TypeTable extends Component implements HasTable, HasActions, HasSchemas
{
    use InteractsWithTable;
    use InteractsWithActions;
    use InteractsWithSchemas;

    public function table(Table $table): Table
    {
        return $table
            ->toolbarActions([
                ExportBulkAction::make()
                    ->exporter(TypeExporter::class),
            ])
            ->query(Type::query()) // fetch data from the model
            ->columns([
                TextColumn::make('#')->rowIndex(),
                TextColumn::make('name')->label('Nama Jenis')->sortable()->searchable(),
                TextColumn::make('template_file_path')->label('File')->searchable()->icon(Heroicon::DocumentText),
            ])
            ->recordActions([
                Action::make('edit')
                    ->label('Edit')
                    ->color('primary')
                    ->icon(Heroicon::PencilSquare)
                    ->url(fn (Type $record): string => route('type.edit', $record->id)),
            DeleteAction::make(),
                // Action::make('delete')
                //     ->label('Padam') 
                //     ->color('danger')
                //     ->requiresConfirmation()
                //     ->action(fn (Agency $record) => $record->delete()),
            ])
            ->paginated([5, 10, 15]);
    }

        public function render(): View
    {
        return view('livewire.type.type-table');
    }
}
