<?php

namespace App\Http\Controllers;

use App\Models\Agency;
use App\Models\Invoice;
use App\Models\Quotation;
use App\Models\Type;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Everyone sees total statistics
        $quotationCount = Quotation::count();
        $invoiceCount = Invoice::count();
        $agencyCount = Agency::count();

        // Recent records (same for everyone)
        $recentQuotations = Quotation::latest()->take(5)->get();
        $recentInvoices = Invoice::latest()->take(5)->get();

        // Admin-only extras (optional)
        $userCount = User::count();
        $typeCount = Type::count();

        return view('dashboard', compact(
            'quotationCount',
            'invoiceCount',
            'agencyCount',
            'recentQuotations',
            'recentInvoices',
            'userCount',
            'typeCount'
        ));
    }
}
