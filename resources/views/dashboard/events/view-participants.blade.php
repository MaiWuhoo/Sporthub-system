@php
    use Carbon\Carbon;
@endphp
<x-home.layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    {{-- main content start --}}

    {{-- menu user after login --}}
    <x-layout.menu-user />

    {{-- box wrapper for content --}}
    <section class="container mx-auto">
        <x-layout.box-temp title="PARTICIPANT">
            <div class="mb-[200px] flex w-full flex-col gap-y-5 py-7">
                @foreach($participants as $participant)
                <div class="mx-auto flex w-[96%] gap-7 bg-[#EAEAEA] px-3 py-6 font-dmsans text-[15px] font-[500]">
                    <div class="my-auto">
                        <img src="{{ asset('assets/img/detailparticipant.png') }}"
                            class="h-[100px] w-[100px] rounded-full object-contain" alt="">
                    </div>
                    <div class="">
                        <div class="">
                            <h1>{{ $participant->sportEnthusiast->user->name }}</h1>
                            <h1>{{ $participant->sportEnthusiast->user->email }}</h1>
                            <h1>{{ $participant->sportEnthusiast->phone ?? 'No phone number' }}</h1>
                        </div>
                        <div class="mt-5">
                            <h1>Registered Date: {{ Carbon::parse($participant->joined_at)->diffForHumans() }}</h1>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </x-layout.box-temp>
    </section>
    
</x-home.layout>
