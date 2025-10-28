@php
use Carbon\Carbon;
@endphp
<x-home.layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    {{-- main content start --}}
    {{-- menu user after login --}}
    {{-- <x-layout.menu-user /> --}}
    {{-- box wrapper for content --}}
    <div class="relative mx-auto -mt-5 h-[78vh] w-full">

        <!-- Background Images -->
        <div class="relative w-full mx-auto">
            <img src="{{ asset('assets/img/Header.png') }}"
                class="absolute -z-10 mx-auto h-[80vh] w-full sm:h-[85vh] md:h-[85vh]" alt="">
        </div>

        <!-- Content Section -->
        <div
            class="relative mx-auto flex w-[90%] flex-col items-center justify-between p-4 md:flex-row md:space-x-8 lg:space-x-12">

            <!-- Left Text -->
            <div class="mt-6 w-full flex flex-col items-center justify-center text-center md:mt-28 md:w-[60%] md:items-start md:text-left">
                <h1 class="font-bold font-akshar text-[40px] sm:text-[48px] font-[400] text-brownblack  md:text-[58px] lgg:text-[64px] text-left animate-popUp">
                BE SPIRITED FEARLESS <br>
                AN EVERYDAY ATHLETE
            </h1>
            
            <p class="mt-2 font-dmsans text-[8px] font-medium text-darkgrey md:text-[12px] lg:text-[16px] text-left animate-popUp">
                Why Play Less? Your passion for sports can create unforgettable experiences for participants. 
                Let's team up to
                bring more thrilling events to life!
            </p>
            
            <!-- Buttons aligned with the text -->
             <div class="mt-8 flex flex-col gap-4 font-dmsans text-[16px] font-[700] md:flex-row md:items-start md:gap-6 md:mt-6">
                <a href="{{ route('registSportOrganization') }}"
                class="border-2 border-[#BC0C0C] bg-[#BC0C0C] px-6 py-3 text-white md:px-3 md:py-4">
                Sign Up As Sport Organizer
            </a>
            
           
        </div>
    </div>

            <!-- right Image -->
             <div class="flex w-full justify-center md:w-[40%] md:justify-start relative">
                <img src="{{ asset('/assets/img/character.png') }}"
                 class="mt-12 h-[30%] w-[30%] md:mt-24 md:h-[70%] md:w-[70%] md:translate-x-24 animate-popUp" alt="">
            </div>
            </div>
    </div>
    
    <!--scroll image -->
    <div class="relative mx-auto mt-10 w-full px-4">
        <div class="overflow-x-scroll scrollbar-hide flex gap-4 py-6 bg-white rounded-lg">
            <!-- image 1 -->
            <div class="min-w-[300px] h-[200px] flex-shrink-0 bg-white rounded-lg shadow-md">
                <img src="{{ asset('assets/img/badminton1.png') }}" alt="Badminton"
                class="w-full h-full object-cover rounded-lg">
            </div>
            <!-- image 2 -->
            <div class="min-w-[300px] h-[200px] flex-shrink-0 bg-white rounded-lg shadow-md">
                <img src="{{ asset('assets/img/swimming1.png') }}" alt="Swimming"
                class="w-full h-full object-cover rounded-lg">
            </div>
            <!-- image 3 -->
            <div class="min-w-[300px] h-[200px] flex-shrink-0 bg-white rounded-lg shadow-md">
                <img src="{{ asset('assets/img/football1.png') }}" alt="Football"
                class="w-full h-full object-cover rounded-lg">
            </div>
            <!-- image 4 -->
            <div class="min-w-[300px] h-[200px] flex-shrink-0 bg-white rounded-lg shadow-md">
                 <img src="{{ asset('assets/img/tennis1.png') }}" alt="Tennis"
                class="w-full h-full object-cover rounded-lg">
            </div>
        </div>
    </div>
    
    
    <div class="flex flex-col items-center md:flex-row px-4 py-20 bg-white">
        <!-- left 3 images -->
         <div class="flex flex-col items-center  md:flex-row  ">
            <!-- Image 1 -->
            <img src="{{ asset('assets/img/card1.png') }}" alt="Image 1" class="w-full md:w-[35%] ">
            <!-- Image 2 -->
            <img src="{{ asset('assets/img/card2.png') }}" alt="Image 2" class="w-full md:w-[35%] ">
            <!-- Image 3 -->
            <img src="{{ asset('assets/img/card3.png') }}" alt="Image 3" class="w-full md:w-[35%] ">
  </div>
  
        <div class="mt-8 md:mt-0 md:ml-12 text-center md:text-left">
            <h1 class="text-7xl font-akshar font-bold text-darkblue">WE ARE <span class="text-red-500"><br>SPORTHUB</span></h1>
            <p class="mt-4 text-gray-700">
                We empower sports communities to thrive by connecting enthusiasts, players, and organizers
                <br>in a unified platform 
                that celebrates the joy of sports and physical activity.
            </p>
            <p class="mt-4 text-gray-700">
                Our platform fosters engagement beyond the game, 
                creating a space for individuals to connect, participate in
                events, and share their love for sports.
            </p>
            <p class="mt-4 text-gray-700">
                By partnering with organizers, communities, and sponsors,
                we create unique experiences that elevate sports culture
                and inspire everyone to lead active, fulfilling lives.
            </p>
        </div>
    </div>


        <div class="relative overflow-hidden whitespace-nowrap h-40 bg-lightgrey">
            <div class="inline-block p-6 animate-marquee font-akshar font-bold text-8xl uppercase tracking-widest text-[#BC0C0C]">
                UPCOMING EVENTS &nbsp &nbsp &nbsp UPCOMING EVENTS &nbsp &nbsp &nbsp UPCOMING EVENTS &nbsp &nbsp &nbsp 
                UPCOMING EVENTS &nbsp &nbsp &nbsp UPCOMING EVENTS
            </div>
        </div>

            <!--animation-->
            <style>
             @keyframes popUp {
                 0% {
                     transform: translateY(10px);
                     opacity: 0;
                    }
                    
                100% {
                     transform: translateY(0);
                     opacity: 1;
                     }
                    }
                    .animate-popUp {
                    animation: popUp 5s ease-out;
                    animation-fill-mode: forwards;
                    }
                    .relative {
                    position: relative;
                    }
                    .scrollbar-hide {
                    -ms-overflow-style: none; /* IE and Edge */
                    scrollbar-width: none; /* Firefox */
                    }
                    .scrollbar-hide::-webkit-scrollbar {
                    display: none; /* Chrome, Safari, and Opera */
                    }
            </style>      
  


    <form action="{{ route('home') }}" method="GET" class="z-[999] mx-auto mt-[-30px] md:mt-10 flex w-11/12 max-w-5xl space-x-4 rounded-lg bg-brownblack p-6 text-white shadow-lg">
        <div class="flex-1">
            <label class="mb-1 block text-[16px] font-medium" for="search-event">Search Event</label>
            <input id="search-event" name="search_event" type="text" placeholder="Sport"
                class="w-full border-b border-gray-400 bg-transparent text-sm font-semibold focus:border-white placeholder:text-gray-200/50 placeholder:text-base focus:outline-none smm:text-sm mdd:text-[22px] lgg:text-[22px]" value="{{ old('search_event', request()->input('search_event')) }}" />
        </div>
        <div class="flex-1">
            <label class="mb-1 block text-[16px] font-medium" for="place">Place</label>
            <input id="place" name="place" type="text" placeholder="City"
                class="w-full border-b placeholder:text-gray-200/50 placeholder:text-base border-gray-400 bg-transparent text-sm font-semibold focus:border-white focus:outline-none smm:text-sm mdd:text-[22px] lgg:text-[22px]" value="{{ old('place', request()->input('place')) }}" />
        </div>
        <div class="flex-1">
            <label class="mb-1 block text-[16px] font-medium" for="time">Time</label>
            <input id="time" name="time" type="time" placeholder="Any Time"
                class="w-full border-b border-gray-400 bg-transparent text-sm font-semibold focus:border-white focus:outline-none smm:text-sm mdd:text-[22px] lgg:text-[22px]" value="{{ old('time', request()->input('time')) }}" />
        </div>
        <button type="submit" class="px-6 py-2 text-white bg-[#BC0C0C] rounded-lg font-bold active:scale-105">Search</button>
    </form>
        

    <div id="game"

        class="justify-center block max-w-5xl py-6 mx-auto mt-10 font-dmsans text-brownblack md:flex md:justify-between lg:flex lg:justify-between">
        <h1 class="text-center font-akshar text-[20px] font-[400] sm:text-[25px] md:text-[29px] lg:text-[35px]">Explore More Events</h1>
        <div
            class="mt-10 flex h-[30px] items-center justify-center gap-1 font-dmsans text-[14px] font-[500] sm:text-[14px] md:my-auto md:items-end md:justify-end md:gap-2 lg:my-auto lg:items-end lg:justify-end lg:gap-5 lg:text-[18px] xl:my-auto">

            <form method="GET" action="{{ route('home') }}" class="flex gap-3">
                <!-- Pass along previous values -->
                <input type="hidden" name="search_event" value="{{ old('search_event', request()->input('search_event')) }}">
                <input type="hidden" name="place" value="{{ old('place', request()->input('place')) }}">
                <input type="hidden" name="time" value="{{ old('time', request()->input('time')) }}">

                <!-- Weekdays/Weekend -->
                <select name="day_type" class="h-[40px] rounded-2xl px-2">
                    <option value="">Select Day Type</option>
                    <option value="weekdays" {{ request('day_type') == 'weekdays' ? 'selected' : '' }}>Weekdays</option>
                    <option value="weekend" {{ request('day_type') == 'weekend' ? 'selected' : '' }}>Weekend</option>
                </select>

                <!-- Event Type -->
                <select name="sport_type" class="h-[40px] rounded-2xl px-3 py-2">
                    <option value="">Event Type</option>
                    @foreach ($sportTypes as $type)
                    <option value="{{ $type }}" {{ request('sport_type') == $type ? 'selected' : '' }}>
                        {{ ucfirst($type) }}
                    </option>
                    @endforeach
                </select>

              

                <button type="submit" class="h-[40px] px-4 py-2 bg-[#BC0C0C] text-white rounded-2xl active:scale-105">Filter</button>
            </form>
        </div>

    </div>


    {{-- EVENT --}}
    <div id="event-container" class="grid w-11/12 max-w-5xl grid-cols-1 gap-6 py-6 mx-auto font-dmsans md:grid-cols-3">
        <!-- Card 1 -->
        @if(isset($message) && $message)
        <div class="flex justify-center mt-4 font-semibold text-red-500">
            {{ $message }}
        </div>
        @endif

        @foreach ($events as $event)
        @php
        // dd($event->data_of_event);
        $date = Carbon::createFromFormat('Y-m-d', $event->date_of_event);
        @endphp
        <div class="py-3 overflow-hidden bg-white rounded-lg shadow-lg">
            <img src="{{ asset('storage/' . $event['event_photo'] ) }}" alt="Piala Suka Suki 2024"
                class="object-cover w-full h-48 rounded-lg">
            <div class="flex justify-between px-8 md:px-0 lg:p-2">
                <div class="font-[700]">
                    <span class="text-xs text-blue-500 capitalize">{{ $event['sport_type'] }}</span>
                    <div class="items-center mt-2 mb-4 text-center">
                        <h1 class="text-sm font-bold text-indigo-600">{{ $date->format('F') }}</h1>
                        <p class="text-3xl font-bold text-gray-900">{{ $date->day }}</p>
                        <p class="text-sm font-bold text-indigo-600">{{ $date->year }}</p>
                    </div>
                </div>
                <div class="px-4">
                    <h2 class="text-lg font-[700] text-gray-900 capitalize">{{ $event->event_name }}</h2>

                    <div class="text-black">
                        <div class="flex font-[400]">
                            <img class="h-[30px] w-[30px] object-contain" src={{ asset('assets/img/cardcalender.png') }}
                                alt="">
                            <div class="">
                                <h1 class="text-[12px]">{{ $date->format('l') }}</h1>
                                <p class="text-[10px]">{{ \Carbon\Carbon::parse($event->start_time)->format('h:i A') }} -
                                    {{ \Carbon\Carbon::parse($event->end_time)->format('h:i A') }}
                                </p>

                            </div>
                        </div>
                        <div class="flex mt-4">
                            <img class="h-[30px] w-[30px] object-contain" src={{ asset('assets/img/cardlocation.png') }}
                                alt="">
                            <div class="">
                                <h1 class="text-[12px]">{{ $event->address }}</h1>
                                <p class="place-name-{{ $loop->index }} text-[10px]"></p>

                            </div>
                        </div>
                        <div class="flex mt-4">
                            <img class="h-[30px] w-[30px] object-contain" src={{ asset('assets/img/cardpeople.png') }}
                                alt="">
                            <div class="">
                                <h1 class="text-[12px]">Game is on! {{ $event->participants_count }} Joined</h1>
                                <p class="text-[10px]">Booking for another {{ $event->max_participants - $event->participants_count }} players to join</p>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- found address by coordinat with API  --}}
        <script>
            // Reverse geocoding untuk setiap event
            fetch(`https://nominatim.openstreetmap.org/reverse?lat={{ $event->latitude }}&lon={{ $event->longitude }}&format=json`)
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

    <div id="loading-indicator" class="hidden mt-4 text-center">
        <p class="text-gray-500">Loading...</p>
    </div>

    <div class="mx-auto mb-12 mt-7 w-[50%] font-dmsans font-[700] smm:w-[35%] mdd:w-[22%] lgg:w-[19%] xll:w-[15%]">
        <button id="load-more-btn" data-offset="3"
            class="w-full rounded-l-full rounded-r-full border-2 border-brownblack p-4 text-brownblack hover:text-white hover:bg-brownblack">Load
            More</button>
    </div>

    <script>
        document.getElementById('load-more-btn').addEventListener('click', function() {
            const btn = this; // Reference to the "Load More" button
            const offset = parseInt(btn.dataset.offset, 6); // Get current offset from the button's data attribute
            const limit = 200; // Number of events to load per request
            const loadingIndicator = document.getElementById('loading-indicator'); // Reference to the loading indicator

            // Capture the current filter values from input fields
            const searchTerm = document.getElementById('search-event').value; // Get the value from the search input
            const place = document.getElementById('place').value; // Get the value from the place input
            const time = document.getElementById('time').value; // Get the value from the time input
            const dayType = document.querySelector('select[name="day_type"]').value; // Get value from day type select dropdown
            const sportType = document.querySelector('select[name="sport_type"]').value; // Get value from sport type select dropdown

            // Show loading indicator and disable button to prevent multiple clicks
            loadingIndicator.classList.remove('hidden');
            btn.disabled = true;

            // Send an AJAX request to fetch more events, including the filters
            fetch(`?offset=${offset}&limit=${limit}&search_event=${encodeURIComponent(searchTerm)}&place=${encodeURIComponent(place)}&time=${encodeURIComponent(time)}&day_type=${encodeURIComponent(dayType)}&sport_type=${encodeURIComponent(sportType)}`, {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest', // Indicate an AJAX request
                    },
                })
                .then(response => response.json()) // Parse JSON response
                .then(data => {
                    const eventContainer = document.getElementById('event-container'); // Container for event cards
                    const events = data.events;

                    if (events.length > 0) {
                        // Add each event to the event container
                        events.forEach((event, index) => {
                            const date = new Date(event.date_of_event); // Convert event date
                            const startTime = new Date(`1970-01-01T${event.start_time}`); // Convert start time
                            const endTime = new Date(`1970-01-01T${event.end_time}`); // Convert end time

                            const eventCard = ` 
                          <div class="py-3 overflow-hidden bg-white rounded-lg shadow-lg">
                            <img src="/storage/${event.event_photo}" alt="${event.event_name}" class="object-cover w-full h-48 rounded-lg">
                            <div class="flex justify-between px-8 md:px-0 lg:p-2">
                                <div class="font-bold">
                                    <span class="text-xs text-blue-500 capitalize">${event.sport_type}</span>
                                    <div class="items-center mt-2 mb-4 text-center">
                                        <h1 class="text-sm font-bold text-indigo-600">${date.toLocaleString('default', { month: 'long' })}</h1>
                                        <p class="text-3xl font-bold text-gray-900">${date.getDate()}</p>
                                        <p class="text-sm font-bold text-indigo-600">${date.getFullYear()}</p>
                                    </div>
                                </div>
                                <div class="px-4">
                                    <h2 class="text-lg font-bold text-gray-900 capitalize">${event.event_name}</h2>
                                    <div class="text-black">
                                        <div class="flex font-normal">
                                            <img class="h-[30px] w-[30px] object-contain" src="/assets/img/cardcalender.png" alt="calendar icon">
                                            <div>
                                                <h1 class="text-[12px]">${date.toLocaleString('default', { weekday: 'long' })}</h1>
                                                <p class="text-[10px]">${startTime.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })} - ${endTime.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}</p>
                                            </div>
                                        </div>
                                        <div class="flex mt-4">
                                            <img class="h-[30px] w-[30px] object-contain" src="/assets/img/cardlocation.png" alt="location icon">
                                            <div>
                                                <h1 class="text-[12px]">${event.address}</h1>
                                                <h1 class="text-[12px]" id="event-address-${index}">Loading address...</h1>
                                            </div>
                                        </div>
                                        <div class="flex mt-4">
                                            <img class="h-[30px] w-[30px] object-contain" src="/assets/img/cardpeople.png" alt="people icon">
                                            <div>
                                                <h1 class="text-[12px]">Game is on! ${event.participants_count} Joined</h1>
                                                <p class="text-[10px]">Booking for another ${event.max_participants - event.participants_count} players to join</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </div>
                    `;
                            eventContainer.innerHTML += eventCard;

                            // Perform reverse geocoding for the event's location
                            if (event.latitude && event.longitude) {
                                fetch(`https://nominatim.openstreetmap.org/reverse?lat=${event.latitude}&lon=${event.longitude}&format=json`)
                                    .then(response => response.json())
                                    .then(data => {
                                        const addressElement = document.getElementById(`event-address-${index}`);
                                        addressElement.textContent = data.display_name || "Address not found";
                                    })
                                    .catch(error => {
                                        console.error('Error:', error);
                                        const addressElement = document.getElementById(`event-address-${index}`);
                                        addressElement.textContent = "Error retrieving address";
                                    });
                            }
                        });

                        // Update offset for the next load
                        btn.dataset.offset = offset + limit;
                    } else {
                        // Hide the button if no more events are found
                        btn.style.display = 'none';
                    }
                })
                .catch(error => {
                    console.error('Error fetching events:', error);
                })
                .finally(() => {
                    // Hide the loading indicator and re-enable the button
                    loadingIndicator.classList.add('hidden');
                    btn.disabled = false;
                });
        });
    </script>





</x-home.layout>
