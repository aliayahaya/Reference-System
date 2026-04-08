<?php

namespace App\Livewire\Agency;

use Livewire\Component;
use Filament\Notifications\Notification;
use App\Livewire\Agency\Forms\AgencyForm;

class CreateAgency extends Component
{
    public AgencyForm $form;

    public function save()
    {
        $this->form->store(); 

        // session()->flash('message', 'Agency created successfully.');
        Notification::make()
            ->title('Agency created successfully.')
            ->success()
            ->duration(3000)
            ->send();

        return $this->redirectRoute('agency.index');
    }

    public function render()
    {
        return view('livewire.agency.create-agency');
    }
}
