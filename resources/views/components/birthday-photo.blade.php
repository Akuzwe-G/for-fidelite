@props(['photo', 'eager' => false])
<figure {{ $attributes->class(['photo-card']) }}>
    <button type="button" class="photo-button" data-photo="{{ $photo['url'] }}" data-caption="{{ $photo['caption'] }}" data-rotate="{{ $photo['rotate'] ?? 0 }}" aria-label="Enlarge: {{ $photo['caption'] }}">
        <span class="photo-window {{ ($photo['rotate'] ?? 0) ? 'sideways' : '' }}">
            <img src="{{ $photo['url'] }}" alt="{{ $photo['caption'] }}" loading="{{ $eager ? 'eager' : 'lazy' }}" decoding="async" @if($eager) fetchpriority="high" @endif style="--photo-rotation: {{ $photo['rotate'] ?? 0 }}deg">
        </span>
    </button>
    <figcaption>{{ $photo['caption'] }}</figcaption>
</figure>
