<x-home.layout>
    {{-- main content start --}}

    {{-- menu user after login --}}
    <x-layout.menu-user />

    {{-- box wrapper for content --}}
    <section class="container mx-auto">
        <x-layout.box-temp title="EVENT DETAIL" class="">
            {{-- content box temp --}}
            <div class="w-full p-2 sm:p-5">
                <img src={{ asset('assets/img/detailpage.png') }}
                    class="mx-auto w-[90%] sm:w-[80%] lg:w-[50%] object-contain" alt="">
            </div>
            <div class="mx-auto mt-32 w-[90%]">
                <div class="">
                    <h1 class="font-alatsi text-[20px] font-[400] text-darkblue">EVENT HOUSE</h1>
                    <p class="font-dmsans text-[15px] font-[500]">Royal Malaysian Badminton</p>
                </div>
                <div class="mt-10">
                    <h1 class="font-alatsi text-[20px] font-[400] text-darkblue">EVENT NAME</h1>
                    <p class="font-dmsans text-[15px] font-[500]">TGIF Badminton Beginner</p>
                </div>
                <div class="mt-10">
                    <h1 class="font-alatsi text-[20px] font-[400] text-darkblue">DATE & TIME</h1>
                    <p class="font-dmsans text-[15px] font-[500]">26 Apr 2024, Friday</p>
                    <p class="font-dmsans text-[15px] font-[500]">9:00 am - 10:20 pm</p>
                </div>
                <div class="mt-10">
                    <h1 class="font-alatsi text-[20px] font-[400] text-darkblue">LOCATION</h1>
                    <p class="font-dmsans text-[15px] font-[500]">X Park Sunway South Quay</p>
                </div>
                <div class="mt-10">
                    <h1 class="font-alatsi text-[20px] font-[400] text-darkblue">FEE</h1>
                    <p class="font-dmsans text-[15px] font-[500]">RM 11</p>
                </div>
                <div class="mt-10">
                    <h1 class="font-alatsi text-[20px] font-[400] text-darkblue">NUMBER OF PARTICIPANT</h1>
                    <p class="font-dmsans text-[15px] font-[500]">20</p>
                </div>
                <div class="mt-10">
                    <h1 class="font-alatsi text-[20px] font-[400] text-darkblue">DESCRIPTION</h1>
                    <p class="w-[90%] font-dmsans text-[15px] font-[500] leading-10 mdd:w-[50%]">💥 INTERMEDIATE players
                        are most
                        welcome  💥Please
                        WHATAPPS 6017-6696665 (Vyner) or 6011-39305273 (Kiwi) to double confirm your slot
                        availability.  Gentle Reminder:  🔊REST after each 1 game ‼️(to be FAIR for others who still
                        waiting for game)  🔊 1 NEW SHUTTLE ONLY 🏸per game‼️(considerate in changing shuttle to avoid
                        wastage)   📛 DONT JOIN if feel SICK/FLU🤧/ COUGH🤒/ FEVER🥶/ CLOSE CONTACT  🟥Any cancellation
                        after 12am you have to pay or else will be blacklist  </p>
                </div>
            </div>
            <div
                class="mx-auto mb-5 mt-5 w-[50%] lg:w-[25%] rounded-full bg-[#4C4D8B] font-dmsans font-[400] text-white">
                <button class="w-full p-4 text-[12px] sm:text-[16px]">EDIT EVENTS DETAILS</button>
            </div>
        </x-layout.box-temp>
    </section>

</x-home.layout>
