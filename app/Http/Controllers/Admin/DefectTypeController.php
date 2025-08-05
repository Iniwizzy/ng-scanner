<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DefectType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DefectTypeController extends Controller
{
    public function index()
    {
        $defectTypes = DefectType::latest()->paginate(10);
        return view('admin.tipe.index', compact('defectTypes'));
    }

    public function create()
    {
        return view('admin.defect_types.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:defect_types,name',
            'description' => 'nullable|string',
            'default_cost' => 'required|numeric|min:0',
        ]);

        DefectType::create($validated);

        return redirect()->route('admin.tipe.index')->with('success', 'Defect Type created successfully.');
    }

    public function edit(DefectType $defectType)
    {
        return view('admin.tipe.edit', compact('defectType'));
    }

    public function update(Request $request, DefectType $defectType)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('defect_types')->ignore($defectType->id)],
            'description' => 'nullable|string',
            'default_cost' => 'required|numeric|min:0',
        ]);

        $defectType->update($validated);

        return redirect()->route('admin.tipe.index')->with('success', 'Defect Type updated successfully.');
    }

    public function destroy(DefectType $defectType)
    {
        $defectType->delete();

        return redirect()->route('admin.tipe.index')->with('success', 'Defect Type deleted successfully.');
    }
}