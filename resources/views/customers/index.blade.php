<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-white tracking-tight">
                {{ __('Customer Management') }}
            </h2>
            <a href="{{ route('customers.create') }}" class="premium-gradient hover:opacity-90 text-white font-bold py-2.5 px-6 rounded-xl transition shadow-lg shadow-indigo-500/20">
                + New Customer
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Search & Filter -->
        <div class="glass p-4 rounded-2xl flex gap-4">
            <div class="flex-1 relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, phone, or address..." 
                       class="w-full bg-slate-900/50 border-slate-800 rounded-xl px-12 text-slate-200 focus:border-indigo-500 focus:ring-indigo-500 transition">
                <svg class="w-5 h-5 text-slate-500 absolute left-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($customers as $customer)
            <div class="glass p-6 rounded-2xl hover:border-indigo-500/50 transition-all group relative overflow-hidden">
                <div class="absolute top-0 right-0 p-4 opacity-0 group-hover:opacity-100 transition-opacity">
                    <div class="flex gap-2">
                        <a href="{{ route('customers.edit', $customer) }}" class="p-2 bg-slate-800 text-slate-400 rounded-lg hover:bg-indigo-500 hover:text-white transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                        </a>
                    </div>
                </div>
                
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-12 h-12 rounded-full premium-gradient flex items-center justify-center text-white font-bold text-lg">
                        {{ substr($customer->full_name, 0, 1) }}
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-white group-hover:text-indigo-400 transition-colors">
                            <a href="{{ route('customers.show', $customer) }}">{{ $customer->full_name }}</a>
                        </h3>
                        <div class="text-sm text-slate-500 flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                            {{ $customer->contact_number }}
                        </div>
                    </div>
                </div>
                
                <div class="space-y-3">
                    <div class="text-sm text-slate-400 line-clamp-2 min-h-[40px]">
                        <span class="text-xs font-bold text-slate-600 uppercase block mb-1">Address</span>
                        {{ $customer->address }}
                    </div>
                    
                    <div class="pt-4 border-t border-slate-800 flex justify-between items-center">
                        <div class="text-xs text-slate-500">Total Rentals: <span class="text-white font-bold">{{ $customer->rentals_count ?? 0 }}</span></div>
                        <a href="{{ route('customers.show', $customer) }}" class="text-xs font-bold text-indigo-400 hover:underline">View History →</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="mt-8">
            {{ $customers->links() }}
        </div>
    </div>
</x-app-layout>
