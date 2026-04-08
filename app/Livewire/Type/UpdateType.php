<?php

namespace App\Livewire\Type;

use App\Models\Type;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Livewire\Type\Forms\TypeForm;
use Filament\Notifications\Notification;

class UpdateType extends Component
{
    use WithFileUploads;

    public TypeForm $form;

    public function mount(Type $type)
    {
        $this->form = new TypeForm($this, 'form');

        $this->form->setType($type);
    }

    public function save()
    {
        $this->form->update();

        // session()->flash('message', 'Type updated successfully.');

        Notification::make()
            ->title('Type updated successfully.')
            ->success()
            ->duration(3000)
            ->send();

        return $this->redirectRoute('type.index');
    }


    public function render()
    {
        return view('livewire.type.update-type');
    }
}
