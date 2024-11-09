<x-home.layout>
    {{-- main content start --}}

    {{-- menu user after login --}}
    <x-layout.menu-user />

    {{-- box wrapper for content --}}
    <section class="container mx-auto">
        <x-layout.box-temp title="GAMES HISTORY">
            {{-- content box temp --}}
            <div class="mx-auto mb-[100px] mt-10 w-[90%]">
                <div class="relative mx-auto block w-full items-center bg-gray-200 p-4 font-dmsans shadow-md mdd:flex">
                    <!-- Image Section -->
                    <div class="p-5">
                        <img src={{ asset('assets/img/badmintonn.png') }} alt="Swimming Event"
                            class="mx-auto w-full object-cover mdd:h-[281px] mdd:w-[281px]">
                    </div>

                    <!-- Content Section -->
                    <div class="ml-2 flex flex-grow flex-col justify-between p-0 pr-5">
                        <div class="flex justify-between">
                            <div class="leading-none">
                                <div class="flex">
                                    <h1 class="text-[48px]">5</h1>
                                    <p class="bottom-2 ml-1 mt-6">st</p>
                                </div>
                                <p class="text-sm font-[500]">October, Sunday</p>
                            </div>
                            <div class="ml-4 text-right">
                                <div class="text-[40px] font-semibold">RM 90</div>
                            </div>
                        </div>

                        <div class="mt-10">
                            <h2 class="mt-2 font-[700]">Swimming Event</h2>
                            <p class="text-sm font-[500]">
                                Vin Win Sports Arena, Jalan Meranti, Taman Kenang, Kota Tinggi, Johor, Malaysia<br>
                                7:30 am – 11:00 am
                            </p>

                        </div>


                        <div class="mt-10 font-[500]">
                            <p class="mt-2 text-sm">
                                Hosted by <a href="#" class="text-[#4075FE] hover:underline">Xue Ming Le</a>
                            </p>
                        </div>
                        <div class="absolute bottom-2 right-5 mt-2 text-end text-[24px] font-[500] text-[#3D37F1]">
                            <a class="" href="">REVIEW</a>
                        </div>

                    </div>

                    <!-- Price Section -->

                </div>
                <div
                    class="relative mx-auto mt-10 block w-full items-center bg-gray-200 p-4 font-dmsans shadow-md mdd:flex">
                    <!-- Image Section -->
                    <div class="p-5">
                        <img src={{ asset('assets/img/badmintonn.png') }} alt="Swimming Event"
                            class="mx-auto w-full object-cover mdd:h-[281px] mdd:w-[281px]">
                    </div>

                    <!-- Content Section -->
                    <div class="ml-2 flex flex-grow flex-col justify-between p-0 pr-5">
                        <div class="flex justify-between">
                            <div class="leading-none">
                                <div class="flex">
                                    <h1 class="text-[48px]">5</h1>
                                    <p class="bottom-2 ml-1 mt-6">st</p>
                                </div>
                                <p class="text-sm font-[500]">October, Sunday</p>
                            </div>
                            <div class="ml-4 text-right">
                                <div class="text-[40px] font-semibold">RM 90</div>
                            </div>
                        </div>

                        <div class="mt-10">
                            <h2 class="mt-2 font-[700]">Swimming Event</h2>
                            <p class="text-sm font-[500]">
                                Vin Win Sports Arena, Jalan Meranti, Taman Kenang, Kota Tinggi, Johor, Malaysia<br>
                                7:30 am – 11:00 am
                            </p>

                        </div>


                        <div class="mt-10 font-[500]">
                            <p class="mt-2 text-sm">
                                Hosted by <a href="#" class="text-[#4075FE] hover:underline">Xue Ming Le</a>
                            </p>
                        </div>
                        <div class="absolute bottom-2 right-5 mt-2 text-end text-[24px] font-[500] text-[#3D37F1]">
                            <a class="" href="">REVIEW</a>
                        </div>

                    </div>

                    <!-- Price Section -->

                </div>


            </div>
        </x-layout.box-temp>
    </section>

</x-home.layout>
