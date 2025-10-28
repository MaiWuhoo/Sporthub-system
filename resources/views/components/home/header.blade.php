@php
    use Illuminate\Support\Facades\DB;
    if (auth()->user()) {
        $user = DB::table('users')->where('id', auth()->id())->first();
        $profileImage = $user->avatar ? 'storage/' . $user->avatar : null;
        $defaultImage = 'assets/img/user.png';
    }
@endphp
@include('sweetalert::alert')
<header id="header"
    class="fixed top-0 left-0 z-30 w-full border-b shadow-md bg-white h-[78px] flex flex-col justify-center">
    <div class="container mx-auto">
        <div class="relative flex items-center justify-between p-4">
            <a href="{{ route('homeDash') }}" class="text-white">
            <img class="inline-flex w-48 h-14 lg:h-16 lg:w-72 " src="{{ asset('assets/img/logo1.png') }}" alt="icon">
            </a>

            <nav class="justify-end flex-1 hidden mr-5 lg:flex">
                <ul class="flex items-center gap-6 text-sm justify-evenly">
                    <li class="text-black group"><a class="group-hover:underline"
                            href="{{ route('homeDash') }}">HOME</a></li>
                    <li class="text-black group"><a class="group-hover:underline" 
                            href="{{ route('about-us') }}">ABOUT</a></li>
                    <li class="text-black group"><a class="group-hover:underline"
                            href="{{ route('help-center') }}">HELP</a></li>
                    <li class="text-black group"><a class="group-hover:underline"
                            href="{{ route('contact-us') }}">CONTACT</a></li>


                       
                    @if (!auth()->user())
                        <li
                            class="py-2 px-8 text-[#4A4A4A] duration-500 border-2 border-[#4A4A4A] rounded-full group hover:[#4A4A4A] hover:text-white hover:bg-[#4A4A4A]">
                            <a href={{ route('registSportEnthusiast') }}>SIGN UP</a>
                        </li>
                        {{--<li
                            class="p-2 px-3 text-white duration-500 border-2 border-white rounded-full group hover:bg-white hover:text-purple-700">
                            <a href={{ route('sign-in') }}>Login</a>
                        </li>--}}
                        <li
                            class="text-white bg-[#4A4A4A] group border-2 border-[#4A4A4A] px-5 py-2 rounded-full hover:bg-white hover:text-[#4A4A4A]  duration-500 hover:[#4A4A4A] ">
                            <a href={{ route('sign-in-manager') }}>COMUNITY
                                MANAGER</a>
                        </li>
                    @endif
                </ul>
            </nav>

            <script>
            const header = document.getElementById('header');
            let lastScrollY = window.scrollY;
            
            window.addEventListener('scroll', () => {
            const currentScrollY = window.scrollY;
            
            if (currentScrollY > lastScrollY) {
                // Scrolling down: hide header
                header.classList.add('opacity-0', 'pointer-events-none');
                header.classList.remove('opacity-100', 'bg-lightgrey');
            } else {
                // Scrolling up: show header with background
                header.classList.add('opacity-100', 'bg-lightgrey');
                header.classList.remove('opacity-0', 'bg-transparent', 'pointer-events-none');
            }

            lastScrollY = currentScrollY;
        });
    </script>

            <div x-data="{ isOpen: false }" class="relative flex justify-end w-auto gap-5">

                @if (auth()->user())
                    <button @click="isOpen = !isOpen"
                        class="relative z-10 w-12 h-12 overflow-hidden border-4 border-gray-400 rounded-full hover:border-gray-300 focus:border-gray-300 focus:outline-none">
                        <img src="{{ asset(!$profileImage ? $defaultImage : $profileImage) }}" alt="Profile Image">
                    </button>
                    <!-- Button to close the dropdown by clicking outside -->
                    <button x-show="isOpen" @click="isOpen = false"
                        class="fixed inset-0 w-full h-full cursor-default"></button>

                    <!-- Dropdown menu -->
                    <div x-show="isOpen" class="absolute z-10 py-2 mt-16 bg-white rounded-lg shadow-lg w-44">
                        <a href="{{ route('dashboard-user-profile') }}"
                            class="block px-4 py-2 account-link-home hover:text-white">My Profile</a>
                        <a href="{{ route('dashboard-user-edit-password') }}"
                            class="block px-4 py-2 account-link-home hover:text-white">Update Password</a>


                        <!-- Sign Out button with confirmation alert -->
                        <a href="{{ route('logout') }}"
                            onclick="event.preventDefault(); confirmLogout('{{ route('logout') }}');"
                            class="block px-4 py-2 account-link-home hover:text-white">
                            Sign Out
                        </a>
                    </div>
                @endif

                {{-- Nav mobile screen --}}
                <button class="p-1 lg:hidden" type="button" id="hamburger" name="hamburger">
                    <span class="transition duration-300 ease-in-out hamburger-line"></span>
                    <span class="transition duration-300 ease-in-out hamburger-line"></span>
                    <span class="transition duration-300 ease-in-out hamburger-line"></span>
                </button>
            </div>


            {{-- Navlink mobile --}}
            <nav id="nav-menu"
                class="absolute z-20 hidden w-48 p-3 rounded-md lg:hidden bg-darkblue right-3 top-16">
                <ul class="space-y-4 text-base">
                    <li class="text-white group"><a class="group-hover:underline"
                            href="{{ route('homeDash') }}">Explore</a></li>
                    <li class="text-white group"><a class="group-hover:underline" href="{{ route('about-us') }}">About
                            Us</a></li>
                    <li class="text-white group"><a class="group-hover:underline"
                            href="{{ route('help-center') }}">Help</a></li>
                    <li class="text-white group"><a class="group-hover:underline" href="{{ route('home') }}">Refer a
                            Centre to
                            us</a></li>

                    @if (!auth()->user())
                        <li
                            class="p-2 px-3 text-white duration-500 border-2 border-white rounded-full group hover:bg-white hover:text-purple-700">
                            <a href={{ route('sign-in') }}>Login</a>
                        </li>
                        <li
                            class="p-2 px-3 text-white duration-500 border-2 border-white rounded-full group hover:bg-white hover:text-purple-700">
                            <a href={{ route('registSportEnthusiast') }}>Sign
                                Up</a>
                        </li>
                        <li
                            class="text-white bg-[#973FA9] group border-2 border-white px-3 p-2 rounded-full hover:bg-white duration-500 hover:text-purple-700">
                            <a href={{ route('sign-in-manager') }}>Comunity
                                Manager</a>
                        </li>
                    @endif
                </ul>
            </nav>



        </div>
    </div>
</header>
