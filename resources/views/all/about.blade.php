<x-home.layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    {{-- main content start --}}
    <section class="container mx-auto my-[40px] lg:my-[200px]">
        <div class="mx-auto block w-11/12 justify-between gap-5 lg:flex lg:w-[90%] lg:max-w-7xl">
            <div class="relative mx-auto">
                <div
                    class="absolute right-0 top-10 flex items-center justify-center rounded-xl bg-white px-4 py-5 text-center shadow-xl lg:right-0">
                    <div class="my-auto">
                        <p class="text-[7px] lg:text-[13px]">Monthly Members</p>
                        <h1 class="text-[15px] font-[700] md:text-[34px]">5000+</h1>
                    </div>
                </div>
                <div
                    class="absolute -bottom-4 left-8 flex items-center justify-center rounded-xl bg-white p-3 shadow-xl">
                    <div class="my-auto">
                        <img src={{ asset('/assets/img/avater.png') }} class="mx-auto w-[60%] lg:w-full" alt="">
                        <h1 class="text-center text-[7px] font-[700] md:text-[20px]">8000+ reviews</h1>
                    </div>
                </div>
                <img src={{ asset('/assets/img/botol.png') }} class="mx-auto w-[90%] object-contain lg:mx-0"
                    alt="">
            </div>
            <div class="my-auto mt-10 w-full lg:mt-0 lg:w-[45%]">
                <h1 class="text-[25px] font-[400] md:text-[45px] lg:text-[60px]">About Us</h1>
                <p class="mt-2 text-[16px]">SportHub is a dynamic platform connecting sports enthusiasts and organizers.
                    It allows
                    enthusiasts to
                    discover and join events tailored to their interests, while giving organizers powerful tools to
                    create, manage, and promote sporting events. With features like real-time updates, event
                    registration, and community engagement, SportHub bridges the gap between players and planners,
                    making sports more accessible and enjoyable for everyone.</p>
                <p class="mt-5 text-[16px]">SportHub brings sports enthusiasts and organizers together in one platform.
                    Enthusiasts
                    can explore
                    and join exciting events, while organizers can easily create and manage their own. With seamless
                    registration, real-time updates, and a focus on community, SportHub makes sports participation and
                    event management simple and engaging.</p>

                <button
                    class="relative mt-5 transform bg-black px-6 py-3 font-bold uppercase text-white shadow-lg hover:scale-105"
                    style="clip-path: polygon(0 0, 100% 0, 95% 100%, 0% 100%);">
                    Explore
                </button>

            </div>
        </div>

        <div class="mx-auto mt-[100px] w-full font-jktsans">
            <div class="text-center">
                <h1 class="text-[20px] font-[400] text-[#C3C3C3]">Team Section</h1>
                <h1 class="mt-1 text-[25px] font-[700] sm:text-[35px] md:text-[40px] lg:text-[50px]">Meet the Team</h1>
                <h1 class="mt-3 text-[14px] font-[500] text-[#797979] sm:text-[18px] md:text-[20px] lg:text-[25px]">Meet
                    our team of professionals to serve you </h1>
                <div
                    class="mx-auto mt-5 flex w-11/12 justify-center gap-5 text-[15px] sm:w-[80%] md:w-[60%] lg:w-[50%]">
                    <button class="rounded-xl bg-[#19068C] px-4 py-2 text-white">About Us</button>
                    <button
                        class="rounded-2xl border-2 border-[#B1B1B1] bg-white px-4 py-2 text-[#797979]">Contact</button>
                </div>
                <div
                    class="mx-auto mt-12 grid grid-cols-1 gap-5 smm:grid-cols-2 mdd:grid-cols-3 lgg:grid-cols-4 xll:grid-cols-5">
                    <div class="mx-auto w-[90%] overflow-hidden rounded-lg bg-white shadow-lg">
                        <img src={{ asset('assets/img/orangabout.png') }} alt="Profile Picture"
                            class="mx-auto w-full object-cover" />
                        <div class="p-4 text-center">
                            <p class="text-sm text-gray-400">FrontEnd Assistance</p>
                            <h1 class="mt-3 text-lg font-semibold text-gray-800">Jenny Wilson</h1>
                            <div class="mt-4 flex items-center justify-center gap-2">
                                <div class="block h-3 w-3 rounded-[3px] bg-gray-300"></div>
                                <div class="block h-3 w-3 rounded-[3px] bg-gray-300"></div>
                                <div class="block h-3 w-3 rounded-[3px] bg-gray-300"></div>
                            </div>
                        </div>
                    </div>
                    <div class="mx-auto w-[90%] overflow-hidden rounded-lg bg-white shadow-lg">
                        <img src={{ asset('assets/img/orangabout.png') }} alt="Profile Picture"
                            class="mx-auto w-full object-cover" />
                        <div class="p-4 text-center">
                            <p class="text-sm text-gray-400">FrontEnd Assistance</p>
                            <h1 class="mt-3 text-lg font-semibold text-gray-800">Jenny Wilson</h1>
                            <div class="mt-4 flex items-center justify-center gap-2">
                                <div class="block h-3 w-3 rounded-[3px] bg-gray-300"></div>
                                <div class="block h-3 w-3 rounded-[3px] bg-gray-300"></div>
                                <div class="block h-3 w-3 rounded-[3px] bg-gray-300"></div>
                            </div>
                        </div>
                    </div>
                    <div class="mx-auto w-[90%] overflow-hidden rounded-lg bg-white shadow-lg">
                        <img src={{ asset('assets/img/orangabout.png') }} alt="Profile Picture"
                            class="mx-auto w-full object-cover" />
                        <div class="p-4 text-center">
                            <p class="text-sm text-gray-400">FrontEnd Assistance</p>
                            <h1 class="mt-3 text-lg font-semibold text-gray-800">Jenny Wilson</h1>
                            <div class="mt-4 flex items-center justify-center gap-2">
                                <div class="block h-3 w-3 rounded-[3px] bg-gray-300"></div>
                                <div class="block h-3 w-3 rounded-[3px] bg-gray-300"></div>
                                <div class="block h-3 w-3 rounded-[3px] bg-gray-300"></div>
                            </div>
                        </div>
                    </div>
                    <div class="mx-auto w-[90%] overflow-hidden rounded-lg bg-white shadow-lg">
                        <img src={{ asset('assets/img/orangabout.png') }} alt="Profile Picture"
                            class="mx-auto w-full object-cover" />
                        <div class="p-4 text-center">
                            <p class="text-sm text-gray-400">FrontEnd Assistance</p>
                            <h1 class="mt-3 text-lg font-semibold text-gray-800">Jenny Wilson</h1>
                            <div class="mt-4 flex items-center justify-center gap-2">
                                <div class="block h-3 w-3 rounded-[3px] bg-gray-300"></div>
                                <div class="block h-3 w-3 rounded-[3px] bg-gray-300"></div>
                                <div class="block h-3 w-3 rounded-[3px] bg-gray-300"></div>
                            </div>
                        </div>
                    </div>
                    <div class="mx-auto w-[90%] overflow-hidden rounded-lg bg-white shadow-lg">
                        <img src={{ asset('assets/img/orangabout.png') }} alt="Profile Picture"
                            class="mx-auto w-full object-cover" />
                        <div class="p-4 text-center">
                            <p class="text-sm text-gray-400">FrontEnd Assistance</p>
                            <h1 class="mt-3 text-lg font-semibold text-gray-800">Jenny Wilson</h1>
                            <div class="mt-4 flex items-center justify-center gap-2">
                                <div class="block h-3 w-3 rounded-[3px] bg-gray-300"></div>
                                <div class="block h-3 w-3 rounded-[3px] bg-gray-300"></div>
                                <div class="block h-3 w-3 rounded-[3px] bg-gray-300"></div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

</x-home.layout>
