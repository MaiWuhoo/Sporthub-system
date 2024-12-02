<x-home.layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <section class="container mx-auto">
        <div class="w-full mx-auto mt-10 border-2 border-slate-300">
            <h1 class="p-5 text-lg font-semibold border-b-2 border-b-slate-300">INFORMATION</h1>
            <form action="{{ route('information-page.submit', ['id' => $user->id]) }}" method="POST">
                @csrf
                <div class="p-6 space-y-8 md:p-10">
                    <div class="flex flex-col w-full md:w-1/2">
                        <label class="mb-4 text-base" for="fullname">Full Name</label>
                        <input class="w-full px-5 pt-5 text-gray-700 rounded-md pb-7 bg-zinc-100 placeholder:text-sm placeholder:text-slate-600 focus:outline-none focus:ring-2 focus:ring-darkblue" type="text" name="fullname" id="fullname" placeholder="Enter your name" value="{{ $sportEnthusiast->fullname ?? '' }}">
                        @error('fullname')
                        <x-error-validation>{{ $message }}</x-error-validation>
                        @enderror
                    </div>
                    <div class="flex flex-col w-full md:w-1/2">
                        <label class="mb-4 text-base" for="email">Email</label>
                        <input class="w-full px-5 pt-5 text-gray-700 rounded-md pb-7 bg-zinc-100 placeholder:text-sm placeholder:text-slate-600 focus:outline-none focus:ring-2 focus:ring-darkblue" type="email" name="email" id="email" placeholder="Enter your email" value="{{ $user->email ?? '' }}">
                        @error('email')
                        <x-error-validation>{{ $message }}</x-error-validation>
                        @enderror
                    </div>
                    <div class="flex flex-col w-full md:w-1/2">
                        <label class="mb-4 text-base" for="phone">Phone</label>
                        <input class="w-full px-5 pt-5 text-gray-700 rounded-md pb-7 bg-zinc-100 placeholder:text-sm placeholder:text-slate-600 focus:outline-none focus:ring-2 focus:ring-darkblue" type="number" name="phone" id="phone" placeholder="Enter your phone number" value="{{ $sportEnthusiast->phone ?? '' }}">
                        @error('phone')
                        <x-error-validation>{{ $message }}</x-error-validation>
                        @enderror
                    </div>
                    <div class="flex flex-col w-full md:w-1/2">
                        <label class="mb-4 text-base" for="gender">Gender</label>
                        <select class="w-full px-5 pt-5 text-sm text-gray-700 rounded-md pb-7 bg-zinc-100 placeholder:text-slate-600 focus:outline-none focus:ring-2 focus:ring-darkblue" name="gender" id="gender">
                            <option class="text-white bg-blue-600" value="">Select gender</option>
                            <option value="male" {{ ($sportEnthusiast->gender ?? '') == 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ ($sportEnthusiast->gender ?? '') == 'female' ? 'selected' : '' }}>Female</option>
                        </select>
                        @error('gender')
                        <x-error-validation>{{ $message }}</x-error-validation>
                        @enderror
                    </div>
                    <div class="flex flex-col w-full md:w-1/2">
                        <label class="mb-4 text-base" for="date_birth">Date Birthday</label>
                        <input class="w-full px-5 pt-5 text-gray-700 rounded-md pb-7 bg-zinc-100 placeholder:text-sm placeholder:text-slate-600 focus:outline-none focus:ring-2 focus:ring-darkblue" type="date" name="date_birth" id="date_birth" value="{{ $sportEnthusiast->date_birth ?? '' }}">
                        @error('date_birth')
                        <x-error-validation>{{ $message }}</x-error-validation>
                        @enderror
                    </div>
                    <div class="flex flex-col w-full md:w-1/2">
                        <label class="mb-4 text-base" for="preferred_sport">Expertise</label>
                        <select class="w-full px-5 pt-5 text-sm text-gray-700 rounded-md pb-7 bg-zinc-100 placeholder:text-slate-600 focus:outline-none focus:ring-2 focus:ring-darkblue" name="preferred_sport" id="preferred_sport">
                            <option class="text-white bg-blue-600" value="">Select expertise</option>
                            <option class="capitalize" value="basketball" {{ ($sportEnthusiast->preferred_sport ?? '') == 'basketball' ? 'selected' : '' }}>basketball</option>
                            <option class="capitalize" value="football" {{ ($sportEnthusiast->preferred_sport ?? '') == 'football' ? 'selected' : '' }}>football</option>
                            <option class="capitalize" value="tennis" {{ ($sportEnthusiast->preferred_sport ?? '') == 'tennis' ? 'selected' : '' }}>tennis</option>
                            <option class="capitalize" value="badminton" {{ ($sportEnthusiast->preferred_sport ?? '') == 'badminton' ? 'selected' : '' }}>badminton</option>
                            <option class="capitalize" value="martial_arts" {{ ($sportEnthusiast->preferred_sport ?? '') == 'martial_arts' ? 'selected' : '' }}>martial arts</option>
                            <option class="capitalize" value="squash" {{ ($sportEnthusiast->preferred_sport ?? '') == 'squash' ? 'selected' : '' }}>squash</option>
                            <option class="capitalize" value="futsal" {{ ($sportEnthusiast->preferred_sport ?? '') == 'futsal' ? 'selected' : '' }}>futsal</option>
                            <option class="capitalize" value="rugby" {{ ($sportEnthusiast->preferred_sport ?? '') == 'rugby' ? 'selected' : '' }}>rugby</option>
                            <option class="capitalize" value="baseball" {{ ($sportEnthusiast->preferred_sport ?? '') == 'baseball' ? 'selected' : '' }}>baseball</option>
                            <option class="capitalize" value="volleyball" {{ ($sportEnthusiast->preferred_sport ?? '') == 'volleyball' ? 'selected' : '' }}>volleyball</option>
                            <option class="capitalize" value="swimming" {{ ($sportEnthusiast->preferred_sport ?? '') == 'swimming' ? 'selected' : '' }}>swimming</option>
                            <option class="capitalize" value="running" {{ ($sportEnthusiast->preferred_sport ?? '') == 'running' ? 'selected' : '' }}>running</option>
                            
    
                        </select>
                        @error('preferred_sport')
                        <x-error-validation>{{ $message }}</x-error-validation>
                        @enderror
                    </div>
                    <div class="flex flex-col w-full md:w-1/2">
                        <label class="mb-4 text-base" for="address">Address</label>
                        <textarea class="w-full p-5 text-gray-700 rounded-md bg-zinc-100 placeholder:text-sm placeholder:text-slate-600 focus:outline-none focus:ring-2 focus:ring-darkblue" name="address" id="address" cols="10" rows="5">{{ $sportEnthusiast->address ?? '' }}</textarea>
                        @error('address')
                        <x-error-validation>{{ $message }}</x-error-validation>
                        @enderror
                    </div>
                    <div class="flex justify-center sm:justify-end">
                        <button class="py-2.5 lg:py-4 text-sm md:text-base font-semibold text-white uppercase bg-pink-500 rounded-full px-14 lg:px-28 hover:bg-pink-600 active:scale-105" type="submit">Join Now</button>
                    </div>
                </div>
            </form>
        </div>
    </section>
</x-home.layout>
