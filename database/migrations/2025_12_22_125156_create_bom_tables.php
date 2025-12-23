<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /**
         * Products: finished goods that consume materials.
         */
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('sku')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        /**
         * Materials: raw / semi-finished items kept in inventory.
         */
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->string('unit', 32); // e.g. meter, kg, piece
            // Use decimal for precise quantities (e.g. 1.55 meters of fabric)
            $table->decimal('reorder_level', 18, 6)->default(0);
            $table->timestamps();
        });

        /**
         * Recipes / Bill of Materials:
         * Defines how much of each material is required to produce ONE unit of a product.
         */
        Schema::create('product_material', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('material_id')->constrained()->cascadeOnDelete();
            // quantity required per ONE finished product unit
            $table->decimal('quantity', 18, 6);
            $table->timestamps();

            $table->unique(['product_id', 'material_id']);
        });

        /**
         * Inventory: current stock for each material.
         * If you later need per-location inventory, add a location_id here.
         */
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_id')->constrained()->cascadeOnDelete();
            $table->decimal('stock', 18, 6)->default(0);
            $table->timestamps();
        });

        /**
         * Work Orders: jobs that produce a quantity of a product.
         */
        Schema::create('work_orders', function (Blueprint $table) {
            $table->id();
            $table->string('number')->unique();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->decimal('quantity', 18, 6); // how many units of product to make
            $table->enum('status', ['draft', 'in_progress', 'completed', 'cancelled'])->default('draft');
            $table->timestamps();
        });

        /**
         * Snapshot of required materials for a given work order
         * This captures the recipe at the moment the WO is created.
         */
        Schema::create('work_order_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('material_id')->constrained()->cascadeOnDelete();
            $table->string('material_name');
            $table->string('unit', 32);
            // quantity required for the ENTIRE work order (product qty * recipe qty)
            $table->decimal('required_quantity', 18, 6);
            // quantity actually consumed (useful if partial starts/consumption are supported later)
            $table->decimal('consumed_quantity', 18, 6)->default(0);
            $table->timestamps();

            $table->unique(['work_order_id', 'material_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_order_materials');
        Schema::dropIfExists('work_orders');
        Schema::dropIfExists('inventories');
        Schema::dropIfExists('product_material');
        Schema::dropIfExists('materials');
        Schema::dropIfExists('products');
    }
};
