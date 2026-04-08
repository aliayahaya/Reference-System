<?php

namespace App\Http\Controllers;

use App\Models\Type;
use App\Models\Agency;
use App\Models\Quotation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Carbon\Carbon;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Facades\Auth;


class QuotationController extends Controller
{
    public function index()
    {
        $types = Type::all(); // Fetch all types from DB
        $quotations = Quotation::paginate(5);
        return view('quotation.index', compact('quotations', 'types'));
    }

    public function create()
    {
        $types = Type::all(); // Fetch all types from DB
        $agencies = Agency::all(); // Fetch all agencies from DB

        // Generate the next quotation number
        $latestQuote = Quotation::orderBy('id', 'desc')->first();

        if (!$latestQuote) {
            $nextQuoteNo = 'Q-0001';
        } else {
            $lastNumber = intval(substr($latestQuote->quote_no, 2));
            $nextQuoteNo = 'Q-' . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        }

        return view('quotation.create', compact('nextQuoteNo', 'types', 'agencies'));
    }

    public function store(Request $request)
    {
        // Generate the quotation number again before saving
        $latestQuote = Quotation::orderBy('id', 'desc')->first();

        $validated['quote_date'] = Carbon::createFromFormat('d-m-Y', $request->quote_date)->format('Y-m-d');

        if (!$latestQuote) {
            $quoteNo = 'Q-0001';
        } else {
            $lastNumber = intval(substr($latestQuote->quote_no, 2));
            $quoteNo = 'Q-' . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        }

        // Validate form inputs
        $validated = $request->validate([
            'quote_title' => 'required|string|max:255',
            'quote_type' => 'required|string|max:100',
            'quote_date' => 'required|date',
            'quote_agencies' => 'required|string|max:255',
            'quote_pic' => 'required|string|max:255',
            'created_by' => 'nullable|exists:users,id',
        ]);

        // Create the new quotation
        Quotation::create(array_merge($validated, [
            'quote_no' => $quoteNo,
            'quote_status' => 'Baharu', // default status
        ]));


        return redirect()->route('quotation.index')->with('success', 'Quotation created successfully.');
    }

    public function edit(int $id)
    {
        $quotation = Quotation::findOrFail($id);
        $types = Type::all(); // Fetch all types from DB
        $agencies = Agency::all(); // Fetch all agencies from DB

        return view('quotation.edit', ['quotation' => $quotation, 'types' => $types, 'agencies' => $agencies]);
    }

    public function update(Request $request, int $id)
    {
        $quotation = Quotation::find($id);

        if (!$quotation) {
            return redirect()->route('quotation.index')->with('error', 'Quotation not found.');
        }

        // Validate form inputs
        $validated = $request->validate([
            'quote_title' => 'required|string|max:255',
            'quote_type' => 'required|string|max:100',
            'quote_date' => 'required|date',
            'quote_agencies' => 'required|string|max:255',
            'quote_pic' => 'required|string|max:255',
            'quote_status' => 'required|string|max:50',
        ]);


        return redirect()->route('quotation.index')->with('success', 'Quotation updated successfully.');
    }


    public function downloadTemplate($id)
    {
        $quotation = Quotation::findOrFail($id);

        // Find the related type/agency by quotation type
        $type = Type::where('name', $quotation->quote_type)->first();
        $agency = Agency::where('agency_name', $quotation->quote_agencies)->first();

        if (!$type || !$type->template_file_path) {
            return back()->with('error', 'Template tidak dijumpai untuk jenis sebut harga ini.');
        }

        $templatePath = Storage::disk('public')->path($type->template_file_path);

        if (!file_exists($templatePath)) {
        return back()->with('error', 'Template file missing at: ' . $templatePath);
    }


        // Load and fill Excel template
        $spreadsheet = IOFactory::load($templatePath);
        $sheet = $spreadsheet->getActiveSheet();

        // Example placeholders
        $sheet->setCellValue('E4', $quotation->quote_no);
        $sheet->setCellValue('D6', $quotation->quote_no);
        $sheet->setCellValue('B13', $quotation->quote_no);
        $sheet->setCellValue('B10', $quotation->quote_title);
        $sheet->setCellValue('B6', $quotation->quote_agencies);
        $sheet->setCellValue('D8', Carbon::parse($quotation->quote_date)->format('d/m/Y'));
        $sheet->setCellValue('A13', Carbon::parse($quotation->quote_date)->format('d/m/Y'));
        $sheet->setCellValue('B7', $quotation->quote_pic);
        $sheet->setCellValue('B8', $agency->agency_phone);

        // Save temporary file
        $tempFile = tempnam(sys_get_temp_dir(), 'quote_') . '.xlsx';
        $writer = new Xlsx($spreadsheet);
        $writer->save($tempFile);

        // Return download response
        return response()->download($tempFile, $quotation->quote_no . '_template.xlsx')
                        ->deleteFileAfterSend(true);
    }

    public function destroy($id)
    {
        $quotation = Quotation::findOrFail($id);

        $title = $quotation->quote_title;
        $quotation->delete();

        // Activity::create([
        //     'action' => 'Padam sebut harga: ' . $title,
        //     'user_id' => Auth::id(),
        //     'user_name' => Auth::user()->name ?? null,
        //     'user_role' => Auth::user()->role ?? null,
        // ]);

        return redirect()->route('quotation.index')->with('success', 'Rekod berjaya dipadam.');
    }

}
