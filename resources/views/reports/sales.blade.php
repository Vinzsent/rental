<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Sales Report') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="GET" class="mb-8 grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                    <div>
                        <x-input-label :value="__('Start Date')" />
                        <x-text-input name="start_date" type="date" value="{{ request('start_date') }}" class="mt-1 block w-full" />
                    </div>
                    <div>
                        <x-input-label :value="__('End Date')" />
                        <x-text-input name="end_date" type="date" value="{{ request('end_date') }}" class="mt-1 block w-full" />
                    </div>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Filter</button>
                    <div class="text-right">
                        <div class="text-sm text-gray-500 uppercase">Total Revenue</div>
                        <div class="text-2xl font-bold dark:text-white">₱{{ number_format($totalSales, 2) }}</div>
                    </div>
                </form>

                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b dark:border-gray-700 text-gray-500 uppercase text-xs">
                            <th class="py-3 px-4">Date</th>
                            <th class="py-3 px-4">Customer</th>
                            <th class="py-3 px-4">Rental #</th>
                            <th class="py-3 px-4">Method</th>
                            <th class="py-3 px-4 text-right">Amount Paid</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($payments as $payment)
                        <tr class="border-b dark:border-gray-700">
                            <td class="py-3 px-4 dark:text-white">{{ $payment->payment_date }}</td>
                            <td class="py-3 px-4 dark:text-white">{{ $payment->rental->customer->full_name }}</td>
                            <td class="py-3 px-4 dark:text-white">#{{ $payment->rental_id }}</td>
                            <td class="py-3 px-4 dark:text-gray-400">{{ $payment->payment_method }}</td>
                            <td class="py-3 px-4 text-right dark:text-white font-semibold">₱{{ number_format($payment->amount_paid, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
