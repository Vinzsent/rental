<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-bold tracking-tight">Edit System User</h2>
    </x-slot>

    <div class="max-w-2xl mx-auto py-8">
        <div class="rounded-xl border bg-card text-card-foreground shadow">
            <div class="p-6 flex flex-col space-y-1.5">
                <h3 class="font-semibold leading-none tracking-tight">Update Profile</h3>
                <p class="text-sm text-muted-foreground">Modify settings for {{ $user->name }}.</p>
            </div>
            
            <form action="{{ route('users.update', $user) }}" method="POST">
                @csrf
                @method('PATCH')
                <div class="p-6 pt-0 space-y-4">
                    <!-- Name -->
                    <div class="space-y-2">
                        <x-input-label for="name" :value="__('Full Name')" />
                        <input id="name" name="name" type="text" value="{{ $user->name }}" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2" required />
                    </div>

                    <!-- Email -->
                    <div class="space-y-2">
                        <x-input-label for="email" :value="__('Email Address')" />
                        <input id="email" name="email" type="email" value="{{ $user->email }}" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2" required />
                    </div>

                    <!-- Role -->
                    <div class="space-y-2">
                        <x-input-label for="role" :value="__('Role')" />
                        <select id="role" name="role" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2" required>
                            <option value="staff" {{ $user->role == 'staff' ? 'selected' : '' }}>Staff</option>
                            <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Administrator</option>
                        </select>
                    </div>

                    <div class="pt-4 border-t border-border">
                        <p class="text-sm font-semibold mb-2">Change Password (Optional)</p>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <x-input-label for="password" :value="__('New Password')" />
                                <input id="password" name="password" type="password" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2" />
                            </div>
                            <div class="space-y-2">
                                <x-input-label for="password_confirmation" :value="__('Confirm New Password')" />
                                <input id="password_confirmation" name="password_confirmation" type="password" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2" />
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-6 border-t flex items-center justify-end space-x-2">
                    <a href="{{ route('users.index') }}" class="inline-flex items-center justify-center rounded-md text-sm font-medium border border-input bg-background hover:bg-accent h-10 px-4 py-2">Cancel</a>
                    <button type="submit" class="inline-flex items-center justify-center rounded-md text-sm font-medium bg-primary text-primary-foreground hover:bg-primary/90 h-10 px-4 py-2">Update User</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
