<article class="m03-compact{{ ! empty($roundImage) ? ' m03-compact--round' : '' }}{{ ! empty($textOnly) ? ' m03-compact--text' : '' }}">
    @if(empty($textOnly))
        <a class="m03-compact-image" href="{{ $newsUrl($compactPost) }}" tabindex="-1" aria-hidden="true">
            <img src="{{ $imageUrl($compactPost) }}" alt="" loading="lazy" decoding="async">
        </a>
    @endif
    <div class="m03-compact-copy">
        <h3><a href="{{ $newsUrl($compactPost) }}">{{ $compactPost['PostTitle'] ?? '' }}</a></h3>
        @if(! empty($showExcerpt) && ! empty($compactPost['PostExcerpt']))
            <p class="m03-card-excerpt">{{ Str::limit($compactPost['PostExcerpt'], 100) }}</p>
        @endif
    </div>
</article>
