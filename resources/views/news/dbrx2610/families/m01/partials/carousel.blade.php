<div class="ref-carousel ref-carousel--{{ $carouselKey }}" data-feature-group>
    <header class="ref-carousel-heading">
        <h2>{{ $carouselTitle }}</h2>
    </header>
    <div class="ref-carousel-viewport" data-slider-viewport>
        <div class="ref-cards ref-carousel-track" data-slider-track>
            @foreach($carouselPosts as $post)
                <article data-news-slide>
                    <a href="{{ $newsUrl($post) }}" draggable="false"><img src="{{ $imageUrl($post) }}" alt="" loading="lazy" draggable="false"><h3>{{ $post['PostTitle'] ?? '' }}</h3></a>
                    <time>{{ $dateText($post) }}</time>
                </article>
            @endforeach
        </div>
    </div>
</div>
