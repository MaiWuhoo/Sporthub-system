@php
    $check = $enthusiast->user->avatar ?? ($organizer->user->avatar ?? null);
    $profile = 'storage/' . $check;
    $defaultImg = 'assets/img/user.png';
@endphp
<x-home.layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    {{-- main content start --}}

    {{-- menu user after login --}}
    <x-layout.menu-user />
    @include('sweetalert::alert')
    {{-- box wrapper for content --}}
    <section class="container flex items-center justify-center mx-auto">
        <div
            class="mt:[50px] mx-auto mb-[200px] w-full bg-slate-100 p-11 mdd:mt-[150px] mdd:w-[75%] lgg:w-[70%] xll:w-[65%]">
            <div class="flex">
                <div
                    class="flex h-[50px] w-[50px] items-center justify-center rounded-full bg-transparent text-center font-alatsi text-[40px] font-[400] smm:h-[100px] smm:w-[100px] mdd:h-[140px] mdd:w-[140px] mdd:text-[90px] lgg:h-[160px] lgg:w-[160px] lgg:text-[110px] xll:h-[198px] xll:w-[198px] xll:text-[128px]">
                    <img src="{{ asset(!$check ? $defaultImg : $profile) }}" class="w-full h-full mx-auto" alt="">
                </div>

                <div class="my-auto ml-5">
                    @if ($organizer)
                        <h1 class="font-alatsi text-[20px] font-[400] mdd:text-[48px]">{{ $organizer->company_name }}
                        </h1>
                        <p>{{ $organizer->user->email }}</p>
                    @elseif ($enthusiast)
                        <h1 class="font-alatsi text-[20px] font-[400] mdd:text-[48px]">{{ $enthusiast->fullname }}</h1>
                        <p>{{ $enthusiast->user->email }}</p>
                    @endif
                </div>

            </div>

            <div class="flex flex-col mt-24">
                <h1 class="font-alatsi text-[32px] leading-[40px] text-[#3D37F1]">Activity</h1>
                @if (auth()->user()->isSportOrganizer())
                    <a href="{{ route('view-event') }}"
                        class="relative mt-5 h-[94px] w-full cursor-pointer bg-[#Fff] p-6 shadow-sm">
                        <h1 class="font-alatsi text-[24px] font-[400] leading-[30px]">Event Created</h1>
                        <img src="{{ asset('assets/img/_.png') }}" class="absolute right-9 top-9" alt="">
                    </a>
                @elseif (auth()->user()->isSportEnthusiast())
                    <a href="{{ route('dashboard-game') }}"
                        class="relative mt-5 h-[94px] w-full cursor-pointer bg-[#Fff] p-6 shadow-sm">
                        <h1 class="font-alatsi text-[24px] font-[400] leading-[30px]">Games</h1>
                        <img src="{{ asset('assets/img/_.png') }}" class="absolute right-9 top-9" alt="">
                    </a>
                @endif
            </div>
            <div class="flex flex-col mt-16">
                <h1 class="font-alatsi text-[32px] leading-[40px] text-[#3D37F1]">Account Settings</h1>
                <a href="{{ route('dashboard-user-myprofile') }}"
                    class="relative mt-5 h-[94px] w-full bg-[#Fff] p-6 shadow-sm">
                    <h3 class="cursor-pointer font-alatsi text-[24px] font-[400] leading-[30px]">My Profile</h3>
                    <img src="{{ asset('assets/img/_.png') }}" class="absolute right-9 top-9" alt="">
                </a>
                <a href="{{ route('dashboard-user-edit-password') }}"
                    class="relative mt-5 h-[94px] w-full bg-[#Fff] p-6 shadow-sm">
                    <h1 class="cursor-pointer font-alatsi text-[24px] font-[400] leading-[30px]">Update Password</h1>
                    <img src="{{ asset('assets/img/_.png') }}" class="absolute right-9 top-9" alt="">
                </a>
            </div>
        </div>
    </section>

</x-home.layout>
