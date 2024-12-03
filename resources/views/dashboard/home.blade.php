<<<<<<< HEAD
@php
use Carbon\Carbon;
@endphp
=======
        @php
            use Carbon\Carbon;
        @endphp
>>>>>>> dev
<x-home.layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    @include('sweetalert::alert')
    {{-- main content start --}}
    {{-- menu user after login --}}
    {{-- <x-layout.menu-user /> --}}
    {{-- box wrapper for content --}}
    <div class="relative mx-auto -mt-5 h-[78vh] w-full">
        <!-- Background Images -->
        <div class="relative w-full mx-auto">
            <img src="{{ asset('assets/img/bgjumbotron.png') }}"
                class="absolute -z-10 mx-auto h-[80vh] w-full object-cover sm:h-[85vh] md:h-[85vh]" alt="">
        </div>
        <div class="relative w-full mx-auto">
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
<<<<<<< HEAD
                    <a href="{{ route('view-event') }}"
                        class="rounded-full border-2 border-white bg-[#F5167E] px-6 py-3 text-white md:px-3 md:py-4">Create
                        Now</a>
                    @else
                    <a href="#game"
                        class="rounded-full border-2 border-white bg-[#F5167E] px-6 py-3 text-white md:px-3 md:py-4">Join
                        Now</a>
=======
                        <a href="{{ route('view-event') }}"
                            class="rounded-full border-2 border-white bg-[#F5167E] px-6 py-3 text-white md:px-3 md:py-4">Create
                            Now</a>
                    @else
                        <a href="#game"
                            class="rounded-full border-2 border-white bg-[#F5167E] px-6 py-3 text-white md:px-3 md:py-4">Join
                            Now</a>
>>>>>>> dev
                    @endif
                    <button class="px-8 py-3 text-white border-2 border-white rounded-full md:py-4">Learn More</button>
                </div>
            </div>

        </div>
    </div>

<<<<<<< HEAD
    <form action="{{ route('homeDash') }}" method="GET" class="z-[999] mx-auto mt-[-30px] md:mt-10 flex w-11/12 max-w-5xl space-x-4 rounded-lg bg-darkblue p-6 text-white shadow-lg">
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
        <button type="submit" class="px-6 py-2 text-white bg-[#F5167E] rounded-lg active:scale-105">Search</button>
    </form>

=======


    <form action="{{ route('homeDash') }}" method="GET" class="z-[999] mx-auto mt-[-30px] md:mt-10 flex w-11/12 max-w-5xl space-x-4 rounded-lg bg-darkblue p-6 text-white shadow-lg">
        <!-- Search Event -->
        <div class="flex-1">
            <label class="mb-1 block text-[16px] font-medium" for="search-event">Search Event</label>
            <input id="search-event" name="search_event" type="text" placeholder="Sport"
                class="w-full border-b border-gray-400 bg-transparent text-sm font-semibold focus:border-white placeholder:text-gray-200/50 placeholder:text-base focus:outline-none smm:text-sm mdd:text-[22px] lgg:text-[22px]" value="{{ request()->input('search_event') }}" />
        </div>
    
        <!-- Place -->
        <div class="flex-1">
            <label class="mb-1 block text-[16px] font-medium" for="place">Place</label>
            <input id="place" name="place" type="text" placeholder="City"
                class="w-full border-b placeholder:text-gray-200/50 placeholder:text-base border-gray-400 bg-transparent text-sm font-semibold focus:border-white focus:outline-none smm:text-sm mdd:text-[22px] lgg:text-[22px]" value="{{ request()->input('place') }}" />
        </div>
    
        <!-- Time -->
        <div class="flex-1">
            <label class="mb-1 block text-[16px] font-medium" for="time">Time</label>
            <input id="time" name="time" type="time" placeholder="Any Time"
                class="w-full border-b border-gray-400 bg-transparent text-sm font-semibold focus:border-white focus:outline-none smm:text-sm mdd:text-[22px] lgg:text-[22px]" value="{{ request()->input('time') }}" />
        </div>
    
        <button type="submit" class="px-6 py-2 text-white bg-[#F5167E] rounded-lg active:scale-105">Search</button>
    </form>
    
