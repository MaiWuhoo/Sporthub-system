<x-home.layout>
    {{-- main content start --}}
    {{-- menu user after login --}}
    {{-- <x-layout.menu-user /> --}}
    {{-- box wrapper for content --}}
    <div class="relative mx-auto -mt-5 h-[78vh] w-full">
        <!-- Background Images -->
        <div class="relative mx-auto w-full">
            <img src="{{ asset('assets/img/bgjumbotron.png') }}"
                class="absolute -z-10 mx-auto h-[80vh] w-full object-cover sm:h-[85vh] md:h-[85vh]" alt="">
        </div>
        <div class="relative mx-auto w-full">
            <img src="{{ asset('assets/img/opacity80.png') }}"
                class="absolute -z-10 mx-auto h-[80vh] w-full sm:h-[85vh] md:h-[85vh]" alt="">
        </div>

        <!-- Content Section -->
        <div
            class="relative mx-auto flex w-[90%] flex-col items-center justify-between p-4 md:flex-row md:space-x-8 lg:space-x-12">

            <!-- Left Image -->
            <div class="flex w-full justify-center md:w-[50%] md:justify-start">
                <img src="{{ asset('/assets/img/jumbotron.png') }}"
                    class="mt-12 h-[50%] w-[50%] md:mt-24 md:h-[90%] md:w-[90%]" alt="">
            </div>

            <!-- Text and Buttons -->
            <div
                class="mt-6 w-full flex flex-col items-center justify-center text-center md:mt-28 md:w-[50%] md:text-left">
                <h1
                    class="xll:text-[40px]: font-acme text-[20px] font-[400] text-white sm:text-[20px] mdd:text-[30px] lgg:text-[30px] text-center">
                    Multi sports option available!</h1>
                <p
                    class="mt-2 font-acme text-[12px] font-medium text-white md:text-[16px] lg:text-[18px] text-center md:px-10">
                    Why play less when you can play more
                </p>

                <div
                    class="mt-8 flex flex-col justify-center gap-4 font-dmsans text-[16px] font-[700] md:flex-row md:justify-start md:text-[16px] lg:text-[18px] lgg:mt-32">
                    @if (auth()->user()->isSportOrganizer())
                        <a href="{{ route('view-event') }}"
                            class="rounded-full border-2 border-white bg-[#F5167E] px-6 py-3 text-white md:px-3 md:py-4">Create
                            Now</a>
                    @else
                        <a href="{{ route('game') }}"
                            class="rounded-full border-2 border-white bg-[#F5167E] px-6 py-3 text-white md:px-3 md:py-4">Join
                            Now</a>
                    @endif
                    <button class="rounded-full border-2 border-white px-8 py-3 text-white md:py-4">Learn More</button>
                </div>
            </div>

        </div>
    </div>



    <div
        class="z-[999] mx-auto mt-[-30px] md:mt-10 flex w-11/12 max-w-5xl space-x-4 rounded-lg bg-darkblue p-6 text-white shadow-lg">
        <!-- Search Event -->
        <div class="flex-1">
            <label class="mb-1 block text-[16px] font-medium" for="search-event">Search Event</label>
            <input id="search-event" type="text" placeholder="Badminton"
                class="w-full border-b border-gray-400 bg-transparent text-sm font-semibold focus:border-white focus:outline-none smm:text-sm mdd:text-[22px] lgg:text-[22px]" />
        </div>

        <!-- Place -->
        <div class="flex-1">
            <label class="mb-1 block text-[16px] font-medium" for="place">Place</label>
            <input id="place" type="text" placeholder="Kuala Lumpur"
                class="w-full border-b border-gray-400 bg-transparent text-sm font-semibold focus:border-white focus:outline-none smm:text-sm mdd:text-[22px] lgg:text-[22px]" />
        </div>

        <!-- Time -->
        <div class="flex-1">
            <label class="mb-1 block text-[16px] font-medium" for="time">Time</label>
            <input id="place" type="text" placeholder="Any Time"
                class="w-full border-b border-gray-400 bg-transparent text-sm font-semibold focus:border-white focus:outline-none smm:text-sm mdd:text-[22px] lgg:text-[22px]" />
        </div>

    </div>

    <div
        class="mx-auto mt-10 block max-w-5xl justify-center py-6 font-dmsans text-darkblue md:flex md:justify-between lg:flex lg:justify-between">
        <h1 class="text-center font-acme text-[20px] font-[400] sm:text-[25px] md:text-[29px] lg:text-[40px]">Upcoming
            Events</h1>
        <div
            class="mt-10 flex h-[30px] items-center justify-center gap-1 font-dmsans text-[14px] font-[500] sm:text-[14px] md:my-auto md:items-end md:justify-end md:gap-2 lg:my-auto lg:items-end lg:justify-end lg:gap-5 lg:text-[18px] xl:my-auto">
            <select name="" id="" class="2 h-[40px] rounded-2xl px-2">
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


    <div class="mx-auto grid w-11/12 max-w-5xl grid-cols-1 gap-6 py-6 font-dmsans md:grid-cols-3">
        <!-- Card 1 -->
        <div class="overflow-hidden rounded-lg bg-white py-3 shadow-lg">
            <img src={{ asset('assets/img/card.png') }} alt="Piala Suka Suki 2024"
                class="h-48 w-full rounded-lg object-cover">
            <div class="flex justify-between px-8 md:px-0 lg:p-2">
                <div class="font-[700]">
                    <span class="text-xs text-blue-500">BADMINTON</span>
                    <div class="mb-4 mt-2 items-center text-center">
                        <h1 class="text-sm font-bold text-indigo-600">APR</h1>
                        <p class="text-3xl font-bold text-gray-900">14</p>
                    </div>
                </div>
                <div class="px-4">
                    <h3 class="text-lg font-[700] text-gray-900">Piala Suka Suki 2024</h3>
                    <div class="text-black">
                        <div class="flex font-[400]">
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
            <div class="flex justify-between px-8 md:px-0 lg:p-2">
                <div class="font-[700]">
                    <span class="text-xs text-blue-500">BADMINTON</span>
                    <div class="mb-4 mt-2 items-center text-center">
                        <h1 class="text-sm font-bold text-indigo-600">APR</h1>
                        <p class="text-3xl font-bold text-gray-900">14</p>
                    </div>
                </div>
                <div class="px-4">
                    <h3 class="text-lg font-[700] text-gray-900">Piala Suka Suki 2024</h3>
                    <div class="text-black">
                        <div class="flex font-[400]">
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
            <div class="flex justify-between px-8 md:px-0 lg:p-2">
                <div class="font-[700]">
                    <span class="text-xs text-blue-500">BADMINTON</span>
                    <div class="mb-4 mt-2 items-center text-center">
                        <h1 class="text-sm font-bold text-indigo-600">APR</h1>
                        <p class="text-3xl font-bold text-gray-900">14</p>
                    </div>
                </div>
                <div class="px-4">
                    <h3 class="text-lg font-[700] text-gray-900">Piala Suka Suki 2024</h3>
                    <div class="text-black">
                        <div class="flex font-[400]">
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
            <div class="flex justify-between px-8 md:px-0 lg:p-2">
                <div class="font-[700]">
                    <span class="text-xs text-blue-500">BADMINTON</span>
                    <div class="mb-4 mt-2 items-center text-center">
                        <h1 class="text-sm font-bold text-indigo-600">APR</h1>
                        <p class="text-3xl font-bold text-gray-900">14</p>
                    </div>
                </div>
                <div class="px-4">
                    <h3 class="text-lg font-[700] text-gray-900">Piala Suka Suki 2024</h3>
                    <div class="text-black">
                        <div class="flex font-[400]">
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
            <div class="flex justify-between px-8 md:px-0 lg:p-2">
                <div class="font-[700]">
                    <span class="text-xs text-blue-500">BADMINTON</span>
                    <div class="mb-4 mt-2 items-center text-center">
                        <h1 class="text-sm font-bold text-indigo-600">APR</h1>
                        <p class="text-3xl font-bold text-gray-900">14</p>
                    </div>
                </div>
                <div class="px-4">
                    <h3 class="text-lg font-[700] text-gray-900">Piala Suka Suki 2024</h3>
                    <div class="text-black">
                        <div class="flex font-[400]">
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
            <div class="flex justify-between px-8 md:px-0 lg:p-2">
                <div class="font-[700]">
                    <span class="text-xs text-blue-500">BADMINTON</span>
                    <div class="mb-4 mt-2 items-center text-center">
                        <h1 class="text-sm font-bold text-indigo-600">APR</h1>
                        <p class="text-3xl font-bold text-gray-900">14</p>
                    </div>
                </div>
                <div class="px-4">
                    <h3 class="text-lg font-[700] text-gray-900">Piala Suka Suki 2024</h3>
                    <div class="text-black">
                        <div class="flex font-[400]">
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

    <div class="mx-auto mb-12 mt-7 w-[50%] font-dmsans font-[700] smm:w-[35%] mdd:w-[22%] lgg:w-[19%] xll:w-[15%]">
        <button class="w-full rounded-l-full rounded-r-full border-2 border-[#3D37F1] p-4 text-[#3D37F1]">Load
            More</button>
    </div>




</x-home.layout>
