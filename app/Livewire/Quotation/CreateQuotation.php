<?php

namespace App\Livewire\Quotation;

use App\Models\Type;
use App\Models\Agency;
use Livewire\Component;
use App\Models\Quotation;
use Filament\Notifications\Notification;
use App\Livewire\Quotation\Forms\QuotationForm;

class CreateQuotation extends Component
{
    public QuotationForm $form;

    public function save()
    {
        // dd('livewire working');
        $this->form->store(); 

        // session()->flash('message', 'Quotation created successfully.');
        Notification::make()
            ->title('Quotation created successfully.')
            ->success()
            ->duration(3000)
            ->send();

        return $this->redirectRoute('quotation.index');
    }


    public function render()
    {
        return view('livewire.quotation.create-quotation', [
        'agencies' => Agency::all(),
        'types' => Type::all(),
    ]);
    }
}
