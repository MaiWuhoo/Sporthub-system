<x-home.layout>
    {{-- main content start --}}

    {{-- menu user after login --}}
    <x-layout.menu-user />

    {{-- box wrapper for content --}}
    <section class="container mx-auto">
        <x-layout.box-temp title="INFROMATION">
            {{-- content box temp --}}
            <div class="mb-[200px] w-full p-8">
                <div class="">
                    <h1 class="font-alatsi text-[15px] font-[400] leading-[20px] text-[#373870FC]">Name</h1>
                    <input class="mt-5 h-[89px] w-full bg-[#EAEAEA] px-3 mdd:w-[60%]" type="text" name=""
                        id="">
                </div>
                <div class="mt-16">
                    <h1 class="font-alatsi text-[15px] font-[400] leading-[20px] text-[#373870FC]">Email</h1>
                    <input class="mt-5 h-[89px] w-full bg-[#EAEAEA] px-3 font-dmsans text-[14px] font-[400] mdd:w-[60%]"
                        type="text" name="" placeholder="Enter Your Email" id="">
                </div>
                <div class="mt-16">
                    <h1 class="font-alatsi text-[15px] font-[400] leading-[20px] text-[#373870FC]">Mobile Number</h1>
                    <input class="mt-5 h-[89px] w-full bg-[#EAEAEA] px-3 font-dmsans text-[14px] font-[400] mdd:w-[60%]"
                        type="text" name="" placeholder="Enter Your Mobile Number" id="">
                </div>
                <div class="mt-16">
                    <h1 class="font-alatsi text-[15px] font-[400] leading-[20px] text-[#373870FC]">Select Gender</h1>
                    <select name="" id=""
                        class="placeholder: mt-5 h-[89px] bg-[#EAEAEA] px-3 pr-4 font-dmsans font-[400] text-gray-600 mdd:w-[60%]"
                        aria-placeholder="Select Gender">
                        <option value="">Select Gender</option>
                        <option value="">Male</option>
                        <option value="">Female</option>
                    </select>

                </div>
                <div class="mt-16">
                    <h1 class="font-alatsi text-[15px] font-[400] leading-[20px] text-[#373870FC]">Select Payment</h1>
                    <select name="" id=""
                        class="placeholder: mt-5 h-[89px] bg-[#EAEAEA] px-3 pr-4 font-dmsans font-[400] text-gray-600 mdd:w-[60%]"
                        aria-placeholder="Select Gender">
                        <option value="">Select Payment</option>
                        <option value="">Male</option>
                        <option value="">Female</option>
                    </select>

                </div>

            </div>
            <div class="relative flex w-full items-end justify-end p-8">
                <button
                    class="absolute h-[70px] w-[80%] rounded-l-full rounded-r-full bg-[#F5167E] text-[20px] font-[400] text-white mdd:w-[30%]">JOIN
                    NOW</button>
            </div>
        </x-layout.box-temp>
    </section>

</x-home.layout>
