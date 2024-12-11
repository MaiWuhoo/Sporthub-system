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
                    <div onclick="showDetail('detail1', this)"
                        class="relative cursor-pointer flex gap-3 bg-[#D9D9D966] p-4">
                        <div class="absolute left-3 items-center justify-center rounded-full border-2 border-black p-2">
                            <img src={{ asset('assets/img/bawah.svg') }} class="mx-auto w-[70%]" alt="">
                        </div>
                        <div class="ml-11">
                            <h1 class="text-[15px] font-[500] sm:text-[17px] md:text-[20px] lg:text-[24px]">Whats Is
                                SportHub</h1>
                            <p id="detail1" class="mt-3 hidden  text-[18px]">SportHub is an all-in-one online platform
                                for discovering and
                                booking
                                sports events and
                                facilities. We collaborate with event organizers and sports centers to provide players
                                and enthusiasts with a seamless and hassle-free sports experience.On SportHub, you can
                                explore various events and partner facilities, each with a dedicated page showcasing
                                their location, operating hours, pricing, policies, layout, and available amenities.
                                Everything you need to plan your sports activities is at your fingertips.</p>
                        </div>
                    </div>
                    <div onclick="showDetail('detail2', this)"
                        class="relative cursor-pointer mt-4 flex gap-3 items-center bg-[#D9D9D966] p-4">
                        <div class="absolute left-3 items-center justify-center rounded-full border-2 border-black p-2">
                            <img src={{ asset('assets/img/bawah.svg') }} class="mx-auto w-[70%]" alt="">
                        </div>
                        <div class="ml-11">
                            <h1 class="text-[15px] font-[500] sm:text-[17px] md:text-[20px] lg:text-[24px]">Do I need
                                Sporthub Account to join event?</h1>
                            <p id="detail2" class="mt-3 hidden  text-[18px]">Yes, you need a Sporthub account to join
                                events. Creating an account is free and ensures that
                                you can manage your event participation, communicate with organizers, and stay updated.
                            </p>
                        </div>
                    </div>
                    <div onclick="showDetail('detail3', this)"
                        class="relative cursor-pointer mt-4 flex gap-3 bg-[#D9D9D966] p-4">
                        <div class="absolute left-3 items-center justify-center rounded-full border-2 border-black p-2">
                            <img src={{ asset('assets/img/bawah.svg') }} class="mx-auto w-[70%]" alt="">
                        </div>
                        <div class="ml-11">
                            <h1 class="text-[15px] font-[500] sm:text-[17px] md:text-[20px] lg:text-[24px]">Who can use
                                Sporthub??</h1>
                            <div id="detail3" class="mt-3 hidden  text-[18px]">Sporthub is designed for both:<br>
                                <ul>
                                    <li>• Sports enthusiasts looking to discover and join events</li>
                                    <li>• Event organizers who want to create and manage sports events efficiently.</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="mt-12">
                <h1 class="text-[15px] font-[500] sm:text-[17px] md:text-[20px] lg:text-[24px]">Host and JoinEvent</h1>
                <div class="mt-6">
                    <div onclick="showDetail('detail4', this)"
                        class="relative cursor-pointer mt-4 flex gap-3 bg-[#D9D9D966] p-4">
                        <div class="absolute left-3 items-center justify-center rounded-full border-2 border-black p-2">
                            <img src={{ asset('assets/img/bawah.svg') }} class="mx-auto w-[70%]" alt="">
                        </div>
                        <div class="ml-11">
                            <h1 class="text-[15px] font-[500] sm:text-[17px] md:text-[20px] lg:text-[24px]">How to
                                create
                                event?</h1>
                            <div id="detail4" class="mt-3 hidden  text-[18px]">
                                <ol>
                                    <li>1. Log in to your Sporthub account.</li>
                                    <li>2. Navigate to the “Add Event” section.</li>
                                    <li>3. Fill in the event details such as location, event host, name date, time, and
                                        other relevant information.</li>
                                    <li>4. Submit the form and wait for verification. Once approved, your event will be
                                        published and available for participants to view.</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <div onclick="showDetail('detail5', this)"
                        class="relative cursor-pointer mt-4 flex gap-3 bg-[#D9D9D966] p-4">
                        <div class="absolute left-3 items-center justify-center rounded-full border-2 border-black p-2">
                            <img src={{ asset('assets/img/bawah.svg') }} class="mx-auto w-[70%]" alt="">
                        </div>
                        <div class="ml-11">
                            <h1 class="text-[15px] font-[500] sm:text-[17px] md:text-[20px] lg:text-[24px]">How to join
                                event?</h1>
                            <div id="detail5" class="mt-3 hidden  text-[18px]">
                                <ol>
                                    <li>1. Log in to your Sporthub account.</li>
                                    <li>2. Browse events in the “Events” section or search for a specific event.</li>
                                    <li>3. Select the event you’re interested in.</li>
                                    <li>4. Click “Join Now” to send your participation request directly to the event
                                        organizer.</li>
                                </ol>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="mt-12">
                <h1 class="text-[15px] font-[500] sm:text-[17px] md:text-[20px] lg:text-[24px]">Troubleshooting</h1>
                <div class="mt-6">
                    <div onclick="showDetail('detail6', this)"
                        class="relative cursor-pointer mt-4 flex gap-3 bg-[#D9D9D966] p-4">
                        <div class="absolute left-3 items-center justify-center rounded-full border-2 border-black p-2">
                            <img src={{ asset('assets/img/bawah.svg') }} class="mx-auto w-[70%]" alt="">
                        </div>
                        <div class="ml-11">
                            <h1 class="text-[15px] font-[500] sm:text-[17px] md:text-[20px] lg:text-[24px]">How to
                                update SportHub account information?</h1>
                            <div id="detail6" class="mt-3 hidden  text-[18px]">
                                <ol>
                                    <li>1. Log in to your Sporthub account.</li>
                                    <li>2. Go to the “My Profile” section.</li>
                                    <li>3. Update the necessary fields, such as your name, email, or preferences.</li>
                                    <li>4. Save the changes.</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <div onclick="showDetail('detail7', this)"
                        class="relative cursor-pointer mt-4 flex gap-3 bg-[#D9D9D966] p-4">
                        <div class="absolute left-3 items-center justify-center rounded-full border-2 border-black p-2">
                            <img src={{ asset('assets/img/bawah.svg') }} class="mx-auto w-[70%]" alt="">
                        </div>
                        <div class="ml-11">
                            <h1 class="text-[15px] font-[500] sm:text-[17px] md:text-[20px] lg:text-[24px]">How do I
                                change my password?</h1>
                            <div id="detail7" class="mt-3 hidden  text-[18px]">
                                <ol>
                                    <li>1. Log in to your account and go to “My Profile”.</li>
                                    <li>2. Select “Update Password”.</li>
                                    <li>3. Enter your new password and confirm it by re-entering it</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <div onclick="showDetail('detail8', this)"
                        class="relative cursor-pointer mt-4 flex gap-3 bg-[#D9D9D966] p-4">
                        <div class="absolute left-3 items-center justify-center rounded-full border-2 border-black p-2">
                            <img src={{ asset('assets/img/bawah.svg') }} class="mx-auto w-[70%]" alt="">
                        </div>
                        <div class="ml-11">
                            <h1 class="text-[15px] font-[500] sm:text-[17px] md:text-[20px] lg:text-[24px]">How do I
                                change my phone number?</h1>
                            <div id="detail8" class="mt-3 hidden  text-[18px]">
                                <ol>
                                    <li>1. Go to the “My Profile” section of your account.</li>
                                    <li>2. Edit the phone number field and input your new phone number.</li>
                                    <li>3. Save the changes.</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <div onclick="showDetail('detail9', this)"
                        class="relative cursor-pointer mt-4 flex gap-3 bg-[#D9D9D966] p-4">
                        <div class="absolute left-3 items-center justify-center rounded-full border-2 border-black p-2">
                            <img src={{ asset('assets/img/bawah.svg') }} class="mx-auto w-[70%]" alt="">
                        </div>
                        <div class="ml-11">
                            <h1 class="text-[15px] font-[500] sm:text-[17px] md:text-[20px] lg:text-[24px]">How do I
                                change my profile picture?</h1>
                            <div id="detail9" class="mt-3 hidden  text-[18px]">
                                <ol>
                                    <li>1. Navigate to the “My Profile” section of your account.</li>
                                    <li>2. Click on the current profile picture.</li>
                                    <li>3. Upload a new picture from your device.</li>
                                    <li>4. Save the updated profile.</li>
                                </ol>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
    <script>
        function showDetail(detaiilId, element) {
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
