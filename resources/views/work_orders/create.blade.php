@extends('layouts.app')

@section('content')
    <div class="container mx-auto py-6">
        <h1 class="text-2xl font-semibold mb-4">Create Work Order</h1>

        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-100 text-red-800 rounded text-sm">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('work-orders.store') }}" id="work-order-form">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-sm font-medium mb-1">Work Order Number</label>
                    <input type="text" name="number" value="{{ old('number') }}"
                           class="w-full border rounded px-3 py-2">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Product</label>
                    <select name="product_id" id="product-select" class="w-full border rounded px-3 py-2">
                        <option value="">-- Select --</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" @selected(old('product_id') == $product->id)>
                                {{ $product->name }} ({{ $product->sku }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Quantity to Produce</label>
                    <input type="number" step="0.000001" min="0.000001"
                           name="quantity" id="quantity-input"
                           value="{{ old('quantity', 1) }}"
                           class="w-full border rounded px-3 py-2">
                </div>
            </div>

            <div class="mb-4">
                <h2 class="text-lg font-semibold mb-2">Materials (Recipe)</h2>
                <p class="text-xs text-gray-600 mb-2">
                    Select materials from inventory and enter the total required quantity for this job.
                    When you choose a product and quantity, the recipe (BOM) will auto-fill.
                </p>

                <table class="min-w-full text-sm border bg-white" id="materials-table">
                    <thead class="bg-gray-100">
                    <tr>
                        <th class="px-3 py-2 text-left">Material</th>
                        <th class="px-3 py-2 text-left">Available</th>
                        <th class="px-3 py-2 text-left">Required</th>
                        <th class="px-3 py-2 text-left">Unit</th>
                        <th class="px-3 py-2"></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($materials as $idx => $material)
                        <tr class="border-t material-row">
                            <td class="px-3 py-2">
                                <input type="hidden" name="materials[{{ $idx }}][material_id]"
                                       value="{{ $material->id }}">
                                {{ $material->name }}
                            </td>
                            <td class="px-3 py-2">
                                {{ $material->inventory->stock ?? 0 }}
                            </td>
                            <td class="px-3 py-2">
                                <input type="number" step="0.000001" min="0"
                                       name="materials[{{ $idx }}][required_quantity]"
                                       class="w-28 border rounded px-2 py-1 required-input">
                            </td>
                            <td class="px-3 py-2">
                                {{ $material->unit }}
                            </td>
                            <td class="px-3 py-2 text-xs text-gray-500 status-cell">
                                <!-- filled by JS check -->
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

                <div id="materials-warning" class="mt-3 hidden p-3 bg-red-100 text-red-800 rounded text-sm"></div>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('work-orders.index') }}"
                   class="px-4 py-2 border rounded text-gray-700 hover:bg-gray-50">
                    Cancel
                </a>
                <button type="button" id="check-materials-btn"
                        class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
                    Check Material Availability
                </button>
                <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    Save Work Order
                </button>
            </div>
        </form>
    </div>

    <script>
        function collectMaterialsFromTable() {
            const rows = document.querySelectorAll('#materials-table .material-row');
            const materials = [];

            rows.forEach(function (row) {
                const idInput = row.querySelector('input[name*="[material_id]"]');
                const qtyInput = row.querySelector('.required-input');
                const qty = qtyInput.value;

                // Consider any non-empty value so the user doesn't get blocked
                // by the "enter at least one" message when fields are filled.
                if (qty !== '') {
                    materials.push({
                        material_id: idInput.value,
                        required_quantity: qty
                    });
                }
            });

            return materials;
        }

        document.getElementById('check-materials-btn').addEventListener('click', function () {
            const materials = collectMaterialsFromTable();

            if (materials.length === 0) {
                alert('Enter at least one required quantity to check.');
                return;
            }

            fetch('{{ route('work-orders.check-materials') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({materials})
            })
                .then(response => response.json())
                .then(data => {
                    const warning = document.getElementById('materials-warning');
                    document.querySelectorAll('#materials-table .status-cell').forEach(cell => {
                        cell.textContent = '';
                        cell.classList.remove('text-red-700', 'text-emerald-700');
                    });

                    if (!data.ok) {
                        warning.classList.remove('hidden');
                        warning.textContent = 'Insufficient Material to start this Job. Please adjust quantities.';
                    } else {
                        warning.classList.add('hidden');
                        warning.textContent = '';
                    }

                    data.materials.forEach(item => {
                        const row = document.querySelector(
                            '#materials-table .material-row input[value="' + item.material_id + '"]'
                        )?.closest('.material-row');

                        if (!row) return;

                        const cell = row.querySelector('.status-cell');
                        if (item.enough) {
                            cell.textContent = 'OK';
                            cell.classList.add('text-emerald-700');
                        } else {
                            cell.textContent = 'Insufficient (avail ' + item.available + ')';
                            cell.classList.add('text-red-700');
                        }
                    });
                })
                .catch(() => {
                    alert('Unable to check materials right now.');
                });
        });

        // Auto-fill recipe (BOM) based on selected product and quantity
        function autoFillRecipe() {
            const productId = document.getElementById('product-select').value;
            const qtyInput = document.getElementById('quantity-input');
            const qty = qtyInput.value;

            if (!productId || !qty || parseFloat(qty) <= 0) {
                return;
            }

            fetch('{{ route('work-orders.product-recipe') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: qty
                })
            })
                .then(response => response.json())
                .then(data => {
                    // Clear any previous status messages
                    document.querySelectorAll('#materials-table .status-cell').forEach(cell => {
                        cell.textContent = '';
                        cell.classList.remove('text-red-700', 'text-emerald-700');
                    });

                    // Reset required quantities
                    document.querySelectorAll('#materials-table .required-input').forEach(input => {
                        input.value = '';
                    });

                    data.materials.forEach(item => {
                        const row = document.querySelector(
                            '#materials-table .material-row input[value="' + item.material_id + '"]'
                        )?.closest('.material-row');

                        if (!row) return;

                        const qtyInput = row.querySelector('.required-input');
                        qtyInput.value = item.required_quantity;
                    });
                })
                .catch(() => {
                    // Silently ignore errors; user can still enter quantities manually
                });
        }

        document.getElementById('product-select').addEventListener('change', autoFillRecipe);
        document.getElementById('quantity-input').addEventListener('input', function () {
            // Small delay to avoid firing too often while typing
            clearTimeout(window.__bomQtyTimeout);
            window.__bomQtyTimeout = setTimeout(autoFillRecipe, 300);
        });
    </script>
@endsection


