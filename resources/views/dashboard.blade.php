<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-bold tracking-tight">Dashboard</h2>
    </x-slot>

    <div class="flex-1 space-y-4">
        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
            <!-- Total Rentals -->
            <div class="rounded-xl border bg-card text-card-foreground shadow">
                <div class="p-6 flex flex-row items-center justify-between space-y-0 pb-2">
                    <h3 class="tracking-tight text-sm font-medium">Total Rentals</h3>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" class="h-4 w-4 text-muted-foreground">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </div>
                <div class="p-6 pt-0">
                    <div class="text-2xl font-bold">{{ number_format($totalRentals) }}</div>
                    <p class="text-xs text-muted-foreground">+20.1% from last month</p>
                </div>
            </div>

            <!-- Available Stock -->
            <div class="rounded-xl border bg-card text-card-foreground shadow">
                <div class="p-6 flex flex-row items-center justify-between space-y-0 pb-2">
                    <h3 class="tracking-tight text-sm font-medium">Available Items</h3>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" class="h-4 w-4 text-muted-foreground">
                        <rect width="20" height="14" x="2" y="5" rx="2" />
                        <path d="M2 10h20" />
                    </svg>
                </div>
                <div class="p-6 pt-0">
                    <div class="text-2xl font-bold">{{ number_format($availableItems) }}</div>
                    <p class="text-xs text-muted-foreground">Across all categories</p>
                </div>
            </div>

            <!-- Pending Returns -->
            <div class="rounded-xl border bg-card text-card-foreground shadow">
                <div class="p-6 flex flex-row items-center justify-between space-y-0 pb-2">
                    <h3 class="tracking-tight text-sm font-medium">Pending Returns</h3>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" class="h-4 w-4 text-muted-foreground">
                        <path d="M22 12h-4l-3 9L9 3l-3 9H2" />
                    </svg>
                </div>
                <div class="p-6 pt-0">
                    <div class="text-2xl font-bold">{{ number_format($pendingReturns) }}</div>
                    <p class="text-xs text-muted-foreground">Currently on field</p>
                </div>
            </div>

            <!-- Revenue -->
            <div class="rounded-xl border bg-card text-card-foreground shadow">
                <div class="p-6 flex flex-row items-center justify-between space-y-0 pb-2">
                    <h3 class="tracking-tight text-sm font-medium">Total Revenue</h3>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" class="h-4 w-4 text-muted-foreground">
                        <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                    </svg>
                </div>
                <div class="p-6 pt-0">
                    <div class="text-2xl font-bold">₱{{ number_format($totalRevenue, 2) }}</div>
                    <p class="text-xs text-muted-foreground">Paid payments only</p>
                </div>
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-7 mt-6">
            <div class="col-span-4 rounded-xl border bg-card text-card-foreground shadow">
                <div class="p-6 flex flex-col space-y-1.5">
                    <h3 class="font-semibold leading-none tracking-tight">Recent Rentals</h3>
                    <p class="text-sm text-muted-foreground">You made {{ count($recentRentals) }} rentals recently.</p>
                </div>
                <div class="p-6 pt-0">
                    <div class="relative w-full overflow-auto">
                        <table class="w-full caption-bottom text-sm">
                            <thead class="[&_tr]:border-b">
                                <tr class="border-b transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted">
                                    <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">ID</th>
                                    <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Customer</th>
                                    <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Event Date</th>
                                    <th class="h-12 px-4 text-right align-middle font-medium text-muted-foreground">Amount</th>
                                    <th class="h-12 px-4 text-center align-middle font-medium text-muted-foreground">Status</th>
                                </tr>
                            </thead>
                            <tbody class="[&_tr:last-child]:border-0">
                                @foreach($recentRentals as $rental)
                                <tr class="border-b transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted">
                                    <td class="p-4 align-middle font-medium">#{{ $rental->id }}</td>
                                    <td class="p-4 align-middle">{{ $rental->customer->full_name }}</td>
                                    <td class="p-4 align-middle">{{ $rental->event_date }}</td>
                                    <td class="p-4 align-middle text-right font-bold">₱{{ number_format($rental->total_amount, 2) }}</td>
                                    <td class="p-4 align-middle text-center">
                                        <div class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 {{ $rental->status == 'Returned' ? 'border-transparent bg-secondary text-secondary-foreground' : 'bg-primary text-primary-foreground' }}">
                                            {{ $rental->status }}
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="col-span-3 rounded-xl border bg-card text-card-foreground shadow">
                <div class="p-6 flex flex-col space-y-1.5">
                    <h3 class="font-semibold leading-none tracking-tight">System Actions</h3>
                    <p class="text-sm text-muted-foreground">Quick access to frequent tasks.</p>
                </div>
                <div class="p-6 pt-0 space-y-2">
                    <a href="{{ route('rentals.create') }}" class="inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-10 px-4 py-2 w-full">
                        Create New Rental
                    </a>
                    <a href="{{ route('items.index') }}" class="inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-input bg-background hover:bg-accent hover:text-accent-foreground h-10 px-4 py-2 w-full">
                        Update Inventory
                    </a>
                    <a href="{{ route('reports.index') }}" class="inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 hover:bg-accent hover:text-accent-foreground h-10 px-4 py-2 w-full">
                        View Reports
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
