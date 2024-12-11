<x-home.layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    {{-- main content start --}}
    {{-- box wrapper for content --}}
    <section class="container mx-auto mb-[200px] mt-[50px] font-dmsans">

        <div class="mx-auto w-11/12 lg:max-w-7xl">
            <h1 class="text-[15px] font-[500] sm:text-[17px] md:text-[20px] lg:text-[24px]">Frequently Ask Question</h1>
            <div class="mt-5">
                <h1 class="text-[15px] font-[500] sm:text-[17px] md:text-[20px] lg:text-[24px]">About SportHub</h1>
                <div class="mt-6">
                    <div onclick="showDetail('detail1', this)" class="relative cursor-pointer flex gap-3 bg-[#D9D9D966] p-4">
                        <div
                            class="absolute left-3 top-5 items-center justify-center rounded-full border-2 border-black p-2">
                            <img src={{ asset('assets/img/bawah.svg') }} class="mx-auto w-[70%]" alt="">
                        </div>
                        <div class="ml-11">
                            <h1 class="text-[15px] font-[500] sm:text-[17px] md:text-[20px] lg:text-[24px]">Whats Is
                                SportHub</h1>
                            <p id="detail1" class="mt-3 hidden  text-[18px]">SportHub is an all-in-one online platform for discovering and
                                booking
                                sports events and
                                facilities. We collaborate with event organizers and sports centers to provide players
                                and enthusiasts with a seamless and hassle-free sports experience.On SportHub, you can
                                explore various events and partner facilities, each with a dedicated page showcasing
                                their location, operating hours, pricing, policies, layout, and available amenities.
                                Everything you need to plan your sports activities is at your fingertips.</p>
                        </div>
                    </div>
                    <div onclick="showDetail('detail2', this)" class="relative cursor-pointer mt-4 flex gap-3 bg-[#D9D9D966] p-4">
                        <div
                            class="absolute left-3 top-5 items-center justify-center rounded-full border-2 border-black p-2">
                            <img src={{ asset('assets/img/bawah.svg') }} class="mx-auto w-[70%]" alt="">
                        </div>
                        <div class="ml-11">
                            <h1 class="text-[15px] font-[500] sm:text-[17px] md:text-[20px] lg:text-[24px]">Do I need
                                Sporthub Account to join event?</h1>
                                 <p id="detail2" class="mt-3 hidden  text-[18px]">SportHub is an all-in-one online platform for discovering and
                                booking
                                sports events and
                                facilities. We collaborate with event organizers and sports centers to provide players
                                and enthusiasts with a seamless and hassle-free sports experience.On SportHub, you can
                                explore various events and partner facilities, each with a dedicated page showcasing
                                their location, operating hours, pricing, policies, layout, and available amenities.
                                Everything you need to plan your sports activities is at your fingertips.</p>
                        </div>
                    </div>
                    <div onclick="showDetail('detail3', this)" class="relative cursor-pointer mt-4 flex gap-3 bg-[#D9D9D966] p-4">
                        <div
                            class="absolute left-3 top-5 items-center justify-center rounded-full border-2 border-black p-2">
                            <img src={{ asset('assets/img/bawah.svg') }} class="mx-auto w-[70%]" alt="">
                        </div>
                        <div class="ml-11">
                            <h1 class="text-[15px] font-[500] sm:text-[17px] md:text-[20px] lg:text-[24px]">Who can use
                                Sporthub??</h1>
                                 <p id="detail3" class="mt-3 hidden  text-[18px]">SportHub is an all-in-one online platform for discovering and
                                booking
                                sports events and
                                facilities. We collaborate with event organizers and sports centers to provide players
                                and enthusiasts with a seamless and hassle-free sports experience.On SportHub, you can
                                explore various events and partner facilities, each with a dedicated page showcasing
                                their location, operating hours, pricing, policies, layout, and available amenities.
                                Everything you need to plan your sports activities is at your fingertips.</p>
                        </div>
                    </div>

                </div>
            </div>

            <div class="mt-12">
                <h1 class="text-[15px] font-[500] sm:text-[17px] md:text-[20px] lg:text-[24px]">Host and JoinEvent</h1>
                <div class="mt-6">
                    <div onclick="showDetail('detail4', this)" class="relative cursor-pointer mt-4 flex gap-3 bg-[#D9D9D966] p-4">
                        <div
                            class="absolute left-3 top-5 items-center justify-center rounded-full border-2 border-black p-2">
                            <img src={{ asset('assets/img/bawah.svg') }} class="mx-auto w-[70%]" alt="">
                        </div>
                        <div class="ml-11">
                            <h1 class="text-[15px] font-[500] sm:text-[17px] md:text-[20px] lg:text-[24px]">How to
                                create
                                event?</h1>
                                  <p id="detail4" class="mt-3 hidden  text-[18px]">SportHub is an all-in-one online platform for discovering and
                                booking
                                sports events and
                                facilities. We collaborate with event organizers and sports centers to provide players
                                and enthusiasts with a seamless and hassle-free sports experience.On SportHub, you can
                                explore various events and partner facilities, each with a dedicated page showcasing
                                their location, operating hours, pricing, policies, layout, and available amenities.
                                Everything you need to plan your sports activities is at your fingertips.</p>
                        </div>
                    </div>
                    <div onclick="showDetail('detail5', this)" class="relative cursor-pointer mt-4 flex gap-3 bg-[#D9D9D966] p-4">
                        <div
                            class="absolute left-3 top-5 items-center justify-center rounded-full border-2 border-black p-2">
                            <img src={{ asset('assets/img/bawah.svg') }} class="mx-auto w-[70%]" alt="">
                        </div>
                        <div class="ml-11">
                            <h1 class="text-[15px] font-[500] sm:text-[17px] md:text-[20px] lg:text-[24px]">How to join
                                event?</h1>
                                  <p id="detail5" class="mt-3 hidden  text-[18px]">SportHub is an all-in-one online platform for discovering and
                                booking
                                sports events and
                                facilities. We collaborate with event organizers and sports centers to provide players
                                and enthusiasts with a seamless and hassle-free sports experience.On SportHub, you can
                                explore various events and partner facilities, each with a dedicated page showcasing
                                their location, operating hours, pricing, policies, layout, and available amenities.
                                Everything you need to plan your sports activities is at your fingertips.</p>
                        </div>
                    </div>

                </div>
            </div>

             <div class="mt-12">
                <h1 class="text-[15px] font-[500] sm:text-[17px] md:text-[20px] lg:text-[24px]">Troubleshooting</h1>
                <div class="mt-6">
                    <div onclick="showDetail('detail6', this)" class="relative cursor-pointer mt-4 flex gap-3 bg-[#D9D9D966] p-4">
                        <div
                            class="absolute left-3 top-5 items-center justify-center rounded-full border-2 border-black p-2">
                            <img src={{ asset('assets/img/bawah.svg') }} class="mx-auto w-[70%]" alt="">
                        </div>
                        <div class="ml-11">
                            <h1 class="text-[15px] font-[500] sm:text-[17px] md:text-[20px] lg:text-[24px]">How to update SportHub account information?</h1>
                                  <p id="detail6" class="mt-3 hidden  text-[18px]">SportHub is an all-in-one online platform for discovering and
                                booking
                                sports events and
                                facilities. We collaborate with event organizers and sports centers to provide players
                                and enthusiasts with a seamless and hassle-free sports experience.On SportHub, you can
                                explore various events and partner facilities, each with a dedicated page showcasing
                                their location, operating hours, pricing, policies, layout, and available amenities.
                                Everything you need to plan your sports activities is at your fingertips.</p>
                        </div>
                    </div>
                    <div onclick="showDetail('detail7', this)" class="relative cursor-pointer mt-4 flex gap-3 bg-[#D9D9D966] p-4">
                        <div
                            class="absolute left-3 top-5 items-center justify-center rounded-full border-2 border-black p-2">
                            <img src={{ asset('assets/img/bawah.svg') }} class="mx-auto w-[70%]" alt="">
                        </div>
                        <div class="ml-11">
                            <h1 class="text-[15px] font-[500] sm:text-[17px] md:text-[20px] lg:text-[24px]">How do I change my password?</h1>
                                  <p id="detail7" class="mt-3 hidden  text-[18px]">SportHub is an all-in-one online platform for discovering and
                                booking
                                sports events and
                                facilities. We collaborate with event organizers and sports centers to provide players
                                and enthusiasts with a seamless and hassle-free sports experience.On SportHub, you can
                                explore various events and partner facilities, each with a dedicated page showcasing
                                their location, operating hours, pricing, policies, layout, and available amenities.
                                Everything you need to plan your sports activities is at your fingertips.</p>
                        </div>
                    </div>
                    <div onclick="showDetail('detail8', this)" class="relative cursor-pointer mt-4 flex gap-3 bg-[#D9D9D966] p-4">
                        <div
                            class="absolute left-3 top-5 items-center justify-center rounded-full border-2 border-black p-2">
                            <img src={{ asset('assets/img/bawah.svg') }} class="mx-auto w-[70%]" alt="">
                        </div>
                        <div class="ml-11">
                            <h1 class="text-[15px] font-[500] sm:text-[17px] md:text-[20px] lg:text-[24px]">How do I change my phone number?</h1>
                                  <p id="detail8" class="mt-3 hidden  text-[18px]">SportHub is an all-in-one online platform for discovering and
                                booking
                                sports events and
                                facilities. We collaborate with event organizers and sports centers to provide players
                                and enthusiasts with a seamless and hassle-free sports experience.On SportHub, you can
                                explore various events and partner facilities, each with a dedicated page showcasing
                                their location, operating hours, pricing, policies, layout, and available amenities.
                                Everything you need to plan your sports activities is at your fingertips.</p>
                        </div>
                    </div>
                    <div onclick="showDetail('detail9', this)" class="relative cursor-pointer mt-4 flex gap-3 bg-[#D9D9D966] p-4">
                        <div
                            class="absolute left-3 top-5 items-center justify-center rounded-full border-2 border-black p-2">
                            <img src={{ asset('assets/img/bawah.svg') }} class="mx-auto w-[70%]" alt="">
                        </div>
                        <div class="ml-11">
                            <h1 class="text-[15px] font-[500] sm:text-[17px] md:text-[20px] lg:text-[24px]">How do I change my profile picture?</h1>
                                  <p id="detail9" class="mt-3 hidden  text-[18px]">SportHub is an all-in-one online platform for discovering and
                                booking
                                sports events and
                                facilities. We collaborate with event organizers and sports centers to provide players
                                and enthusiasts with a seamless and hassle-free sports experience.On SportHub, you can
                                explore various events and partner facilities, each with a dedicated page showcasing
                                their location, operating hours, pricing, policies, layout, and available amenities.
                                Everything you need to plan your sports activities is at your fingertips.</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
    <script>
        function showDetail(detaiilId, element){
            const id = document.getElementById(detaiilId);
            const img = element.querySelector('img');

            const currentSrc = img.getAttribute('src');
            if (currentSrc.includes('atas.svg')) {
                img.setAttribute('src', '{{ asset('assets/img/bawah.svg') }}');
            } else {
                img.setAttribute('src', '{{ asset('assets/img/atas.svg') }}');
            }

            if (id.classList.contains("hidden")) {
                id.classList.remove("hidden");
                id.classList.add("block");
            } else {
                id.classList.remove("block");
                id.classList.add("hidden");
            }


        }
    </script>

</x-home.layout>
