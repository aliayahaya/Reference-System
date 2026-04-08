<?php

namespace App\Livewire\Agency\Forms;

use Livewire\Form;
use App\Models\Agency;
use Livewire\Attributes\Validate;

class AgencyForm extends Form
{
    public ?Agency $agency;

    #[Validate('required|string|max:255')]
    public $agency_name;

    #[Validate('required|string|max:50')]
    public $agency_phone;

    public function setAgency(Agency $agency)
    {
        // dd($agency);
        $this->agency = $agency;

        $this->agency_name = $agency->agency_name;
        $this->agency_phone = $agency->agency_phone;
        // dd($this->agency_name);
    }

    public function store()
    {
        $this->validate();

        Agency::create($this->only([
            'agency_name', 
            'agency_phone', 
        ]));

        $this->reset();
    }

    public function update()
    {
        $this->validate();

        $this->agency->update($this->only([
            'agency_name', 
            'agency_phone', 
        ]));

        session()->flash('message', 'Agency updated successfully.');

    }
}
