<aside class="relative hidden h-screen shadow-xl w-72 bg-blue-950 sm:block">
    <div class="flex justify-center p-4">
        <span class="text-3xl font-semibold text-white">SPORTHUB</span>
    </div>
    <hr class="mx-6 border-b border-b-slate-900">
    {{-- navLink star --}}
    <nav class="pt-1 text-base font-semibold text-white">
        <x-side-link href="{{ route('dashboard') }}" :active="request()->is('dashboard')">
            <span class="ml-3 text-lg">Dashboard</span>
        </x-side-link>
        <x-side-link href="{{ route('user') }}" :active="request()->is('user')">
            <span class="ml-3 text-lg">User</span>
        </x-side-link>
        <x-side-link href="{{ route('event-verify-view') }}" :active="request()->is('event')">
            <span class="ml-3 text-lg">Event</span>
        </x-side-link>
        {{-- Akses khusus admin --}}
        @if (auth()->user()->isCommunityManager())
            <x-side-link href="{{ route('manager-profile') }}" :active="request()->is('manager/profile')">
                <span class="ml-3 text-lg">My Profile</span>
            </x-side-link>
            <x-side-link href="{{ route('manager-edit-password') }}" :active="request()->is('manager/edit-password')">
                <span class="ml-3 text-lg">Update Password</span>
            </x-side-link>
        @endif
    </nav>
    {{-- navLink end --}}
</aside>
