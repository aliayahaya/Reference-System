<?php

namespace App\Livewire\User;

use App\Models\User;
use Filament\Tables;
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
use Illuminate\Database\Eloquent\Builder;
use Filament\Actions\Contracts\HasActions;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Schemas\Concerns\InteractsWithSchemas;

class UserTable extends Component implements HasTable, HasActions, HasSchemas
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
            ->query(User::query()) // fetch data from the model
            ->columns([
                TextColumn::make('#')->rowIndex(),
                TextColumn::make('name')->label('Nama')->sortable()->searchable()->toggleable(),
                TextColumn::make('email')->label('Email')->searchable()->toggleable(),
                TextColumn::make('role')->label('Peranan')->searchable()->toggleable()->badge()
                ->color(fn (string $state): string => match ($state) {
                        'admin' => 'success',
                        'user' => 'info',
                    }),
            ])
            ->recordActions([
                Action::make('edit')

                    ->icon(Heroicon::PencilSquare)
                    ->label('Edit')
                    ->color('primary')
                    ->url(fn (User $record): string => route('user.edit', $record->id)),
            DeleteAction::make(),
            ])
            ->paginated([5, 10, 15]);
    }

    public function render()
    {
        return view('livewire.user-table');
    }
}
