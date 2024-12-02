<x-home.layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    {{-- main content start --}}

    {{-- menu user after login --}}
    <x-layout.menu-user />

    {{-- box wrapper for content --}}
    <section class="container mx-auto">
        <div class="mx-auto w-[90%]">
            <h1 class="mt-20 font-alatsi text-[29px] font-[500] mdd:text-[35px] lgg:text-[48px] xll:text-[48px]">WHICH OF THESE BEST DESCRIBE YOUR EVENT?</h1>
        </div>
    
        <form id="sportForm" action="{{ route('dashboard-event-add-sport.post') }}" method="POST" class="mx-auto w-[90%]">
            @csrf
            <div class="grid grid-cols-1 gap-10 mx-auto mt-24 smm:gc-2 mb-36 mdd:grid-cols-2 mdd:gap-10 lgg:grid-cols-3 lgg:gap-16 xll:gap-16">
                
                <!-- football -->
                <label onclick="submitForm('football')" class="items-center border-[1px] border-[#3D37F1] p-4 text-center font-dmsans text-[32px] font-[700] shadow-xl cursor-pointer hover:bg-gray-200 active:scale-105">
                    <input type="radio" name="sport_type" value="football" class="hidden">
                    <img src="{{ asset('assets/img/soccer.png') }}" class="mx-auto" alt="football">
                    <h1 class="mt-4 uppercase">football</h1>
                </label>
    
                <!-- basketball -->
                <label onclick="submitForm('basketball')" class="items-center border-[1px] border-[#3D37F1] p-4 text-center font-dmsans text-[32px] font-[700] shadow-xl cursor-pointer hover:bg-gray-200 active:scale-105">
                    <input type="radio" name="sport_type" value="basketball" class="hidden">
                    <img src="{{ asset('assets/img/basket.png') }}" class="mx-auto" alt="basketball">
                    <h1 class="mt-4 uppercase">basketball</h1>
                </label>

                <!-- tennis -->
                <label onclick="submitForm('tennis')" class="items-center border-[1px] border-[#3D37F1] p-4 text-center font-dmsans text-[32px] font-[700] shadow-xl cursor-pointer hover:bg-gray-200 active:scale-105">
                    <input type="radio" name="sport_type" value="tennis" class="hidden">
                    <img src="{{ asset('assets/img/tenis.png') }}" class="mx-auto" alt="tennis">
                    <h1 class="mt-4 uppercase">tennis</h1>
                </label>
                <!-- badminton -->
                <label onclick="submitForm('badminton')" class="items-center border-[1px] border-[#3D37F1] p-4 text-center font-dmsans text-[32px] font-[700] shadow-xl cursor-pointer hover:bg-gray-200 active:scale-105">
                    <input type="radio" name="sport_type" value="badminton" class="hidden">
                    <img src="{{ asset('assets/img/Badminton.png') }}" class="mx-auto" alt="badminton">
                    <h1 class="mt-4 uppercase">badminton</h1>
                </label>
                <!-- martial_arts -->
                <label onclick="submitForm('martial_arts')" class="items-center border-[1px] border-[#3D37F1] p-4 text-center font-dmsans text-[32px] font-[700] shadow-xl cursor-pointer hover:bg-gray-200 active:scale-105">
                    <input type="radio" name="sport_type" value="martial_arts" class="hidden">
                    <img src="{{ asset('assets/img/Wrestling.png') }}" class="mx-auto" alt="martial_arts">
                    <h1 class="mt-4 uppercase">martial arts</h1>
                </label>
                <!-- squash -->
                <label onclick="submitForm('squash')" class="items-center border-[1px] border-[#3D37F1] p-4 text-center font-dmsans text-[32px] font-[700] shadow-xl cursor-pointer hover:bg-gray-200 active:scale-105">
                    <input type="radio" name="sport_type" value="squash" class="hidden">
                    <img src="{{ asset('assets/img/Racquetball.png') }}" class="mx-auto" alt="squash">
                    <h1 class="mt-4 uppercase">squash</h1>
                </label>
                <!-- futsal -->
                <label onclick="submitForm('futsal')" class="items-center border-[1px] border-[#3D37F1] p-4 text-center font-dmsans text-[32px] font-[700] shadow-xl cursor-pointer hover:bg-gray-200 active:scale-105">
                    <input type="radio" name="sport_type" value="futsal" class="hidden">
                    <img src="{{ asset('assets/img/soccer.png') }}" class="mx-auto" alt="futsal">
                    <h1 class="mt-4 uppercase">futsal</h1>
                </label>
                <!-- rugby -->
                <label onclick="submitForm('rugby')" class="items-center border-[1px] border-[#3D37F1] p-4 text-center font-dmsans text-[32px] font-[700] shadow-xl cursor-pointer hover:bg-gray-200 active:scale-105">
                    <input type="radio" name="sport_type" value="rugby" class="hidden">
                    <img src="{{ asset('assets/img/Rugby.png') }}" class="mx-auto" alt="rugby">
                    <h1 class="mt-4 uppercase">rugby</h1>
                </label>
                <!-- baseball -->
                <label onclick="submitForm('baseball')" class="items-center border-[1px] border-[#3D37F1] p-4 text-center font-dmsans text-[32px] font-[700] shadow-xl cursor-pointer hover:bg-gray-200 active:scale-105">
                    <input type="radio" name="sport_type" value="baseball" class="hidden">
                    <img src="{{ asset('assets/img/Baseball Ball.png') }}" class="mx-auto" alt="baseball">
                    <h1 class="mt-4 uppercase">baseball</h1>
                </label>
                <!-- volleyball -->
                <label onclick="submitForm('volleyball')" class="items-center border-[1px] border-[#3D37F1] p-4 text-center font-dmsans text-[32px] font-[700] shadow-xl cursor-pointer hover:bg-gray-200 active:scale-105">
                    <input type="radio" name="sport_type" value="volleyball" class="hidden">
                    <img src="{{ asset('assets/img/Volleyball.png') }}" class="mx-auto" alt="volleyball">
                    <h1 class="mt-4 uppercase">volleyball</h1>
                </label>
                <!-- swimming -->
                <label onclick="submitForm('swimming')" class="items-center border-[1px] border-[#3D37F1] p-4 text-center font-dmsans text-[32px] font-[700] shadow-xl cursor-pointer hover:bg-gray-200 active:scale-105">
                    <input type="radio" name="sport_type" value="swimming" class="hidden">
                    <img src="{{ asset('assets/img/Swimmer.png') }}" class="mx-auto" alt="swimming">
                    <h1 class="mt-4 uppercase">swimming</h1>
                </label>
                <!-- running -->
                <label onclick="submitForm('running')" class="items-center border-[1px] border-[#3D37F1] p-4 text-center font-dmsans text-[32px] font-[700] shadow-xl cursor-pointer hover:bg-gray-200 active:scale-105">
                    <input type="radio" name="sport_type" value="running" class="hidden">
                    <img src="{{ asset('assets/img/Running.png') }}" class="mx-auto" alt="running">
                    <h1 class="mt-4 uppercase">running</h1>
                </label>
                @error('sport_type')
                <x-error-validation>{{ $message }}</x-error-validation>
                @enderror
            </div>
        </form>
    </section>
    
    <script>
        function submitForm(sportType) {
            // Set nilai sport_type sesuai dengan pilihan yang diklik
            document.querySelector(`input[name="sport_type"][value="${sportType}"]`).checked = true;
            // Submit form untuk redirect ke halaman berikutnya
            document.getElementById('sportForm').submit();
        }
    </script>
    

</x-home.layout>
