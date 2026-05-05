<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Rental Details #{{ $rental->id }}
            </h2>
            <div class="flex gap-2">
                @if($rental->status == 'Reserved')
                    <form action="{{ route('rentals.update', $rental) }}" method="POST">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="Ongoing">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Mark as Ongoing</button>
                    </form>
                @endif
                <span class="px-4 py-2 rounded font-bold {{ $rental->status == 'Returned' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                    Status: {{ $rental->status }}
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Main Details -->
                <div class="lg:col-span-2 space-y-8">
                    <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6">
                        <h3 class="text-lg font-semibold mb-4 dark:text-white border-b pb-2">Rental Information</h3>
                        <div class="grid grid-cols-2 gap-4 dark:text-gray-300">
                            <div><span class="font-bold">Customer:</span> {{ $rental->customer->full_name }}</div>
                            <div><span class="font-bold">Rental Date:</span> {{ $rental->rental_date }}</div>
                            <div><span class="font-bold">Event Date:</span> {{ $rental->event_date }}</div>
                            <div><span class="font-bold">Return Date:</span> {{ $rental->return_date }}</div>
                        </div>

                        <h4 class="text-md font-semibold mt-6 mb-2 dark:text-white">Items Rented</h4>
                        <table class="w-full text-left">
                            <thead>
                                <tr class="border-b dark:border-gray-700">
                                    <th class="py-2 dark:text-gray-400">Item</th>
                                    <th class="py-2 text-center dark:text-gray-400">Qty</th>
                                    <th class="py-2 text-right dark:text-gray-400">Price</th>
                                    <th class="py-2 text-right dark:text-gray-400">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($rental->rentalDetails as $detail)
                                <tr class="border-b dark:border-gray-700">
                                    <td class="py-2 dark:text-white">{{ $detail->item->item_name }}</td>
                                    <td class="py-2 text-center dark:text-white">{{ $detail->quantity }}</td>
                                    <td class="py-2 text-right dark:text-white">₱{{ number_format($detail->price, 2) }}</td>
                                    <td class="py-2 text-right dark:text-white font-semibold">₱{{ number_format($detail->subtotal, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="py-4 text-right font-bold dark:text-white">TOTAL AMOUNT:</td>
                                    <td class="py-4 text-right font-bold dark:text-white text-xl">₱{{ number_format($rental->total_amount, 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <!-- Payments Section -->
                    <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6">
                        <h3 class="text-lg font-semibold mb-4 dark:text-white">Payment History</h3>
                        <table class="w-full mb-4">
                            <thead>
                                <tr class="text-left border-b dark:border-gray-700">
                                    <th class="py-2 dark:text-gray-400">Date</th>
                                    <th class="py-2 dark:text-gray-400">Method</th>
                                    <th class="py-2 text-right dark:text-gray-400">Amount</th>
                                    <th class="py-2 text-right dark:text-gray-400">Remaining</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($rental->payments as $payment)
                                <tr class="border-b dark:border-gray-700">
                                    <td class="py-2 dark:text-white">{{ $payment->payment_date }}</td>
                                    <td class="py-2 dark:text-white">{{ $payment->payment_method }}</td>
                                    <td class="py-2 text-right dark:text-white">₱{{ number_format($payment->amount_paid, 2) }}</td>
                                    <td class="py-2 text-right dark:text-white">₱{{ number_format($payment->balance, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        
                        @if($rental->payments->last()?->balance > 0 || $rental->payments->isEmpty())
                        <form action="{{ route('payments.store', $rental) }}" method="POST" class="bg-gray-50 dark:bg-gray-900 p-4 rounded">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <x-input-label :value="__('Amount Paid')" />
                                    <x-text-input name="amount_paid" type="number" step="0.01" class="mt-1 block w-full" required />
                                </div>
                                <div>
                                    <x-input-label :value="__('Method')" />
                                    <select name="payment_method" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md">
                                        <option value="Cash">Cash</option>
                                        <option value="Bank Transfer">Bank Transfer</option>
                                        <option value="G-Cash">G-Cash</option>
                                    </select>
                                </div>
                                <div class="flex items-end">
                                    <button type="submit" class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700">Add Payment</button>
                                </div>
                            </div>
                            <input type="hidden" name="payment_date" value="{{ date('Y-m-d') }}">
                        </form>
                        @endif
                    </div>
                </div>

                <!-- Sidebar: Delivery and Returns -->
                <div class="space-y-8">
                    <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6">
                        <h3 class="text-lg font-semibold mb-4 dark:text-white">Delivery Status</h3>
                        <div class="dark:text-gray-300 space-y-2">
                            <div><span class="font-bold">Status:</span> {{ $rental->delivery->delivery_status }}</div>
                            <div><span class="font-bold">Delivery:</span> {{ $rental->delivery->delivery_date }}</div>
                            <div><span class="font-bold">Pickup:</span> {{ $rental->delivery->pickup_date }}</div>
                        </div>
                    </div>

                    @if($rental->status == 'Ongoing')
                    <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6 border-2 border-blue-500">
                        <h3 class="text-lg font-semibold mb-4 dark:text-white">Process Return</h3>
                        <form action="{{ route('returns.store', $rental) }}" method="POST">
                            @csrf
                            <div class="mb-4">
                                <x-input-label :value="__('Return Date')" />
                                <x-text-input name="return_date" type="date" value="{{ date('Y-m-d') }}" class="mt-1 block w-full" required />
                            </div>
                            
                            <h4 class="text-sm font-bold dark:text-white mb-2 uppercase">Damaged Items</h4>
                            @foreach($rental->rentalDetails as $detail)
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-sm dark:text-gray-400">{{ $detail->item->item_name }} ({{ $detail->quantity }} rented)</span>
                                    <input type="number" name="damages[{{ $detail->item_id }}]" min="0" max="{{ $detail->quantity }}" value="0" 
                                           class="w-16 rounded border-gray-300 dark:bg-gray-900 dark:text-white py-1">
                                </div>
                            @endforeach

                            <div class="mb-4 mt-4">
                                <x-input-label :value="__('Penalty Fee')" />
                                <x-text-input name="penalty_fee" type="number" value="0" class="mt-1 block w-full" />
                            </div>

                            <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded font-bold hover:bg-blue-700 transition shadow-lg">
                                Complete Return
                            </button>
                        </form>
                    </div>
                    @elseif($rental->status == 'Returned')
                    <div class="bg-green-50 dark:bg-green-900 shadow sm:rounded-lg p-6 border-2 border-green-500">
                        <h3 class="text-lg font-semibold dark:text-white">Return Completed</h3>
                        <div class="mt-2 dark:text-gray-300 text-sm">
                            Date: {{ $rental->rentalReturn->return_date }}<br>
                            Penalty: ₱{{ number_format($rental->rentalReturn->penalty_fee, 2) }}
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
