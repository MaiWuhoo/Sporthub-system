<x-home.layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    {{-- main content start --}}

    {{-- menu user after login --}}
    <x-layout.menu-user />

    {{-- box wrapper for content --}}
    <form action="{{ route('update-password', ['id' => $enthusiast->user->id ?? $organizer->user->id ]) }}" method="POST">
        @csrf
        <section class="container mx-auto mb-56">
            <x-layout.box-temp title="SECURITY SETTINGS">
                {{-- content box temp --}}
                <div class="xll::w-[45%] mb-36 w-full p-5 font-alatsi lgg:w-[55%]">
                    <div class="relative w-full">
                        <label for="password" class="text-[15px] font-[400] text-[#373870FC]">Password</label>
                        <input type="text" class="mt-2 h-[56px] w-full rounded-lg bg-[#EAEAEA] pl-3" placeholder="Enter new password"
                            name="password" id="password">
                        <button type="button" class="absolute p-2 toggle-password right-3 top-10">
                            <i class="text-md fa-regular fa-eye-slash text-slate-400 sm:text-2xl"></i>
                        </button>
                    </div>
                    @error('password')
                    <x-error-validation>{{ $message }}</x-error-validation>
                    @enderror
                    <div class="relative w-full mt-10">
                        <label for="password_confirmation" class="text-[15px] font-[400] text-[#373870FC]">Confirm Password</label>
                        <input type="text" class="mt-2 h-[56px] w-full rounded-lg bg-[#EAEAEA] pl-3" placeholder="Enter confirm password"
                            name="password_confirmation" id="password_confirmation">
                        <button type="button" class="absolute p-2 toggle-password right-3 top-10">
                            <i class="text-md fa-regular fa-eye-slash text-slate-400 sm:text-2xl"></i>
                        </button>
                    </div>
                    @error('password_confirmation')
                    <x-error-validation>{{ $message }}</x-error-validation>
                    @enderror
                </div>

            </x-layout.box-temp>
            <div class="flex justify-center group">
                <button type="submit"
                    class="mx-auto mb-44 mt-5 w-[90%] rounded-lg bg-[#070942] p-3 text-center font-alatsi text-[24px] text-white shadow-lg md:w-[50%] lg:w-[30%] xl:w-[20%] group-active:scale-105">
                    <span>Change Password</span>
                </button>
            </div>
        </section>
    </form>
</x-home.layout>
