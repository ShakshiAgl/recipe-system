<?php

namespace App\Http\Controllers;

use App\Exceptions\InsufficientMaterialException;
use App\Models\Material;
use App\Models\Product;
use App\Models\WorkOrder;
use App\Models\WorkOrderMaterial;
use App\Services\WorkOrderService;
use Illuminate\Http\Request;

class WorkOrderController extends Controller
{
    public function index()
    {
        $workOrders = WorkOrder::with('product')->latest()->paginate(20);

        return view('work_orders.index', compact('workOrders'));
    }

    public function create()
    {
        $products = Product::all();
        $materials = Material::with('inventory')->get();

        return view('work_orders.create', compact('products', 'materials'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'number' => ['required', 'string', 'max:255', 'unique:work_orders,number'],
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'numeric', 'min:0.000001'],
            'materials' => ['array'],
            'materials.*.material_id' => ['required_with:materials', 'exists:materials,id'],
            'materials.*.required_quantity' => ['required_with:materials', 'numeric', 'min:0'],
        ]);

        $workOrder = WorkOrder::create([
            'number' => $validated['number'],
            'product_id' => $validated['product_id'],
            'quantity' => $validated['quantity'],
            'status' => WorkOrder::STATUS_DRAFT,
        ]);

        // Snapshot required materials
        $materialsInput = $validated['materials'] ?? [];

        foreach ($materialsInput as $item) {
            $material = Material::findOrFail($item['material_id']);

            WorkOrderMaterial::create([
                'work_order_id' => $workOrder->id,
                'material_id' => $material->id,
                'material_name' => $material->name,
                'unit' => $material->unit,
                'required_quantity' => $item['required_quantity'],
                'consumed_quantity' => 0,
            ]);
        }

        return redirect()
            ->route('work-orders.index')
            ->with('status', 'Work Order created.');
    }

    /**
     * Attempt to start the work order (move to IN-PROGRESS).
     * Runs the validation and deduction engine.
     */
    public function start(WorkOrder $workOrder, WorkOrderService $service)
    {
        try {
            $service->start($workOrder);

            return redirect()
                ->route('work-orders.index')
                ->with('status', 'Work Order started successfully.');
        } catch (InsufficientMaterialException $e) {
            return back()
                ->withErrors(['materials' => $e->getMessage()])
                ->with('insufficient_materials', $e->getDetails());
        }
    }

    /**
     * (Optional) AJAX endpoint to check if there is enough material
     * before the user submits the form.
     */
    public function checkMaterials(Request $request)
    {
        $request->validate([
            'materials' => ['required', 'array'],
            'materials.*.material_id' => ['required', 'exists:materials,id'],
            'materials.*.required_quantity' => ['required', 'numeric', 'min:0'],
        ]);

        $results = [];
        $ok = true;

        foreach ($request->input('materials') as $item) {
            $material = Material::with('inventory')->findOrFail($item['material_id']);
            $required = (string) $item['required_quantity'];
            $available = (string) ($material->inventory->stock ?? 0);

            $isEnough = bccomp($available, $required, 6) >= 0;
            if (!$isEnough) {
                $ok = false;
            }

            $results[] = [
                'material_id' => $material->id,
                'material_name' => $material->name,
                'required' => $required,
                'available' => $available,
                'enough' => $isEnough,
            ];
        }

        return response()->json([
            'ok' => $ok,
            'materials' => $results,
        ]);
    }

    /**
     * Return the recipe (BOM) for a given product and work order quantity.
     * Uses the product_material pivot quantities and multiplies by the
     * requested work order quantity.
     */
    public function recipeForProduct(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'numeric', 'min:0.000001'],
        ]);

        $product = Product::with(['materials.inventory'])->findOrFail($validated['product_id']);
        $qty = (string) $validated['quantity'];

        $materials = [];

        foreach ($product->materials as $material) {
            $perUnit = (string) $material->pivot->quantity; // quantity per 1 unit of product
            $required = bcmul($qty, $perUnit, 6);
            $available = (string) ($material->inventory->stock ?? 0);

            $materials[] = [
                'material_id' => $material->id,
                'material_name' => $material->name,
                'unit' => $material->unit,
                'per_unit_quantity' => $perUnit,
                'required_quantity' => $required,
                'available' => $available,
            ];
        }

        return response()->json([
            'product_id' => $product->id,
            'quantity' => $qty,
            'materials' => $materials,
        ]);
    }
}


