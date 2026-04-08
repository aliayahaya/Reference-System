<?php

namespace App\Livewire\Reports;

use App\Models\Export;
use App\Models\Invoice;
use Barryvdh\Snappy\Facades\SnappyPdf;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class GenerateExportPdf extends Component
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

        $title = 'Invoices Report ' . $formattedFrom . ' to ' . $formattedTo;

        $invoices = Invoice::whereBetween('invoice_date', [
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
        //     SnappyPdf::loadView('pdf.examples.invoice-pdf', [
        //         'title' => $title,
        //         'invoices' => $invoices,
        //         'from_date' => $formattedFrom,
        //         'to_date' => $formattedTo,
        //     ])
        //         ->save(storage_path('app/private/' . $export->getFileDirectory() . '/' . $export->file_name), true);
        // } catch (\Exception $e) {
        //     // Log the error but don't fail - notification will still show
        //     //\Log::error('PDF generation error: ' . $e->getMessage());
        // }

        $fullPath = storage_path('app/private/' . $export->getFileDirectory() . '/' . $export->file_name);

        // ensure directory exists
        Storage::disk('local')->makeDirectory('private/' . $export->getFileDirectory());

        SnappyPdf::loadView('pdf.examples.invoice-pdf', [
            'title' => $title,
            'invoices' => $invoices,
            'from_date' => $formattedFrom,
            'to_date' => $formattedTo,
        ])
            ->setTemporaryFolder(storage_path('app/temp'))
            ->save($fullPath);

        Notification::make()
            ->title('Invoice PDF generated successfully!')
            ->success()
            ->persistent()
            ->body('Your invoice report "' . $title . '" has been generated. Please check the Export section to download it.')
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
        return view('livewire.reports.generate-export-pdf');
    }
}
