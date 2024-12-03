<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>{{-- share data $title to layout --}}
    <x-slot:username>{{ $username }}</x-slot:username>{{-- share data $title to layout --}}
    @include('sweetalert::alert')
    {{-- main content --}}
    <main class="flex-grow w-full p-6">
        <h1 class="pb-6 text-3xl text-black">{{ $title }}</h1>
        <div class="grid gap-2 xl:justify-start gird-rows-2 md:grid-cols-2 xl:flex xl:gap-10">
            <a href="{{ route('user') }}" class="flex items-center w-full border rounded-md lg:w-max justify-evenly xl:w-96 h-44 border-slate-300">
                <i class="text-[5rem] lg:text-[6rem] p-2 text-gray-400 fa-solid fa-circle-user"></i>
                <div class="flex flex-col p-2">
                    <h4 class="text-[5rem] lg:text-[6rem] font-semibold text-blue-800">{{ $user_no_verify }}</h4>
                    <p class="relative text-base bottom-6 -right-3 md:text-lg lg:text-xl">user to approve</p>
                </div>
            </a>
            <a href="{{ route('event-verify-view') }}" class="flex items-center w-full border rounded-md lg:w-max justify-evenly xl:w-96 h-44 border-slate-300">
                <i class="text-[5rem] lg:text-[6rem] p-2 text-gray-400 fa-solid fa-clipboard-check"></i>
                <div class="flex flex-col p-2">
                    <h4 class="text-[5rem] lg:text-[6rem] font-semibold text-blue-800">{{ $event_no_verify }}</h4>
                    <p class="relative text-base bottom-6 -right-3 md:text-lg lg:text-xl">event to approve</p>
                </div>
            </a>
        </div>
    </main>
    {{-- main content end --}}
    
</x-layout>