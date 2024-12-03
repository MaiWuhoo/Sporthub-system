@props(['active' => false])
<a {{ $attributes }} class="{{ $active ? '' : 'ml-2 nav-item'}} flex items-center py-4 pl-6" aria-current="{{ $active ? 'page' : false }}">
    @if ($active)
        <span>></span>
    @endif
    {{ $slot }}
</a>