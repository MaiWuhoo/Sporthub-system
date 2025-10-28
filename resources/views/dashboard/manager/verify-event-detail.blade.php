<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>{{-- kirim data $title ke layout --}}
    <x-slot:username>{{ $username }}</x-slot:username>{{-- kirim data $title ke layout --}}
    {{-- main content --}}
    @include('sweetalert::alert')
    <main class="flex-grow w-full p-6 bg-white">
        {{-- <h1 class="pb-6 text-3xl text-black">{{ $title }}</h1> --}}

        <div class="justify-center block w-full gap-3 mdd:block lgg:flex xll:flex">
            <div
                class="my-auto flex w-full items-center bg-[#F0EFEF] px-3 mdd:w-full lgg:mb-0 lgg:min-h-screen lgg:w-[50%] xll:w-[30%]">
                <div class="w-full my-auto">
                    <div class="w-full my-auto">
                        <img src="{{ asset('storage/' . $event->organizer->user->avatar ) }}" class="w-40 h-40 mx-auto my-auto mt-5 rounded-full lgg:mt-0"
                            alt="">
                        <div class="text-center">
                            <h1 class="mt-3 text-[20px] font-[400] mdd:text-[20px] xll:text-[26px]">{{ $event->event_host }}
                            </h1>
                            <p
                                class="mb-10 mt-5 text-[15px] font-[400] smm:text-[17px] mdd:text-[15px] lgg:text-[18px] xll:text-[20px]">
                                {{ $event->organizer->user->email }}</p>
                        </div>
                    </div>

                </div>
            </div>

            <div class="w-[1%] bg-white"></div>
            <form action="{{ route('event-verify-update', ['id' => $event->id ]) }}" method="POST" class="flex min-h-screen w-full flex-col lgg:w-[61%] xll:w-[71%]">
                @csrf
                <div class="h-[50%] bg-white">
                    <img src="{{ asset('storage/' . $event->event_photo) }}" class="w-full h-full mx-auto" alt="EVENT PHOTO">
                </div>
                <div
                    class="relative h-[60vh] gap-3 bg-[#F0EFEF] text-[16px] font-[400] mdd:text-[15px] lgg:h-[50%] xll:text-[18px]">
                    <div class="px-7 pt-7">
                        <h1 class="leading-[30px] mdd:leading-[30px] lgg:leading-[30px] xll:leading-[45px]">Event Name :
                            {{ $event->event_name }}
                        </h1>
                        <h1 class="leading-[30px] mdd:leading-[30px] lgg:leading-[30px] xll:leading-[45px]">Date : 
                            {{ \Carbon\Carbon::parse($event->date_of_event)->format('d F Y') }}
                        </h1>
                        <h1 class="leading-[30px] mdd:leading-[30px] lgg:leading-[30px] xll:leading-[45px]">Time : {{ \Carbon\Carbon::parse($event->start_time)->format('h:i A') }} -
                            {{ \Carbon\Carbon::parse($event->end_time)->format('h:i A') }}</h1>
                        <h1 class="leading-[30px] mdd:leading-[30px] lgg:leading-[30px] xll:leading-[45px]">Location :
                            {{ $event->address }}</h1>
                        <h1 class="leading-[30px] mdd:leading-[30px] lgg:leading-[30px] xll:leading-[45px]">Number of
                            participant : {{ $event->max_participants }} pax</h1>
                            <h1 class="leading-[30px] mdd:leading-[30px] lgg:leading-[30px] xll:leading-[45px]">Description : {{ $event->description  }} </h1>
                    </div>

                    <div class="absolute bottom-0 right-5 flex w-full justify-end gap-4 p-5 text-[17px] mdd:bottom-0">
                        <button name="reject" class="bg-[#C6C8CD] px-3 py-2 active:scale-105">Reject</button>
                        <button name="approve" class="bg-[#2B79ED] px-3 py-2 active:scale-105 text-white">Approve</button>
                    </div>
                </div>
           
            </form>
        </div>

    </main>
    {{-- main content end --}}

</x-layout>
