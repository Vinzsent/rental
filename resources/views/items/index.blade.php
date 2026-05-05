<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-bold tracking-tight">Inventory</h2>
    </x-slot>

    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <div class="flex flex-1 items-center space-x-2">
                <input class="flex h-10 w-[250px] rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50" placeholder="Filter items..." />
            </div>
            <a href="{{ route('items.create') }}" class="inline-flex items-center justify-center rounded-md text-sm font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-10 px-4 py-2">
                Add Item
            </a>
        </div>

        <div class="rounded-md border bg-card">
            <div class="relative w-full overflow-auto">
                <table class="w-full caption-bottom text-sm">
                    <thead class="[&_tr]:border-b">
                        <tr class="border-b transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted">
                            <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Item Name</th>
                            <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Category</th>
                            <th class="h-12 px-4 text-center align-middle font-medium text-muted-foreground">Total</th>
                            <th class="h-12 px-4 text-center align-middle font-medium text-muted-foreground">Available</th>
                            <th class="h-12 px-4 text-center align-middle font-medium text-muted-foreground">Damaged</th>
                            <th class="h-12 px-4 text-right align-middle font-medium text-muted-foreground">Price</th>
                            <th class="h-12 px-4 text-right align-middle font-medium text-muted-foreground">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="[&_tr:last-child]:border-0">
                        @foreach($items as $item)
                        <tr class="border-b transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted">
                            <td class="p-4 align-middle font-medium">{{ $item->item_name }}</td>
                            <td class="p-4 align-middle capitalize">{{ $item->category }}</td>
                            <td class="p-4 align-middle text-center">{{ $item->total_quantity }}</td>
                            <td class="p-4 align-middle text-center">
                                <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent bg-secondary text-secondary-foreground">
                                    {{ $item->available_quantity }}
                                </span>
                            </td>
                            <td class="p-4 align-middle text-center text-destructive font-bold">{{ $item->damaged_quantity }}</td>
                            <td class="p-4 align-middle text-right">₱{{ number_format($item->rental_price, 2) }}</td>
                            <td class="p-4 align-middle text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('items.edit', $item) }}" class="inline-flex items-center justify-center rounded-md text-xs font-medium h-8 px-3 border border-input bg-background hover:bg-accent hover:text-accent-foreground">Edit</a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="py-4">
            {{ $items->links() }}
        </div>
    </div>
</x-app-layout>
