<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-white tracking-tight">
            {{ __('Create New Rental Transaction') }}
        </h2>
    </x-slot>

    <div class="max-w-5xl mx-auto">
        <form action="{{ route('rentals.store') }}" method="POST" id="rental-form" class="space-y-8">
            @csrf
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left: Rental Info -->
                <div class="lg:col-span-2 space-y-8">
                    <div class="glass p-8 rounded-2xl">
                        <h3 class="text-lg font-bold text-white mb-6 flex items-center gap-2">
                            <span class="w-2 h-6 premium-gradient rounded-full"></span>
                            Rental Details
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="md:col-span-2">
                                <x-input-label for="customer_id" :value="__('Customer')" class="text-slate-400" />
                                <select id="customer_id" name="customer_id" class="mt-1 block w-full bg-slate-900 border-slate-800 rounded-xl text-slate-200 focus:border-indigo-500 focus:ring-indigo-500 shadow-inner" required>
                                    <option value="">-- Search and Select Customer --</option>
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}">{{ $customer->full_name }} ({{ $customer->contact_number }})</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div>
                                <x-input-label for="event_date" :value="__('Event Date')" class="text-slate-400" />
                                <x-text-input id="event_date" name="event_date" type="date" class="mt-1 block w-full bg-slate-900 border-slate-800 text-slate-200" required />
                            </div>
                            
                            <div>
                                <x-input-label for="return_date" :value="__('Return Date')" class="text-slate-400" />
                                <x-text-input id="return_date" name="return_date" type="date" class="mt-1 block w-full bg-slate-900 border-slate-800 text-slate-200" required />
                            </div>
                        </div>
                    </div>

                    <div class="glass p-8 rounded-2xl">
                        <h3 class="text-lg font-bold text-white mb-6 flex items-center gap-2">
                            <span class="w-2 h-6 premium-gradient rounded-full"></span>
                            Item Selection
                        </h3>
                        
                        <div id="items-container" class="space-y-4">
                            <div class="item-row grid grid-cols-1 md:grid-cols-12 gap-4 items-end bg-slate-900/30 p-4 rounded-xl border border-slate-800/50">
                                <div class="md:col-span-7">
                                    <x-input-label :value="__('Item')" class="text-xs text-slate-500 uppercase font-bold" />
                                    <select name="items[0][id]" class="item-select mt-1 block w-full bg-slate-900 border-slate-800 rounded-xl text-slate-200 focus:border-indigo-500 focus:ring-indigo-500" required>
                                        <option value="">-- Select Item --</option>
                                        @foreach($items as $item)
                                            <option value="{{ $item->id }}" data-price="{{ $item->rental_price }}" data-available="{{ $item->available_quantity }}">
                                                {{ $item->item_name }} (Avail: {{ $item->available_quantity }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="md:col-span-3">
                                    <x-input-label :value="__('Qty')" class="text-xs text-slate-500 uppercase font-bold" />
                                    <x-text-input name="items[0][quantity]" type="number" class="mt-1 block w-full bg-slate-900 border-slate-800 text-slate-200 qty-input" min="1" value="1" required />
                                </div>
                                <div class="md:col-span-2">
                                    <button type="button" class="remove-row w-full bg-rose-500/10 text-rose-500 p-2.5 rounded-xl hover:bg-rose-500 hover:text-white transition hidden">
                                        <svg class="w-5 h-5 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <button type="button" id="add-item" class="mt-6 w-full py-3 border-2 border-dashed border-slate-800 rounded-2xl text-slate-500 hover:text-indigo-400 hover:border-indigo-400/50 transition-all font-medium flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                            Add Another Item
                        </button>
                    </div>
                </div>

                <!-- Right: Summary -->
                <div class="space-y-8">
                    <div class="glass p-8 rounded-2xl sticky top-24">
                        <h3 class="text-lg font-bold text-white mb-6">Summary</h3>
                        
                        <div class="space-y-4 mb-8">
                            <div class="flex justify-between text-slate-400">
                                <span>Subtotal</span>
                                <span id="summary-subtotal">₱0.00</span>
                            </div>
                            <div class="flex justify-between text-slate-400">
                                <span>Security Deposit</span>
                                <span>₱0.00</span>
                            </div>
                            <div class="pt-4 border-t border-slate-800 flex justify-between items-end">
                                <span class="text-white font-bold">Total Amount</span>
                                <span id="total-amount" class="text-2xl font-black text-indigo-400">₱0.00</span>
                            </div>
                        </div>

                        <button type="submit" class="w-full premium-gradient py-4 rounded-2xl text-white font-black uppercase tracking-widest shadow-2xl shadow-indigo-500/40 hover:scale-[1.02] active:scale-[0.98] transition-all">
                            Finalize Rental
                        </button>
                        
                        <input type="hidden" name="rental_date" value="{{ date('Y-m-d') }}">
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.getElementById('items-container');
            const addButton = document.getElementById('add-item');
            const totalDisplay = document.getElementById('total-amount');
            const subtotalDisplay = document.getElementById('summary-subtotal');
            let rowIndex = 1;

            function calculateTotal() {
                let total = 0;
                document.querySelectorAll('.item-row').forEach(row => {
                    const select = row.querySelector('.item-select');
                    const qtyInput = row.querySelector('.qty-input');
                    const qty = parseInt(qtyInput.value) || 0;
                    const price = parseFloat(select.options[select.selectedIndex]?.dataset.price) || 0;
                    total += price * qty;
                });
                const formatted = '₱' + total.toLocaleString(undefined, {minimumFractionDigits: 2});
                totalDisplay.innerText = formatted;
                subtotalDisplay.innerText = formatted;
            }

            addButton.addEventListener('click', () => {
                const newRow = container.querySelector('.item-row').cloneNode(true);
                newRow.querySelectorAll('input, select').forEach(el => {
                    el.name = el.name.replace(/\[\d+\]/, '[' + rowIndex + ']');
                    el.value = el.tagName === 'SELECT' ? '' : '1';
                });
                newRow.querySelector('.remove-row').classList.remove('hidden');
                container.appendChild(newRow);
                rowIndex++;
                calculateTotal();
            });

            container.addEventListener('click', e => {
                const btn = e.target.closest('.remove-row');
                if (btn) {
                    btn.closest('.item-row').remove();
                    calculateTotal();
                }
            });

            container.addEventListener('change', e => {
                if (e.target.classList.contains('item-select') || e.target.classList.contains('qty-input')) {
                    calculateTotal();
                }
            });
            
            container.addEventListener('input', e => {
                if (e.target.classList.contains('qty-input')) {
                    calculateTotal();
                }
            });
        });
    </script>
</x-app-layout>
