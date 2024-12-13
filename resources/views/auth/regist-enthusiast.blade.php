<x-home.layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    {{-- main content start --}}

    {{-- menu user after login --}}
    {{-- <x-layout.menu-user /> --}}

    {{-- box wrapper for content --}}
    <section class="container mx-auto">
        {{-- <x-layout.box-temp title="BOX TITLE">
            {{-- content box temp 
            Lorem, ipsum dolor sit amet consectetur adipisicing elit. Harum, saepe dignissimos? Qui id hic rerum cum
            eveniet maxime vero, ullam quasi explicabo quia minus vel ducimus tenetur molestias doloremque expedita!
        </x-layout.box-temp> --}}

        <div class="w-full mx-auto mt-24 mb-32 bg-white border-4 lg:w-[60%] rounded-xl border-slate-200">
            <h1 class="pt-8 text-3xl font-bold text-darkblue pb-7 md:text-4xl px-9 md:pt-14 md:px-14">Sign Up</h1>
            <p class="pl-10 ml-4 text-sm text-darkblue">Already have an account? <a
                    class="text-sm font-semibold text-blue-600 hover:underline" href="{{ route('sign-in') }}">Sign in</a>
            </p>
            <form action="{{ route('registerSportEnthusiast') }}" method="POST">
                @csrf
                <div class="flex flex-col justify-center w-full gap-4 pb-4 px-9 pt-14 md:px-14">
                    <input
                        class="w-full px-5 pt-5 text-black rounded-md pb-7 bg-zinc-100 placeholder:text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-darkblue"
                        type="text" placeholder="Full Name" name="fullname" value="{{ old('fullname') }}">
                    @error('fullname')
                        <x-error-validation>{{ $message }}</x-error-validation>
                    @enderror

                    <input
                        class="w-full px-5 pt-5 text-black rounded-md pb-7 bg-zinc-100 placeholder:text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-darkblue"
                        type="number" placeholder="Phone Number" name="phone" value="{{ old('phone') }}">
                    @error('phone')
                        <x-error-validation>{{ $message }}</x-error-validation>
                    @enderror

                    <input
                        class="w-full px-5 pt-5 text-black rounded-md pb-7 bg-zinc-100 placeholder:text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-darkblue"
                        type="email" placeholder="Email Address" name="email" value="{{ old('email') }}">
                    @error('email')
                        <x-error-validation>{{ $message }}</x-error-validation>
                    @enderror

                    <input
                        class="w-full px-5 pt-5 text-black rounded-md pb-7 bg-zinc-100 placeholder:text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-darkblue"
                        type="password" placeholder="Password" name="password" value="{{ old('password') }}">
                    @error('password')
                        <x-error-validation>{{ $message }}</x-error-validation>
                    @enderror

                    <div class="relative flex items-center">
                        <input
                            class="w-full px-5 pt-5 text-black rounded-md pb-7 bg-zinc-100 placeholder:text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-darkblue"
                            type="password" placeholder="Confirm Password" name="password_confirmation">

                        {{-- hide/show password --}}
                        <button type="button" class="absolute p-2 toggle-password right-8">
                            <i class="text-md sm:text-2xl fa-regular fa-eye-slash text-slate-400"></i>
                        </button>
                    </div>
                    @error('password_confirmation')
                        <x-error-validation>{{ $message }}</x-error-validation>
                    @enderror

                    <span class="text-center uppercase text-slate-700">or</span>
                    <fieldset class="text-center border-t border-gray-300">
                        <legend class="px-2 font-semibold text-slate-700 text-md">Sign Up using</legend>
                    </fieldset>

                    <div class="flex items-center justify-center gap-7">
                        <a href="{{ route('facebook.login') }}">

                            <img class="w-10 h-10 hover:scale-90 lg:h-14 lg:w-14"
                                src="{{ asset('assets/img/facebook.png') }}" alt="apple-icon">
                        </a>

                        <a href="{{ route('google.login') }}">
                            <img class="w-10 h-10 lg:w-14 lg:h-14 hover:scale-90"
                                src="{{ asset('assets/img/google.png') }}" alt="apple-icon">
                        </a>
                    </div>

                    <button
                        class="w-full p-4 mt-3 mb-10 font-semibold text-white bg-darkblue hover:bg-blue-950 active:scale-105"
                        type="submit">Create Account</button>
                </div>
            </form>

        </div>

    </section>

</x-home.layout>
