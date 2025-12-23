<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    public function index()
    {
        $materials = Material::with('inventory')->orderBy('name')->paginate(20);

        return view('materials.index', compact('materials'));
    }

    public function create()
    {
        return view('materials.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:100', 'unique:materials,code'],
            'unit' => ['required', 'string', 'max:32'],
            'reorder_level' => ['nullable', 'numeric', 'min:0'],
        ]);

        Material::create([
            'name' => $validated['name'],
            'code' => $validated['code'],
            'unit' => $validated['unit'],
            'reorder_level' => $validated['reorder_level'] ?? 0,
        ]);

        return redirect()
            ->route('materials.index')
            ->with('status', 'Material created.');
    }

    public function edit(Material $material)
    {
        return view('materials.edit', compact('material'));
    }

    public function update(Request $request, Material $material)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:100', 'unique:materials,code,' . $material->id],
            'unit' => ['required', 'string', 'max:32'],
            'reorder_level' => ['nullable', 'numeric', 'min:0'],
        ]);

        $material->update([
            'name' => $validated['name'],
            'code' => $validated['code'],
            'unit' => $validated['unit'],
            'reorder_level' => $validated['reorder_level'] ?? 0,
        ]);

        return redirect()
            ->route('materials.index')
            ->with('status', 'Material updated.');
    }
}



