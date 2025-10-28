<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>{{-- kirim data $title ke layout --}}
    <x-slot:username>{{ $username }}</x-slot:username>{{-- kirim data $title ke layout --}}
    {{-- main content --}}

    <form action="{{ route('save-profile-manager', ['id' => $manager->user->id ]) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <section class="mx-auto mt-12 block w-[100%] justify-center gap-5 lg:flex">
            {{-- content box temp --}}
            <div class="w-full mb-5 shadow-xl lg:mb-16 lg:w-[60%]"> <!-- Adjusted lg:w-1/2 to lg:w-[60%] -->
                <div class="mb w-full border-[1px] p-5">
                    <h1>Profile</h1>
                </div>
                <div class="mx-auto w-[95%] font-alatsi text-[15px] font-[400] leading-[20px]">
                    <!-- Avatar Section -->
                    <div class="mt-5">
                        <h1>Avatar</h1>
                        <div
                            class="mt-3 mb-3 flex h-[155px] w-full cursor-pointer items-center justify-center border-[1px] bg-[#EAEAEA] md:w-[54%] lg:w-[44%] py-5 overflow-hidden group">
                            <label class="mx-auto" for="avatar">
                                <div class="">
                                    <img id="avatarPreview" 
                                            src="{{ asset('storage/' . $manager->user->avatar ?? 'assets/img/user.png') }}" 
                                            class="mx-auto w-[80%] h-[80%] transition group-hover:scale-110" 
                                            alt="Avatar Preview">
                                    <p class="mt-3 text-center font-akshar text-[11px] font-[400] leading-[15px]">CLICK TO
                                        UPLOAD</p>
                                </div>
                            </label>
                        </div>
                        <input id="avatar" type="file" name="avatar" class="hidden" accept="image/*">
                    </div>
                    
                    <div class="mb-12 lg:mb-33">
                        <!-- Manager Name Section -->
                        <div class="mt-10 w-full">
                            <label for="name" class="text-[15px] font-[400]">Manager Name</label>
                            <input type="text" class="mt-2 h-[56px] w-full rounded-lg bg-[#EAEAEA] pl-3"
                                name="name" id="name" value="{{ $manager->organizer_name }}">
                        </div>
                        @error('name')
                            <x-error-validation>{{ $message }}</x-error-validation>
                        @enderror
                    
                        <!-- Manager Email Section -->
                        <div class="w-full mt-10">
                            <label for="email" class="text-[15px] font-[400]">Email</label>
                            <input type="text" class="mt-2 h-[56px] w-full rounded-lg bg-[#EAEAEA] pl-3"
                                name="email" id="email" value="{{ $manager->user->email }}" readonly>
                        </div>
                        @error('email')
                            <x-error-validation>{{ $message }}</x-error-validation>
                        @enderror

                        <!-- Manager Phone Number Section -->
                        <div class="w-full mt-10">
                            <label for="phone" class="text-[15px] font-[400]">Phone Number</label>
                            <input type="text" class="mt-2 h-[56px] w-full rounded-lg bg-[#EAEAEA] pl-3"
                                name="phone" id="phone" value="{{ $manager->phone }}">
                        </div>
                        @error('phone')
                            <x-error-validation>{{ $message }}</x-error-validation>
                        @enderror
                    
                        <div class="w-full mt-10">
                            <label for="gender" class="text-[15px] font-[400]">Gender</label>
                            <select name="gender" id="gender" class="mt-2 h-[56px] w-full rounded-lg bg-[#EAEAEA] px-3 capitalize" disabled>
                                <option class="text-white bg-blue-600" value="">Select Gender</option>
                                <option class="capitalize" value="male" {{ $manager->gender === 'male' ? 'selected' : '' }}>male</option>
                                <option class="capitalize" value="female" {{ $manager->gender === 'female' ? 'selected' : '' }}>female</option>
                            </select>
                            <input type="hidden" name="gender" value="{{ $manager->gender }}">
                        </div>
                        @error('gender')
                            <x-error-validation>{{ $message }}</x-error-validation>
                        @enderror
                    
                        <h2 class="mt-10 text-[15px] font-[400]">Date Of Birth</h2>
                        <div class="grid justify-start grid-cols-3 gap-x-5">
                            <div class="w-full">
                                <select name="day" id="gender" class="mt-2 h-[56px] w-full rounded-lg bg-[#EAEAEA] px-3" disabled>
                                    <option class="text-white bg-blue-600" value="">Select Day</option>
                                    @for ($i = 1; $i <= 31; $i++)
                                    <option value="{{ str_pad($i, 2, '0', STR_PAD_LEFT) }}" 
                                        {{ old('day', $manager->day) == str_pad($i, 2, '0', STR_PAD_LEFT) ? 'selected' : '' }}>
                                        {{ $i }}
                                    </option>
                                    @endfor
                                </select>
                                <input type="hidden" name="day" value="{{ old('day', $manager->day) }}">

                                @error('day')
                                <x-error-validation>{{ $message }}</x-error-validation>
                                @enderror
                            </div>
                            <div class="w-full">
                                <select name="month" id="gender" class="mt-2 h-[56px] w-full rounded-lg bg-[#EAEAEA] px-3" disabled>
                                    <option class="text-white bg-blue-600" value="">Select Month</option>
                                    @foreach (['01' => 'January', '02' => 'February', '03' => 'March', '04' => 'April', '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August', '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December'] as $monthNum => $monthName)
                                    <option value="{{ $monthNum }}" 
                                        {{ old('month', $manager->month) == $monthNum ? 'selected' : '' }}>
                                        {{ $monthName }}
                                    </option>
                                    @endforeach
                                </select>
                                <input type="hidden" name="month" value="{{ old('month', $manager->month) }}">

                                @error('month')
                                <x-error-validation>{{ $message }}</x-error-validation>
                                @enderror
                            </div>
                            <div class="w-full">
                                <select name="year" id="gender" class="mt-2 h-[56px] w-full rounded-lg bg-[#EAEAEA] px-3" disabled>
                                    <option class="text-white bg-blue-600" value="">Select Year</option>
                                    @php
                                    $startYear = 1970;  // Tahun mulai
                                    $currentYear = date('Y');  // Tahun sekarang
                                    @endphp
                                    
                                    @for ($year = $startYear; $year <= $currentYear; $year++)
                                    <option value="{{ $year }}" 
                                        {{ old('year', $manager->year) == $year ? 'selected' : '' }}>
                                        {{ $year }}
                                    </option>
                                    @endfor
                                </select>
                                <input type="hidden" name="year" value="{{ old('year', $manager->year) }}">

                                @error('year')
                                <x-error-validation>{{ $message }}</x-error-validation>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="flex justify-center group">
            <button type="submit"
                class="mx-auto mb-44 mt-5 w-[90%] rounded-lg bg-[#070942] p-3 text-center font-alatsi text-[24px] text-white shadow-lg md:w-[50%] lg:w-[30%] xl:w-[20%] group-active:scale-105">
                <span>Save Profile</span>
            </button>
        </div>
    </form>
</x-layout>
