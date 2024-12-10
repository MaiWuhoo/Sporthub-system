<x-layout.basic-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <main id="login-manager" class="flex w-full min-h-screen">
        <div class="relative items-center justify-center w-full lgg:w-1/2">
            <img src={{ asset('assets/img/Ellipse8.png') }}
                class="absolute bottom-0 right-[70px] hidden w-[160px] lgg:block xll:w-[260px] 2xll:w-[360px]"
                alt="">
            <img src={{ asset('assets/img/Ellipse9.png') }}
                class="absolute right-[70px] top-0 hidden w-[100px] lgg:block xll:w-[200px] 2xll:w-[300px]"
                alt="">
            <img src={{ asset('assets/img/Ellipse10.png') }}
                class="absolute bottom-[70px] left-0 hidden w-[40px] lgg:block xll:w-[70px] 2xll:w-[100px]"
                alt="">

            <form action="{{ route('login-manager') }}" method="POST"
                class="mx-auto mt-[35%] smm:mt-[30%] mdd:mt-[17%] lgg:mt-[24%] xll:mt-[29%] 2xll:mt-[33%] 3xll:mt-[38%]">
                @csrf
                <h1
                    class="text-center text-[30px] font-[400] mdd:text-[36px] lgg:text-[40px] xll:text-[56px] 2xll:text-[60px]">
                    Community Manager</h1>
                <div class="mx-auto mt-12 flex w-[80%] flex-col">
                    <label for="email" class="text-[16px] font-[400]">Email Admin</label>
                    <input id="email" type="text" name="email" id="email"
                        class="mt-3 h-[44px] bg-[#D9D9D9] px-2">
                    @error('email')
                            <x-error-validation>{{ $message }}</x-error-validation>
                    @enderror
                </div>

                <div class="mx-auto mt-6 flex w-[80%] flex-col">
                    <label for="password" class="text-[16px] font-[400]">Password</label>
                    <div class="relative flex items-center w-full">
                        <input id="password" type="password" name="password" id="password"
                            class="mt-3 w-full h-[44px] bg-[#D9D9D9] px-2">
                        {{-- hide/show password --}}
                        <button type="button" class="absolute p-2 -bottom-1 right-4 toggle-password">
                            <i class="text-lg fa-regular fa-eye-slash text-slate-400"></i>
                        </button>
                    </div>
                    @error('password')
                            <x-error-validation>{{ $message }}</x-error-validation>
                    @enderror
                </div>
                <div class="mx-auto mt-7 w-[80%] text-[24px] text-white group ">
                    <button type="submit" class="mt-6 h-[44px] w-full bg-[#2960CC] group-hover:bg-blue-500">Login</button>
                </div>
            </form>

        </div>
        <div class="items-end justify-end hidden w-1/2 mr-0 lgg:flex">
            <img src={{ asset('assets/img/mjordan.png') }} class="object-cover w-full h-full" alt="">
        </div>
    </main>
</x-layout.basic-layout>
