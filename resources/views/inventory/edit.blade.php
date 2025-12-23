@extends('layouts.app')

@section('content')
    <div class="container mx-auto py-6 px-4">
        <div class="max-w-xl bg-white shadow rounded-lg p-6">
            <h1 class="text-2xl font-semibold mb-4">
                Set Stock &mdash; {{ $material->name }} ({{ $material->code }})
            </h1>

            @if ($errors->any())
                <div class="mb-4 p-3 bg-red-100 text-red-800 rounded text-sm">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('inventory.update', $material) }}">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">
                        Current Stock ({{ $material->unit }})
                    </label>
                    <input type="number" step="0.000001" min="0" name="stock"
                           value="{{ old('stock', optional($material->inventory)->stock ?? '0.000000') }}"
                           class="w-full border rounded px-3 py-2 text-sm">
                    <p class="text-xs text-gray-500 mt-1">
                        This sets the absolute stock value for this material. It will still be
                        reduced automatically when work orders are started.
                    </p>
                </div>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('inventory.index') }}"
                       class="px-4 py-2 border rounded text-gray-700 hover:bg-gray-50 text-sm">
                        Cancel
                    </a>
                    <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm">
                        Save Stock
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection



