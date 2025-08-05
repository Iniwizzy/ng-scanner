<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductionLine;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductionLineController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Ambil semua data lini produksi, urutkan dari yang terbaru, dan paginasi 10 per halaman
        $lines = ProductionLine::latest()->paginate(10);
        return view('admin.lines.index', compact('lines'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.lines.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:production_lines,name',
            'description' => 'nullable|string',
        ]);

        // Buat data baru
        ProductionLine::create($validated);

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('admin.lines.index')->with('success', 'Production Line created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProductionLine $line)
    {
        // Tampilkan form edit dengan data yang sudah ada
        return view('admin.lines.edit', compact('line'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ProductionLine $line)
    {
        // Validasi input, pastikan nama unik tapi abaikan data saat ini
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('production_lines')->ignore($line->id)],
            'description' => 'nullable|string',
        ]);
        
        // Update data
        $line->update($validated);
        
        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('admin.lines.index')->with('success', 'Production Line updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProductionLine $line)
    {
        // Hapus data
        $line->delete();
        
        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('admin.lines.index')->with('success', 'Production Line deleted successfully.');
    }
}