>>>>>>> dev

    <div id="game"
        class="justify-center block max-w-5xl py-6 mx-auto mt-10 font-dmsans text-darkblue md:flex md:justify-between lg:flex lg:justify-between">
        <h1 class="text-center font-acme text-[20px] font-[400] sm:text-[25px] md:text-[29px] lg:text-[40px]">Upcoming
            Events</h1>
<<<<<<< HEAD
        <div
            class="mt-10 flex h-[30px] items-center justify-center gap-1 font-dmsans text-[14px] font-[500] sm:text-[14px] md:my-auto md:items-end md:justify-end md:gap-2 lg:my-auto lg:items-end lg:justify-end lg:gap-5 lg:text-[18px] xl:my-auto">

            <form method="GET" action="{{ route('homeDash') }}" class="flex gap-3">
                <!-- Pass along previous values -->
                <input type="hidden" name="search_event" value="{{ old('search_event', request()->input('search_event')) }}">
                <input type="hidden" name="place" value="{{ old('place', request()->input('place')) }}">
                <input type="hidden" name="time" value="{{ old('time', request()->input('time')) }}">

=======
            <div
            class="mt-10 flex h-[30px] items-center justify-center gap-1 font-dmsans text-[14px] font-[500] sm:text-[14px] md:my-auto md:items-end md:justify-end md:gap-2 lg:my-auto lg:items-end lg:justify-end lg:gap-5 lg:text-[18px] xl:my-auto">
            <form method="GET" action="{{ route('homeDash') }}" class="flex gap-3">
>>>>>>> dev
                <!-- Weekdays/Weekend -->
                <select name="day_type" class="h-[40px] rounded-2xl px-2">
                    <option value="">Select Day Type</option>
                    <option value="weekdays" {{ request('day_type') == 'weekdays' ? 'selected' : '' }}>Weekdays</option>
                    <option value="weekend" {{ request('day_type') == 'weekend' ? 'selected' : '' }}>Weekend</option>
                </select>
<<<<<<< HEAD

=======
        
>>>>>>> dev
                <!-- Event Type -->
                <select name="sport_type" class="h-[40px] rounded-2xl px-3 py-2">
                    <option value="">Event Type</option>
                    @foreach ($sportTypes as $type)
<<<<<<< HEAD
                    <option value="{{ $type }}" {{ request('sport_type') == $type ? 'selected' : '' }}>
                        {{ ucfirst($type) }}
                    </option>
                    @endforeach
                </select>

=======
                        <option value="{{ $type }}" {{ request('sport_type') == $type ? 'selected' : '' }}>
                            {{ ucfirst($type) }}
                        </option>
                    @endforeach
                </select>
        
>>>>>>> dev
                <!-- Any Category -->
                <select name="category" class="h-[40px] rounded-2xl px-3 py-2">
                    <option value="">Any Category</option>
                </select>
<<<<<<< HEAD

                <button type="submit" class="h-[40px] px-4 py-2 bg-[#F5167E] text-white rounded-2xl active:scale-105">Filter</button>
            </form>
        </div>

=======
        
                <button type="submit" class="h-[40px] px-4 py-2 bg-[#F5167E] text-white rounded-2xl active:scale-105">Filter</button>
            </form>
        </div>
        
>>>>>>> dev
    </div>


    {{-- EVENT --}}
    <div id="event-container" class="grid w-11/12 max-w-5xl grid-cols-1 gap-6 py-6 mx-auto font-dmsans md:grid-cols-3">
        <!-- Card 1 -->
        @if(isset($message) && $message)
<<<<<<< HEAD
        <div class="flex justify-center mt-4 font-semibold text-red-500">
            {{ $message }}
        </div>
        @endif

        @foreach ($events as $event)
        @php
        // dd($event->data_of_event);
        $date = Carbon::createFromFormat('Y-m-d', $event->date_of_event);
        @endphp
        <a href="{{ route('dashboard-event-detail', ['id' => $event->id]) }}"
            class="py-3 overflow-hidden bg-white rounded-lg shadow-lg">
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
                                <p class="text-[10px]">
                                    Booking for another 
                                    {{ $event->max_participants - $event->participants_count == 0 ? 'Full Participants' : ($event->max_participants - $event->participants_count . ' players to join') }}
                                </p>
