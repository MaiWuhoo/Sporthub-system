<x-home.layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <section class="container mx-auto">

        <div class="w-full mx-auto mt-24 mb-32 bg-white border-4 lg:w-[60%] rounded-xl border-slate-200">
            <h1 class="pt-8 pb-2 text-3xl font-bold text-darkblue md:text-4xl px-9 md:pt-10 md:px-14">Sign Up</h1>
            @if ($errors->has('error'))
            <div class="flex flex-row items-center mt-1 mb-2 ml-1">
                <p class="error-icon"><span>!</span></p>
                <p class="ml-1 text-sm font-medium text-red-500">{{ $errors->first('error')}}</p>
            </div>
            @endif
            <form action="{{ route('registerSportOrganization') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="flex flex-col justify-center w-full gap-4 pt-8 pb-4 px-9 md:px-14">
                    <input class="w-full px-5 pt-5 text-black rounded-md pb-7 bg-zinc-100 placeholder:text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-darkblue" type="text" placeholder="Company Name" name="company_name" value="{{ old('company_name') }}">
                    @error('company_name')
                    <x-error-validation>{{ $message }}</x-error-validation>
                    @enderror

                    <input class="w-full px-5 pt-5 text-black rounded-md pb-7 bg-zinc-100 placeholder:text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-darkblue" type="number" placeholder="Company SSM" name="company_ssm" value="{{ old('company_ssm') }}">
                    @error('company_ssm')
                    <x-error-validation>{{ $message }}</x-error-validation>
                    @enderror

                    <input class="w-full px-5 pt-5 text-black rounded-md pb-7 bg-zinc-100 placeholder:text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-darkblue" type="email" placeholder="Company Email" name="company_email" value="{{ old('company_email') }}">
                    @error('company_email')
                    <x-error-validation>{{ $message }}</x-error-validation>
                    @enderror

                    <input class="w-full px-5 pt-5 text-black rounded-md pb-7 bg-zinc-100 placeholder:text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-darkblue" type="number" placeholder="Company Phone Number" name="company_phone_number" value="{{ old('company_phone_number') }}">
                    @error('company_phone_number')
                    <x-error-validation>{{ $message }}</x-error-validation>
                    @enderror

                    <div class="relative flex items-center">
                        <input class="w-full px-5 pt-5 text-black rounded-md pb-7 bg-zinc-100 placeholder:text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-darkblue" type="password" placeholder="Password" name="password">
                        
                        {{-- hide/show password --}}
                        <button class="absolute p-2 toggle-password right-8" type="button">
                            <i class="text-md sm:text-2xl fa-regular fa-eye-slash text-slate-400"></i>
                        </button>
                    </div>
                    @error('password')
                    <x-error-validation>{{ $message }}</x-error-validation>
                    @enderror

                        
                    <div class="relative flex items-center">
                        <input class="w-full px-5 pt-5 text-black rounded-md pb-7 bg-zinc-100 placeholder:text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-darkblue" type="password" placeholder="Confirm Password" name="password_confirmation">
                        
                        {{-- hide/show password --}}
                        <button class="absolute p-2 toggle-password right-8" type="button">
                            <i class="text-md sm:text-2xl fa-regular fa-eye-slash text-slate-400"></i>
                        </button>
                    </div>
                    @error('password_confirmation')
                    <x-error-validation>{{ $message }}</x-error-validation>
                    @enderror

                    <div class="relative flex items-center w-full">
                        <input type="file" id="file_input" name="company_logo" class="sr-only" />
                        <label for="file_input" class="w-full px-5 pt-5 text-black rounded-md cursor-pointer pb-7 bg-zinc-100 placeholder:text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-darkblue">
                            <span id="file_name" class="block text-sm text-slate-400">Company Logo</span>
                        </label>
                        <button type="button" id="choose_file_btn" class="absolute p-2 right-8 group">
                            <i class="fa-solid fa-folder-open text-md sm:text-2xl group-hover:text-blue-950"></i>
                        </button>
                    </div>
                    @error('company_logo')
                    <x-error-validation>{{ $message }}</x-error-validation>
                    @enderror
                    <p class="mt-3 text-sm text-darkblue">Already have an account? <a class="text-sm font-semibold text-blue-600 hover:underline" href="{{ route('sign-in') }}">Sign in</a></p>
                    <button class="w-full p-4 mt-20 mb-8 font-semibold text-white bg-darkblue hover:bg-blue-950 active:scale-105" type="submit">Create Account</button>
                </div> 
            </form>
            
        </div>
        
    </section>

</x-home.layout>
