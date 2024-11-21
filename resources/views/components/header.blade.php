<!-- Desktop Header -->
<header class="items-center hidden w-full px-6 py-2 bg-white sm:flex">
    <div class="w-1/2"><h2 class="text-2xl font-bold">Hello, {{ $username }}👋</h2></div>
    <div x-data="{ isOpen: false }" class="relative flex justify-end w-1/2">
        <!-- Notification Icon -->
        <div class="inline-flex items-center p-2 mr-5">
            <i class="text-2xl fa-solid fa-bell hover:text-amber-500"></i>
        </div>
        
        <button @click="isOpen = !isOpen" class="relative z-10 w-12 h-12 overflow-hidden border-4 border-gray-400 rounded-full hover:border-gray-300 focus:border-gray-300 focus:outline-none">
            <img src="{{ asset('storage/' . $profileImage ) }}" alt="Profile Image" class="object-cover w-full h-full">
        </button>
        <!-- Button to close the dropdown by clicking outside -->
        <button x-show="isOpen" @click="isOpen = false" class="fixed inset-0 w-full h-full cursor-default"></button>
    
        <!-- Dropdown menu -->
        <div x-show="isOpen" class="absolute z-10 py-2 mt-16 bg-white rounded-lg shadow-lg w-44">
            <a href="{{ route('manager-profile') }}" class="block px-4 py-2 account-link hover:text-white">My Profile</a>
            <a href="{{ route('manager-edit-password') }}" class="block px-4 py-2 account-link hover:text-white">Update Password</a>
            
            <!-- Sign Out button with confirmation alert -->
            <a href="{{ route('logout') }}" 
            onclick="event.preventDefault(); confirmLogout('{{ route('logout') }}');" 
            class="block px-4 py-2 account-link hover:text-white">
            Sign Out
            </a>
        </div>
    </div>    
</header>

<!-- Mobile Header & Nav -->
<header x-data="{ isOpen: false }" class="w-full px-6 py-5 bg-blue-950 sm:hidden">
    <div class="flex items-center justify-between">
        <a href="#" class="text-3xl font-semibold text-white uppercase hover:text-gray-300">Admin</a>
        <button @click="isOpen = !isOpen" class="text-3xl text-white focus:outline-none">
            <i x-show="!isOpen" class="fas fa-bars"></i>
            <i x-show="isOpen" class="fas fa-times"></i>
        </button>
    </div>

    {{-- Drodown nav --}}
    <nav :class="isOpen ? 'flex': 'hidden'" class="flex flex-col pt-4">
        <x-head-link href="{{ route('dashboard') }}" :active="request()->is('dashboard')">Dashboard</x-head-link>
        <x-head-link href="{{ route('user') }}" :active="request()->is('user')">User</x-head-link>
        <x-head-link href="{{ route('event-verify-view') }}" :active="request()->is('event')">Event</x-head-link>
        <x-head-link href="{{ route('manager-profile') }}" :active="request()->is('manager/profile')">My Profile</x-head-link>
        <x-head-link href="{{ route('manager-edit-password') }}" :active="request()->is('manager/edit-password')">Update Password</x-head-link>
        <x-head-link href="{{ route('logout') }}" onclick="event.preventDefault(); confirmLogout('{{ route('logout') }}');" >Sign Out</x-head-link>
    </nav>
</header>