<x-home.layout>
    {{-- main content start --}}

    {{-- menu user after login --}}
    <x-layout.menu-user />

    {{-- box wrapper for content --}}
    <section class="container mx-auto">
        <x-layout.box-temp title="EVENTS">
            {{-- content box temp --}}
            @include('sweetalert::alert')
            <div
                class="h-full flex-row flex flex-wrap gap-[4.5%] xl:gap-[5%] justify-between lg:justify-start px-5 pt-10">

                <section
                    class="border w-full md:w-[45%] lg:w-[30%] shadow h-[365px] mb-10 p-5 xl:p-7 bg-[#EAEAEA] rounded-md flex flex-col justify-between">
                    <button
                        class="text-['504C4C'] absolute mt-[-20px] ml-[-15px] xl:mt-[-25px] xl:ml-[-20px] text-[18px]">X</button>
                    <div class="mt-5 md:mt-0">
                        <h4 class="text-[20px] font-bold">BADMINTON</h4>
                        <p>WSC - PJ - AM</p>
                    </div>
                    <div class="flex items-center gap-5">
                        <img src="{{ asset('assets/icons/Calendar.png') }}" class="w-[45px] h-[38px]" alt="icon-calender">
                        <div>
                            <p>25 Apr 2024, Thursday</p>
                            <p>8:00 am - 10:00 pm</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-5">
                        <img src="{{ asset('assets/icons/Address.png') }}" class="w-[45px] h-[38px]"
                            alt="icon-calender">
                        <div>
                            <p>IOI City Mall</p>
                        </div>
                    </div>
                    <div class="flex justify-between">
                        <button
                            class="h-[50px] shadow bg-[#070942] text-white rounded-md text-[12px] w-[110px] xl:w-[130px]">View
                            Game</button>
                        <button
                            class="h-[50px] shadow bg-[#070942] text-white rounded-md text-[12px] w-[110px] xl:w-[130px]">View
                            Participants</button>
                    </div>
                </section>
                <section
                    class="border  w-full md:w-[45%] lg:w-[30%] shadow h-[365px] mb-10 p-5 xl:p-7 bg-[#EAEAEA] rounded-md flex flex-col justify-between">
                    <button
                        class="text-['504C4C'] absolute mt-[-20px] ml-[-15px] xl:mt-[-25px] xl:ml-[-20px] text-[18px]">X</button>
                    <div>
                        <h4 class="text-[20px] font-bold">BADMINTON</h4>
                        <p>WSC - PJ - AM</p>
                    </div>
                    <div class="flex items-center gap-5">
                        <img src="{{ asset('assets/icons/Calendar.png') }}" class="w-[45px] h-[38px]"
                            alt="icon-calender">
                        <div>
                            <p>25 Apr 2024, Thursday</p>
                            <p>8:00 am - 10:00 pm</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-5">
                        <img src="{{ asset('assets/icons/Address.png') }}" class="w-[45px] h-[38px]"
                            alt="icon-calender">
                        <div>
                            <p>IOI City Mall</p>
                        </div>
                    </div>
                    <div class="flex justify-between">
                        <button
                            class="h-[50px] shadow bg-[#070942] text-white rounded-md text-[12px] w-[110px] xl:w-[130px]">View
                            Game</button>
                        <button
                            class="h-[50px] shadow bg-[#070942] text-white rounded-md text-[12px] w-[110px] xl:w-[130px]">View
                            Participants</button>
                    </div>
                </section>
                <section
                    class="border w-full md:w-[45%] lg:w-[30%] shadow h-[365px] mb-10 p-5 xl:p-7 bg-[#EAEAEA] rounded-md flex flex-col justify-between">
                    <button
                        class="text-['504C4C'] absolute mt-[-20px] ml-[-15px] xl:mt-[-25px] xl:ml-[-20px] text-[18px]">X</button>
                    <div>
                        <h4 class="text-[20px] font-bold">BADMINTON</h4>
                        <p>WSC - PJ - AM</p>
                    </div>
                    <div class="flex items-center gap-5">
                        <img src="{{ asset('assets/icons/Calendar.png') }}" class="w-[45px] h-[38px]"
                            alt="icon-calender">
                        <div>
                            <p>25 Apr 2024, Thursday</p>
                            <p>8:00 am - 10:00 pm</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-5">
                        <img src="{{ asset('assets/icons/Address.png') }}" class="w-[45px] h-[38px]"
                            alt="icon-calender">
                        <div>
                            <p>IOI City Mall</p>
                        </div>
                    </div>
                    <div class="flex justify-between">
                        <button
                            class="h-[50px] shadow bg-[#070942] text-white rounded-md text-[12px] w-[110px] xl:w-[130px]">View
                            Game</button>
                        <button
                            class="h-[50px] shadow bg-[#070942] text-white rounded-md text-[12px] w-[110px] xl:w-[130px]">View
                            Participants</button>
                    </div>
                </section>
                <section
                    class="border w-full md:w-[45%] lg:w-[30%] shadow h-[365px] mb-10 p-5 xl:p-7 bg-[#EAEAEA] rounded-md flex flex-col justify-between">
                    <button
                        class="text-['504C4C'] absolute mt-[-20px] ml-[-15px] xl:mt-[-25px] xl:ml-[-20px] text-[18px]">X</button>
                    <div>
                        <h4 class="text-[20px] font-bold">BADMINTON</h4>
                        <p>WSC - PJ - AM</p>
                    </div>
                    <div class="flex items-center gap-5">
                        <img src="{{ asset('assets/icons/Calendar.png') }}" class="w-[45px] h-[38px]"
                            alt="icon-calender">
                        <div>
                            <p>25 Apr 2024, Thursday</p>
                            <p>8:00 am - 10:00 pm</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-5">
                        <img src="{{ asset('assets/icons/Address.png') }}" class="w-[45px] h-[38px]"
                            alt="icon-calender">
                        <div>
                            <p>IOI City Mall</p>
                        </div>
                    </div>
                    <div class="flex justify-between">
                        <button
                            class="h-[50px] shadow bg-[#070942] text-white rounded-md text-[12px] w-[110px] xl:w-[130px]">View
                            Game</button>
                        <button
                            class="h-[50px] shadow bg-[#070942] text-white rounded-md text-[12px] w-[110px] xl:w-[130px]">View
                            Participants</button>
                    </div>
                </section>
                {{-- ADD EVENT --}}
                <a href="{{ route('dashboard-event-add-sport') }}"
                    class="border w-full md:w-[45%] lg:w-[30%] shadow h-[365px] mb-10 p-5 xl:p-7 bg-[#EAEAEA] rounded-md flex flex-col justify-center items-center text-[#504C4C]">
                    <span class="text-[120px] font-bold opacity-50">+</span>
                    <span class="opacity-50">ADD EVENT</span>
                </a>

            </div>
        </x-layout.box-temp>
    </section>

</x-home.layout>
