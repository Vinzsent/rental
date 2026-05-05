<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-3xl font-bold tracking-tight">User Management</h2>
            <a href="{{ route('users.create') }}" class="inline-flex items-center justify-center rounded-md text-sm font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-10 px-4 py-2">
                Add New User
            </a>
        </div>
    </x-slot>

    <div class="space-y-4">
        <div class="rounded-md border bg-card">
            <div class="relative w-full overflow-auto">
                <table class="w-full caption-bottom text-sm">
                    <thead class="[&_tr]:border-b">
                        <tr class="border-b transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted">
                            <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Name</th>
                            <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Email</th>
                            <th class="h-12 px-4 text-center align-middle font-medium text-muted-foreground">Role</th>
                            <th class="h-12 px-4 text-center align-middle font-medium text-muted-foreground">Created At</th>
                            <th class="h-12 px-4 text-right align-middle font-medium text-muted-foreground">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="[&_tr:last-child]:border-0">
                        @foreach($users as $user)
                        <tr class="border-b transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted">
                            <td class="p-4 align-middle font-medium">{{ $user->name }}</td>
                            <td class="p-4 align-middle">{{ $user->email }}</td>
                            <td class="p-4 align-middle text-center">
                                <div class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent {{ $user->role == 'admin' ? 'bg-primary text-primary-foreground' : 'bg-secondary text-secondary-foreground' }}">
                                    {{ ucfirst($user->role) }}
                                </div>
                            </td>
                            <td class="p-4 align-middle text-center text-muted-foreground">{{ $user->created_at->format('M d, Y') }}</td>
                            <td class="p-4 align-middle text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('users.edit', $user) }}" class="inline-flex items-center justify-center rounded-md text-xs font-medium h-8 px-3 border border-input bg-background hover:bg-accent hover:text-accent-foreground">Edit</a>
                                    @if($user->id !== auth()->id())
                                    <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('Permanently delete this user?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="inline-flex items-center justify-center rounded-md text-xs font-medium h-8 px-3 text-destructive hover:bg-destructive/10 transition-colors">Delete</button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="py-4">
            {{ $users->links() }}
        </div>
    </div>
</x-app-layout>
