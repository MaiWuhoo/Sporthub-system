<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>{{-- kirim data $title ke layout --}}
    <x-slot:username>{{ $username }}</x-slot:username>{{-- kirim data $title ke layout --}}
    {{-- main content --}}
    <section class="mx-auto mt-12 block w-[95%] justify-between gap-5 lg:flex">
        {{-- content box temp --}}
        <div class="mb-5 w-full shadow-xl lg:mb-16 lg:w-1/2">
            <div class="mb w-full border-[1px] p-5">
                <h1>Profile</h1>
            </div>
            <div class="mx-auto w-[95%] font-alatsi text-[15px] font-[400] leading-[20px]">
                <div class="">
                    <h1>Avatar</h1>
                    <div
                        class="mt-3 flex h-[155px] w-full cursor-pointer items-center justify-center border-[1px] bg-[#EAEAEA] md:w-[54%] lg:w-[44%]">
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
                <div class="mb-10 mt-16 pb-36">
                    <h1>Cover Image</h1>
                    <div
                        class="mt-3 flex h-[242px] w-full cursor-pointer items-center justify-center border-[1px] bg-[#EAEAEA] md:w-[50%] lg:w-[64%]">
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
        </div>

        <div class="mb-5 w-full shadow-xl lg:mb-16 lg:w-1/2">
            <div class="mb w-full border-[1px] p-5">
                <h1>Profile</h1>
            </div>
            <hr class="bg- w-full">
            <div class="mb-12 p-5 lg:mb-36">
                <div class="w-full">
                    <label for="" class="text-[15px] font-[400]">Organizer Name</label>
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
                <div class="mt-10 flex w-full flex-col">
                    <label for="" class="text-[15px] font-[400]">Gender</label>
                    <select name="" id="" class="mt-2 h-[56px] w-full rounded-lg bg-[#EAEAEA] pl-3">
                        <option value="">Female</option>
                        <option value="">Male</option>
                    </select>
                </div>
                <div class="mb-36 mt-10 flex w-full flex-col">
                    <label for="" class="text-[15px] font-[400]">Date Of Birth</label>
                    <div class="flex gap-6">
                        <select name="" id="" class="mt-2 h-[56px] w-full bg-[#EAEAEA] pl-3">
                            <option value="">Day</option>
                        </select>
                        <select name="" id="" class="mt-2 h-[56px] w-full bg-[#EAEAEA] pl-3">
                            <option value="">Month</option>
                        </select>
                        <select name="" id="" class="mt-2 h-[56px] w-full bg-[#EAEAEA] pl-3">
                            <option value="">Year</option>
                        </select>
                    </div>

                </div>
            </div>
        </div>
    </section>



    <div
        class="mx-auto mb-44 mt-5 w-[90%] rounded-lg bg-[#070942] p-3 text-center font-alatsi text-[24px] text-white shadow-lg md:w-[50%] lg:w-[30%] xl:w-[20%]">
        <button>Save Profile</button>
    </div>

</x-layout>
