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
            <h1 class="pt-8 pb-2 text-3xl font-bold text-darkblue md:text-4xl px-9 md:pt-10 md:px-14">Sign Up</h1>

            <form action="" method="POST">
                @csrf
                <div class="flex flex-col justify-center w-full gap-4 pt-8 pb-4 px-9 md:px-14">
                    <input class="w-full px-5 pt-5 text-black rounded-md pb-7 bg-zinc-100 placeholder:text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-darkblue" type="text" placeholder="Company Name" name="company_name">

                    <input class="w-full px-5 pt-5 text-black rounded-md pb-7 bg-zinc-100 placeholder:text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-darkblue" type="number" placeholder="Company SSM" name="company_ssm">
                    
                    <input class="w-full px-5 pt-5 text-black rounded-md pb-7 bg-zinc-100 placeholder:text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-darkblue" type="email" placeholder="Company Email" name="company_email">

                    <input class="w-full px-5 pt-5 text-black rounded-md pb-7 bg-zinc-100 placeholder:text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-darkblue" type="email" placeholder="Company Phone Number" name="company_phone_number">

                    <div class="relative flex items-center">
                        <input class="w-full px-5 pt-5 text-black rounded-md pb-7 bg-zinc-100 placeholder:text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-darkblue" type="password" placeholder="Password" name="password">
                        
                        {{-- hide/show password --}}
                        <button class="absolute p-2 toggle-password right-8" type="button">
                            <i class="text-md sm:text-2xl fa-regular fa-eye-slash text-slate-400"></i>
                        </button>
                    </div>
                    
                    <div class="relative flex items-center">
                        <input class="w-full px-5 pt-5 text-black rounded-md pb-7 bg-zinc-100 placeholder:text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-darkblue" type="password" placeholder="Confirm Password" name="confirm_password">
                        
                        {{-- hide/show password --}}
                        <button class="absolute p-2 toggle-password right-8" type="button">
                            <i class="text-md sm:text-2xl fa-regular fa-eye-slash text-slate-400"></i>
                        </button>
                    </div>
                    
                    <div class="relative flex items-center w-full">
                        <input type="file" id="file_input" name="company_logo" class="sr-only" />
                        <label for="file_input" class="w-full px-5 pt-5 text-black rounded-md cursor-pointer pb-7 bg-zinc-100 placeholder:text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-darkblue">
                            <span id="file_name" class="block text-sm text-slate-400">Company Logo</span>
                        </label>
                        <button type="button" id="choose_file_btn" class="absolute p-2 right-8 group">
                            <i class="fa-solid fa-folder-open text-md sm:text-2xl group-hover:text-blue-950"></i>
                        </button>
                    </div>
                    
                    <button class="w-full p-4 mt-20 mb-8 font-semibold text-white bg-darkblue hover:bg-blue-950 active:scale-105" type="button">Create Account</button>
                </div> 
            </form>
            
        </div>
        
    </section>

</x-home.layout>
