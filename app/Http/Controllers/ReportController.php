<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Quotation;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $invoices = Invoice::paginate(5);
        $quotations = Quotation::paginate(5);

        return view('report.index', compact('invoices', 'quotations'));
    }
}
