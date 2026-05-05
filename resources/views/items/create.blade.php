<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Add New Item') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-8">
                <form action="{{ route('items.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <x-input-label for="item_name" :value="__('Item Name')" />
                        <x-text-input id="item_name" name="item_name" type="text" class="mt-1 block w-full" required />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="category" :value="__('Category')" />
                        <select id="category" name="category" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                            <option value="chair">Chair</option>
                            <option value="table">Table</option>
                            <option value="others">Others</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <x-input-label for="total_quantity" :value="__('Total Quantity')" />
                        <x-text-input id="total_quantity" name="total_quantity" type="number" class="mt-1 block w-full" required />
                    </div>

                    <div class="mb-6">
                        <x-input-label for="rental_price" :value="__('Rental Price (per day)')" />
                        <x-text-input id="rental_price" name="rental_price" type="number" step="0.01" class="mt-1 block w-full" required />
                    </div>

                    <div class="flex items-center justify-end">
                        <x-primary-button>
                            {{ __('Save Item') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
