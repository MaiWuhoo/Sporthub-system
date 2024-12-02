<div class="mb-5">
    @if ($title)
        <header class="p-3 border border-gray-300 font-bold">
            {{ $title }}
        </header>
    @endif
    <section class="p-3 border {{ $title ? 'border-t-0' : '' }} border-gray-300 shadow-[0px_4px_10px_rgba(0,0,0,0.2)]">
        {{ $slot }}
    </section>
</div>
