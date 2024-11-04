<x-home.layout>
    {{-- main content start --}}

    {{-- menu user after login --}}
    <x-layout.menu-user />

    {{-- box wrapper for content --}}
    <section class="container mx-auto">
        <div class="mx-auto w-[90%]">
            <h1 class="mt-20 font-alatsi text-[29px] font-[500] mdd:text-[35px] lgg:text-[48px] xll:text-[48px]">WHICH OF
                THESE BEST DESCRIBE ABOUT YOUR EVENT?</h1>
        </div>
        <div
            class="smm:gc-2 mx-auto mb-36 mt-24 grid w-[90%] grid-cols-1 gap-10 mdd:grid-cols-2 mdd:gap-10 lgg:grid-cols-3 lgg:gap-16 xll:gap-16">
            <div
                class="items-center border-[1px] border-[#3D37F1] p-4 text-center font-dmsans text-[32px] font-[700] shadow-xl">
                <img src="{{ asset('assets/img/soccer.png') }}" class="mx-auto" alt="">
                <h1 class="mt-4">FOOTBALL</h1>
            </div>
            <div
                class="items-center border-[1px] border-[#3D37F1] p-4 text-center font-dmsans text-[32px] font-[700] shadow-xl">
                <img src="{{ asset('assets/img/basket.png') }}" class="mx-auto" alt="">
                <h1 class="mt-4">BASKETBALL</h1>
            </div>
            <div
                class="items-center border-[1px] border-[#3D37F1] p-4 text-center font-dmsans text-[32px] font-[700] shadow-xl">
                <img src="{{ asset('assets/img/tenis.png') }}" class="mx-auto" alt="">
                <h1 class="mt-4">TENNIS</h1>
            </div>
            <div
                class="items-center border-[1px] border-[#3D37F1] p-4 text-center font-dmsans text-[32px] font-[700] shadow-xl">
                <img src="{{ asset('assets/img/Badminton.png') }}" class="mx-auto" alt="">
                <h1 class="mt-4">BADMINTON</h1>
            </div>
            <div
                class="items-center border-[1px] border-[#3D37F1] p-4 text-center font-dmsans text-[32px] font-[700] shadow-xl">
                <img src="{{ asset('assets/img/Wrestling.png') }}" class="mx-auto" alt="">
                <h1 class="mt-4">MATRIAL ARTS</h1>
            </div>
            <div
                class="items-center border-[1px] border-[#3D37F1] p-4 text-center font-dmsans text-[32px] font-[700] shadow-xl">
                <img src="{{ asset('assets/img/Racquetball.png') }}" class="mx-auto" alt="">
                <h1 class="mt-4">SQUASH</h1>
            </div>
            <div
                class="shadowlshadow-lgd font-[70xlshadow-xl items-center border-[1px] border-[#3D37F1] p-4 text-center font-dmsans text-[32px]">
                <img src="{{ asset('assets/img/soccer.png') }}" class="mx-auto" alt="">
                <h1 class="mt-4">FUTSAL</h1>
            </div>
            <div
                class="shadowlshadow-lgd font-[70xlshadow-xl items-center border-[1px] border-[#3D37F1] p-4 text-center font-dmsans text-[32px]">
                <img src="{{ asset('assets/img/Rugby.png') }}" class="mx-auto" alt="">
                <h1 class="mt-4">RUGBY</h1>
            </div>
            <div
                class="shadowlshadow-lgd font-[70xlshadow-xl items-center border-[1px] border-[#3D37F1] p-4 text-center font-dmsans text-[32px]">
                <img src="{{ asset('assets/img/tenis.png') }}" class="mx-auto" alt="">
                <h1 class="mt-4">BASEBALL</h1>
            </div>
            <div
                class="shadowlshadow-lgd font-[70xlshadow-xl items-center border-[1px] border-[#3D37F1] p-4 text-center font-dmsans text-[32px]">
                <img src="{{ asset('assets/img/Volleyball.png') }}" class="mx-auto" alt="">
                <h1 class="mt-4">VOLLEYBALL</h1>
            </div>
            <div
                class="shadowlshadow-lgd font-[70xlshadow-xl items-center border-[1px] border-[#3D37F1] p-4 text-center font-dmsans text-[32px]">
                <img src="{{ asset('assets/img/Swimmer.png') }}" class="mx-auto" alt="">
                <h1 class="mt-4">SWIMMING</h1>
            </div>
            <div
                class="shadowlshadow-lgd font-[70xlshadow-xl items-center border-[1px] border-[#3D37F1] p-4 text-center font-dmsans text-[32px]">
                <img src="{{ asset('assets/img/Running.png') }}" class="mx-auto" alt="">
                <h1 class="mt-4">RUNNING</h1>
            </div>
        </div>
    </section>

</x-home.layout>
