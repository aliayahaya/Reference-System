<?php

namespace App\Http\Controllers;

use App\Models\Type;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;

class TypeController extends Controller
{
    public function index()
    {
        $userRole = Auth::user()->role;
        $types = Type::paginate(5);

        return view('type.index', compact('userRole', 'types'));
    }

    public function create()
    {
        return view('type.create');
    }

    public function store(Request $request)
    {
        // Validate form inputs
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:types,name',
            'template_file_path' => 'nullable|file|max:10240',
        ]);

        if ($request->hasFile('template_file_path')) {
            // store file in /storage/app/public/templates
            $file = $request->file('template_file_path');
            $path = $file->store('templates', 'public');
            $validated['template_file_path'] = $path;
            $validated['template_original_name'] = $file->getClientOriginalName();
        }

        // Save to database
        Type::create($validated);

        return redirect()->route('type.index')->with('success', 'Jenis Sebut Harga created successfully.');
    }

    public function download($id)
    {
         $type = Type::findOrFail($id);

        if (!$type->template_file_path || !Storage::disk('public')->exists($type->template_file_path)) {
            return back()->with('error', 'File not found.');
        }

        $downloadName = $type->template_original_name ?? basename($type->template_file_path);

        $filePath = Storage::disk('public')->path($type->template_file_path);
        return Response::download($filePath, $downloadName);
    }

    public function edit($id)
    {
        $type = Type::findOrFail($id);
        return view('type.edit', compact('type'));
    }

    public function update(Request $request, $id)
    {
        $type = Type::findOrFail($id);

        // Validate form inputs
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:types,name,' . $type->id,
            'template_file_path' => 'nullable|file|max:10240',
            'remove_file' => 'nullable|boolean',
        ]);

        // Handle manual file removal
        if ($request->filled('remove_file') && $request->remove_file == true) {
            if ($type->template_file_path && Storage::disk('public')->exists($type->template_file_path)) {
                Storage::disk('public')->delete($type->template_file_path);
            }

            $validated['template_file_path'] = null;
            $validated['template_original_name'] = null;
        }

        // Handle new file upload
        elseif ($request->hasFile('template_file_path')) {
            // Delete old file if exists
            if ($type->template_file_path && Storage::disk('public')->exists($type->template_file_path)) {
                Storage::disk('public')->delete($type->template_file_path);
            }

            $file = $request->file('template_file_path');
            $path = $file->store('templates', 'public');

            $validated['template_file_path'] = $path;
            $validated['template_original_name'] = $file->getClientOriginalName();
        }

        // Update record
        $type->update($validated);

        return redirect()->route('type.index')->with('success', 'Jenis Sebut Harga updated successfully.');
    }

    public function destroy($id)
    {
        $type = Type::findOrFail($id);

        if ($type->template_file_path && Storage::disk('public')->exists($type->template_file_path)) {
            Storage::disk('public')->delete($type->template_file_path);
        }

        $type->delete();

        return redirect()->route('type.index')->with('success', 'Rekod berjaya dipadam.');
    }

}