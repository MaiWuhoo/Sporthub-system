<x-home.layout>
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

        <div class="mx-auto mb-32 mt-24 w-full rounded-xl border-4 border-slate-200 bg-white lg:w-[60%]">
            <h1 class="px-9 pt-8 text-3xl font-bold text-darkblue md:px-14 md:pt-14 md:text-4xl">Sign In</h1>
            <div class="px-9 pb-2 pt-2 text-sm md:px-14">
                <p class="inline-flex">
                    Don't have a SportHub account yet?
                </p>
                <a class="inline-flex font-semibold text-sky-500 hover:underline"
                    href="{{ route('registSportOrganization') }}">Sign Up</a>
            </div>

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="flex w-full flex-col justify-center gap-4 px-9 pb-4 pt-14 md:px-14">
                    {{-- show all error --}}
                    @if ($errors->any())
                        <div class="flex flex-row items-center">
                            @foreach ($errors->all() as $error)
                                <p class="error-icon"><span>!</span></p>
                                <p class="ml-1 text-sm font-medium text-red-500">{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <input
                        class="w-full rounded-md bg-zinc-100 px-5 pb-7 pt-5 text-black placeholder:text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-darkblue"
                        type="email" placeholder="Email Address" name="email" value="{{ old('email') }}">
                    @error('email')
                        <x-error-validation>{{ $message }}</x-error-validation>
                    @enderror

                    <div class="relative flex items-center">
                        <input
                            class="w-full rounded-md bg-zinc-100 px-5 pb-7 pt-5 text-black placeholder:text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-darkblue"
                            type="password" placeholder="Password" name="password">

                        {{-- hide/show password --}}
                        <button type="button" class="toggle-password absolute right-8 p-2">
                            <i class="text-md fa-regular fa-eye-slash text-slate-400 sm:text-2xl"></i>
                        </button>
                    </div>
                    @error('password')
                        <x-error-validation>{{ $message }}</x-error-validation>
                    @enderror
                    <span class="text-center uppercase text-slate-700">or</span>
                    <fieldset class="border-t border-gray-300 text-center">
                        <legend class="text-md px-2 font-semibold text-slate-700">Sign Up using</legend>
                    </fieldset>

                    <div class="mb-5 flex items-center justify-center gap-7">
                        <img class="h-10 w-10 hover:scale-90 lg:h-14 lg:w-14" src="{{ asset('assets/img/apple.png') }}"
                            alt="apple-icon">
                        <img class="h-10 w-10 hover:scale-90 lg:h-14 lg:w-14" src="{{ asset('assets/img/google.png') }}"
                            alt="apple-icon">
                        <img class="h-10 w-10 hover:scale-90 lg:h-14 lg:w-14"
                            src="{{ asset('assets/img/facebook.png') }}" alt="apple-icon">
                    </div>

                    <button class="w-full bg-darkblue p-4 font-semibold text-white hover:bg-blue-950 active:scale-105"
                        type="submit">Sign In</button>

                    <div class="mb-10 mt-5 text-sm">
                        <p class="inline-flex">
                            Need An Account?
                        </p>
                        <a class="inline-flex font-semibold text-darkblue hover:underline"
                            href="{{ route('registSportEnthusiast') }}">Sign Up</a>
                    </div>
                </div>
            </form>

        </div>

    </section>

</x-home.layout>
