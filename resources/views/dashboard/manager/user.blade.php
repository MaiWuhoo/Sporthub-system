<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>{{-- kirim data $title ke layout --}}
    <x-slot:username>{{ $username }}</x-slot:username>{{-- kirim data $title ke layout --}}
    {{-- main content --}}
    <main class="flex-grow w-full p-6">
        {{-- <h1 class="pb-6 text-3xl text-black">{{ $title }}</h1> --}}
        <div class="border border-slate-300 w-full h-screen p-5">
            <form action="" class="flex items-center justify-between mb-10">
                <div>
                    <input class="bg-gray-200 border border-gray-400 px-3 py-1.5 text-gray-600 placeholder:text-gray-600 placeholder:text-center" type="search" name="keyword" id="keyword" placeholder="search anything">
                </div>
                <div class="space-x-4">
                    <button class="bg-gray-200 border tracking-wider border-gray-400 text-gray-600 px-4 py-1.5 placeholder:text-center" type="button" name="filters">Filters</button>
                    <button class="bg-gray-200 border tracking-wider border-gray-400 text-gray-600 px-4 py-1.5 placeholder:text-center" type="button" name="sort">Sort</button>
                </div>
            </form>

            <div class="overflow-auto bg-white mt-16">
                <table class="min-w-full leading-normal border-spacing-1">
                    <thead class="">
                        <tr>
                            <th class="px-5 py-5 text-xs font-semibold tracking-wider text-center text-gray-600 uppercase bg-gray-100">Name</th>
                            <th class="px-5 py-5 text-xs font-semibold tracking-wider text-center text-gray-600 uppercase bg-gray-100">Age</th>
                            <th class="px-5 py-5 text-xs font-semibold tracking-wider text-center text-gray-600 uppercase bg-gray-100">Addres</th>
                            <th class="px-5 py-5 text-xs font-semibold tracking-wider text-center text-gray-600 uppercase bg-gray-100">Gender</th>
                            <th class="px-5 py-5 text-xs font-semibold tracking-wider text-center text-gray-600 uppercase bg-gray-100">Email</th>
                        </tr>
                    </thead>
                    <tbody class="border-spacing-1">
                        <tr class="bg-gray-200 border border-gray-400">
                            <td class="px-4 py-3 text-sm text-center">Jhon Doe</td>
                            <td class="px-4 py-3 text-sm text-center">27</td>
                            <td class="px-4 py-3 text-sm text-center">Washington DC</td>
                            <td class="px-4 py-3 text-sm text-center">Male</td>
                            <td class="px-4 py-3 text-sm text-center group"><a href="{{ route('verify-user') }}" class="group-hover:underline">jhondoe24@example.com </a></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
    {{-- main content end --}}
    
</x-layout>