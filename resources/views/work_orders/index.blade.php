@extends('layouts.app')

@section('content')
    <div class="container mx-auto py-6">
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-2xl font-semibold">Work Orders</h1>
            <a href="{{ route('work-orders.create') }}"
               class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                New Work Order
            </a>
        </div>

        @if (session('status'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->has('materials'))
            <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
                {{ $errors->first('materials') }}
            </div>
        @endif

        <div class="overflow-x-auto bg-white shadow rounded">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 text-left">Number</th>
                    <th class="px-4 py-2 text-left">Product</th>
                    <th class="px-4 py-2 text-left">Quantity</th>
                    <th class="px-4 py-2 text-left">Status</th>
                    <th class="px-4 py-2 text-left">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($workOrders as $wo)
                    <tr class="border-t">
                        <td class="px-4 py-2">{{ $wo->number }}</td>
                        <td class="px-4 py-2">{{ $wo->product->name ?? '-' }}</td>
                        <td class="px-4 py-2">{{ $wo->quantity }}</td>
                        <td class="px-4 py-2 capitalize">{{ str_replace('_', ' ', $wo->status) }}</td>
                        <td class="px-4 py-2">
                            @if ($wo->status === \App\Models\WorkOrder::STATUS_DRAFT)
                                <form method="POST" action="{{ route('work-orders.start', $wo) }}"
                                      onsubmit="return confirm('Start this work order?');">
                                    @csrf
                                    <button type="submit"
                                            class="px-3 py-1 bg-emerald-600 text-white rounded hover:bg-emerald-700">
                                        Start
                                    </button>
                                </form>
                            @else
                                <span class="text-gray-500 text-xs">No actions</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="px-4 py-3 text-center text-gray-500" colspan="5">
                            No work orders yet.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $workOrders->links() }}
        </div>

        @if (session('insufficient_materials'))
            <div class="mt-4 p-3 bg-red-50 text-red-800 rounded">
                <h2 class="font-semibold mb-2">Material details</h2>
                <ul class="list-disc pl-5 text-sm">
                    @foreach (session('insufficient_materials') as $item)
                        <li>
                            {{ $item['material_name'] }}:
                            required {{ $item['required'] }},
                            available {{ $item['available'] }}
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
@endsection


