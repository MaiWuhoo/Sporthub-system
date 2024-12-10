<x-home.layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    {{-- main content start --}}

    {{-- menu user after login --}}
    <x-layout.menu-user />

    {{-- box wrapper for content --}}
    <section class="container mx-auto">
        {{-- <x-layout.box-temp title="INFROMATION"> --}}
            @include('sweetalert::alert')
            <div class="flex flex-col items-center justify-center py-20">
                <img class="w-44 h-44 md:w-56 md:h-56 lg:w-72 lg:h-72" src="{{ asset('assets/img/success.png') }}" alt="photo">
                <h2 class="p-5 mb-5 text-lg font-bold lg:mb-8 md:text-2xl">Successful!</h2>
                <p class="w-3/4 mb-10 text-center text-gray-600 lg:w-1/2">
                    Thank you for your interest in joining our event! Your application is now successful, and we're excited to have you on board. Please check your email for any update from us. We'll reach out to you soon with further details. See you soon.Thank you for your understanding!
                </p>
            </div>
        {{-- </x-layout.box-temp> --}}
    </section>

</x-home.layout>