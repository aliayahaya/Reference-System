<?php

namespace App\Http\Controllers;

use App\Models\Type;
use App\Models\Agency;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\Snappy\Facades\SnappyPdf;


class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::paginate(5);

        return view('invoice.index', compact('invoices'));
    }

    public function create()
    {
        $types = Type::all(); // Fetch all types from DB
        $agencies = Agency::all(); // Fetch all agencies from DB

        return view('invoice.create', compact('types', 'agencies'));
    }

    public function store(Request $request)
{
    // Validate form inputs
        $validated = $request->validate([
            'invoice_no' => 'required|string|max:255|unique:invoices,invoice_no',
            'invoice_title' => 'required|string|max:255',
            'invoice_type' => 'required|string|max:100',
            'invoice_date' => 'required|date',
            'invoice_agencies' => 'required|string|max:255',
            'created_by' => 'nullable|exists:users,id',
        ]);

        // Add default status here
        $validated['invoice_status'] = 'Baharu';

        // Save to database
        Invoice::create($validated);

        return redirect()->route('invoice.index')->with('success', 'Invoice created successfully.');
    }

    public function edit($id)
    {
        $invoice = Invoice::findOrFail($id);
        $types = Type::all(); 
        $agencies = Agency::all(); 

        return view('invoice.edit', compact('invoice', 'types', 'agencies'));
    }

    public function update(Request $request, $id)
    {
        $invoice = Invoice::findOrFail($id);

        // Validate form inputs
        $validated = $request->validate([
            'invoice_title' => 'required|string|max:255',
            'invoice_type' => 'required|string|max:100',
            'invoice_date' => 'required|date',
            'invoice_agencies' => 'required|string|max:255',
            'invoice_status' => 'required|string|in:Baharu,Telah dihantar',
        ]);

        // Update the invoice
        $invoice->update($validated);

        return redirect()->route('invoice.index')->with('success', 'Invoice updated successfully.');
    }

    public function destroy($id)
    {
        $invoice = Invoice::findOrFail($id);

        $title = $invoice->invoice_title;
        $invoice->delete();

        return redirect()->route('invoice.index')->with('success', 'Rekod berjaya dipadam.');
    }

    public function exportPdf()
    {
        // $from = request()->query('from');
        // $to = request()->query('to');

        // $invoices = Invoice::whereBetween('invoice_date', [$from, $to])->get();

        // $pdf = SnappyPdf::loadView('pdf.examples.example-pdf', [
        //     'invoices' => $invoices,
        //     'from' => $from,
        //     'to' => $to,
        // ]);

        // $fileName = 'invoice_report_' . now()->format('Ymd_His') . '.pdf';

        // return $pdf->download($fileName);
    }



}
