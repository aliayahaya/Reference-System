<?php

namespace App\Http\Controllers;

use App\Models\Export;


class ExporterController extends Controller
{
    public function index()
    {
        $exports = Export::paginate(5);

        return view('export.index', compact('exports'));
    }

}
