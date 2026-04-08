<?php

namespace App\Livewire\Reports;

use App\Models\Export;
use App\Models\Quotation;
use Barryvdh\Snappy\Facades\SnappyPdf;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class GenerateQuotationPdf extends Component
{
    public $from_date = '';
    public $to_date = '';

    public function generatePdf(): void
    {
        $validated = $this->validate([
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
        ]);

        $formattedFrom = Carbon::parse($this->from_date)->format('d/m/Y');
        $formattedTo   = Carbon::parse($this->to_date)->format('d/m/Y');

        $title = 'Quotation Report ' . $formattedFrom . ' to ' . $formattedTo ;

        $quotations = Quotation::whereBetween('quote_date', [
            $this->from_date,
            $this->to_date
        ])->get();

        $export = Export::create([
            'completed_at' => now(),
            'file_name' => $title . '.pdf',
            'file_disk' => 'local',
            'user_id' => Auth::id(),
            'exporter' => '',
            'processed_rows' => 0,
            'total_rows' => 0,
            'successful_rows' => 0,
        ]);

        // Storage::makeDirectory($export->getFileDirectory());

        // try {
        //     SnappyPdf::loadView('pdf.examples.quotation-pdf', [
        //         'title' => $title,
        //         'quotations' => $quotations,
        //         'from_date' => $formattedFrom,
        //         'to_date' => $formattedTo ,
        //     ])
        //         ->save(storage_path('app/private/' . $export->getFileDirectory() . '/' . $export->file_name), true);
        // } catch (\Exception $e) {
        //     // Log the error but don't fail - notification will still show
        //     \Log::error('PDF generation error: ' . $e->getMessage());
        // }

        $fullPath = storage_path('app/private/' . $export->getFileDirectory() . '/' . $export->file_name);

        // ensure directory exists
        Storage::disk('local')->makeDirectory('private/' . $export->getFileDirectory());

        SnappyPdf::loadView('pdf.examples.quotation-pdf', [
            'title' => $title,
            'quotations' => $quotations,
            'from_date' => $formattedFrom,
            'to_date' => $formattedTo,
        ])
            ->setTemporaryFolder(storage_path('app/temp'))
            ->save($fullPath);

        Notification::make()
            ->title('PDF generated successfully!')
            ->success()
            ->persistent()
            ->body('Your report "' . $title . '" has been generated. Please check the Export section to download it.')
            ->actions([
                Action::make('view')
                    ->button()
                    ->url(route('export.index', $export)),
            ])
            ->send();

        $this->reset();
    }

    public function render()
    {
        return view('livewire.reports.generate-quotation-pdf');
    }
}
