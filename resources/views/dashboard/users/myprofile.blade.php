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
                enctype="multipart/form-data">
    @endif
    @csrf
        <section class="container mx-auto">
            <x-layout.box-temp title="MY PROFILE">
                {{-- content box temp --}}
                <div class="mx-auto w-[98%] font-alatsi text-[15px] font-[400] leading-[20px]">
                    <!-- Avatar Section -->
                    <div>
                        <h1>Avatar</h1>
                        <div class="mt-3 flex h-[155px] w-full cursor-pointer items-center justify-center border-[1px] bg-[#EAEAEA] md:w-[40%] lg:w-[14%] overflow-hidden py-5">
                            <label class="flex flex-col items-center justify-center w-full h-full" for="avatar">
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
                
                    <!-- Cover Image Section -->
                    <div class="mt-16 mb-10">
                        <h1>Cover Image</h1>
                        <div class="mt-3 flex h-[242px] w-full cursor-pointer items-center justify-center border-[1px] bg-[#EAEAEA] md:w-[60%] lg:w-[44%] overflow-hidden pb-5">
                            <label class="flex flex-col items-center justify-center w-full h-full" for="cover_profile">
                                <img id="coverPreview"
                                    src="{{ asset('storage/' . ($enthusiast->user->cover_profile ?? $organizer->user->cover_profile ?? 'default-avatar.png')) }}"
                                    class="object-cover w-full h-full"
                                    alt="Cover Image">
                                <p class="mt-3 text-center font-akshar text-[11px] font-[400] leading-[15px]">CLICK TO UPLOAD</p>
                            </label>
                        </div>
                        <input id="cover_profile" type="file" class="hidden" name="cover_profile" accept="image/*">
                        @error('cover_profile')
                        <x-error-validation>{{ $message }}</x-error-validation>
                    @enderror
                </div>
                <div class="mt-16 mb-10">
                    <h1>Cover Image</h1>
                    <div
                        class="mt-3 flex h-[242px] w-full cursor-pointer items-center justify-center border-[1px] bg-[#EAEAEA] md:w-[60%] lg:w-[44%]">
                        <label class="mx-auto flex h-full" for="cover_profile">

                            <img src={{ asset('storage/' . ($enthusiast->user->cover_profile ?? ($organizer->user->cover_profile ?? 'default-avatar.png'))) }}
                                class="mx-auto w-[1000%] " alt="Cover">


                        </label>
                    </div>

                </div>                
            </x-layout.box-temp>
        </section>

                <div class="w-full">
                    <label for="fullname" class="text-[15px] font-[400]">Name</label>
                    <input type="text" class="mt-2 h-[56px] w-full rounded-lg bg-[#EAEAEA] pl-3" name="fullname"
                        id="fullname" value="{{ $enthusiast->fullname ?? $organizer->company_name }}">
                </div>
                @error('fullname')
                    <x-error-validation>{{ $message }}</x-error-validation>
                @enderror

                <div class="w-full mt-10">
                    <label for="email" class="text-[15px] font-[400]">Email</label>
                    <input type="email" class="mt-2 h-[56px] w-full rounded-lg bg-[#EAEAEA] pl-3"
                        placeholder="Enter Your Email" name="email" id="email"
                        value="{{ $enthusiast->user->email ?? $organizer->user->email }}">
                </div>
                @error('email')
                    <x-error-validation>{{ $message }}</x-error-validation>
                @enderror

                <div class="w-full mt-10">
                    <label for="phone" class="text-[15px] font-[400]">Phone Number</label>
                    <input type="text" class="mt-2 h-[56px] w-full rounded-lg bg-[#EAEAEA] pl-3" name="phone"
                        id="phone" value="{{ $enthusiast->phone ?? $organizer->company_phone }}">
                </div>
                @error('phone')
                    <x-error-validation>{{ $message }}</x-error-validation>
                @enderror

                <div class="w-full mt-10">
                    <label for="address"
                        class="text-[15px] font-[400]">{{ $organizer ? 'Business Address' : 'Address' }}</label>
                    <input type="text" class="mt-2 h-[56px] w-full rounded-lg bg-[#EAEAEA] pl-3" name="address"
                        id="address" value="{{ $enthusiast->address ?? $organizer->company_address }}">
                </div>
                @error('address')
                    <x-error-validation>{{ $message }}</x-error-validation>
                @enderror
                @if ($enthusiast)

                    <div class="w-full mt-10">
                        <label for="" class="text-[15px] font-[400]">Gender</label>
                        <select name="gender" id="gender" class="mt-2 h-[56px] w-full rounded-lg bg-[#EAEAEA] px-3">
                            <option class="text-white bg-blue-600" value="">Select Gender</option>
                            <option class="capitalize" value="male"
                                {{ $enthusiast->gender === 'male' ? 'selected' : '' }}>male</option>
                            <option class="capitalize" value="female"
                                {{ $enthusiast->gender === 'female' ? 'selected' : '' }}>female</option>
                        </select>
                    </div>
                    @error('gender')
                        <x-error-validation>{{ $message }}</x-error-validation>
                    @enderror

                    <h2 class="mt-10 text-[15px] font-[400]">Date Birthday</h2>
                    <div class="grid justify-start grid-cols-3 gap-x-5">
                        <div class="w-full">
                            <select name="day" id="gender"
                                class="mt-2 h-[56px] w-full rounded-lg bg-[#EAEAEA] px-3">
                                <option class="text-white bg-blue-600" value="">Select Day</option>
                                @for ($i = 1; $i <= 31; $i++)
                                    <option value="{{ str_pad($i, 2, '0', STR_PAD_LEFT) }}"
                                        {{ old('day', $enthusiast->day) == str_pad($i, 2, '0', STR_PAD_LEFT) ? 'selected' : '' }}>
                                        {{ $i }}
                                    </option>
                                @endfor
                            </select>
                            @error('day')
                                <x-error-validation>{{ $message }}</x-error-validation>
                            @enderror
                        </div>
                        <div class="w-full">
                            <select name="month" id="gender"
                                class="mt-2 h-[56px] w-full rounded-lg bg-[#EAEAEA] px-3">
                                <option class="text-white bg-blue-600" value="">Select Month</option>
                                @foreach (['01' => 'January', '02' => 'February', '03' => 'March', '04' => 'April', '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August', '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December'] as $monthNum => $monthName)
                                    <option value="{{ $monthNum }}"
                                        {{ old('month', $enthusiast->month) == $monthNum ? 'selected' : '' }}>
                                        {{ $monthName }}
                                    </option>
                                @endforeach
                            </select>
                            @error('month')
                                <x-error-validation>{{ $message }}</x-error-validation>
                            @enderror
                        </div>
                        <div class="w-full">
                            <select name="year" id="gender"
                                class="mt-2 h-[56px] w-full rounded-lg bg-[#EAEAEA] px-3">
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
                            @error('year')
                                <x-error-validation>{{ $message }}</x-error-validation>
                            @enderror
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="w-full mb-16 shadow-xl lg:w-1/2">
            <div class="mb w-full border-[1px] p-5">
                <h1>Profile</h1>
            </div>
            <hr class="w-full bg-black">
            <div class="p-5 mb-16">
                <div class="w-full mb-28">
                    <label for="" class="text-[15px] font-[400]">Preffered Sports</label>
                    <select name="preferred_sport" id="preferred_sport"
                        class="mt-2 h-[56px] w-full rounded-lg bg-[#EAEAEA] px-3">
                        <option class="text-white bg-blue-600" value="">Select Preffered Sports</option>
                        <option class="capitalize" value="basketball"
                            {{ ($enthusiast->preferred_sport ?? $organizer->preferred_sport) == 'basketball' ? 'selected' : '' }}>
                            basketball</option>
                        <option class="capitalize" value="football"
                            {{ ($enthusiast->preferred_sport ?? $organizer->preferred_sport) == 'football' ? 'selected' : '' }}>
                            football</option>
                        <option class="capitalize" value="tennis"
                            {{ ($enthusiast->preferred_sport ?? $organizer->preferred_sport) == 'tennis' ? 'selected' : '' }}>
                            tennis</option>
                        <option class="capitalize" value="badminton"
                            {{ ($enthusiast->preferred_sport ?? $organizer->preferred_sport) == 'badminton' ? 'selected' : '' }}>
                            badminton</option>
                        <option class="capitalize" value="martial arts"
                            {{ ($enthusiast->preferred_sport ?? $organizer->preferred_sport) == 'martial_arts' ? 'selected' : '' }}>
                            martial arts</option>
                        <option class="capitalize" value="squash"
                            {{ ($enthusiast->preferred_sport ?? $organizer->preferred_sport) == 'squash' ? 'selected' : '' }}>
                            squash</option>
                        <option class="capitalize" value="futsal"
                            {{ ($enthusiast->preferred_sport ?? $organizer->preferred_sport) == 'futsal' ? 'selected' : '' }}>
                            futsal</option>
                        <option class="capitalize" value="rugby"
                            {{ ($enthusiast->preferred_sport ?? $organizer->preferred_sport) == 'rugby' ? 'selected' : '' }}>
                            rugby</option>
                        <option class="capitalize" value="baseball"
                            {{ ($enthusiast->preferred_sport ?? $organizer->preferred_sport) == 'baseball' ? 'selected' : '' }}>
                            baseball</option>
                        <option class="capitalize" value="volleyball"
                            {{ ($enthusiast->preferred_sport ?? $organizer->preferred_sport) == 'volleyball' ? 'selected' : '' }}>
                            volleyball</option>
                        <option class="capitalize" value="swimming"
                            {{ ($enthusiast->preferred_sport ?? $organizer->preferred_sport) == 'swimming' ? 'selected' : '' }}>
                            swimming</option>
                        <option class="capitalize" value="running"
                            {{ ($enthusiast->preferred_sport ?? $organizer->preferred_sport) == 'running' ? 'selected' : '' }}>
                            running</option>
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
                class="mx-auto mb-44 mt-5 w-full rounded-lg bg-[#070942] p-3 text-center font-alatsi text-[24px] text-white shadow-lg md:w-[50%] lg:w-[30%] xl:w-[20%] group-active:scale-105">
                <span>Save Profile</span>
            </button>
        </div>
    </form>


</x-home.layout>
