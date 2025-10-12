<!-- When there is no desire, all things are at peace. - Laozi -->
@props(["url", "active" => false])

<a href="{{ $url }}" @class(["dock-active border border-accent" => $active])>
    {{ $slot }}
</a>