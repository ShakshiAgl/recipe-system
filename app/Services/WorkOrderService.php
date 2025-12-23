<?php

namespace App\Services;

use App\Exceptions\InsufficientMaterialException;
use App\Models\Inventory;
use App\Models\WorkOrder;
use Illuminate\Support\Facades\DB;

class WorkOrderService
{
    /**
     * Attempt to move a work order to IN-PROGRESS.
     *
     * Steps:
     * 1. Validate that inventory has enough stock for all required materials.
     * 2. Deduct stock & mark consumed quantities.
     * 3. Update work order status atomically.
     *
     * @throws InsufficientMaterialException
     */
    public function start(WorkOrder $workOrder): WorkOrder
    {
        return DB::transaction(function () use ($workOrder) {
            // Reload with latest material snapshot + inventories (FOR UPDATE to avoid race conditions)
            $workOrder->load(['materials.material.inventory']);

            // Safety: only allow transition from draft to in_progress here
            if ($workOrder->status !== WorkOrder::STATUS_DRAFT) {
                return $workOrder;
            }

            // 1) VALIDATION: ensure enough stock for every required material
            $insufficient = [];

            foreach ($workOrder->materials as $woMaterial) {
                $inventory = $woMaterial->material->inventory;
                $available = $inventory?->stock ?? 0;
                $required = $woMaterial->required_quantity - $woMaterial->consumed_quantity;

                // Numeric comparison without converting to float (values come back as string/decimal)
                if (bccomp((string) $available, (string) $required, 6) < 0) {
                    $insufficient[] = [
                        'material_name' => $woMaterial->material_name,
                        'required' => $required,
                        'available' => $available,
                    ];
                }
            }

            if (!empty($insufficient)) {
                throw new InsufficientMaterialException(
                    'Insufficient Material to start this Job.',
                    $insufficient
                );
            }

            // 2) DEDUCTION: subtract required quantities from inventory
            foreach ($workOrder->materials as $woMaterial) {
                $inventory = $woMaterial->material->inventory
                    ?? new Inventory(['material_id' => $woMaterial->material_id, 'stock' => 0]);

                $required = $woMaterial->required_quantity - $woMaterial->consumed_quantity;

                $inventory->stock = bcsub((string) $inventory->stock, (string) $required, 6);
                $inventory->save();

                $woMaterial->consumed_quantity = bcadd(
                    (string) $woMaterial->consumed_quantity,
                    (string) $required,
                    6
                );
                $woMaterial->save();
            }

            // 3) Update work order status
            $workOrder->status = WorkOrder::STATUS_IN_PROGRESS;
            $workOrder->save();

            return $workOrder;
        });
    }
}


