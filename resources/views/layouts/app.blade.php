<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Production &amp; BOM</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 text-gray-900">
<nav class="bg-white shadow">
    <div class="container mx-auto px-4 py-3 flex justify-between items-center">
        <a href="{{ url('/') }}" class="font-semibold text-lg">Dashboard</a>
        <div class="flex items-center gap-4 text-sm">
            <a href="{{ route('work-orders.index') }}" class="text-gray-700 hover:text-gray-900">
                Work Orders
            </a>
            <a href="{{ route('materials.index') }}" class="text-gray-700 hover:text-gray-900">
                Materials
            </a>
            <a href="{{ route('inventory.index') }}" class="text-gray-700 hover:text-gray-900">
                Inventory
            </a>
        </div>
    </div>
</nav>

<main>
    @yield('content')
</main>
</body>
</html>


