<?php

namespace App\Livewire\Invoice;

use App\Models\Type;
use App\Models\Agency;
use App\Models\Invoice;
use Livewire\Component;
use Filament\Notifications\Notification;
use App\Livewire\Invoice\Forms\InvoiceForm;

class UpdateInvoice extends Component
{
    public InvoiceForm $form;

    public function mount(Invoice $invoice)
    {
        $this->form = new InvoiceForm($this, 'form');

        $this->form->setInvoice($invoice);
    }

    public function save()
    {
        $this->form->update();

        // session()->flash('message', 'Invoice updated successfully.');
        Notification::make()
            ->title('Invoice updated successfully.')
            ->success()
            ->duration(3000)
            ->send();

        return $this->redirectRoute('invoice.index');
    }

    public function render()
    {
        return view('livewire.invoice.update-invoice', [
            'agencies' => Agency::all(),
            'types' => Type::all(),
        ]);
    }
}
