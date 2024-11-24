<x-home.layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    @if ($event->event_verify !== 'V')
        <script>
            // Redirect to 'dash/event' if the event is not verified
            window.location.href = "{{ url('dash/event') }}";
        </script>
    @else
        {{-- main content start --}}

        {{-- menu user after login --}}
        <x-layout.menu-user />

        {{-- box wrapper for content --}}
        <section class="container mx-auto">
            <x-layout.box-temp title="EVENT DETAIL" class="">
                {{-- content box temp --}}
                <div class="w-full p-2 sm:p-5">
                    <img src="{{ asset('storage/' . $event->event_photo) }}" class="mx-auto h-[20%] w-[90%] sm:w-[80%] lg:w-[50%] object-contain" alt="Uploaded Image">
                </div>
                <div class="mx-auto mt-32 w-[90%]">
                    <div class="">
                        <h1 class="font-alatsi text-[20px] font-[400] text-darkblue">EVENT HOUSE</h1>
                        <p class="font-dmsans text-[15px] font-[500]">{{ $event->event_host }}</p>
                    </div>
                    <div class="mt-10">
                        <h1 class="font-alatsi text-[20px] font-[400] text-darkblue">EVENT NAME</h1>
                        <p class="font-dmsans text-[15px] font-[500]">{{ $event->event_name }}</p>
                    </div>
                    <div class="mt-10">
                        <h1 class="font-alatsi text-[20px] font-[400] text-darkblue">DATE & TIME</h1>
                        <p class="font-dmsans text-[15px] font-[500]">{{ $event->date_of_event }}</p>
                        <p class="font-dmsans text-[15px] font-[500]">{{ \Carbon\Carbon::parse($event->start_time)->format('h:i A') }} -
                            {{ \Carbon\Carbon::parse($event->end_time)->format('h:i A') }}</p>
                    </div>
                    <div class="mt-10">
                        <h1 class="font-alatsi text-[20px] font-[400] text-darkblue">LOCATION</h1>
                        <p id="place-name" class="font-dmsans text-[15px] font-[500]"></p>
                    </div>
                    <div class="mt-10">
                        <h1 class="font-alatsi text-[20px] font-[400] text-darkblue">FEE</h1>
                        <p class="font-dmsans text-[15px] font-[500]">{{ $event->fee }}</p>
                    </div>
                    <div class="mt-10">
                        <h1 class="font-alatsi text-[20px] font-[400] text-darkblue">NUMBER OF PARTICIPANT</h1>
                        <p class="font-dmsans text-[15px] font-[500]">{{ $event->max_participants }}</p>
                    </div>
                    <div class="mt-10">
                        <h1 class="font-alatsi text-[20px] font-[400] text-darkblue">DESCRIPTION</h1>
                        <p class="w-[90%] font-dmsans text-[15px] font-[500] leading-10 mdd:w-[50%]">{{ $event->description }}</p>
                    </div>
                </div>
                @if (
                        (auth()->user()->isSportOrganizer() && auth()->user()->sportOrganizer->id === $event->sport_organizer_id) 
                        ||
                        auth()->user()->isCommunityManager()
                    )
                        <a href="{{ route('dashboard-event-edit', ['id' => $event->id]) }}">
                            <div class="mx-auto mb-5 mt-5 w-[50%] lg:w-[25%] rounded-full bg-[#4C4D8B] font-dmsans font-[400] text-white">
                                <button class="w-full p-4 text-[12px] sm:text-[16px]">EDIT EVENTS DETAILS</button>
                            </div>
                        </a>
                    @endif

                @if (auth()->user()->isSportEnthusiast())
                <form id="joinGameForm" action="{{ route('join-game.post', ['eventId' => $event->id]) }}" method="POST">
                    @csrf
                    <div class="ml-auto mb-5 mt-5 w-[50%] lg:w-[25%] rounded-full border border-slate-900 bg-[#F5167E] font-dmsans font-[400] text-white active:scale-105">
                        <button 
                            type="button" 
                            class="w-full p-4 text-[12px] sm:text-[16px]" 
                            onclick="confirmJoin('{{ route('join-game.post', ['eventId' => $event->id]) }}')"
                        >
                            JOIN NOW
                        </button>
                    </div>
                </form>
                <script>
                    function confirmJoin(actionUrl) {
                        Swal.fire({
                            title: 'Are you sure?',
                            text: "Do you want to join this game?",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Yes, join now!'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Set the form action and submit it
                                const form = document.getElementById('joinGameForm');
                                form.action = actionUrl;
                                form.submit();
                            }
                        });
                    }
                </script>
                @endif
            </x-layout.box-temp>
        </section>

        {{-- request API for search place by coordinate --}}
        <script>
            // API Reverse Geocoding
            fetch(`https://nominatim.openstreetmap.org/reverse?lat=${{ $event->latitude }}&lon=${{ $event->longitude }}&format=json`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('place-name').textContent = data.display_name || "Place name not found";
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('place-name').textContent = "Error fetching place name";
                });
        </script>
        
    @endif
</x-home.layout>
