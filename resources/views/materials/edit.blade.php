@extends('layouts.app')

@section('content')
    <div class="container mx-auto py-6 px-4">
        <div class="max-w-xl bg-white shadow rounded-lg p-6">
            <h1 class="text-2xl font-semibold mb-4">Edit Material</h1>

            @if ($errors->any())
                <div class="mb-4 p-3 bg-red-100 text-red-800 rounded text-sm">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('materials.update', $material) }}">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Name</label>
                    <input type="text" name="name" value="{{ old('name', $material->name) }}"
                           class="w-full border rounded px-3 py-2 text-sm">
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Code</label>
                    <input type="text" name="code" value="{{ old('code', $material->code) }}"
                           class="w-full border rounded px-3 py-2 text-sm">
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Unit</label>
                    <input type="text" name="unit" value="{{ old('unit', $material->unit) }}"
                           class="w-full border rounded px-3 py-2 text-sm">
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium mb-1">Reorder Level (optional)</label>
                    <input type="number" step="0.000001" min="0" name="reorder_level"
                           value="{{ old('reorder_level', $material->reorder_level) }}"
                           class="w-full border rounded px-3 py-2 text-sm">
                </div>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('materials.index') }}"
                       class="px-4 py-2 border rounded text-gray-700 hover:bg-gray-50 text-sm">
                        Cancel
                    </a>
                    <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection



