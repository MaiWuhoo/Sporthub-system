<x-home.layout>

    <x-slot:title>{{ $title }}</x-slot:title>
    @include('sweetalert::alert')
    <section class="container mx-auto">
        {{-- <x-layout.box-temp title="BOX TITLE">
            {{-- content box temp 
            Lorem, ipsum dolor sit amet consectetur adipisicing elit. Harum, saepe dignissimos? Qui id hic rerum cum
            eveniet maxime vero, ullam quasi explicabo quia minus vel ducimus tenetur molestias doloremque expedita!
        </x-layout.box-temp> --}}

        <div class="mx-auto mb-32 mt-24 w-full rounded-xl border-4 border-slate-200 bg-white lg:w-[60%]">
            <h1 class="pt-8 text-3xl font-bold px-9 text-darkblue md:px-14 md:pt-14 md:text-4xl">Sign In</h1>
            <div class="pt-2 pb-2 text-sm px-9 md:px-14">
                <p class="inline-flex">
                    Don't have a SportHub account yet?
                </p>
                <a class="inline-flex font-semibold text-sky-500 hover:underline"
                    href="{{ route('registSportOrganization') }}">Sign Up</a>
            </div>

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="flex flex-col justify-center w-full gap-4 pb-4 px-9 pt-14 md:px-14">
                    {{-- show all error --}}
                    {{-- @if ($errors->any())
                        <div class="flex flex-row items-center">
                            @foreach ($errors->all() as $error)
                                <p class="error-icon"><span>!</span></p>
                                <p class="ml-1 text-sm font-medium text-red-500">{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif --}}

                    <input
                        class="w-full px-5 pt-5 text-black rounded-md bg-zinc-100 pb-7 placeholder:text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-darkblue"
                        type="email" placeholder="Email Address" name="email" value="{{ old('email') }}">
                    @error('email')
                        <x-error-validation>{{ $message }}</x-error-validation>
                    @enderror

                    <div class="relative flex items-center">
                        <input
                            class="w-full px-5 pt-5 text-black rounded-md bg-zinc-100 pb-7 placeholder:text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-darkblue"
                            type="password" placeholder="Password" name="password">

                        {{-- hide/show password --}}
                        <button type="button" class="absolute p-2 toggle-password right-8">
                            <i class="text-md fa-regular fa-eye-slash text-slate-400 sm:text-2xl"></i>
                        </button>
                    </div>
                    @error('password')
                        <x-error-validation>{{ $message }}</x-error-validation>
                    @enderror
                    <a href="{{ route('forgotpass') }}" class="text-[#BDBDBD] text-[12px] hover:text-gray-400">Forgot
                        Password ?</a>
                    <span class="text-center uppercase text-slate-700">or</span>
                    <fieldset class="text-center border-t border-gray-300">
                        <legend class="px-2 font-semibold text-md text-slate-700">Sign Up using</legend>
                    </fieldset>

                    <div class="flex items-center justify-center mb-5 gap-7">
                        {{-- <img class="w-10 h-10 hover:scale-90 lg:h-14 lg:w-14" src="{{ asset('assets/img/apple.png') }}"
                            alt="apple-icon"> --}}

                        <a href="{{ route('google.login') }}">
                            <img class="w-10 h-10 lg:w-14 lg:h-14 hover:scale-90"
                                src="{{ asset('assets/img/google.png') }}" alt="apple-icon">
                        </a>
                        <a href="{{ route('facebook.login') }}">

                            <img class="w-10 h-10 hover:scale-90 lg:h-14 lg:w-14"
                                src="{{ asset('assets/img/facebook.png') }}" alt="apple-icon">
                        </a>
                    </div>

                    <button class="w-full p-4 font-semibold text-white bg-darkblue hover:bg-blue-950 active:scale-105"
                        type="submit">Sign In</button>

                    <div class="mt-5 mb-10 text-sm">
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
