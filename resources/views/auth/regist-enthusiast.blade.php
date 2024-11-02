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

        <div class="w-full mx-auto mt-24 mb-32 bg-white border-4 lg:w-[60%] rounded-xl border-slate-200">
            <h1 class="pt-8 text-3xl font-bold text-black pb-7 md:text-4xl px-9 md:pt-14 md:px-14">Sign Up</h1>

            <form action="" method="POST">
                @csrf
                <div class="flex flex-col justify-center w-full gap-4 pb-4 px-9 pt-14 md:px-14">
                    <input class="w-full px-5 pt-5 text-black rounded-md pb-7 bg-zinc-100 placeholder:text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-darkblue" type="text" placeholder="Full Name" name="full_name">

                    <input class="w-full px-5 pt-5 text-black rounded-md pb-7 bg-zinc-100 placeholder:text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-darkblue" type="number" placeholder="Phone Number" name="phone_number">
                    
                    <input class="w-full px-5 pt-5 text-black rounded-md pb-7 bg-zinc-100 placeholder:text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-darkblue" type="email" placeholder="Email Address" name="email">
                    
                    <input class="w-full px-5 pt-5 text-black rounded-md pb-7 bg-zinc-100 placeholder:text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-darkblue" type="password" placeholder="Password" name="password">
                    
                    <div class="relative flex items-center">
                        <input id="confirm_password" class="w-full px-5 pt-5 text-black rounded-md pb-7 bg-zinc-100 placeholder:text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-darkblue" type="password" placeholder="Confirm Password" name="confirm_password">
    
                        {{-- hide/show password --}}
                        <button id="show_hide_password" type="button" class="absolute right-8">
                            <i id="icon_password" class="text-md sm:text-2xl fa-regular fa-eye-slash text-slate-400"></i>
                        </button>
                    </div>
                    
                    <span class="text-center uppercase text-slate-700">or</span>
                    <fieldset class="text-center border-t border-gray-300">
                        <legend class="px-2 font-semibold text-slate-700 text-md">Sign Up using</legend>
                    </fieldset>

                    <div class="flex items-center justify-center gap-7">
                        <img class="w-10 h-10 lg:w-14 lg:h-14 hover:scale-90" src="{{ asset('assets/img/apple.png') }}" alt="apple-icon">
                        <img class="w-10 h-10 lg:w-14 lg:h-14 hover:scale-90" src="{{ asset('assets/img/google.png') }}" alt="apple-icon">
                        <img class="w-10 h-10 lg:w-14 lg:h-14 hover:scale-90" src="{{ asset('assets/img/facebook.png') }}" alt="apple-icon">
                    </div>

                    <button class="w-full p-4 mb-10 font-semibold text-white bg-blue-950 hover:bg-darkblue active:scale-105" type="button">Create Account</button>
                </div> 
            </form>
            
        </div>
        
    </section>

</x-home.layout>
