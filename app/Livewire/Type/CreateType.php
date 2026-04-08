<?php

namespace App\Livewire\Type;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Livewire\Type\Forms\TypeForm;
use Filament\Notifications\Notification;

class CreateType extends Component
{
    use WithFileUploads;

    public TypeForm $form;

    public function save()
    {
        $this->form->store();

        // session()->flash('message', 'Type created successfully.');

        Notification::make()
            ->title('Type created successfully.')
            ->success()
            ->duration(3000)
            ->send();

        return $this->redirectRoute('type.index');
    }

    public function render()
    {
        return view('livewire.type.create-type');
    }
}
