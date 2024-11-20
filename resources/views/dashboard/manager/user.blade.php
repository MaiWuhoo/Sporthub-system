<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>{{-- kirim data $title ke layout --}}
    <x-slot:username>{{ $username }}</x-slot:username>{{-- kirim data $title ke layout --}}
    {{-- main content --}}
    @include('sweetalert::alert')
    <main class="w-full flex-grow p-6">
        {{-- <h1 class="pb-6 text-3xl text-black">{{ $title }}</h1> --}}
        <div class="h-screen w-full border border-slate-300 p-5">
            <form action=""
                class="mb-10 flex flex-col gap-3 xssm:flex-row sm:gap-0 md:items-center md:justify-between">
                <div>
                    <input
                        class="border border-gray-400 bg-gray-200 px-1.5 py-1.5 text-base text-gray-600 placeholder:text-center placeholder:text-gray-600 lg:px-3"
                        type="search" name="keyword" id="keyword" placeholder="search anything">
                </div>
                <div class="space-x-4 text-base sm:mt-0 md:mt-0">
                    <button
                        class="border border-gray-400 bg-gray-200 px-2 py-1.5 tracking-wider text-gray-600 placeholder:text-center lg:px-4"
                        type="button" name="filters">Filters</button>
                    <button
                        class="border border-gray-400 bg-gray-200 px-2 py-1.5 tracking-wider text-gray-600 placeholder:text-center lg:px-4"
                        type="button" name="sort">Sort</button>
                </div>
            </form>

            <div class="mt-16 overflow-auto bg-white">
                <table class="min-w-full border-spacing-1 leading-normal">
                    <thead class="">
                        <tr>
                            <th
                                class="bg-gray-100 px-5 py-5 text-center text-xs font-semibold uppercase tracking-wider text-gray-600">
                                Name/Company Name</th>
                            <th
                                class="bg-gray-100 px-5 py-5 text-center text-xs font-semibold uppercase tracking-wider text-gray-600">
                                Role</th>
                            <th
                                class="bg-gray-100 px-5 py-5 text-center text-xs font-semibold uppercase tracking-wider text-gray-600">
                                Phone/SSM</th>
                            {{-- <th class="px-5 py-5 text-xs font-semibold tracking-wider text-center text-gray-600 uppercase bg-gray-100">Gender</th> --}}
                            <th
                                class="bg-gray-100 px-5 py-5 text-center text-xs font-semibold uppercase tracking-wider text-gray-600">
                                Email</th>
                        </tr>
                    </thead>
                    <tbody class="border-spacing-1">
                        @foreach ($unverifiedUsers as $user)
                            <tr class="border border-gray-400 bg-gray-200">
                                <td class="px-4 py-3 text-center text-sm">
                                    @if ($user->role == 'sport_organizer' && $user->sportOrganizer)
                                        {{ $user->sportOrganizer->company_name }}
                                    @elseif ($user->role == 'sport_enthusiast' && $user->sportEnthusiast)
                                        {{ $user->sportEnthusiast->fullname }}
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center text-sm">{{ ucfirst($user->role) }}</td>
                                <td class="px-4 py-3 text-center text-sm">
                                    @if ($user->role == 'sport_organizer' && $user->sportOrganizer)
                                        {{ $user->sportOrganizer->company_phone }}
                                    @elseif ($user->role == 'sport_enthusiast' && $user->sportEnthusiast)
                                        {{ $user->sportEnthusiast->phone }}
                                    @endif
                                </td>
                                <td class="group px-4 py-3 text-center text-sm">
                                    <a href="{{ route('verify-user', ['id' => $user->id]) }}"
                                        class="group-hover:underline">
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
