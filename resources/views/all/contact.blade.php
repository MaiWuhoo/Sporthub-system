<x-home.layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    {{-- main content start --}}

    {{-- box wrapper for content --}}
    <section class="container mx-auto mb-20 mt-20 font-opensans">
        <div class="mx-auto w-11/12 lg:max-w-7xl">
            <div class="mx-auto block w-full justify-between text-[18px] font-[700] lg:flex lg:w-[90%]">
                <div class="my-auto w-full lg:w-[30%]">
                    <h1 class="text-center text-[25px] font-[700] sm:text-[30px] md:text-[33px] 2xl:text-[40px]">Let's
                        talk with us</h1>
                    <p class="mt-6 text-center text-[12px] font-[400] lg:text-[16px]">Questions, comments, or
                        suggestions? Simply fill
                        in the form
                        and we’ll be in touch shortly.</p>
                    <div class="mt-12 flex gap-4">
                        <div class="">
                            <img src={{ asset('assets/icons/pinlocation.svg') }} alt="">
                        </div>
                        <div class="">
                            <p class="text-[12px] sm:text-[14px] md:text-[16px] xl:text-[18px]">1055 Arthur ave Elk
                                Groot, 67.
                                New Palmas South Carolina.</p>
                        </div>
                    </div>
                    <div class="mt-3 flex gap-4 lg:mt-6">
                        <div class="">
                            <img src={{ asset('assets/icons/phone.png') }} alt="">
                        </div>
                        <div class="">
                            <p class="text-[12px] sm:text-[14px] md:text-[16px] xl:text-[18px]">+1 234 678 9108 99</p>

                        </div>
                    </div>
                    <div class="mt-3 flex gap-4 lg:mt-6">
                        <div class="">
                            <img src={{ asset('assets/icons/msg.svg') }} alt="">
                        </div>
                        <div class="">
                            <p class="text-[12px] sm:text-[14px] md:text-[16px] xl:text-[18px]">sporthub@gmail.com</p>
                        </div>
                    </div>

                </div>
                <div class="mt-12 w-full lg:mt-0 lg:w-1/2">
                    <img src={{ asset('assets/img/maps.png') }} alt="">
                </div>
            </div>
        </div>
    </section>

    <div class="mx-auto mb-72 mt-12 w-full">
        <h1 class="text-center text-[20px] font-[700] sm:text-[30px] md:text-[35px] lg:text-[36px]">Your Next Great
            Event Starts Here!

        </h1>
        <img src={{ asset('assets/img/bgcontact.png') }} alt="" class="mx-auto mt-10 w-full">

        <div class="mx-auto mt-20 block w-11/12 gap-10 lg:flex lg:justify-between">
            <div class="w-full text-[20px] lg:w-[33%]">
                <h1 class="font-[700]">How can we support you?</h1>
                <p class="font-[400] text-[#000000B0]">
                    Find out how best to contact us depending on your reason for wanting to get in touch.</p>
            </div>
            <div class="mt-5 w-full text-[20px] lg:mt-0 lg:w-[33%]">
                <h1 class="font-[700]"> Specialized support from SportHub</h1>
                <p class="font-[400] text-[#000000B0]">
                    New Organizer get one-tap access to specially trained Community Support agents who can help with
                    everything from account issues to event setup.
            </div>
            <div class="mt-5 w-full text-[20px] lg:mt-0 lg:w-[33%]">
                <h1 class="font-[700]"> Need Assistance?
                </h1>
                <p class="font-[400] text-[#000000B0]">
                    Whether you're organizing your first event or looking for the perfect game to join, we're here to
                    help. Reach out and let us make your SportHub experience seamless and enjoyable!
            </div>

        </div>
    </div>

</x-home.layout>
