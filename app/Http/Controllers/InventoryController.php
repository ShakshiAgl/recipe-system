<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Material;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    /**
    * Show all materials with their current stock.
    */
    public function index()
    {
        $materials = Material::with('inventory')->orderBy('name')->paginate(20);

        return view('inventory.index', compact('materials'));
    }

    /**
    * Show form to set / adjust stock for a single material.
    */
    public function edit(Material $material)
    {
        $material->load('inventory');

        return view('inventory.edit', compact('material'));
    }

    /**
    * Update stock for a material (set absolute value).
    */
    public function update(Request $request, Material $material)
    {
        $validated = $request->validate([
            'stock' => ['required', 'numeric', 'min:0'],
        ]);

        Inventory::updateOrCreate(
            ['material_id' => $material->id],
            ['stock' => $validated['stock']]
        );

        return redirect()
            ->route('inventory.index')
            ->with('status', 'Stock updated.');
    }
}



