@php
    $breakingPosts = $m02Posts('breaking', 'feed', 8);
    $heroPosts = $m02Posts('hero', 'hero', 5);
    $latestPosts = $m02Posts('latest-news', 'headlines', 6, 1);
    $rankPosts = $m02Posts('most-viewed', 'features', 5, 2);
@endphp
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'breaking', 'class' => 'm21-breaking', 'kind' => 'news', 'order' => '100', 'name' => '최신기사', 'limit' => '8', 'publishedSections' => $publishedSections])
    <div class="m21-width m21-breaking__inner" data-m21-ticker data-interval-ms="4000">
        <h2 class="m21-breaking__title">[{{ $m02Title('breaking', '최신기사') }}]</h2>
        <div class="m21-breaking__track">
            @foreach($breakingPosts as $post)
                <a class="m21-breaking__item{{ $loop->first ? ' is-active' : '' }}" href="{{ $newsUrl($post) }}" data-m21-ticker-item>{{ $post['PostTitle'] ?? '' }}</a>
            @endforeach
        </div>
        <div class="m21-breaking__arrows">
            <button type="button" class="m21-breaking__arrow m21-breaking__arrow--prev" data-m21-ticker-prev aria-label="이전 기사"></button>
            <button type="button" class="m21-breaking__arrow m21-breaking__arrow--next" data-m21-ticker-next aria-label="다음 기사"></button>
        </div>
    </div>
@endcomponent

<div class="ref02-top-background"><div class="m21-width m21-top">
    <div class="m21-top__lead">
        @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'hero', 'class' => 'm21-hero', 'kind' => 'news', 'order' => '110', 'name' => '헤드라인', 'limit' => '5', 'publishedSections' => $publishedSections])
            <div class="m21-hero__grid">
                @foreach($heroPosts as $post)
                    <article class="m21-hero__item{{ $loop->first ? ' m21-hero__item--lead' : '' }}">
                        <a class="m21-thumb" href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="{{ $post['PostTitle'] ?? '' }}" @if(! $loop->first) loading="lazy" @endif></a>
                        <a class="m21-hero__copy" href="{{ $newsUrl($post) }}">
                            <h3 class="m21-clamp-2">{{ $post['PostTitle'] ?? '' }}</h3>
                            @if($loop->first && ! empty($post['PostExcerpt']))<p class="m21-clamp-2">{{ $post['PostExcerpt'] }}</p>@endif
                            @if($loop->first)<time>{{ $dateText($post) }}</time>@endif
                        </a>
                    </article>
                @endforeach
            </div>
        @endcomponent
    </div>
    <div class="m21-top__rail">
        @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'latest-news', 'class' => 'm21-latest', 'kind' => 'news', 'order' => '120', 'name' => '최신뉴스', 'limit' => '6', 'publishedSections' => $publishedSections])
            <h2 class="m21-title"><a href="{{ $m02MoreUrl('latest-news') }}">{{ $m02Title('latest-news', '최신뉴스') }} {!! $m02Icon['chevron'] !!}</a></h2>
            <div class="m21-slider" data-m21-slider data-per-view="1" data-autoplay-ms="4400" data-dots>
                <div class="m21-slider__viewport">
                    <div class="m21-slider__track">
                        @foreach($latestPosts as $post)
                            <article class="m21-slider__slide m21-latest__item">
                                <a class="m21-thumb" href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="" loading="lazy"></a>
                                <h3 class="m21-clamp-2"><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] ?? '' }}</a></h3>
                            </article>
                        @endforeach
                    </div>
                </div>
                <div class="m21-slider__dots" data-m21-slider-dots></div>
            </div>
        @endcomponent
        @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'most-viewed', 'class' => 'm21-rank', 'kind' => 'news', 'order' => '130', 'name' => '많이 본 뉴스', 'limit' => '5', 'publishedSections' => $publishedSections])
            <h2 class="m21-title">{{ $m02Title('most-viewed', '많이 본 뉴스') }}</h2>
            <ol class="m21-rank__list">
                @foreach($rankPosts as $post)
                    <li><em>{{ $loop->iteration }}</em><h3 class="m21-clamp-2"><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] ?? '' }}</a></h3></li>
                @endforeach
            </ol>
        @endcomponent
    </div>
</div>

</div>
