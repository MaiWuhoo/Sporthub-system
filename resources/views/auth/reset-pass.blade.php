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
            <h1 class="pt-8 text-3xl font-bold px-9 text-darkblue md:px-14 md:pt-14 md:text-4xl">Reset Password</h1>
            <div class="pt-2 pb-2 text-sm px-9 md:px-14">
                <p class="inline-flex">
                    Input New Password
                </p>

            </div>

            <form action="{{ route('reset-pass') }}" method="POST">
                @csrf
                <div class="flex flex-col justify-center w-full gap-4 pb-4 px-9 pt-14 md:px-14">
                    {{-- show all error --}}

                    <input type="hidden" name="code" value="{{ $code }}">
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



                    <button class="w-full p-4 font-semibold text-white bg-darkblue hover:bg-blue-950 active:scale-105"
                        type="submit">Submit</button>

                    <div class="mt-5 mb-10 text-sm">
                        <p class="inline-flex">
                            Login now
                        </p>
                        <a class="inline-flex font-semibold text-darkblue hover:underline"
                            href="{{ route('registSportEnthusiast') }}">Sign In</a>
                    </div>
                </div>
            </form>

        </div>

    </section>

</x-home.layout>
