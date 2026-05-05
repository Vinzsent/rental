<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Inventory Report') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b dark:border-gray-700 text-gray-500 uppercase text-xs">
                            <th class="py-3 px-4">Item Name</th>
                            <th class="py-3 px-4">Category</th>
                            <th class="py-3 px-4 text-center">Total Stock</th>
                            <th class="py-3 px-4 text-center">Available</th>
                            <th class="py-3 px-4 text-center">Damaged</th>
                            <th class="py-3 px-4 text-center">Rented</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $item)
                        @php $rented = $item->total_quantity - $item->available_quantity - $item->damaged_quantity; @endphp
                        <tr class="border-b dark:border-gray-700">
                            <td class="py-3 px-4 dark:text-white font-medium">{{ $item->item_name }}</td>
                            <td class="py-3 px-4 dark:text-gray-400">{{ ucfirst($item->category) }}</td>
                            <td class="py-3 px-4 text-center dark:text-white">{{ $item->total_quantity }}</td>
                            <td class="py-3 px-4 text-center text-green-600 font-bold">{{ $item->available_quantity }}</td>
                            <td class="py-3 px-4 text-center text-red-600 font-bold">{{ $item->damaged_quantity }}</td>
                            <td class="py-3 px-4 text-center text-blue-600 font-bold">{{ $rented }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
