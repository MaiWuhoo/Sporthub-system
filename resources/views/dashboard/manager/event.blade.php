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


            <div class="mt-16 w-full overflow-auto bg-white">
                <table class="w-full border-spacing-1 leading-normal">
                    <thead class="text-[20px] leading-[30px]">
                        <tr>
                            <th
                                class="bg-gray-100 px-5 py-5 text-center font-semibold uppercase tracking-wider text-gray-600">
                                Event Name</th>
                            <th
                                class="bg-gray-100 px-5 py-5 text-center font-semibold uppercase tracking-wider text-gray-600">
                                Event Type</th>
                            <th
                                class="bg-gray-100 px-5 py-5 text-center font-semibold uppercase tracking-wider text-gray-600">
                                Address</th>
                            <th
                                class="bg-gray-100 px-5 py-5 text-center font-semibold uppercase tracking-wider text-gray-600">
                                Date</th>
                            <th
                                class="bg-gray-100 px-5 py-5 text-center font-semibold uppercase tracking-wider text-gray-600">
                                Organizer's Email</th>
                        </tr>
                    </thead>
                    <tbody class="mx-auto border-spacing-1 bg-[#F2F2F2] text-[20px] leading-[30px] text-[#000000]">
                        @foreach ($unverifyEvent as $event)
                            <tr class="h-[50px] border-[1px] border-[#ABABAB] bg-[#F2F2F2] text-center">
                                <td>{{ $event->event_name }}</td>
                                <td>{{ $event->sport_type }}</td>
                                <td>{{ $event->address }}</td>
                                <td>{{ $event->date_of_event }}</td>
                                <td class="hover:underline"><a
                                        href="{{ route('event-verify-detail', ['id' => $event->id]) }}">{{ $event->organizer->user->email }}</a>
                                </td>
                            </tr>
                            <tr class="h-[20px]">
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        </div>
    </main>
    {{-- main content end --}}

</x-layout>
