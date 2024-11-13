<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>{{-- kirim data $title ke layout --}}
    <x-slot:username>{{ $username }}</x-slot:username>{{-- kirim data $title ke layout --}}
    {{-- main content --}}
    @include('sweetalert::alert')
    <main class="w-full flex-grow bg-white p-6">
        {{-- <h1 class="pb-6 text-3xl text-black">{{ $title }}</h1> --}}

        <div class="block w-full justify-center gap-3 mdd:block lgg:flex xll:flex">
            <div
                class="my-auto flex w-full items-center bg-[#F0EFEF] px-3 mdd:w-full lgg:mb-0 lgg:min-h-screen lgg:w-[50%] xll:w-[30%]">
                <div class="my-auto">
                    <div class="my-auto">
                        <img src="{{ asset('assets/img/verifyevent.png') }}" class="mx-auto my-auto mt-5 lgg:mt-0"
                            alt="">
                        <div class="text-center">
                            <h1 class="mt-5 text-[20px] font-[400] mdd:text-[20px] xll:text-[26px]">Decathlon Sdn. Bhd
                            </h1>
                            <p
                                class="mb-10 mt-5 text-[15px] font-[400] smm:text-[17px] mdd:text-[15px] lgg:text-[18px] xll:text-[20px]">
                                Lorem ipsum dolor sit
                                amet,
                                consectetur adipiscing
                                elit.
                                Integer.
                                Duis sagittis ipsum. Praesent
                                mauris. Maecenas in magna mollis lectus mattis volutpat.</p>
                        </div>
                    </div>

                </div>
            </div>

            <div class="w-[1%] bg-white"></div>

            <div class="flex min-h-screen w-full flex-col lgg:w-[61%] xll:w-[71%]">
                <div class="h-[50%] bg-white">
                    <img src={{ asset('assets/img/verifyevent2.png') }} class="mx-auto h-full w-full" alt="">
                </div>
                <div
                    class="relative h-[60vh] gap-3 bg-[#F0EFEF] text-[16px] font-[400] mdd:text-[15px] lgg:h-[50%] xll:text-[18px]">
                    <div class="px-7 pt-7">
                        <h1 class="leading-[30px] mdd:leading-[30px] lgg:leading-[30px] xll:leading-[45px]">Event Name :
                            Run
                            with Decathlon
                        </h1>
                        <h1 class="leading-[30px] mdd:leading-[30px] lgg:leading-[30px] xll:leading-[45px]">Date : 17
                            May
                            2024</h1>
                        <h1 class="leading-[30px] mdd:leading-[30px] lgg:leading-[30px] xll:leading-[45px]">Time : 2.00
                            am -
                            5.30 am</h1>
                        <h1 class="leading-[30px] mdd:leading-[30px] lgg:leading-[30px] xll:leading-[45px]">Location :
                            Bukit
                            Jalil</h1>
                        <h1 class="leading-[30px] mdd:leading-[30px] lgg:leading-[30px] xll:leading-[45px]">Number of
                            participant : 100 pax</h1>
                    </div>

                    <div class="absolute bottom-0 right-5 flex w-full justify-end gap-4 p-5 text-[17px] mdd:bottom-0">
                        <button class="bg-[#C6C8CD] px-3 py-2">Reject</button>
                        <button class="bg-[#2B79ED] px-3 py-2 text-white">Approve</button>
                    </div>
                </div>
            </div>
        </div>

    </main>
    {{-- main content end --}}

</x-layout>
