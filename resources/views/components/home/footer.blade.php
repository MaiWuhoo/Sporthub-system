<footer class="bg-lightgrey">
    <div class="container mx-auto">
        <div class="p-4 text-black pt-8">
            <div class="flex flex-col flex-wrap items-start justify-between gap-5 md:flex-row">
                <div class="md:w-[30%]">
                    <img class="inline-flex w-48 h-14 lg:h-16 lg:w-72 " src="{{ asset('assets/img/logo1.png') }}"
                        alt="icon">

                </div>
                <div class="md:w-fit">
                    <h2 class="mb-5 text-base font-semibold">About</h2>
                    <ul class="space-y-2 text-sm">
                        <li class="group"><a class="group-hover:underline" href="{{ route('about-us') }}">About Us</a>
                        </li>
                    </ul>
                </div>

                <div class="md:w-fit">
                    <h2 class="mb-5 text-base font-semibold">Support</h2>
                    <ul class="space-y-2 text-sm">
                        <li class="group"><a class="group-hover:underline" href="{{ route('contact-us') }}">Contact
                                Us</a></li>
                        <li class="group"><a class="group-hover:underline" href="{{ route('help-center') }}">Help
                                Center</a></li>
                    </ul>
                </div>
                <div class="md:w-fit">
                    <h2 class="mb-5 text-base font-semibold">Legal</h2>
                    <ul class="space-y-2 text-sm">
                        <li class="group"><a class="group-hover:underline" href="{{ route('privacy') }}">Privacy</a>
                        </li>
                        <li class="group"><a class="group-hover:underline" href="{{ route('terms') }}">Terms</a></li>
                    </ul>
                </div>


            </div>
            <div class="w-full px-4 mt-10 text-transparent border-t border-black">.</div>
            <div class="p-2 text-center">
                <span>Copyright © 2024 Software Slayyy</span>
            </div>
        </div>
    </div>
</footer>