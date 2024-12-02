<x-home.layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    {{-- main content start --}}

    {{-- menu user after login --}}
    <x-layout.menu-user />

    {{-- box wrapper for content --}}
    <section class="container mx-auto">
        <x-layout.box-temp title="EVENTS">
            {{-- content box temp --}}
            @include('sweetalert::alert')
            <div
                class="h-full flex-row flex flex-wrap gap-[4.5%] xl:gap-[5%] justify-between lg:justify-start px-5 pt-10">
                @foreach ($event_data as $event)
                    <section id="event-{{ $event->id }}"
                        class="border w-full md:w-[45%] lg:w-[30%] shadow h-[365px] mb-10 p-5 xl:p-7 bg-[#EAEAEA] rounded-md flex flex-col justify-between">
                        <!-- Soft Delete Button -->
                        <button
                            class="group text-['504C4C'] absolute mt-[-20px] ml-[-15px] xl:mt-[-25px] xl:ml-[-20px] text-[18px]"
                            onclick="confirmDelete('{{ $event->id }}')"><i
                                class="fa-solid fa-close text-md group-hover:text-red-700"></i></button>

                        <div class="mt-5 md:mt-0">
                            <h4 class="text-[20px] font-bold uppercase">{{ $event->sport_type }}</h4>
                            <p class="capitalize">{{ $event->event_name }}</p>
                        </div>
                        <div class="flex items-center gap-5">
                            <img src="{{ asset('assets/icons/Calendar.png') }}" class="w-[45px] h-[38px]"
                                alt="icon-calender">
                            <div>
                                <p>{{ \Carbon\Carbon::parse($event->date_of_event)->format('d F Y') }}</p>
                                <p>{{ \Carbon\Carbon::parse($event->start_time)->format('h:i A') }} -
                                    {{ \Carbon\Carbon::parse($event->end_time)->format('h:i A') }}
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-5">
                            <img src="{{ asset('assets/icons/Address.png') }}" class="w-[45px] h-[38px]"
                                alt="icon-address">
                            <div>
                                <p>{{ $event->address }}</p>
                            </div>
                        </div>
                        @if ($event->event_verify === 'V')
                            <div class="flex justify-between">
                                <a href="{{ route('dashboard-event-detail', ['id' => $event->id]) }}"
                                    class="h-[50px] shadow bg-[#070942] text-white flex items-center justify-center rounded-md text-[12px] w-[110px] xl:w-[130px]">View
                                    Game</a>
                                <a href="{{ route('dashboard-event-participant', ['id' => $event->id]) }}"
                                    class="h-[50px] shadow bg-[#070942] text-white rounded-md flex items-center justify-center text-[12px] w-[110px] xl:w-[130px]">View
                                    Participants</a>
                            </div>
                        @else
                            <p class="p-2 text-center text-yellow-600 bg-yellow-300 shadow rounded-xl">
                                waiting for verification</p>
                        @endif
                    </section>
                @endforeach

                {{-- ADD EVENT --}}
                <a href="{{ route('dashboard-event-add-sport') }}"
                    class="border w-full md:w-[45%] lg:w-[30%] shadow h-[365px] mb-10 p-5 xl:p-7 bg-[#EAEAEA] rounded-md flex flex-col justify-center items-center text-[#504C4C]">
                    <span class="text-[120px] font-bold opacity-50">+</span>
                    <span class="opacity-50">ADD EVENT</span>
                </a>

            </div>
        </x-layout.box-temp>
    </section>
</x-home.layout>
