<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>{{-- kirim data $title ke layout --}}
    <x-slot:username>{{ $username }}</x-slot:username>{{-- kirim data $title ke layout --}}
    {{-- main content --}}
    @include('sweetalert::alert')
    <main class="flex-grow w-full p-6">
        {{-- <h1 class="pb-6 text-3xl text-black">{{ $title }}</h1> --}}
        Event Detail
    </main>
    {{-- main content end --}}

</x-layout>