=======
            <div class="flex justify-center mt-4 font-semibold text-red-500">
                {{ $message }}
            </div>
        @endif

        @foreach ($events as $event)
            @php
                // dd($event->data_of_event);
                $date = Carbon::createFromFormat('Y-m-d', $event->date_of_event);
            @endphp
            <a href="{{ route('dashboard-event-detail', ['id' => $event->id]) }}" 
            class="py-3 overflow-hidden bg-white rounded-lg shadow-lg">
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
                                        {{ \Carbon\Carbon::parse($event->end_time)->format('h:i A') }}</p>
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
>>>>>>> dev
                            </div>
                        </div>
                    </div>
                </div>
<<<<<<< HEAD
            </div>
        </a>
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
=======
            </a>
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
>>>>>>> dev
        @endforeach
    </div>

    <div id="loading-indicator" class="hidden mt-4 text-center">
        <p class="text-gray-500">Loading...</p>
    </div>
<<<<<<< HEAD

    <div class="mx-auto mb-12 mt-7 w-[50%] font-dmsans font-[700] smm:w-[35%] mdd:w-[22%] lgg:w-[19%] xll:w-[15%]">
        <button id="load-more-btn" data-offset="3"
            class="w-full rounded-l-full rounded-r-full border-2 border-[#3D37F1] p-4 text-[#3D37F1] hover:text-white hover:bg-[#3D37F1]">Load
=======
    
    <div class="mx-auto mb-12 mt-7 w-[50%] font-dmsans font-[700] smm:w-[35%] mdd:w-[22%] lgg:w-[19%] xll:w-[15%]">
        <button id="load-more-btn" data-offset="3" 
        class="w-full rounded-l-full rounded-r-full border-2 border-[#3D37F1] p-4 text-[#3D37F1] hover:text-white hover:bg-[#3D37F1]">Load
>>>>>>> dev
            More</button>
    </div>

    <script>
