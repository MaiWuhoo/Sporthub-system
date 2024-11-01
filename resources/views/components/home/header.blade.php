<header id="header"
    class="fixed top-0 left-0 z-30 w-full bg-gradient-to-r from-pink-400 to-purple-700 h-[78px] flex flex-col justify-center">
    <div class="container mx-auto">
        <div class="relative flex items-center justify-between p-4">
            <div class="text-white">
                <img class="inline-flex w-5 h-6 mb-2 lg:h-8 lg:w-7" src="{{ asset('assets/img/icon-ticket.png') }}"
                    alt="icon">
                <img class="inline-flex w-24 h-5 lg:h-7 lg:w-36" src="{{ asset('assets/img/sporthub.png') }}"
                    alt="icon">
            </div>
            <nav class="hidden md:block">
                <ul class="flex gap-6 text-sm justify-evenly">
                    <li class="text-white group"><a class="group-hover:underline" href="#explore">Explore</a></li>
                    <li class="text-white group"><a class="group-hover:underline" href="#about">About Us</a></li>
                    <li class="text-white group"><a class="group-hover:underline" href="#help">Help</a></li>
                    <li class="text-white group"><a class="group-hover:underline" href="#refer">Refer a Centre to
                            us</a></li>
                </ul>
            </nav>


            {{-- Nav mobile screen --}}
            <button class="p-1 md:hidden" type="button" id="hamburger" name="hamburger">
                <span class="transition duration-300 ease-in-out hamburger-line"></span>
                <span class="transition duration-300 ease-in-out hamburger-line"></span>
                <span class="transition duration-300 ease-in-out hamburger-line"></span>
            </button>

            {{-- Navlink mobile --}}
            <nav id="nav-menu"
                class="absolute z-20 hidden w-48 p-3 rounded-md md:hidden bg-gradient-to-r from-pink-400 to-purple-700 right-3 top-16">
                <ul class="space-y-4 text-base">
                    <li class="text-white group"><a class="group-hover:underline" href="#explore">Explore</a></li>
                    <li class="text-white group"><a class="group-hover:underline" href="#about">About Us</a></li>
                    <li class="text-white group"><a class="group-hover:underline" href="#help">Help</a></li>
                    <li class="text-white group"><a class="group-hover:underline" href="#refer">Refer a Centre to
                            us</a></li>
                </ul>
            </nav>



        </div>
    </div>
</header>
