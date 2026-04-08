<?php

use App\Models\Export;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Route;
use Barryvdh\Snappy\Facades\SnappyPdf;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\TypeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\AgencyController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ExporterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\QuotationController;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');
Route::get('/quotation', [QuotationController::class, 'index'])->name('quotation.index');
Route::get('/quotation/create', [QuotationController::class, 'create'])->name('quotation.create');
Route::post('/quotation', [QuotationController::class, 'store'])->name('quotation.store');
Route::get('/quotation/edit/{id}', [QuotationController::class, 'edit'])->name('quotation.edit');
Route::put('/quotation/update/{id}', [QuotationController::class, 'update'])->name('quotation.update');
Route::delete('/quotation/{id}', [QuotationController::class, 'destroy'])->name('quotation.destroy');
Route::get('/quotation/{id}/download-template', [QuotationController::class, 'downloadTemplate'])->name('quotation.downloadTemplate');

Route::get('/invoice', [InvoiceController::class, 'index'])->name('invoice.index');
Route::get('/invoice/create', [InvoiceController::class, 'create'])->name('invoice.create');
Route::post('/invoice', [InvoiceController::class, 'store'])->name('invoice.store');
Route::get('/invoice/edit/{id}', [InvoiceController::class, 'edit'])->name('invoice.edit');
Route::put('/invoice/update/{id}', [InvoiceController::class, 'update'])->name('invoice.update');
Route::delete('/invoice/{id}', [InvoiceController::class, 'destroy'])->name('invoice.destroy');
Route::get('/invoice/export-pdf', [InvoiceController::class, 'exportPdf'])->name('invoice.export.pdf');

Route::get('/export', [ExporterController::class, 'index'])->name('export.index');

Route::get('/exports/{export}/download', function (Export $export) {
    $disk = $export->file_disk ?? 'local';
    $path = $export->getFileDirectory() . DIRECTORY_SEPARATOR . $export->file_name;

    // optional: ensure file has extension (fix for missing .xlsx/.csv)
    if (! Str::contains($export->file_name, '.')) {
        $path .= '.xlsx'; 
    }

    if (! Storage::disk($disk)->exists($path)) {
        abort(404, "File not found at {$path}");
    }

    return response()->download(Storage::disk($disk)->path($path));
})->name('exports.download');
Route::get('/report', [ReportController::class, 'index'])->name('report.index');

Route::get('/test-pdf', function () {
    return SnappyPdf::loadView('pdf.examples.invoice-pdf', [
        'title' => 'Test PDF',
        'invoices' => \App\Models\Invoice::limit(1)->get(),
        'from_date' => '01/01/2024',
        'to_date' => '31/12/2024',
    ])->download('test.pdf');
});

Route::get('/test-write', function () {
    $path = storage_path('app/temp/test.txt');
    try {
        file_put_contents($path, "Hello PDF temp folder!");
        return 'Writable!';
    } catch (\Exception $e) {
        return 'Not writable: ' . $e->getMessage();
    }
});

Route::get('/zip-test', function () {
    return class_exists('ZipArchive') ? 'Zip enabled' : 'Zip NOT enabled';
});


// Admin-only
Route::middleware(['auth', 'isAdmin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/type', [TypeController::class, 'index'])->name('type.index');
    Route::get('/type/create', [TypeController::class, 'create'])->name('type.create');
    Route::post('/type', [TypeController::class, 'store'])->name('type.store');
    Route::get('/type/{id}/download', [TypeController::class, 'download'])->name('type.download');
    Route::get('/type/edit/{id}', [TypeController::class, 'edit'])->name('type.edit');
    Route::put('/type/update/{id}', [TypeController::class, 'update'])->name('type.update');
    Route::delete('/type/{id}', [TypeController::class, 'destroy'])->name('type.destroy');
    Route::get('/agency', [AgencyController::class, 'index'])->name('agency.index');
    Route::get('/agency/create', [AgencyController::class, 'create'])->name('agency.create');
    Route::post('/agency', [AgencyController::class, 'store'])->name('agency.store');
    Route::get('/agency/edit/{id}', [AgencyController::class, 'edit'])->name('agency.edit');
    Route::put('/agency/update/{id}', [AgencyController::class, 'update'])->name('agency.update');
    Route::delete('/agency/{id}', [AgencyController::class, 'destroy'])->name('agency.destroy');
    Route::get('/user', [UsersController::class, 'index'])->name('user.index');
    Route::get('/user/edit/{id}', [UsersController::class, 'edit'])->name('user.edit');
    Route::put('/user/update/{id}', [UsersController::class, 'update'])->name('user.update');
    Route::delete('/user/{id}', [UsersController::class, 'destroy'])->name('user.destroy');
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


require __DIR__ . '/auth.php';