<<<<<<< HEAD
        document.getElementById('load-more-btn').addEventListener('click', function() {
            const btn = this; // Reference to the "Load More" button
            const offset = parseInt(btn.dataset.offset, 10); // Get current offset from the button's data attribute
            const limit = 6; // Number of events to load per request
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
            fetch(`/dash?offset=${offset}&limit=${limit}&search_event=${encodeURIComponent(searchTerm)}&place=${encodeURIComponent(place)}&time=${encodeURIComponent(time)}&day_type=${encodeURIComponent(dayType)}&sport_type=${encodeURIComponent(sportType)}`, {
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
                                <a href="/dash/event/detail/${event.id}" 
                                class="py-3 overflow-hidden bg-white rounded-lg shadow-lg">
                                    <img src="/storage/${event.event_photo}" alt="${event.event_name}" class="object-cover w-full h-48 rounded-lg">
                                    <div class="flex justify-between px-8 md:px-0 lg:p-2">
                                        <div class="font-bold">
=======
        document.getElementById('load-more-btn').addEventListener('click', function () {
            const btn = this;
            const offset = parseInt(btn.dataset.offset, 10); // Ambil offset dari atribut tombol
            const limit = 3; // Jumlah event yang ingin di-load setiap klik
            const loadingIndicator = document.getElementById('loading-indicator');
    
            // Tampilkan loading indicator
            loadingIndicator.classList.remove('hidden');
            btn.disabled = true; // Nonaktifkan tombol selama proses
    
            // Kirim permintaan AJAX
            fetch(`/dash?offset=${offset}&limit=${limit}`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                },
            })
                .then(response => response.json())
                .then(data => {
                    const eventContainer = document.getElementById('event-container');
                    const events = data.events;
    
                    if (events.length > 0) {
                        // Tambahkan event baru ke container
                        events.forEach((event, index) => {
                            const date = new Date(event.date_of_event);
                            const startTime = new Date(event.start_time);
                            const endTime = new Date(event.end_time);
    
                            const eventCard = `
                                <a href="/dash/event/detail/${event.id}" 
                                   class="py-3 overflow-hidden bg-white rounded-lg shadow-lg">
                                    <img src="/storage/${event.event_photo}" alt="${event.event_name}" class="object-cover w-full h-48 rounded-lg">
                                    <div class="flex justify-between px-8 md:px-0 lg:p-2">
                                        <div class="font-[700]">
>>>>>>> dev
                                            <span class="text-xs text-blue-500 capitalize">${event.sport_type}</span>
                                            <div class="items-center mt-2 mb-4 text-center">
                                                <h1 class="text-sm font-bold text-indigo-600">${date.toLocaleString('default', { month: 'long' })}</h1>
                                                <p class="text-3xl font-bold text-gray-900">${date.getDate()}</p>
                                                <p class="text-sm font-bold text-indigo-600">${date.getFullYear()}</p>
                                            </div>
                                        </div>
                                        <div class="px-4">
<<<<<<< HEAD
                                            <h2 class="text-lg font-bold text-gray-900 capitalize">${event.event_name}</h2>
                                            <div class="text-black">
                                                <div class="flex font-normal">
                                                    <img class="h-[30px] w-[30px] object-contain" src="/assets/img/cardcalender.png" alt="calendar icon">
=======
                                            <h2 class="text-lg font-[700] text-gray-900 capitalize">${event.event_name}</h2>
                                            <div class="text-black">
                                                <div class="flex font-[400]">
                                                    <img class="h-[30px] w-[30px] object-contain" src="/assets/img/cardcalender.png" alt="">
>>>>>>> dev
                                                    <div>
                                                        <h1 class="text-[12px]">${date.toLocaleString('default', { weekday: 'long' })}</h1>
                                                        <p class="text-[10px]">${startTime.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })} - ${endTime.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}</p>
                                                    </div>
                                                </div>
                                                <div class="flex mt-4">
<<<<<<< HEAD
                                                    <img class="h-[30px] w-[30px] object-contain" src="/assets/img/cardlocation.png" alt="location icon">
                                                    <div>
                                                        <h1 class="text-[12px]">${event.address}</h1>
=======
                                                    <img class="h-[30px] w-[30px] object-contain" src="/assets/img/cardlocation.png" alt="">
                                                    <div>
>>>>>>> dev
                                                        <h1 class="text-[12px]" id="event-address-${index}">Loading address...</h1>
                                                    </div>
                                                </div>
                                                <div class="flex mt-4">
<<<<<<< HEAD
                                                    <img class="h-[30px] w-[30px] object-contain" src="/assets/img/cardpeople.png" alt="people icon">
                                                    <div>
                                                        <h1 class="text-[12px]">Game is on! ${event.participants_count} Joined</h1>
                                                        <p class="text-[10px]">
                                                            Booking for another 
                                                            ${event.max_participants - event.participants_count === 0 
                                                                ? 'Full Participants' 
                                                                : `${event.max_participants - event.participants_count} players to join`}
                                                        </p>
=======
                                                    <img class="h-[30px] w-[30px] object-contain" src="/assets/img/cardpeople.png" alt="">
                                                    <div>
                                                        <h1 class="text-[12px]">Game is on! ${event.participants_count} Joined</h1>
                                                        <p class="text-[10px]">Booking for another ${event.max_participants - event.participants_count} players to join</p>
>>>>>>> dev
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            `;
<<<<<<< HEAD

                            eventContainer.innerHTML += eventCard;

                            // Perform reverse geocoding for the event's location
=======
                            eventContainer.innerHTML += eventCard;
    
                            // Lakukan reverse geocoding setelah event card ditambahkan
>>>>>>> dev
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
<<<<<<< HEAD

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
=======
    
                        // Perbarui offset untuk klik berikutnya
                        btn.dataset.offset = offset + limit;
                    } else {
                        // Sembunyikan tombol jika tidak ada lagi event
                        btn.style.display = 'none';
                    }
                })
                .catch(error => console.error('Error:', error))
                .finally(() => {
                    // Sembunyikan loading indicator
                    loadingIndicator.classList.add('hidden');
                    btn.disabled = false; // Aktifkan kembali tombol
                });
        });
    </script>
    
    
    
</x-home.layout>
>>>>>>> dev
