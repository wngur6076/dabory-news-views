<article class="m03-card{{ ! empty($videoCard) ? ' m03-card--video' : '' }}">
    <a class="m03-card-image" href="{{ $newsUrl($cardPost) }}" tabindex="-1" aria-hidden="true">
        <img src="{{ $imageUrl($cardPost) }}" alt="" loading="lazy" decoding="async">
        @if(! empty($videoCard))
            <svg class="m03-play" viewBox="0 0 48 48" width="36" height="36" aria-hidden="true" style="position: absolute; right: 12px; bottom: 12px; pointer-events: none"><circle cx="24" cy="24" r="23" fill="rgba(0,0,0,.7)" stroke="#fff"/><path d="M19 14v20l16-10z" fill="#fff"/></svg>
        @endif
    </a>
    <h3 class="m03-card-title"><a href="{{ $newsUrl($cardPost) }}">{{ $cardPost['PostTitle'] ?? '' }}</a></h3>
    @if(! empty($showExcerpt) && ! empty($cardPost['PostExcerpt']))
        <p class="m03-card-excerpt">{{ Str::limit($cardPost['PostExcerpt'], 110) }}</p>
    @endif
</article>
