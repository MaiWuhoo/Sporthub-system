@php
use Carbon\Carbon;
@endphp
<x-home.layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    {{-- main content start --}}

    {{-- menu user after login --}}
    <x-layout.menu-user />

    {{-- box wrapper for content --}}
    <section class="container mx-auto">
        <x-layout.box-temp title="GAMES HISTORY">
            {{-- content box temp --}}
            <div class="mx-auto mb-[100px] mt-10 w-[90%]">
                @foreach ($games as $game)
                @php
                $date = Carbon::createFromFormat('Y-m-d', $game->event->date_of_event);
                @endphp
                <div
                    class="relative items-center block w-full p-4 mx-auto mt-10 bg-gray-200 shadow-md font-dmsans mdd:flex">
                    <!-- Image Section -->
                    <div class="p-5">
                        <img src="{{ asset('storage/' . $game->event->event_photo ) }}" alt="gambar"
                            class="mx-auto w-full object-cover mdd:h-[281px] mdd:w-[281px]">
                    </div>

                    <!-- Content Section -->
                    <div class="flex flex-col justify-between flex-grow p-0 pr-5 ml-2">
                        <div class="flex justify-between">
                            <div class="leading-none">
                                <div class="flex">
                                    <h1 class="text-[48px]">{{ $date->day }}</h1>
                                    <p class="mt-6 ml-1 bottom-2">
                                    @if(in_array($date->day, [1, 21, 31]))
                                        st
                                    @elseif(in_array($date->day, [2, 22]))
                                        nd
                                    @elseif(in_array($date->day, [3, 23]))
                                        rd
                                    @else
                                        th
                                    @endif
                                    </p>
                                </div>
                                <p class="text-sm font-[500]">{{ $date->format('F') }}, {{ $date->format('l') }}</p>
                            </div>
                            <div class="ml-4 text-right">
                                <div class="text-[40px] font-semibold">{{ $game->event->fee == 0 ? 'Free' : 'RM ' . number_format($game->event->fee, 2) }}
                                </div>
                            </div>
                        </div>

                        <div class="mt-10">
                            <h2 class="mt-2 font-[700]">{{ $game->event->event_name }}</h2>
                            <p class="text-sm font-[500]">
                                {{ $game->event->address }},
                            <p class="place-name-{{ $loop->index }}"></p>
                            <br>
                            {{ \Carbon\Carbon::parse($game->event->start_time)->format('h:i A') }} -
                            {{ \Carbon\Carbon::parse($game->event->end_time)->format('h:i A') }}
                            </p>

                        </div>


                        <div class="mt-10 font-[500]">
                            <p class="mt-2 text-sm">
                                Hosted by <a href="#" class="text-[#4075FE] hover:underline">{{ $game->event->event_host }}</a>
                            </p>
                        </div>
                        <div class="absolute bottom-2 right-5 mt-2 text-end text-[24px] font-[500] text-[#3D37F1]">
                            <a class="hover:underline" href="{{ route('dashboard-event-detail', ['id' => $game->event->id]) }}">VIEW</a>
                        </div>

                    </div>

                    <!-- Price Section -->

                </div>

                {{-- found address by coordinat with API  --}}
                <script>
                    // Reverse geocoding for every event
                    fetch(`https://nominatim.openstreetmap.org/reverse?lat={{ $game->event->latitude }}&lon={{ $game->event->longitude }}&format=json`)
                        .then(response => response.json())
                        .then(data => {
                            document.querySelector('.place-name-{{ $loop->index }}').textContent = data.display_name || "address not found";
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            document.querySelector('.place-name-{{ $loop->index }}').textContent = "Error mendapatkan nama tempat";
                        });
                </script>
                @endforeach

            </div>
        </x-layout.box-temp>
    </section>

</x-home.layout>