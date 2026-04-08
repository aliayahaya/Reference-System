<?php

namespace App\Livewire\Agency;

use App\Models\Agency;
use Livewire\Component;
use Filament\Notifications\Notification;
use App\Livewire\Agency\Forms\AgencyForm;

class UpdateAgency extends Component
{
    public AgencyForm $form;

    public function mount(Agency $agency)
    {
        $this->form = new AgencyForm($this, 'form');

        $this->form->setAgency($agency);

    }

    public function save()
    {
        $this->form->update();
        
        Notification::make()    
            ->title('Agency updated successfully.')
            ->success()
            ->duration(3000)
            ->send();

        return $this->redirectRoute('agency.index');

    }

    public function render()
    {
        return view('livewire.agency.update-agency');
    }
}
