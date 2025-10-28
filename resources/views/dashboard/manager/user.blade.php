<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>{{-- kirim data $title ke layout --}}
    <x-slot:username>{{ $username }}</x-slot:username>{{-- kirim data $title ke layout --}}
    {{-- main content --}}
    @include('sweetalert::alert')
    <main class="flex-grow w-full p-6">
        {{-- <h1 class="pb-6 text-3xl text-black">{{ $title }}</h1> --}}
        <div class="w-full h-screen p-5 border border-slate-300">
            <form action="{{ route('user') }}" method="GET" 
                class="flex flex-col gap-3 mb-10 xssm:flex-row sm:gap-0 md:items-center md:justify-between">
                <div>
                    <input
                        class="border border-gray-400 bg-gray-200 px-1.5 py-1.5 text-base text-gray-600 placeholder:text-start placeholder:text-gray-600 lg:px-3"
                        type="search" name="keyword" id="keyword" value="{{ request('keyword') }}" placeholder="keyword..">
                    <button type="submit" class="border border-gray-400 bg-gray-200 px-1.5 py-1.5 text-base text-gray-600 hover:bg-slate-700 hover:text-white">
                        Search
                    </button>
                </div>
                <div x-data="{ isOpen: false }" class="relative space-x-4 text-base sm:mt-0 md:mt-0">
                    <!-- Button to toggle dropdown -->
                    <button @click="isOpen = !isOpen"
                        class="border border-gray-400 bg-gray-200 px-2 py-1.5 tracking-wider text-gray-600 placeholder:text-center lg:px-4"
                        type="button" name="filters">Filters</button>

                    <!-- Sort button -->
                    <button type="submit"
                        class="border border-gray-400 bg-gray-200 px-2 py-1.5 tracking-wider text-gray-600 placeholder:text-center lg:px-4 hover:bg-slate-700 hover:text-white">
                        Sort
                    </button>

                    <!-- Dropdown menu -->
                    <div 
                        x-show="isOpen" 
                        @click.outside="isOpen = false" 
                        class="absolute z-10 w-60 p-2 mx-auto mt-2 bg-white rounded-lg shadow-lg -left-24">
                        <label for="filter" class="block mb-2 font-semibold text-gray-700">Filter by:</label>
                        <hr class="mb-2">
                        <select name="filter" id="filter" 
                        class="w-full px-2 py-1 text-gray-600 border border-gray-300 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-darkblue" @click.stop @change="isOpen = false"> <!-- Prevent clicks inside the dropdown from propagating -->
                            <option value="all" {{ request('filter') == 'all' ? 'selected' : '' }}>All Role</option>
                            <option value="sport_organizer" {{ request('filter') == 'sport_organizer' ? 'selected' : '' }}>Sport Organizer</option>
                            <option value="sport_enthusiast" {{ request('filter') == 'sport_enthusiast' ? 'selected' : '' }}>Sport Enthusiasts</option>
                        </select>
                    </div>
                </div>
            </form>


            <div class="mt-16 overflow-auto bg-gray-100">
                <table class="min-w-full leading-normal border-spacing-1">
                    <thead>
                        <tr>
                            <th
                                class="px-5 py-5 text-xs font-semibold tracking-wider text-center text-gray-600 uppercase bg-gray-100">
                                Name/Company Name</th>
                            <th
                                class="px-5 py-5 text-xs font-semibold tracking-wider text-center text-gray-600 uppercase bg-gray-100">
                                Role</th>
                            <th
                                class="px-5 py-5 text-xs font-semibold tracking-wider text-center text-gray-600 uppercase bg-gray-100">
                                Phone/SSM</th>
                            <th
                                class="px-5 py-5 text-xs font-semibold tracking-wider text-center text-gray-600 uppercase bg-gray-100">
                                Email</th>
                            <th
                                class="px-5 py-5 text-xs font-semibold tracking-wider text-center text-gray-600 uppercase bg-gray-100">
                                Verification</th>
                        </tr>
                    </thead>
                    <tbody class="border-spacing-1">
                        @if ($unverifiedUsers->isNotEmpty())
                            @foreach ($unverifiedUsers as $user)
                                <tr class="bg-gray-200 border border-gray-400">
                                    <td class="px-4 py-3 text-sm text-center">
                                        @if ($user->role == 'sport_organizer' && $user->sportOrganizer)
                                            {{ $user->sportOrganizer->company_name }}
                                        @elseif ($user->role == 'sport_enthusiast' && $user->sportEnthusiast)
                                            {{ $user->sportEnthusiast->fullname }}
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-sm text-center">
                                        @if ($user->role == 'sport_organizer' && $user->sportOrganizer)
                                            Sport Organizer
                                        @elseif ($user->role == 'sport_enthusiast' && $user->sportEnthusiast)
                                            Sport Enthusiast
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-sm text-center">
                                        @if ($user->role == 'sport_organizer' && $user->sportOrganizer)
                                            {{ $user->sportOrganizer->company_phone }}
                                        @elseif ($user->role == 'sport_enthusiast' && $user->sportEnthusiast)
                                            {{ $user->sportEnthusiast->phone }}
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-sm text-center group">
                                        {{ $user->email }}

                                    </td>
                                    <td class="px-4 py-3 text-sm text-center">
                                        <button 
                                            onclick="window.location.href='{{ route('verify-user', ['id' => $user->id]) }}'" 
                                            class="px-3 py-1 text-xs font-medium text-white bg-blue-500 rounded hover:bg-blue-600 focus:outline-none">
                                            Verify
                                        </button>
                                    </td>
                                </tr>
                                <tr class="h-[20px] bg-gray-100">
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="5" class="px-4 py-5 text-sm text-center text-red-500 bg-gray-100">
                                    No users found for the applied filters or search term.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>

                {{-- Pagination Links --}}
                @if ($unverifiedUsers->isNotEmpty())
                    <div class="mt-4 bg-gray-100">
                        {{ $unverifiedUsers->links() }}
                    </div>
                @endif
            </div>

        </div>
    </main>
    {{-- main content end --}}

</x-layout>
