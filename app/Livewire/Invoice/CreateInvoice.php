<?php

namespace App\Livewire\Invoice;

use App\Models\Type;
use App\Models\Agency;
use Livewire\Component;
use Filament\Notifications\Notification;
use App\Livewire\Invoice\Forms\InvoiceForm;

class CreateInvoice extends Component
{
    public InvoiceForm $form;

    public function save()
    {
        
        $this->form->store(); 

        // session()->flash('message', 'Invoice created successfully.');

        Notification::make()
            ->title('Invoice created successfully.')
            ->success()
            ->duration(3000)
            ->send();

        return $this->redirectRoute('invoice.index');
    }

    public function render()
    {
        return view('livewire.invoice.create-invoice', [
            'types' => Type::all(),
            'agencies' => Agency::all(),
        ]);
    }
}
