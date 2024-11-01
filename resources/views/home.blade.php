<x-home.layout>
    {{-- main content start --}}
    {{-- menu user after login --}}
    {{-- <x-layout.menu-user /> --}}
    {{-- box wrapper for content --}}
    {{-- <section class="container mx-auto">
        <x-layout.box-temp title="BOX TITLE">
            
            Lorem, ipsum dolor sit amet consectetur adipisicing elit. Harum, saepe dignissimos? Qui id hic rerum cum
            eveniet maxime vero, ullam quasi explicabo quia minus vel ducimus tenetur molestias doloremque expedita!
        </x-layout.box-temp>
    </section> --}}
    <div class="relative mx-auto -mt-5 w-full">
        <div class="relative mx-auto w-[100%]">
            <img src=" {{ asset('assets/img/bgjumbotron.png') }}"
                class="absolute -z-10 mx-auto h-[75vh] w-full object-cover" alt="">
        </div>
        <div class="relative mx-auto w-full">
            <img src="{{ asset('assets/img/opacity1.png') }}" class="absolute -z-10 mx-auto h-[75vh] w-full"
                alt="">
        </div>
        <div class="relative mx-auto flex w-[90%] items-center">

            <div class="w-[50%]">
                <img src="{{ asset('/assets/img/jumbotron.png') }}" class="mt-24 h-[90%] w-[90%]" alt="">
            </div>
            <div class="">
                <h1 class="text-[40px] font-[700] text-white">Multi Sport Option Available</h1>
                <p class="text-[18px] font-[500] text-white">Why Play Less When You Can Play More</p>
                <div class="mt-20 flex gap-4 text-[18px] font-[700]">
                    <button class="rounded-l-full rounded-r-full bg-[#F5167E] px-3 py-4 text-white">Book & Play
                        Today</button>
                    <button class="rounded-l-full rounded-r-full border-2 border-white px-8 py-4 text-white">Learn
                        More</button>
                </div>
            </div>

        </div>
    </div>


    <div class="z-[999] mx-auto flex w-full max-w-4xl space-x-4 rounded-lg bg-darkblue p-6 text-white shadow-lg">
        <!-- Search Event -->
        <div class="flex-1">
            <label class="mb-1 block text-sm font-medium" for="search-event">Search Event</label>
            <input id="search-event" type="text" placeholder="Badminton"
                class="w-full border-b border-gray-400 bg-transparent text-lg font-semibold focus:border-white focus:outline-none" />
        </div>

        <!-- Place -->
        <div class="flex-1">
            <label class="mb-1 block text-sm font-medium" for="place">Place</label>
            <input id="place" type="text" placeholder="Kuala Lumpur"
                class="w-full border-b border-gray-400 bg-transparent text-lg font-semibold focus:border-white focus:outline-none" />
        </div>

        <!-- Time -->
        <div class="flex-1">
            <label class="mb-1 block text-sm font-medium" for="time">Time</label>
            <input id="place" type="date" placeholder="Kuala Lumpur"
                class="w-full border-b border-gray-400 bg-transparent text-lg font-semibold focus:border-white focus:outline-none" />
        </div>

    </div>

    <div class="mx-auto flex max-w-5xl justify-between p-6 text-darkblue">
        <h1 class="text-[40px] font-[400]">Upcoming Events</h1>
        <div class="my-auto flex h-[30px] gap-5">
            <select name="" id="" class="h-[40px] rounded-2xl px-3 py-2">
                <option value="">Weekdays</option>
            </select>
            <select name="" id="" class="h-[40px] rounded-2xl px-3 py-2">
                <option value="">Event Type</option>
            </select>
            <select name="" id="" class="h-[40px] rounded-2xl px-3 py-2">
                <option value="">Any Category</option>
            </select>
        </div>

    </div>

    <div class="mx-auto grid max-w-5xl grid-cols-1 gap-6 p-6 md:grid-cols-3">
        <!-- Card 1 -->
        <div class="overflow-hidden rounded-lg bg-white py-3 shadow-lg">
            <img src={{ asset('assets/img/card.png') }} alt="Piala Suka Suki 2024"
                class="h-48 w-full rounded-lg object-cover">
            <div class="flex justify-between p-2">
                <div class="">
                    <span class="text-xs font-semibold text-blue-500">BADMINTON</span>
                    <div class="mb-4 mt-2 items-center text-center">
                        <h1 class="text-sm font-bold text-indigo-600">APR</h1>
                        <p class="text-3xl font-bold text-gray-900">14</p>
                    </div>
                </div>
                <div class="">
                    <h3 class="text-lg font-semibold text-gray-900">Piala Suka Suki 2024</h3>
                    <div class="text-black">
                        <div class="flex">
                            <img class="h-[30px] w-[30px] object-contain" src={{ asset('assets/img/cardcalender.png') }}
                                alt="">
                            <div class="">
                                <h1 class="text-[12px]">Sunday</h1>
                                <p class="text-[10px]"> 7:00PM - 8:00 PM</p>
                            </div>
                        </div>
                        <div class="mt-4 flex">
                            <img class="h-[30px] w-[30px] object-contain" src={{ asset('assets/img/cardlocation.png') }}
                                alt="">
                            <div class="">
                                <h1 class="text-[12px]">X Park Sunway Court</h1>
                                <p class="text-[10px]"> Booked: Court 8, Court 6</p>
                            </div>
                        </div>
                        <div class="mt-4 flex">
                            <img class="h-[30px] w-[30px] object-contain" src={{ asset('assets/img/cardpeople.png') }}
                                alt="">
                            <div class="">
                                <h1 class="text-[12px]">Game is on! 3 Joined</h1>
                                <p class="text-[10px]"> Booking for another 2 players to join</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="overflow-hidden rounded-lg bg-white py-3 shadow-lg">
            <img src={{ asset('assets/img/card.png') }} alt="Piala Suka Suki 2024"
                class="h-48 w-full rounded-lg object-cover">
            <div class="flex justify-between p-2">
                <div class="">
                    <span class="text-xs font-semibold text-blue-500">BADMINTON</span>
                    <div class="mb-4 mt-2 items-center text-center">
                        <h1 class="text-sm font-bold text-indigo-600">APR</h1>
                        <p class="text-3xl font-bold text-gray-900">14</p>
                    </div>
                </div>
                <div class="">
                    <h3 class="text-lg font-semibold text-gray-900">Piala Suka Suki 2024</h3>
                    <div class="text-black">
                        <div class="flex">
                            <img class="h-[30px] w-[30px] rounded-lg object-contain"
                                src={{ asset('assets/img/cardcalender.png') }} alt="">
                            <div class="">
                                <h1 class="text-[12px]">Sunday</h1>
                                <p class="text-[10px]"> 7:00PM - 8:00 PM</p>
                            </div>
                        </div>
                        <div class="mt-4 flex">
                            <img class="h-[30px] w-[30px] object-contain"
                                src={{ asset('assets/img/cardlocation.png') }} alt="">
                            <div class="">
                                <h1 class="text-[12px]">X Park Sunway Court</h1>
                                <p class="text-[10px]"> Booked: Court 8, Court 6</p>
                            </div>
                        </div>
                        <div class="mt-4 flex">
                            <img class="h-[30px] w-[30px] object-contain" src={{ asset('assets/img/cardpeople.png') }}
                                alt="">
                            <div class="">
                                <h1 class="text-[12px]">Game is on! 3 Joined</h1>
                                <p class="text-[10px]"> Booking for another 2 players to join</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="overflow-hidden rounded-lg bg-white py-3 shadow-lg">
            <img src={{ asset('assets/img/card.png') }} alt="Piala Suka Suki 2024" class="h-48 w-full object-cover">
            <div class="flex justify-between p-2">
                <div class="">
                    <span class="text-xs font-semibold text-blue-500">BADMINTON</span>
                    <div class="mb-4 mt-2 items-center text-center">
                        <h1 class="text-sm font-bold text-indigo-600">APR</h1>
                        <p class="text-3xl font-bold text-gray-900">14</p>
                    </div>
                </div>
                <div class="">
                    <h3 class="text-lg font-semibold text-gray-900">Piala Suka Suki 2024</h3>
                    <div class="text-black">
                        <div class="flex">
                            <img class="h-[30px] w-[30px] object-contain"
                                src={{ asset('assets/img/cardcalender.png') }} alt="">
                            <div class="">
                                <h1 class="text-[12px]">Sunday</h1>
                                <p class="text-[10px]"> 7:00PM - 8:00 PM</p>
                            </div>
                        </div>
                        <div class="mt-4 flex">
                            <img class="h-[30px] w-[30px] object-contain"
                                src={{ asset('assets/img/cardlocation.png') }} alt="">
                            <div class="">
                                <h1 class="text-[12px]">X Park Sunway Court</h1>
                                <p class="text-[10px]"> Booked: Court 8, Court 6</p>
                            </div>
                        </div>
                        <div class="mt-4 flex">
                            <img class="h-[30px] w-[30px] object-contain" src={{ asset('assets/img/cardpeople.png') }}
                                alt="">
                            <div class="">
                                <h1 class="text-[12px]">Game is on! 3 Joined</h1>
                                <p class="text-[10px]"> Booking for another 2 players to join</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="overflow-hidden rounded-lg bg-white py-3 shadow-lg">
            <img src={{ asset('assets/img/card.png') }} alt="Piala Suka Suki 2024"
                class="h-48 w-full rounded-lg object-cover">
            <div class="flex justify-between p-2">
                <div class="">
                    <span class="text-xs font-semibold text-blue-500">BADMINTON</span>
                    <div class="mb-4 mt-2 items-center text-center">
                        <h1 class="text-sm font-bold text-indigo-600">APR</h1>
                        <p class="text-3xl font-bold text-gray-900">14</p>
                    </div>
                </div>
                <div class="">
                    <h3 class="text-lg font-semibold text-gray-900">Piala Suka Suki 2024</h3>
                    <div class="text-black">
                        <div class="flex">
                            <img class="h-[30px] w-[30px] object-contain"
                                src={{ asset('assets/img/cardcalender.png') }} alt="">
                            <div class="">
                                <h1 class="text-[12px]">Sunday</h1>
                                <p class="text-[10px]"> 7:00PM - 8:00 PM</p>
                            </div>
                        </div>
                        <div class="mt-4 flex">
                            <img class="h-[30px] w-[30px] object-contain"
                                src={{ asset('assets/img/cardlocation.png') }} alt="">
                            <div class="">
                                <h1 class="text-[12px]">X Park Sunway Court</h1>
                                <p class="text-[10px]"> Booked: Court 8, Court 6</p>
                            </div>
                        </div>
                        <div class="mt-4 flex">
                            <img class="h-[30px] w-[30px] object-contain" src={{ asset('assets/img/cardpeople.png') }}
                                alt="">
                            <div class="">
                                <h1 class="text-[12px]">Game is on! 3 Joined</h1>
                                <p class="text-[10px]"> Booking for another 2 players to join</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="overflow-hidden rounded-lg bg-white py-3 shadow-lg">
            <img src={{ asset('assets/img/card.png') }} alt="Piala Suka Suki 2024"
                class="h-48 w-full rounded-lg object-cover">
            <div class="flex justify-between p-2">
                <div class="">
                    <span class="text-xs font-semibold text-blue-500">BADMINTON</span>
                    <div class="mb-4 mt-2 items-center text-center">
                        <h1 class="text-sm font-bold text-indigo-600">APR</h1>
                        <p class="text-3xl font-bold text-gray-900">14</p>
                    </div>
                </div>
                <div class="">
                    <h3 class="text-lg font-semibold text-gray-900">Piala Suka Suki 2024</h3>
                    <div class="text-black">
                        <div class="flex">
                            <img class="h-[30px] w-[30px] rounded-lg object-contain"
                                src={{ asset('assets/img/cardcalender.png') }} alt="">
                            <div class="">
                                <h1 class="text-[12px]">Sunday</h1>
                                <p class="text-[10px]"> 7:00PM - 8:00 PM</p>
                            </div>
                        </div>
                        <div class="mt-4 flex">
                            <img class="h-[30px] w-[30px] object-contain"
                                src={{ asset('assets/img/cardlocation.png') }} alt="">
                            <div class="">
                                <h1 class="text-[12px]">X Park Sunway Court</h1>
                                <p class="text-[10px]"> Booked: Court 8, Court 6</p>
                            </div>
                        </div>
                        <div class="mt-4 flex">
                            <img class="h-[30px] w-[30px] object-contain" src={{ asset('assets/img/cardpeople.png') }}
                                alt="">
                            <div class="">
                                <h1 class="text-[12px]">Game is on! 3 Joined</h1>
                                <p class="text-[10px]"> Booking for another 2 players to join</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="overflow-hidden rounded-lg bg-white py-3 shadow-lg">
            <img src={{ asset('assets/img/card.png') }} alt="Piala Suka Suki 2024" class="h-48 w-full object-cover">
            <div class="flex justify-between p-2">
                <div class="">
                    <span class="text-xs font-semibold text-blue-500">BADMINTON</span>
                    <div class="mb-4 mt-2 items-center text-center">
                        <h1 class="text-sm font-bold text-indigo-600">APR</h1>
                        <p class="text-3xl font-bold text-gray-900">14</p>
                    </div>
                </div>
                <div class="">
                    <h3 class="text-lg font-semibold text-gray-900">Piala Suka Suki 2024</h3>
                    <div class="text-black">
                        <div class="flex">
                            <img class="h-[30px] w-[30px] object-contain"
                                src={{ asset('assets/img/cardcalender.png') }} alt="">
                            <div class="">
                                <h1 class="text-[12px]">Sunday</h1>
                                <p class="text-[10px]"> 7:00PM - 8:00 PM</p>
                            </div>
                        </div>
                        <div class="mt-4 flex">
                            <img class="h-[30px] w-[30px] object-contain"
                                src={{ asset('assets/img/cardlocation.png') }} alt="">
                            <div class="">
                                <h1 class="text-[12px]">X Park Sunway Court</h1>
                                <p class="text-[10px]"> Booked: Court 8, Court 6</p>
                            </div>
                        </div>
                        <div class="mt-4 flex">
                            <img class="h-[30px] w-[30px] object-contain" src={{ asset('assets/img/cardpeople.png') }}
                                alt="">
                            <div class="">
                                <h1 class="text-[12px]">Game is on! 3 Joined</h1>
                                <p class="text-[10px]"> Booking for another 2 players to join</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="mx-auto mb-12 mt-7 w-[15%]">
        <button class="w-full rounded-l-full rounded-r-full border-2 border-[#3D37F1] p-4 text-[#3D37F1]">Load
            More</button>
    </div>




</x-home.layout>
