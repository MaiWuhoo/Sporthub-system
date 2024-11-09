<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>{{-- kirim data $title ke layout --}}
    <x-slot:username>{{ $username }}</x-slot:username>{{-- kirim data $title ke layout --}}
    {{-- main content --}}
    @include('sweetalert::alert')
    <main class="flex-grow w-full p-6">
        {{-- <h1 class="pb-6 text-3xl text-black">{{ $title }}</h1> --}}
        <div class="w-full h-screen p-5 border border-slate-300">
            <form action="" class="flex flex-col gap-3 mb-10 sm:gap-0 xssm:flex-row md:items-center md:justify-between">
                <div>
                    <input class="bg-gray-200 text-base border border-gray-400 px-1.5 lg:px-3 py-1.5 text-gray-600 placeholder:text-gray-600 placeholder:text-center" type="search" name="keyword" id="keyword" placeholder="search anything">
                </div>
                <div class="space-x-4 text-base sm:mt-4 md:mt-0">
                    <button class="bg-gray-200 border tracking-wider border-gray-400 text-gray-600 px-2 lg:px-4 py-1.5 placeholder:text-center" type="button" name="filters">Filters</button>
                    <button class="bg-gray-200 border tracking-wider border-gray-400 text-gray-600 px-2 lg:px-4 py-1.5 placeholder:text-center" type="button" name="sort">Sort</button>
                </div>
            </form>

            <div class="mt-16 overflow-auto bg-white">
                <table class="min-w-full leading-normal border-spacing-1">
                    <thead class="">
                        <tr>
                            <th class="px-5 py-5 text-xs font-semibold tracking-wider text-center text-gray-600 uppercase bg-gray-100">Name/Company Name</th>
                            <th class="px-5 py-5 text-xs font-semibold tracking-wider text-center text-gray-600 uppercase bg-gray-100">Role</th>
                            <th class="px-5 py-5 text-xs font-semibold tracking-wider text-center text-gray-600 uppercase bg-gray-100">Phone/SSM</th>
                            {{-- <th class="px-5 py-5 text-xs font-semibold tracking-wider text-center text-gray-600 uppercase bg-gray-100">Gender</th> --}}
                            <th class="px-5 py-5 text-xs font-semibold tracking-wider text-center text-gray-600 uppercase bg-gray-100">Email</th>
                        </tr>
                    </thead>
                    <tbody class="border-spacing-1">
                        @foreach ($unverifiedUsers as $user)
                        <tr class="bg-gray-200 border border-gray-400">
                            <td class="px-4 py-3 text-sm text-center">
                                @if ($user->role == 'sport_organizer' && $user->sportOrganizer)
                                    {{ $user->sportOrganizer->company_name }}
                                @elseif ($user->role == 'sport_enthusiast' && $user->sportEnthusiast)
                                    {{ $user->sportEnthusiast->fullname }}
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-center">{{ ucfirst($user->role) }}</td>
                            <td class="px-4 py-3 text-sm text-center">
                                @if ($user->role == 'sport_organizer' && $user->sportOrganizer)
                                    {{ $user->sportOrganizer->company_phone }}
                                @elseif ($user->role == 'sport_enthusiast' && $user->sportEnthusiast)
                                    {{ $user->sportEnthusiast->phone }}
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-center group">
                                <a href="{{ route('verify-user', ['id' => $user->id]) }}" class="group-hover:underline">
                                    {{ $user->email }}
                                </a>
                            </td>
                        </tr>
            
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>
    {{-- main content end --}}
    
</x-layout>