<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>{{-- kirim data $title ke layout --}}
    <x-slot:username>{{ $username }}</x-slot:username>{{-- kirim data $title ke layout --}}
    {{-- main content --}}
    @include('sweetalert::alert')
    <main class="w-full flex-grow p-6">
        {{-- <h1 class="pb-6 text-3xl text-black">{{ $title }}</h1> --}}
        <div class="flex w-full justify-center gap-3">
            <div class="my-auto flex h-full w-[30%] items-center">
                <div class="">
                    <img src="{{ asset('assets/img/verifyevent.png') }}" class="mx-auto my-auto" alt="">
                    <div class="text-center">
                        <h1 class="mt-5 text-[26px] font-[400]">Decathlon Sdn. Bhd</h1>
                        <p class="mt-5 text-[20px] font-[400]">Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                            Integer.
                            Duis sagittis ipsum. Praesent
                            mauris. Maecenas in magna mollis lectus mattis volutpat.</p>
                    </div>
                </div>


            </div>
            <div class="flex w-[70%] flex-col">
                <div class="h-[50%]">
                    <img src={{ asset('assets/img/verifyevent2.png') }} class="h-full w-full" alt="">
                </div>
                <div class="mt-[10px] h-[50%] p-7 text-[18px] font-[400]">
                    <h1 class="mt-3 leading-[30px]">Event Name : Run with Decathlon </h1>
                    <h1 class="mt-3 leading-[30px]">Date : 17 May 2024</h1>
                    <h1 class="mt-3 leading-[30px]">Time : 2.00 am - 5.30 am</h1>
                    <h1 class="mt-3 leading-[30px]">Location : Bukit Jalil</h1>
                    <h1 class="mt-3 leading-[30px]">Number of participant : 100 pax</h1>
                    <div class="mt-6 flex w-full justify-end gap-4 text-[17px]">
                        <button class="bg-[#C6C8CD] px-3 py-2">Reject</button>
                        <button class="bg-[#2B79ED] px-3 py-2 text-white">Approve</button>
                    </div>
                </div>
            </div>
        </div>

    </main>
    {{-- main content end --}}

</x-layout>
