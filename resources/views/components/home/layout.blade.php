<x-home.head><x-slot:title>{{ $title }}</x-slot:title></x-home.head>
<div class="min-h-[100vh] flex flex-col border">
    {{-- Header --}}
    <x-home.header></x-home.header>
    <div class="flex-1 pt-[78px]">
        {{ $slot }}
    </div>
    {{-- Footer --}}
    <x-home.footer></x-home.footer>
</div>


<x-home.foot></x-home.foot>
