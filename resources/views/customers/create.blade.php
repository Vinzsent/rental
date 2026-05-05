<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-bold tracking-tight">Add Customer</h2>
    </x-slot>

    <div class="max-w-2xl mx-auto py-8">
        <div class="rounded-xl border bg-card text-card-foreground shadow">
            <div class="p-6 flex flex-col space-y-1.5">
                <h3 class="font-semibold leading-none tracking-tight">Customer Information</h3>
                <p class="text-sm text-muted-foreground">Enter the details for the new customer.</p>
            </div>
            
            <form action="{{ route('customers.store') }}" method="POST">
                @csrf
                <div class="p-6 pt-0 space-y-4">
                    <div class="space-y-2">
                        <x-input-label for="full_name" :value="__('Full Name')" class="text-sm font-medium leading-none" />
                        <input id="full_name" name="full_name" type="text" 
                               class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50" 
                               placeholder="e.g. Juan Dela Cruz" required />
                    </div>

                    <div class="space-y-2">
                        <x-input-label for="contact_number" :value="__('Contact Number')" class="text-sm font-medium leading-none" />
                        <input id="contact_number" name="contact_number" type="text" 
                               class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50" 
                               placeholder="e.g. 09123456789" required />
                    </div>

                    <div class="space-y-2">
                        <x-input-label for="address" :value="__('Address')" class="text-sm font-medium leading-none" />
                        <textarea id="address" name="address" rows="3"
                                  class="flex min-h-[80px] w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50" 
                                  placeholder="Complete home or business address" required></textarea>
                    </div>
                </div>

                <div class="p-6 border-t flex items-center justify-end space-x-2">
                    <a href="{{ route('customers.index') }}" class="inline-flex items-center justify-center rounded-md text-sm font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-input bg-background hover:bg-accent hover:text-accent-foreground h-10 px-4 py-2">
                        Cancel
                    </a>
                    <button type="submit" class="inline-flex items-center justify-center rounded-md text-sm font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-10 px-4 py-2">
                        Save Customer
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
