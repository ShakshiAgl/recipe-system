@extends('layouts.app')

@section('content')
    <div class="container mx-auto py-10 px-4">
        <div class="flex flex-col lg:flex-row gap-8">
            {{-- Left side: hero / description --}}
            <div class="lg:w-1/2 space-y-4">
                <p class="text-sm uppercase tracking-wide text-blue-600 font-semibold">
                    Production Control
                </p>
                <h1 class="text-4xl font-extrabold text-gray-900 leading-tight">
                    Recipe (BOM) &amp; Work Order
                    <span class="text-blue-600">Control Center</span>
                </h1>
                <p class="text-gray-600 text-base">
                    Plan production, check material availability in real time, and automatically
                    deduct inventory the moment a job starts. Everything is tied to your products,
                    recipes, and material stock.
                </p>

                <div class="flex flex-wrap gap-3 pt-2">
                    <a href="{{ route('work-orders.index') }}"
                       class="px-5 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-lg shadow hover:bg-blue-700">
                        Open Work Orders
                    </a>
                </div>

                <div class="mt-4 grid grid-cols-2 gap-4 text-sm text-gray-600">
                    <div class="bg-white shadow-sm rounded-lg p-3 border border-gray-100">
                        <p class="font-semibold text-gray-800 mb-1">Live stock check</p>
                        <p>Know immediately if you have enough material before creating a job.</p>
                    </div>
                    <div class="bg-white shadow-sm rounded-lg p-3 border border-gray-100">
                        <p class="font-semibold text-gray-800 mb-1">Accurate decimals</p>
                        <p>Handle fabric lengths, liquids and other measurements without rounding errors.</p>
                    </div>
                </div>
            </div>

            {{-- Right side: quick cards --}}
            <div class="lg:w-1/2">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="bg-white shadow rounded-xl p-5 border border-gray-100">
                        <h2 class="font-semibold mb-1 text-gray-900">Work Orders</h2>
                        <p class="text-sm text-gray-600 mb-3">
                            Create jobs for finished products and trigger automatic inventory deduction.
                        </p>
                        <a href="{{ route('work-orders.index') }}"
                           class="inline-flex items-center text-sm text-blue-600 font-medium hover:underline">
                            Go to list
                            <span class="ml-1">&rarr;</span>
                        </a>
                    </div>

                    <div class="bg-white shadow rounded-xl p-5 border border-gray-100">
                        <h2 class="font-semibold mb-1 text-gray-900">Recipes / BOM</h2>
                        <p class="text-sm text-gray-600 mb-3">
                            Use product–material recipes so required quantities auto-fill per job.
                        </p>
                        <p class="text-xs text-gray-500">
                            Managed via Products &amp; Materials for now.
                        </p>
                    </div>

                    <div class="bg-white shadow rounded-xl p-5 border border-gray-100">
                        <h2 class="font-semibold mb-1 text-gray-900">Inventory</h2>
                        <p class="text-sm text-gray-600 mb-3">
                            Stock for every material is updated automatically when a job is started.
                        </p>
                        <p class="text-xs text-gray-500">
                            Keep physical and system stock in sync.
                        </p>
                    </div>

                    <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-xl p-5 text-white">
                        <h2 class="font-semibold mb-2">Next steps</h2>
                        <ul class="text-sm space-y-1 text-blue-50">
                            <li>• Add products and define their recipes (BOM).</li>
                            <li>• Load starting stock for all materials.</li>
                            <li>• Create a work order and start it to see auto deduction.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


