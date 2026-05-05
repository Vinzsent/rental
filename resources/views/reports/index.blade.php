<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Reports Center') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <a href="{{ route('reports.sales') }}" class="block bg-white dark:bg-gray-800 p-8 rounded-lg shadow hover:shadow-lg transition group">
                    <h3 class="text-2xl font-bold text-blue-600 group-hover:text-blue-700">Sales Report</h3>
                    <p class="text-gray-600 dark:text-gray-400 mt-2">View total revenue, payments, and sales trends within a date range.</p>
                </a>
                <a href="{{ route('reports.inventory') }}" class="block bg-white dark:bg-gray-800 p-8 rounded-lg shadow hover:shadow-lg transition group">
                    <h3 class="text-2xl font-bold text-green-600 group-hover:text-green-700">Inventory Report</h3>
                    <p class="text-gray-600 dark:text-gray-400 mt-2">Track stock levels, available items, and damaged inventory.</p>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
