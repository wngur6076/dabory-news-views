@php
    $regionalPosts = $m21Posts('regional', 'feed', 18, 2);
    $regionalTabs = $regionalPosts->pluck('Category')->map(function ($category) {
        return trim((string)$category);
    })->filter()->unique()->take(6)->values();
    $photoPosts = $m21Posts('photo-news', 'photos', 5);
@endphp
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'banner-strip', 'class' => 'm21-width m21-ad m21-banner-strip', 'tag' => 'div', 'kind' => 'widget', 'order' => '400', 'name' => '배너 슬라이드', 'limit' => '8', 'publishedSections' => $publishedSections])
    <div class="m21-slider" data-m21-slider data-per-view="4" data-autoplay-ms="3500">
        <div class="m21-slider__viewport">
            <div class="m21-slider__track">
                @foreach($publishedSections->posts('banner-strip') as $banner)
                    <div class="m21-slider__slide m21-banner-strip__item">
                        @if(($banner['Url'] ?? '') !== '')<a href="{{ $banner['Url'] }}">@endif
                            @if(($banner['ImageUrl'] ?? '') !== '')<img src="{{ $banner['ImageUrl'] }}" alt="" loading="lazy">@endif
                        @if(($banner['Url'] ?? '') !== '')</a>@endif
                    </div>
                @endforeach
            </div>
        </div>
        <button type="button" class="m21-slider__arrow m21-slider__arrow--prev" data-m21-slider-prev aria-label="이전 배너"></button>
        <button type="button" class="m21-slider__arrow m21-slider__arrow--next" data-m21-slider-next aria-label="다음 배너"></button>
    </div>
@endcomponent

@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'regional', 'class' => 'm21-width m21-regional', 'kind' => 'news', 'order' => '410', 'name' => '지역뉴스', 'limit' => '18', 'publishedSections' => $publishedSections])
    <h2 class="m21-title">{{ $m21Title('regional', '지역뉴스') }}</h2>
    <div class="m21-regional__tabs" role="tablist" data-m21-tabs data-limit="9">
        <button type="button" class="is-active" role="tab" aria-selected="true" data-m21-tab="">전체</button>
        @foreach($regionalTabs as $tab)
            <button type="button" role="tab" aria-selected="false" data-m21-tab="{{ $tab }}">{{ $tab }}</button>
        @endforeach
    </div>
    <div class="m21-regional__grid">
        @foreach($regionalPosts as $post)
            <article class="m21-row m21-regional__item" data-m21-tab-item="{{ trim((string)($post['Category'] ?? '')) }}" @if($loop->index >= 9) hidden @endif>
                <h3 class="m21-clamp-2"><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] ?? '' }}</a></h3>
                <a class="m21-thumb" href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="" loading="lazy"></a>
            </article>
        @endforeach
    </div>
    <a class="m21-regional__more" href="{{ $m21MoreUrl }}">전체보기</a>
@endcomponent

@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'photo-news', 'class' => 'm21-photo', 'kind' => 'news', 'order' => '420', 'name' => '포토뉴스', 'limit' => '5', 'publishedSections' => $publishedSections])
    <div class="m21-width">
        <h2 class="m21-title"><a href="{{ $m21MoreUrl }}">{{ $m21Title('photo-news', '포토뉴스') }} {!! $m21Icon['chevron'] !!}</a></h2>
        <div class="m21-slider" data-m21-slider data-per-view="2" data-autoplay-ms="5200" data-dots>
            <div class="m21-slider__viewport">
                <div class="m21-slider__track">
                    @foreach($photoPosts as $post)
                        <article class="m21-slider__slide m21-photo__item">
                            <a class="m21-thumb" href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="" loading="lazy"></a>
                            <a class="m21-photo__copy" href="{{ $newsUrl($post) }}"><h3 class="m21-clamp-1">{{ $post['PostTitle'] ?? '' }}</h3></a>
                        </article>
                    @endforeach
                </div>
            </div>
            <div class="m21-slider__dots" data-m21-slider-dots></div>
            <button type="button" class="m21-slider__arrow m21-slider__arrow--prev" data-m21-slider-prev aria-label="이전 포토뉴스"></button>
            <button type="button" class="m21-slider__arrow m21-slider__arrow--next" data-m21-slider-next aria-label="다음 포토뉴스"></button>
        </div>
    </div>
@endcomponent
