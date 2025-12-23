@extends('layouts.app')

@section('content')
    <div class="container mx-auto py-6 px-4">
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-2xl font-semibold">Materials</h1>
            <a href="{{ route('materials.create') }}"
               class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm">
                New Material
            </a>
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
                    <th class="px-4 py-2 text-left">Name</th>
                    <th class="px-4 py-2 text-left">Code</th>
                    <th class="px-4 py-2 text-left">Unit</th>
                    <th class="px-4 py-2 text-left">Stock</th>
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
                        <td class="px-4 py-2 space-x-2">
                            <a href="{{ route('materials.edit', $material) }}"
                               class="text-xs text-blue-600 hover:underline">
                                Edit
                            </a>
                            <a href="{{ route('inventory.edit', $material) }}"
                               class="text-xs text-emerald-600 hover:underline">
                                Set Stock
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-4 text-center text-gray-500">
                            No materials yet.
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



