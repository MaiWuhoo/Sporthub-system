<x-home.layout>
    {{-- main content start --}}

    {{-- menu user after login --}}
    <x-layout.menu-user />

    {{-- box wrapper for content --}}
    <section class="container mx-auto">
        <x-layout.box-temp title="PARTICIPANT">
            {{-- content box temp --}}
            <div class="mb-[200px] flex w-full flex-col gap-y-5 py-7">
                {{-- card --}}
                <div class="mx-auto flex w-[96%] gap-7 bg-[#EAEAEA] px-3 py-6 font-dmsans text-[15px] font-[500]">
                    <div class="my-auto">
                        <img src={{ asset('assets/img/detailparticipant.png') }}
                            class="h-[100px] w-[100px] rounded-full object-contain" alt="">
                    </div>
                    <div class="">
                        <div class="">
                            <h1>Hannah Tan</h1>
                            <h1>hannahtan@gmail.com</h1>
                            <h1>+601-328911781</h1>
                        </div>
                        <div class="mt-5">
                            <h1>Registered Date: 27 th May 2024</h1>
                        </div>
                    </div>
                </div>
                {{-- card --}}
                <div class="mx-auto flex w-[96%] gap-7 bg-[#EAEAEA] px-3 py-6 font-dmsans text-[15px] font-[500]">
                    <div class="my-auto">
                        <img src={{ asset('assets/img/detailparticipant.png') }}
                            class="h-[100px] w-[100px] rounded-full object-contain" alt="">
                    </div>
                    <div class="">
                        <div class="">
                            <h1>Hannah Tan</h1>
                            <h1>hannahtan@gmail.com</h1>
                            <h1>+601-328911781</h1>
                        </div>
                        <div class="mt-5">
                            <h1>Registered Date: 27 th May 2024</h1>
                        </div>
                    </div>
                </div>
                {{-- card --}}
                <div class="mx-auto flex w-[96%] gap-7 bg-[#EAEAEA] px-3 py-6 font-dmsans text-[15px] font-[500]">
                    <div class="my-auto">
                        <img src={{ asset('assets/img/detailparticipant.png') }}
                            class="h-[100px] w-[100px] rounded-full object-contain" alt="">
                    </div>
                    <div class="">
                        <div class="">
                            <h1>Hannah Tan</h1>
                            <h1>hannahtan@gmail.com</h1>
                            <h1>+601-328911781</h1>
                        </div>
                        <div class="mt-5">
                            <h1>Registered Date: 27 th May 2024</h1>
                        </div>
                    </div>
                </div>
                {{-- card --}}
                <div class="mx-auto flex w-[96%] gap-7 bg-[#EAEAEA] px-3 py-6 font-dmsans text-[15px] font-[500]">
                    <div class="my-auto">
                        <img src={{ asset('assets/img/detailparticipant.png') }}
                            class="h-[100px] w-[100px] rounded-full object-contain" alt="">
                    </div>
                    <div class="">
                        <div class="">
                            <h1>Hannah Tan</h1>
                            <h1>hannahtan@gmail.com</h1>
                            <h1>+601-328911781</h1>
                        </div>
                        <div class="mt-5">
                            <h1>Registered Date: 27 th May 2024</h1>
                        </div>
                    </div>
                </div>
            </div>

        </x-layout.box-temp>
    </section>

</x-home.layout>
