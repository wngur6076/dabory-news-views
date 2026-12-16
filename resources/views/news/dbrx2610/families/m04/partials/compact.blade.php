<article class="m04-compact">
    <a href="{{ $newsUrl($post) }}">
        <figure><img src="{{ $imageUrl($post) }}" alt="" loading="lazy"></figure>
        <div><h3>{{ $post['PostTitle'] ?? '' }}</h3>@if(!empty($excerpt))<p>{{ strip_tags($post['PostExcerpt'] ?? '') }}</p>@endif</div>
    </a>
</article>
