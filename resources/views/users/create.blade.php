<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-bold tracking-tight">Add System User</h2>
    </x-slot>

    <div class="max-w-2xl mx-auto py-8">
        <div class="rounded-xl border bg-card text-card-foreground shadow">
            <div class="p-6 flex flex-col space-y-1.5">
                <h3 class="font-semibold leading-none tracking-tight">User Credentials</h3>
                <p class="text-sm text-muted-foreground">Grant system access to a new staff member or administrator.</p>
            </div>
            
            <form action="{{ route('users.store') }}" method="POST">
                @csrf
                <div class="p-6 pt-0 space-y-4">
                    <!-- Name -->
                    <div class="space-y-2">
                        <x-input-label for="name" :value="__('Full Name')" />
                        <input id="name" name="name" type="text" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50" required />
                    </div>

                    <!-- Email -->
                    <div class="space-y-2">
                        <x-input-label for="email" :value="__('Email Address')" />
                        <input id="email" name="email" type="email" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50" required />
                    </div>

                    <!-- Role -->
                    <div class="space-y-2">
                        <x-input-label for="role" :value="__('Role')" />
                        <select id="role" name="role" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50" required>
                            <option value="staff">Staff</option>
                            <option value="admin">Administrator</option>
                        </select>
                    </div>

                    <!-- Password -->
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <x-input-label for="password" :value="__('Password')" />
                            <input id="password" name="password" type="password" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2" required />
                        </div>
                        <div class="space-y-2">
                            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                            <input id="password_confirmation" name="password_confirmation" type="password" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2" required />
                        </div>
                    </div>
                </div>

                <div class="p-6 border-t flex items-center justify-end space-x-2">
                    <a href="{{ route('users.index') }}" class="inline-flex items-center justify-center rounded-md text-sm font-medium border border-input bg-background hover:bg-accent h-10 px-4 py-2">Cancel</a>
                    <button type="submit" class="inline-flex items-center justify-center rounded-md text-sm font-medium bg-primary text-primary-foreground hover:bg-primary/90 h-10 px-4 py-2">Create User</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
