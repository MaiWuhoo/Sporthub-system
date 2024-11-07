<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>{{-- kirim data $title ke layout --}}
    <x-slot:username>{{ $username }}</x-slot:username>{{-- kirim data $title ke layout --}}
    {{-- main content --}}
    <main class="flex-grow w-full p-6">
        {{-- <h1 class="pb-6 text-3xl text-black">{{ $title }}</h1> --}}
        <div class="w-full h-screen p-5 flex flex-col lggx:flex-row items-start gap-2">
            <!-- Child 1 -->
            <div class="bg-zinc-200 w-full lggx:w-[30%] h-auto lggx:h-4/5 mb-4 lggx:mb-0">
                <div class="mt-7 mb-2">
                    <img class="mx-auto w-1/3 lggx:w-2/6 h-1/3 lggx:h-2/6 rounded-full" src="{{ asset('assets/img/user-lego.jpg') }}" alt="Profile Image">
                </div>
                <h1 class="font-semibold text-center text-xl lggx:text-lg mb-4 px-3">Cristiano Ronaldo</h1>
                <p class="px-5 text-center h-40 lggx:h-60 mb-7 overflow-auto text-sm lggx:text-md text-zinc-700">Lorem ipsum dolor sit amet consectetur adipisicing elit. Officia suscipit eaque hic adipisci delectus. Nulla debitis eveniet rem sapiente molestias. Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
        
                <div class="flex items-center justify-center lggx:justify-start text-sm lggx:text-md p-4">
                    <span class="font-semibold">Expertise :</span>
                    <span>Football |</span>
                    <span>Badminton |</span>
                    <span>Futsal</span>
                </div>
            </div>
        
            <!-- Child 2 -->
            <div class="bg-zinc-200 w-full lggx:w-[70%] h-auto lggx:h-1/2 mb-10 lggx:mb-3">
                <form action="">
                    <ul class="space-y-3 p-5 lggx:p-10">
                        <li class="flex flex-col lggx:flex-row justify-between">
                            <span>Name: Ronaldo Abu</span>
                            <span class="lggx:mr-24">Gender: Male</span>
                        </li>
                        <li>Age: 38</li>
                        <li>Address: Portugal</li>
                        <li>Contact Number: +60xxxxxxxx</li>
                        <li>Email: ronaldosiuuuu387@gmail.com</li>
                        <li class="flex justify-end gap-3 pt-4">
                            <button class="py-2 px-5 text-sm lggx:text-base font-semibold bg-slate-400 hover:bg-red-600 active:scale-105" name="reject" type="submit">Reject</button>
                            <button class="py-2 px-5 text-white text-sm lggx:text-base font-semibold bg-blue-600 hover:bg-blue-700 active:scale-105" name="approve" type="submit">Approve</button>
                        </li>
                    </ul>
                </form>
            </div>
        </div>
    </main>
    {{-- main content end --}}
    
</x-layout>