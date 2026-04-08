<?php

namespace App\Http\Controllers;

use App\Models\Agency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AgencyController extends Controller
{
    public function index()
    {
        $userRole = Auth::user()->role;

        $agencies = Agency::paginate(5);

        return view('agency.index', compact('userRole', 'agencies'));
    }

    public function create()
    {
        return view('agency.create');
    }

    public function store(Request $request)
    {
        // Validate form inputs
        $validated = $request->validate([
            'agency_name' => 'required|string|max:255|unique:agencies,agency_name',
            'agency_phone' => 'required|string|max:255',
        ]);

        // Create new agency
        Agency::create($validated);

        return redirect()->route('agency.index')->with('success', 'Agensi created successfully.');
    }

    public function edit($id)
    {
        $agency = Agency::findOrFail($id);
        return view('agency.edit', compact('agency'));
    }

    public function update(Request $request, $id)
    {
        $agency = Agency::findOrFail($id);

        // Validate form inputs
        $validated = $request->validate([
            'agency_name' => 'required|string|max:255|unique:agencies,agency_name,' . $agency->id,
            'agency_phone' => 'required|string|max:255',
        ]);

        // Update agency
        $agency->update($validated);

        return redirect()->route('agency.index')->with('success', 'Agensi updated successfully.');
    }

    public function destroy($id)
    {
        $agency = Agency::findOrFail($id);

        $agency->delete();

        return redirect()->route('agency.index')->with('success', 'Rekod berjaya dipadam.');
    }
}