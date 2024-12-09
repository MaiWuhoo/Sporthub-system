<x-home.layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    {{-- main content start --}}
    {{-- box wrapper for content --}}
    <section class="container mx-auto my-10 lg:my-[100px]">
        <div class="mx-auto w-11/12 lg:max-w-7xl">
            <div class="w-full">
                <h1 class="text-center text-[20px] lg:text-[24px]">How Can We Help?</h1>
                <div class="mx-auto mt-10 grid grid-cols-2 gap-5 sm:grid-cols-2 md:grid-cols-4">
                    <a href="{{ route('faq') }}" class="mx-auto w-full">
                        <div
                            class="mx-auto flex aspect-square w-full items-center justify-center rounded-full shadow-lg shadow-[#C27B7B94]">
                            <img src={{ asset('assets/img/FAQ.png') }} class="object-containt w-[50%]" alt="">
                        </div>
                        <h1
                            class="mt-7 text-center text-[14px] font-[500] sm:text-[18px] md:text-[20px] lg:text-[24px]">
                            Frequently Ask Question</h1>
                    </a>

                    <a href="{{ route('terms') }}" class="mx-auto w-full">
                        <div
                            class="mx-auto flex aspect-square w-full items-center justify-center rounded-full shadow-lg shadow-[#5BB65240]">
                            <img src={{ asset('assets/img/Terms.png') }} class="object-containt w-[50%]" alt="">
                        </div>
                        <h1
                            class="mt-7 text-center text-[14px] font-[500] sm:text-[18px] md:text-[20px] lg:text-[20px]">
                            Terms</h1>
                    </a>

                    <a href="{{ route('privacy') }}" class="mx-auto w-full">
                        <div
                            class="mx-auto flex aspect-square w-full items-center justify-center rounded-full shadow-lg shadow-[#4470BC6B]">
                            <img src={{ asset('assets/img/Privacy.png') }} class="object-containt w-[50%]"
                                alt="">
                        </div>
                        <h1
                            class="mt-7 text-center text-[14px] font-[500] sm:text-[18px] md:text-[20px] lg:text-[24px]">
                            Privacy</h1>
                    </a>

                    <a href="{{ route('contact-us') }}" class="mx-auto w-full">
                        <div
                            class="mx-auto flex aspect-square w-full items-center justify-center rounded-full shadow-lg shadow-[#AE49ACB0]">
                            <img src={{ asset('assets/img/Contact.png') }} class="object-containt w-[50%]"
                                alt="">
                        </div>
                        <h1
                            class="mt-7 text-center text-[14px] font-[500] sm:text-[18px] md:text-[20px] lg:text-[24px]">
                            Contact Us</h1>
                    </a>

                </div>
            </div>
        </div>
    </section>

</x-home.layout>
