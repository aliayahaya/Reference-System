<?php

namespace App\Livewire\Quotation\Forms;

use Livewire\Form;
use App\Models\Quotation;
use Livewire\Attributes\Validate;

class QuotationForm extends Form
{
    public ?Quotation $quotation;

    // #[Validate('required')]
    public $quote_no;

    #[Validate('required|string|max:255')]
    public $quote_title;

    #[Validate('required|string|max:100')]
    public $quote_type;

    #[Validate('required|date')]
    public $quote_date;

    #[Validate('required|string|max:255')]
    public $quote_agencies;

    #[Validate('required|string|max:255')]
    public $quote_pic;

    #[Validate('required|string|max:50')]
    public $quote_status = 'Baharu'; // default value

    public function mount()
    {
        $this->quote_no = $this->generateQuoteNumber();
    }

    protected function generateQuoteNumber(): string
    {
        $latestQuote = Quotation::orderBy('id', 'desc')->first();

        if (!$latestQuote) {
            return 'Q-0001';
        }

        $lastNumber = intval(substr($latestQuote->quote_no, 2));
        return 'Q-' . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
    }

    public function store()
    {
        $this->validate();

        $quoteNo = $this->generateQuoteNumber();

        Quotation::create([
            'quote_no'       => $quoteNo,
            'quote_title'    => $this->quote_title,
            'quote_type'     => $this->quote_type,
            'quote_date'     => $this->quote_date,
            'quote_agencies' => $this->quote_agencies,
            'quote_pic'      => $this->quote_pic,
            'quote_status'   => $this->quote_status ?? 'Baharu',
        ]);

        // dd('inserted');

        $this->reset();
        session()->flash('message', 'Quotation created successfully.');
    }
 
        public function setQuotation(Quotation $quotation)
    {
        // dd($quotation);
        $this->quotation = $quotation;

        $this->quote_no = $quotation->quote_no;
        $this->quote_title = $quotation->quote_title;
        $this->quote_type = $quotation->quote_type;
        $this->quote_date = $quotation->quote_date;
        $this->quote_agencies = $quotation->quote_agencies;
        $this->quote_pic = $quotation->quote_pic;
        $this->quote_status = $quotation->quote_status;
        // dd($this->quote_no);
    }

    public function update()
    {
        $this->validate();

        $this->quotation->update(
            $this->only([
                'quote_no', 
                'quote_title', 
                'quote_type', 
                'quote_date', 
                'quote_agencies', 
                'quote_pic', 
                'quote_status'
            ]));
        session()->flash('message', 'Quotation updated successfully.');
    }
}

// Quotation::create($this->only([
        //     'quote_no', 
        //     'quote_title', 
        //     'quote_type', 
        //     'quote_date', 
        //     'quote_agencies', 
        //     'quote_pic', 
        //     'quote_status'
        // ]));