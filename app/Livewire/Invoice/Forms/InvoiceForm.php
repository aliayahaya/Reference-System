<?php

namespace App\Livewire\Invoice\Forms;

use Livewire\Form;
use App\Models\Invoice;
use Livewire\Attributes\Validate;

class InvoiceForm extends Form
{
    public ?Invoice $invoice;

    #[Validate('required')]
    public $invoice_no;

    #[Validate('required|string|max:255')]
    public $invoice_title;

    #[Validate('required|numeric|min:0')]
    public $invoice_amount;

    #[Validate('required|string|max:255')]
    public $invoice_type;

    #[Validate('required|date')]
    public $invoice_date;

    #[Validate('required|string|max:255')]
    public $invoice_agencies;

    #[Validate('required|string|max:50')]
    public $invoice_status = 'Baharu'; // default value


    public function setInvoice(Invoice $invoice)
    {
        $this->invoice = $invoice;

        $this->invoice_no = $invoice->invoice_no;
        $this->invoice_title = $invoice->invoice_title;
        $this->invoice_amount = $invoice->invoice_amount;
        $this->invoice_type = $invoice->invoice_type;
        $this->invoice_date = $invoice->invoice_date;
        $this->invoice_agencies = $invoice->invoice_agencies;
        $this->invoice_status = $invoice->invoice_status;
    }

    public function store()
    {
        $this->validate();

        Invoice::create($this->only([
            'invoice_no', 
            'invoice_title', 
            'invoice_amount',
            'invoice_type', 
            'invoice_date', 
            'invoice_agencies', 
            'invoice_status'
        ]));

        $this->reset();
    }

    public function update()
    {
        $this->validate();

        $this->invoice->update(
            $this->only([
                'invoice_no', 
                'invoice_title', 
                'invoice_amount',
                'invoice_type', 
                'invoice_date', 
                'invoice_agencies', 
                'invoice_status'
            ]));
        session()->flash('message', 'Invoice updated successfully.');
    }
}
