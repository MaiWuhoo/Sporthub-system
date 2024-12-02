<x-home.head><x-slot:title>{{ $title }}</x-slot:title></x-home.head>
<div class="min-h-[100vh] flex flex-col border">
    {{ $slot }}
</div>
<x-home.foot></x-home.foot>
