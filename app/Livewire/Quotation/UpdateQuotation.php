<?php

namespace App\Livewire\Quotation;

use App\Models\Type;
use App\Models\Agency;
use Livewire\Component;
use App\Models\Quotation;
use Filament\Notifications\Notification;
use App\Livewire\Quotation\Forms\QuotationForm;

class UpdateQuotation extends Component
{
    public QuotationForm $form;

    public function mount(Quotation $quotation)
    {
        $this->form = new QuotationForm($this, 'form');

        $this->form->setQuotation($quotation);

        // dd($this->form->);
    }

    public function save()
    {
        $this->form->validate();

        $this->form->update();

        // $this->dispatch('flash-message', message: 'Quotation updated successfully.');

        // session()->flash('message', 'Quotation updated successfully.');

        Notification::make()
            ->title('Quotation updated successfully.')
            ->success()
            ->duration(3000)
            ->send();

        return $this->redirectRoute('quotation.index');
    }

    public function render()
    {
        return view('livewire.quotation.update-quotation', [
        'quotation' => Quotation::all(),
        'agencies' => Agency::all(),
        'types' => Type::all(),
    ]);
    }
}
