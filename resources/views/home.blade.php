<x-home.layout>
    {{-- Header start --}}
    <header class="bg-gradient-to-r from-pink-400 to-purple-700">
        <div class="container mx-auto">
            <div class="flex items-center justify-between p-4">
                <div class="text-white">
                    <h1>Logo</h1>
                </div>
                <div>
                    <ul class="flex gap-6 text-sm justify-evenly">
                        <li class="text-white"><a href="">Explore</a></li>
                        <li class="text-white"><a href="">About Us</a></li>
                        <li class="text-white"><a href="">Help</a></li>
                        <li class="text-white"><a href="">Refer a Centre to us</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </header>
    {{-- Header end --}}
    
    {{-- Footer start --}}
    <footer class="bg-blue-950">
        <div class="container mx-auto">
            <div class="p-4 text-white">
                <div class="flex items-center justify-between">
                    <div class="w-1/4">
                        <img class="inline-flex h-8 mb-2 w-7" src="{{ asset('assets/img/icon-ticket.png') }}" alt="icon">
                        <img class="inline-flex h-7 w-36" src="{{ asset('assets/img/sporthub.png') }}" alt="icon">

                        <p class="my-4 text-base">SportHub is a global self-service ticketing platform for live experiences that allows anyone to create, share, find and attend events that fuel their passions and enrich their lives.</p>

                        <div>
                            <img src="" alt="">
                        </div>
                    </div>
                </div>
                <hr>
                <div class="p-2 mt-2 text-center">
                    <span>Copyright © 2024 Avi Yamsah</span>
                </div>
            </div>
        </div>
    </footer>
    {{-- Footer end --}}
</x-home.layout>
