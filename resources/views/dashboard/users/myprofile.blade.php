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

    {{-- box wrapper for content --}}
    @if (auth()->user()->isSportEnthusiast())
        <form action="{{ route('save-profile-enthusiast', ['id' => $enthusiast->user->id]) }}" method="POST"
            enctype="multipart/form-data">
        @elseif (auth()->user()->isSportOrganizer())
            <form action="{{ route('save-profile-organizer', ['id' => $organizer->user->id]) }}" method="POST"
                enctype="multipart/form-data" class="">
    @endif
    @csrf
        <div class="mx-autojustify-between mx-auto mb-10 mt-25 block w-[91%] gap-8 p-[1px] font-alatsi lg:flex lg:gap-16">
        <div class="w-full mb-5 shadow-xl lg:mb-16 lg:w-1/2">
            <div class="mb font-bold font-sans w-full border-[1px] p-5">
                <h1>PROFILE</h1>
            </div>
            <hr class="w-full bg-black">
            <div class="p-5 mb-12 lg:mb-36">

                <!-- Avatar Section -->
                <div>
                    <h1>Avatar</h1>
                    <div class="mt-3 flex h-[155px] w-full cursor-pointer items-center justify-center border-[1px] bg-[#EAEAEA] md:w-[40%] lg:w-[20%] overflow-hidden  py-5">
                        <label class="flex flex-col items-center font-bold justify-center w-full h-full" for="avatar">
                            <img id="avatarPreview"
                                src="{{ asset('storage/' . ($enthusiast->user->avatar ?? $organizer->user->avatar ?? 'default-avatar.png')) }}"
                                class="object-cover w-[40%] h-full"
                                alt="Photo Profile">
                            <p class="mt-3 text-center font-akshar text-[11px] font-[400] leading-[15px]">CLICK TO UPLOAD</p>
                        </label>
                    </div>
                    <input id="avatar" type="file" class="hidden" name="avatar" accept="image/*">
                    @error('avatar')
                    <x-error-validation>{{ $message }}</x-error-validation>
                    @enderror
                </div>

                <!-- Name Section -->
                <div class="w-full mt-10">
                    <label for="fullname" class="text-[15px] font-[400]">Name</label>
                    <input type="text" class="mt-2 h-[56px] w-full rounded-lg bg-[#EAEAEA] pl-3" name="fullname"
                        id="fullname" value="{{ $enthusiast->fullname ?? $organizer->company_name }}">
                </div>
                @error('fullname')
                    <x-error-validation>{{ $message }}</x-error-validation>
                @enderror

                <!-- Email Section -->
                <div class="w-full mt-10">
                    <label for="email" class="text-[15px] font-[400]">Email</label>
                    <input type="email" class="mt-2 h-[56px] w-full rounded-lg bg-[#EAEAEA] pl-3"
                        placeholder="Enter Your Email" name="email" id="email"
                        value="{{ $enthusiast->user->email ?? $organizer->user->email }}" readonly>
                </div>
                @error('email')
                    <x-error-validation>{{ $message }}</x-error-validation>
                @enderror

                <!-- Phone Number Section -->
                <div class="w-full mt-10">
                    <label for="phone" class="text-[15px] font-[400]">Phone Number</label>
                    <input type="text" class="mt-2 h-[56px] w-full rounded-lg bg-[#EAEAEA] pl-3" name="phone"
                        id="phone" value="{{ $enthusiast->phone ?? $organizer->company_phone }}">
                </div>
                @error('phone')
                    <x-error-validation>{{ $message }}</x-error-validation>
                @enderror

            </div>
        </div>

        <div class="w-full mb-16 shadow-xl lg:w-1/2">
            <div class="mb w-full font-bold font-sans border-[1px] p-5">
                <h1>PROFILE</h1>
            </div>
            <hr class="w-full bg-black">
            <div class="p-5 mb-12 lg:mb-36">

                <!-- Address Section -->
                <div class="w-full mt-2">
                    <label for="address"
                        class="text-[15px] font-[400]">{{ $organizer ? 'Business Address' : 'Address' }}</label>
                    <input type="text" class="mt-2 h-[56px] w-full rounded-lg bg-[#EAEAEA] pl-3" name="address"
                        id="address" value="{{ $enthusiast->address ?? $organizer->company_address }}">
                </div>
                @error('address')
                    <x-error-validation>{{ $message }}</x-error-validation>
                @enderror

                @if ($enthusiast)
                    <!-- Gender Section -->
                    <div class="w-full mt-10">
                        <label for="" class="text-[15px] font-[400]">Gender</label>
                        <select name="gender" id="gender" class="mt-2 h-[56px] w-full rounded-lg bg-[#EAEAEA] px-3" disabled>
                            <option class="text-white bg-blue-600" value="">Select Gender</option>
                            <option class="capitalize" value="male"
                                {{ $enthusiast->gender === 'male' ? 'selected' : '' }}>Male</option>
                            <option class="capitalize" value="female"
                                {{ $enthusiast->gender === 'female' ? 'selected' : '' }}>Female</option>
                        </select>
                        <input type="hidden" name="gender" value="{{ $enthusiast->gender}}">
                    </div>
                    @error('gender')
                        <x-error-validation>{{ $message }}</x-error-validation>
                    @enderror

                    <!-- Date of Birth Section -->
                    <h2 class="mt-10 text-[15px] font-[400]">Date Of Birth</h2>
                    <div class="grid justify-start grid-cols-3 gap-x-5">
                        <div class="w-full">
                            <select name="day" id="gender"
                                class="mt-2 h-[56px] w-full rounded-lg bg-[#EAEAEA] px-3" disabled>
                                <option class="text-white bg-blue-600" value="">Select Day</option>
                                @for ($i = 1; $i <= 31; $i++)
                                    <option value="{{ str_pad($i, 2, '0', STR_PAD_LEFT) }}"
                                        {{ old('day', $enthusiast->day) == str_pad($i, 2, '0', STR_PAD_LEFT) ? 'selected' : '' }}>
                                        {{ $i }}
                                    </option>
                                @endfor
                            </select>
                            <input type="hidden" name="day" value="{{ old('day', $enthusiast->day) }}">

                            @error('day')
                                <x-error-validation>{{ $message }}</x-error-validation>
                            @enderror
                        </div>
                        <div class="w-full">
                            <select name="month" id="gender"
                                class="mt-2 h-[56px] w-full rounded-lg bg-[#EAEAEA] px-3" disabled>
                                <option class="text-white bg-blue-600" value="">Select Month</option>
                                @foreach (['01' => 'January', '02' => 'February', '03' => 'March', '04' => 'April', '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August', '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December'] as $monthNum => $monthName)
                                    <option value="{{ $monthNum }}"
                                        {{ old('month', $enthusiast->month) == $monthNum ? 'selected' : '' }}>
                                        {{ $monthName }}
                                    </option>
                                @endforeach
                            </select>
                            <input type="hidden" name="month" value="{{ old('month', $enthusiast->month) }}">

                            @error('month')
                                <x-error-validation>{{ $message }}</x-error-validation>
                            @enderror
                        </div>
                        <div class="w-full">
                            <select name="year" id="gender"
                                class="mt-2 h-[56px] w-full rounded-lg bg-[#EAEAEA] px-3" disabled>
                                <option class="text-white bg-blue-600" value="">Select Year</option>
                                @php
                                    $startYear = 1970; // Tahun mulai
                                    $currentYear = date('Y'); // Tahun sekarang
                                @endphp

                                @for ($year = $startYear; $year <= $currentYear; $year++)
                                    <option value="{{ $year }}"
                                        {{ old('year', $enthusiast->year) == $year ? 'selected' : '' }}>
                                        {{ $year }}
                                    </option>
                                @endfor

                            </select>
                            <input type="hidden" name="year" value="{{ old('year', $enthusiast->year) }}">

                            @error('year')
                                <x-error-validation>{{ $message }}</x-error-validation>
                            @enderror
                        </div>
                    </div>
                @endif

                <!-- Preffered Sports Section -->
                <div class="w-full mb-18 mt-10">
                    <label for="" class="text-[15px] font-[400]">Preffered Sports</label>
                    <select name="preferred_sport" id="preferred_sport"
                        class="mt-2 h-[56px] w-full rounded-lg bg-[#EAEAEA] px-3">
                        <option class="text-white bg-blue-600" value="">Select Preffered Sports</option>
                        <option class="capitalize" value="basketball"
                            {{ ($enthusiast->preferred_sport ?? $organizer->preferred_sport) == 'basketball' ? 'selected' : '' }}>
                            Basketball</option>
                        <option class="capitalize" value="football"
                            {{ ($enthusiast->preferred_sport ?? $organizer->preferred_sport) == 'football' ? 'selected' : '' }}>
                            Football</option>
                        <option class="capitalize" value="tennis"
                            {{ ($enthusiast->preferred_sport ?? $organizer->preferred_sport) == 'tennis' ? 'selected' : '' }}>
                            Tennis</option>
                        <option class="capitalize" value="badminton"
                            {{ ($enthusiast->preferred_sport ?? $organizer->preferred_sport) == 'badminton' ? 'selected' : '' }}>
                            Badminton</option>
                        <option class="capitalize" value="martial arts"
                            {{ ($enthusiast->preferred_sport ?? $organizer->preferred_sport) == 'martial_arts' ? 'selected' : '' }}>
                            Martial arts</option>
                        <option class="capitalize" value="squash"
                            {{ ($enthusiast->preferred_sport ?? $organizer->preferred_sport) == 'squash' ? 'selected' : '' }}>
                            Squash</option>
                        <option class="capitalize" value="futsal"
                            {{ ($enthusiast->preferred_sport ?? $organizer->preferred_sport) == 'futsal' ? 'selected' : '' }}>
                            Futsal</option>
                        <option class="capitalize" value="rugby"
                            {{ ($enthusiast->preferred_sport ?? $organizer->preferred_sport) == 'rugby' ? 'selected' : '' }}>
                            Rugby</option>
                        <option class="capitalize" value="baseball"
                            {{ ($enthusiast->preferred_sport ?? $organizer->preferred_sport) == 'baseball' ? 'selected' : '' }}>
                            Baseball</option>
                        <option class="capitalize" value="volleyball"
                            {{ ($enthusiast->preferred_sport ?? $organizer->preferred_sport) == 'volleyball' ? 'selected' : '' }}>
                            Volleyball</option>
                        <option class="capitalize" value="swimming"
                            {{ ($enthusiast->preferred_sport ?? $organizer->preferred_sport) == 'swimming' ? 'selected' : '' }}>
                            Swimming</option>
                        <option class="capitalize" value="running"
                            {{ ($enthusiast->preferred_sport ?? $organizer->preferred_sport) == 'running' ? 'selected' : '' }}>
                            Running</option>
                    </select>
                </div>
                @error('preferred_sport')
                    <x-error-validation>{{ $message }}</x-error-validation>
                @enderror

            </div>
        </div>

    </div>


        <div class="flex justify-center group">
            <button type="submit"
                class="mx-auto mb-44 mt-0 w-full rounded-lg bg-[#070942] p-3 text-center font-bold text-[24px] text-white shadow-lg md:w-[50%] lg:w-[30%] xl:w-[20%] group-active:scale-105">
                <span>Save Profile</span>
            </button>
        </div>
    </form>


</x-home.layout>
