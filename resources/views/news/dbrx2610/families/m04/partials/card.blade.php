<article class="m04-card{{ !empty($overlay) ? ' m04-card--overlay' : '' }}">
    <a href="{{ $newsUrl($post) }}">
        <figure><img src="{{ $imageUrl($post) }}" alt="" loading="{{ !empty($eager) ? 'eager' : 'lazy' }}" @if(!empty($eager)) fetchpriority="high" @endif></figure>
        <div class="m04-card__copy">
            <h3>{{ $post['PostTitle'] ?? '' }}</h3>
            @if(!empty($excerpt))<p>{{ strip_tags($post['PostExcerpt'] ?? '') }}</p>@endif
        </div>
    </a>
</article>
