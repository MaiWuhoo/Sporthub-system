<x-home.layout>
    {{-- main content start --}}

    {{-- menu user after login --}}
    <x-layout.menu-user />

    {{-- box wrapper for content --}}
    <section class="container mx-auto">
        <x-layout.box-temp title="MY PROFILE">
            {{-- content box temp --}}
            <div class="mx-auto w-[98%] font-alatsi text-[15px] font-[400] leading-[20px]">
                <div class="">
                    <h1>Avatar</h1>
                    <div
                        class="mt-3 flex h-[155px] w-full cursor-pointer items-center justify-center border-[1px] bg-[#EAEAEA] md:w-[40%] lg:w-[14%]">
                        <label class="mx-auto" for="avatar">
                            <div class="">
                                <img src={{ asset('assets/icons/cameralogo.svg') }} class="mx-auto" alt="">
                                <p class="mt-3 text-center font-akshar text-[11px] font-[400] leading-[15px]">CLICK TO
                                    UPLOAD</p>
                            </div>
                        </label>
                    </div>
                    <input id="avatar" type="file" class="hidden">
                </div>
                <div class="mb-10 mt-16">
                    <h1>Cover Image</h1>
                    <div
                        class="mt-3 flex h-[242px] w-full cursor-pointer items-center justify-center border-[1px] bg-[#EAEAEA] md:w-[60%] lg:w-[44%]">
                        <label class="mx-auto" for="avatar">
                            <div class="">
                                <img src={{ asset('assets/icons/cameralogo.svg') }} class="mx-auto" alt="">
                                <p class="mt-3 text-center font-akshar text-[11px] font-[400] leading-[15px]">CLICK TO
                                    UPLOAD</p>
                            </div>
                        </label>
                    </div>
                    <input id="avatar" type="file" class="hidden">
                </div>
            </div>



        </x-layout.box-temp>
    </section>

    <div class="mx-autojustify-between mx-auto mb-10 mt-32 block w-[91%] gap-8 p-[1px] font-alatsi lg:flex lg:gap-16">
        <div class="mb-5 w-full shadow-xl lg:mb-16 lg:w-1/2">
            <div class="mb w-full border-[1px] p-5">
                <h1>Profile</h1>
            </div>
            <hr class="w-full bg-black">
            <div class="mb-12 p-5 lg:mb-36">
                <div class="w-full">
                    <label for="" class="text-[15px] font-[400]">Name</label>
                    <input type="text" class="mt-2 h-[56px] w-full rounded-lg bg-[#EAEAEA] pl-3" placeholder=""
                        name="" id="">
                </div>
                <div class="mt-10 w-full">
                    <label for="" class="text-[15px] font-[400]">Email</label>
                    <input type="text" class="mt-2 h-[56px] w-full rounded-lg bg-[#EAEAEA] pl-3"
                        placeholder="Enter Your Email" name="" id="">
                </div>
                <div class="mt-10 w-full">
                    <label for="" class="text-[15px] font-[400]">Phone Number</label>
                    <input type="text" class="mt-2 h-[56px] w-full rounded-lg bg-[#EAEAEA] pl-3"
                        placeholder="+601-23456789" name="" id="">
                </div>
                <div class="mb-36 mt-10 w-full">
                    <label for="" class="text-[15px] font-[400]">Buisness Adress</label>
                    <input type="text" class="mt-2 h-[56px] w-full rounded-lg bg-[#EAEAEA] pl-3" placeholder=""
                        name="" id="">
                </div>
            </div>
        </div>

        <div class="mb-16 w-full shadow-xl lg:w-1/2">
            <div class="mb w-full border-[1px] p-5">
                <h1>Profile</h1>
            </div>
            <hr class="w-full bg-black">
            <div class="mb-16 p-5">
                <div class="mb-28 w-full">
                    <label for="" class="text-[15px] font-[400]">Preffered Sports</label>
                    <select name="" id="" class="mt-2 h-[56px] w-full rounded-lg bg-[#EAEAEA] px-3">
                        <option value="">Select Preffered Sport</option>
                    </select>
                </div>

            </div>
        </div>


    </div>

    <div
        class="mx-auto mb-44 mt-5 w-full rounded-lg bg-[#070942] p-3 text-center font-alatsi text-[24px] text-white shadow-lg md:w-[50%] lg:w-[30%] xl:w-[20%]">
        <button>Save Profile</button>
    </div>



</x-home.layout>
