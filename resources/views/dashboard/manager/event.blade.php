<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>{{-- kirim data $title ke layout --}}
    <x-slot:username>{{ $username }}</x-slot:username>{{-- kirim data $title ke layout --}}
    {{-- main content --}}
    @include('sweetalert::alert')
    <main class="flex-grow w-full p-6">
        {{-- <h1 class="pb-6 text-3xl text-black">{{ $title }}</h1> --}}
        <div class="w-full h-screen p-5 border border-slate-300">
            <form action="" class="flex gap-3 mb-10 xssm::flex sm:gap-0 md:items-center md:justify-between">
                <div>
                    <input
                        class="border border-gray-400 bg-gray-200 px-1.5 py-1.5 text-base text-gray-600 placeholder:text-center placeholder:text-gray-600 lg:px-3"
                        type="search" name="keyword" id="keyword" placeholder="search anything">
                </div>
                <div class="space-x-4 text-base sm:mt-4 md:mt-0">
                    <button
                        class="border border-gray-400 bg-gray-200 px-2 py-1.5 tracking-wider text-gray-600 placeholder:text-center lg:px-4"
                        type="button" name="filters">Filters</button>
                    <button
                        class="border border-gray-400 bg-gray-200 px-2 py-1.5 tracking-wider text-gray-600 placeholder:text-center lg:px-4"
                        type="button" name="sort">Sort</button>
                </div>
            </form>

            <div class="w-full mt-16 overflow-auto bg-white">
                <table class="w-full leading-normal border-spacing-1">
                    <thead class="text-[20px] leading-[30px]">
                        <tr>
                            <th
                                class="px-5 py-5 font-semibold tracking-wider text-center text-gray-600 uppercase bg-gray-100">
                                Event Name</th>
                            <th
                                class="px-5 py-5 font-semibold tracking-wider text-center text-gray-600 uppercase bg-gray-100">
                                Event Type</th>
                            <th
                                class="px-5 py-5 font-semibold tracking-wider text-center text-gray-600 uppercase bg-gray-100">
                                Address</th>
                            <th
                                class="px-5 py-5 font-semibold tracking-wider text-center text-gray-600 uppercase bg-gray-100">
                                Date</th>
                            <th
                                class="px-5 py-5 font-semibold tracking-wider text-center text-gray-600 uppercase bg-gray-100">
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
                            <td class="hover:underline"><a href="{{ route('event-verify-detail', ['id' => $event->id ]) }}">{{ $event->organizer->user->email }}</a></td>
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
