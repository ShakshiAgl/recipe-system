@extends('layouts.app')

@section('content')
    <div class="container mx-auto py-6 px-4">
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-2xl font-semibold">Inventory</h1>
            <p class="text-sm text-gray-500">
                Stock per material (deducts automatically when work orders start).
            </p>
        </div>

        @if (session('status'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded text-sm">
                {{ session('status') }}
            </div>
        @endif

        <div class="overflow-x-auto bg-white shadow rounded">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 text-left">Material</th>
                    <th class="px-4 py-2 text-left">Code</th>
                    <th class="px-4 py-2 text-left">Unit</th>
                    <th class="px-4 py-2 text-left">Current Stock</th>
                    <th class="px-4 py-2 text-left">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($materials as $material)
                    <tr class="border-t">
                        <td class="px-4 py-2">{{ $material->name }}</td>
                        <td class="px-4 py-2">{{ $material->code }}</td>
                        <td class="px-4 py-2">{{ $material->unit }}</td>
                        <td class="px-4 py-2">
                            {{ optional($material->inventory)->stock ?? '0.000000' }}
                        </td>
                        <td class="px-4 py-2">
                            <a href="{{ route('inventory.edit', $material) }}"
                               class="text-xs text-blue-600 hover:underline">
                                Set Stock
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-4 text-center text-gray-500">
                            No materials yet. Create some in the Materials section.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $materials->links() }}
        </div>
    </div>
@endsection



