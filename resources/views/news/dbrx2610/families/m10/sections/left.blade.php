@php
    $heroPosts = $m10Posts('hero', 'hero', 5);
    $listA = $m10Posts('news-list', 'feed', 10, 0);
    $listB = $m10Posts('news-list-2', 'feed', 10, 10);
@endphp
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'hero', 'class' => 'm10-hero', 'kind' => 'news', 'order' => '100', 'name' => '헤드라인 슬라이드', 'limit' => '5', 'publishedSections' => $publishedSections])
    @component('front.dabory.pro.news.dbrx2610.families.m10.partials.content', ['sectionKey' => 'hero', 'publishedSections' => $publishedSections])
    <div class="m10-slider" data-m10-slider data-per-view="1" data-autoplay-ms="4500">
        <div class="m10-slider__viewport">
            <div class="m10-slider__track">
                @foreach($heroPosts as $post)
                    <article class="m10-slider__slide">
                        <a href="{{ $newsUrl($post) }}">
                            <img src="{{ $imageUrl($post) }}" alt="{{ $post['PostTitle'] ?? '' }}" @if(! $loop->first) loading="lazy" @endif>
                            <h3 class="m10-slider__caption">{{ $post['PostTitle'] ?? '' }}</h3>
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
        <button type="button" class="m10-slider__arrow m10-slider__arrow--prev" data-m10-slider-prev aria-label="이전 기사"></button>
        <button type="button" class="m10-slider__arrow m10-slider__arrow--next" data-m10-slider-next aria-label="다음 기사"></button>
    </div>
    @endcomponent
@endcomponent

@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'left-ad-1', 'class' => 'm10-ad m10-ad--left' . $m10BannerClass('left-ad-1'), 'tag' => 'div', 'kind' => 'widget', 'order' => '110', 'name' => '좌측 상단 배너', 'limit' => '1', 'publishedSections' => $publishedSections])
    @include('front.dabory.pro.news.dbrx2610.families.m10.partials.widget', ['sectionKey' => 'left-ad-1', 'showTitle' => false])
@endcomponent

@foreach([['key' => 'news-list', 'name' => '주요뉴스', 'order' => '120', 'posts' => $listA], ['key' => 'news-list-2', 'name' => '주요뉴스 2', 'order' => '140', 'posts' => $listB]] as $block)
    @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => $block['key'], 'class' => 'm10-list', 'kind' => 'news', 'order' => $block['order'], 'name' => $block['name'], 'limit' => '10', 'publishedSections' => $publishedSections])
        @component('front.dabory.pro.news.dbrx2610.families.m10.partials.content', ['sectionKey' => $block['key'], 'publishedSections' => $publishedSections])
        @foreach($block['posts'] as $post)
            <dl class="m10-list__item">
                <dt><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] ?? '' }}</a></dt>
                <dd>
                    <a class="m10-list__thumb" href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="" loading="lazy"></a>
                    <p><a href="{{ $newsUrl($post) }}">{{ $post['PostExcerpt'] ?? '' }}</a></p>
                </dd>
            </dl>
        @endforeach
        @endcomponent
    @endcomponent
    @if($loop->first)
        @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'left-ad-2', 'class' => 'm10-ad m10-ad--left' . $m10BannerClass('left-ad-2'), 'tag' => 'div', 'kind' => 'widget', 'order' => '130', 'name' => '좌측 중단 배너', 'limit' => '1', 'publishedSections' => $publishedSections])
            @include('front.dabory.pro.news.dbrx2610.families.m10.partials.widget', ['sectionKey' => 'left-ad-2', 'showTitle' => false])
        @endcomponent
    @endif
@endforeach
