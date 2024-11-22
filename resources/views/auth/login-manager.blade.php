<x-layout.basic-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <main id="login-manager" class="flex w-full min-h-screen">
        <div class="relative items-center justify-center w-full lgg:w-1/2">
            <img src={{ asset('assets/img/Ellipse8.png') }}
                class="absolute bottom-0 right-[70px] hidden w-[160px] lgg:block xll:w-[260px] 2xll:w-[360px]"
                alt="">
            <img src={{ asset('assets/img/Ellipse9.png') }}
                class="absolute right-[70px] top-0 hidden w-[100px] lgg:block xll:w-[200px] 2xll:w-[300px]"
                alt="">
            <img src={{ asset('assets/img/Ellipse10.png') }}
                class="absolute bottom-[70px] left-0 hidden w-[40px] lgg:block xll:w-[70px] 2xll:w-[100px]"
                alt="">

            <div
                class="mx-auto mt-[35%] smm:mt-[30%] mdd:mt-[17%] lgg:mt-[24%] xll:mt-[29%] 2xll:mt-[33%] 3xll:mt-[38%]">
                <h1
                    class="text-center text-[30px] font-[400] mdd:text-[36px] lgg:text-[40px] xll:text-[56px] 2xll:text-[60px]">
                    Community Manager</h1>
                <div class="mx-auto mt-12 flex w-[80%] flex-col">
                    <label for="adminid" class="text-[16px] font-[400]">Admin ID</label>
                    <input id="adminid" type="text" name="" id=""
                        class="mt-3 h-[44px] bg-[#D9D9D9]">
                </div>
                <div class="mx-auto mt-6 flex w-[80%] flex-col">
                    <label for="adminid" class="text-[16px] font-[400]">Password</label>
                    <input id="adminid" type="text" name="" id=""
                        class="mt-3 h-[44px] bg-[#D9D9D9]">
                </div>
                <div class="mx-auto mt-7 w-[80%] text-[24px] text-white">
                    <button class="mt-6 h-[44px] w-full bg-[#2960CC]">Login</button>
                </div>
            </div>

        </div>
        <div class="items-end justify-end hidden w-1/2 mr-0 lgg:flex">
            <img src={{ asset('assets/img/mjordan.png') }} class="object-cover w-full h-full" alt="">
        </div>
    </main>
</x-layout.basic-layout>
