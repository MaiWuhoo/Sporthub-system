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
    <footer class="bg-darkblue">
        <div class="container mx-auto">
            <div class="p-4 text-white">
                <div class="flex items-start justify-between">
                    <div class="w-[30%]">
                        <img class="inline-flex h-8 mb-2 w-7" src="{{ asset('assets/img/icon-ticket.png') }}" alt="icon">
                        <img class="inline-flex h-7 w-36" src="{{ asset('assets/img/sporthub.png') }}" alt="icon">

                        <p class="my-4 text-sm">SportHub is a global self-service ticketing platform for live experiences that allows anyone to create, share, find and attend events that fuel their passions and enrich their lives.</p>

                        <div class="flex items-center justify-start gap-3">
                            <a href="#"><img class="w-8 h-8" src="{{ asset('assets/img/facebook.png') }}" alt="facebook"></a>
                            <a href="#"><img class="w-8 h-8" src="{{ asset('assets/img/twitter.png') }}" alt="twitter"></a>
                            <a href="#"><img class="w-8 h-8" src="{{ asset('assets/img/linked.png') }}" alt="linked"></a>
                        </div>
                    </div>
                    <div class="w-fit">
                        <h2 class="mb-5 text-base font-semibold">Plan Events</h2>
                        <ul class="space-y-2 text-sm">
                            <li class="group"><a class="group-hover:underline" href="#">Create and Set Up</a></li>
                            <li class="group"><a class="group-hover:underline" href="#">Sell Tickets</a></li>
                            <li class="group"><a class="group-hover:underline" href="#">Online RSVP</a></li>
                            <li class="group"><a class="group-hover:underline" href="#">Online Events</a></li>
                        </ul>
                    </div>
                    <div class="w-fit">
                        <h2 class="mb-5 text-base font-semibold">Plan Events</h2>
                        <ul class="space-y-2 text-sm">
                            <li class="group"><a class="group-hover:underline" href="#">About Us</a></li>
                            <li class="group"><a class="group-hover:underline" href="#">Press</a></li>
                            <li class="group"><a class="group-hover:underline" href="#">Contact Us</a></li>
                            <li class="group"><a class="group-hover:underline" href="#">Help Center</a></li>
                            <li class="group"><a class="group-hover:underline" href="#">How it Works</a></li>
                            <li class="group"><a class="group-hover:underline" href="#">Privacy</a></li>
                            <li class="group"><a class="group-hover:underline" href="#">Terms</a></li>
                        </ul>
                    </div>
                    <div class="w-[33%]">
                        <h2 class="text-base font-semibold">Stay In The Loop</h2>
                        <p class="mt-4 mb-6 text-sm">Join our mailing list to stay in the loop with our newest for Event and concert</p>
                        <form class="px-4 py-2 bg-white rounded-full" action="" method="">
                            <input class="pl-4 text-black bg-transparent placeholder:text-sm focus:outline-none"  type="text" placeholder="Enter your email address...">
                            <button class="relative p-4 text-sm font-semibold bg-pink-500 rounded-full hover:bg-pink-600 -right-4">Subscribe Now</button>
                        </form>
                    </div>
                </div>
                <div class="w-full mt-5 text-transparent border-t border-t-slate-500">.</div>
                <div class="p-2 text-center">
                    <span>Copyright © 2024 Avi Yamsah</span>
                </div>
            </div>
        </div>
    </footer>
    {{-- Footer end --}}
</x-home.layout>
