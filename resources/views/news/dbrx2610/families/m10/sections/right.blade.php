@php
    $topPosts = $m10Posts('top-news', 'headlines', 2, 0);
    $hotPosts = $m10Posts('hot-news', 'features', 5, 0);
    $photoPosts = $m10Posts('photo-video', 'photos', 9, 0);
    [$videoPosts, $stillPosts] = $photoPosts->partition(function ($post) { return ! empty($post['IsVideo']); });
    $plusPosts = $m10Posts('news-plus', 'topics', 4, 0);
    $localPosts = $m10Posts('local-news', 'feed', 3, 3);
    $eduPosts = $m10Posts('education', 'feed', 3, 6);
    $circlePosts = $m10Posts('news-circle', 'opinion', 4, 0);
    $starPosts = $m10Posts('entertainment', 'interviews', 2, 0);
    $sportsPosts = $m10Posts('sports', 'exclusive', 4, 0);
    $cardPosts = $m10Posts('card-news', 'photos', 6, 2);
    $m10Head = function (string $key, string $name) use ($m10Title, $m10MoreUrl) {
        $url = $m10MoreUrl($key);
        $all = substr($url, -12) === 'category=all';
        $title = e($m10Title($key, $name));
        $more = in_array($key, ['photo-video', 'card-news'], true) ? ''
            : '<a class="m10-title__more" href="' . e($url) . '" aria-label="' . ($all ? '전체기사 더보기' : $title . ' 더보기') . '" title="' . ($all ? '전체기사' : $title) . '">+</a>';
        return '<div class="m10-title"><h2><a href="' . e($url) . '">' . $title . '</a></h2>' . $more . '</div>';
    };
@endphp
<div class="m10-top">
    <div class="m10-top__headlines">
        @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'top-news', 'class' => 'm10-topnews', 'kind' => 'news', 'order' => '200', 'name' => '탑뉴스', 'limit' => '2', 'publishedSections' => $publishedSections])
            @component('front.dabory.pro.news.dbrx2610.families.m10.partials.content', ['sectionKey' => 'top-news', 'publishedSections' => $publishedSections])
            @foreach($topPosts as $post)
                <article class="m10-topnews__item">
                    <a href="{{ $newsUrl($post) }}">
                        <img src="{{ $imageUrl($post) }}" alt="" loading="lazy">
                        <h3><span class="m10-title-text">{{ $post['PostTitle'] ?? '' }}</span></h3>
                    </a>
                </article>
            @endforeach
            @endcomponent
        @endcomponent
    </div>
    @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'hot-news', 'class' => 'm10-hot', 'kind' => 'news', 'order' => '210', 'name' => '오늘의 핫 뉴스', 'limit' => '5', 'publishedSections' => $publishedSections])
        @component('front.dabory.pro.news.dbrx2610.families.m10.partials.content', ['sectionKey' => 'hot-news', 'publishedSections' => $publishedSections])
        <h2 class="m10-hot__title">{{ $m10Title('hot-news', '오늘의 핫 뉴스') }}</h2>
        <ol>
            @foreach($hotPosts as $post)
                <li><em>{{ $loop->iteration }}</em><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] ?? '' }}</a></li>
            @endforeach
        </ol>
        @endcomponent
    @endcomponent
</div>

@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'right-ad-1', 'class' => 'm10-ad m10-ad--right' . $m10BannerClass('right-ad-1'), 'tag' => 'div', 'kind' => 'widget', 'order' => '220', 'name' => '우측 상단 배너', 'limit' => '1', 'publishedSections' => $publishedSections])
    @include('front.dabory.pro.news.dbrx2610.families.m10.partials.widget', ['sectionKey' => 'right-ad-1', 'showTitle' => false])
@endcomponent

@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'photo-video', 'class' => 'm10-photo', 'kind' => 'news', 'order' => '230', 'name' => '포토&영상', 'limit' => '9', 'publishedSections' => $publishedSections])
    @component('front.dabory.pro.news.dbrx2610.families.m10.partials.content', ['sectionKey' => 'photo-video', 'publishedSections' => $publishedSections])
    {!! $m10Head('photo-video', '포토&영상') !!}
    <div class="m10-photo__box">
        @if($stillPosts->isNotEmpty())
        <div class="m10-slider m10-slider--photo" data-m10-slider data-per-view="1" data-autoplay-ms="5200">
            <div class="m10-slider__viewport">
                <div class="m10-slider__track">
                    @foreach($stillPosts as $post)
                        <article class="m10-slider__slide">
                            <a href="{{ $newsUrl($post) }}">
                                <img src="{{ $imageUrl($post) }}" alt="{{ $post['PostTitle'] ?? '' }}" loading="lazy">
                                <h3 class="m10-slider__caption">{{ $post['PostTitle'] ?? '' }}</h3>
                            </a>
                        </article>
                    @endforeach
                </div>
            </div>
            <button type="button" class="m10-slider__arrow m10-slider__arrow--prev" data-m10-slider-prev aria-label="이전"></button>
            <button type="button" class="m10-slider__arrow m10-slider__arrow--next" data-m10-slider-next aria-label="다음"></button>
        </div>
        @endif
        @if($videoPosts->isNotEmpty())
        <div class="m10-slider m10-slider--video" data-m10-slider data-per-view="{{ min(2, $videoPosts->count()) }}" data-autoplay-ms="0">
            <div class="m10-slider__viewport">
                <div class="m10-slider__track">
                    @foreach($videoPosts as $post)
                        <article class="m10-slider__slide">
                            <a href="{{ $newsUrl($post) }}">
                                <img src="{{ $imageUrl($post) }}" alt="" loading="lazy">
                                <span class="m10-photo__play" aria-hidden="true"></span>
                                <h3 class="m10-slider__caption">{{ $post['PostTitle'] ?? '' }}</h3>
                            </a>
                        </article>
                    @endforeach
                </div>
            </div>
            <button type="button" class="m10-slider__arrow m10-slider__arrow--prev" data-m10-slider-prev aria-label="이전"></button>
            <button type="button" class="m10-slider__arrow m10-slider__arrow--next" data-m10-slider-next aria-label="다음"></button>
        </div>
        @endif
    </div>
    @endcomponent
@endcomponent

@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'right-ad-2', 'class' => 'm10-ad m10-ad--right' . $m10BannerClass('right-ad-2'), 'tag' => 'div', 'kind' => 'widget', 'order' => '240', 'name' => '우측 중단 배너 1', 'limit' => '1', 'publishedSections' => $publishedSections])
    @include('front.dabory.pro.news.dbrx2610.families.m10.partials.widget', ['sectionKey' => 'right-ad-2', 'showTitle' => false])
@endcomponent

@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'news-plus', 'class' => 'm10-plus', 'kind' => 'news', 'order' => '250', 'name' => '뉴스', 'limit' => '4', 'publishedSections' => $publishedSections])
    @component('front.dabory.pro.news.dbrx2610.families.m10.partials.content', ['sectionKey' => 'news-plus', 'publishedSections' => $publishedSections])
    {!! $m10Head('news-plus', '뉴스') !!}
    <div class="m10-plus__body">
        @foreach($plusPosts->take(1) as $post)
            <article class="m10-plus__lead">
                <a href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="" loading="lazy"><h3><span class="m10-title-text">{{ $post['PostTitle'] ?? '' }}</span></h3></a>
            </article>
        @endforeach
        <ul class="m10-plus__rows">
            @foreach($plusPosts->slice(1) as $post)
                <li>
                    <a class="m10-plus__thumb" href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="" loading="lazy"></a>
                    <a class="m10-plus__text" href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] ?? '' }}</a>
                </li>
            @endforeach
        </ul>
    </div>
    @endcomponent
@endcomponent

@foreach([['key' => 'local-news', 'name' => '지역뉴스', 'order' => '260', 'posts' => $localPosts], ['key' => 'education', 'name' => '교육', 'order' => '270', 'posts' => $eduPosts]] as $block)
    @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => $block['key'], 'class' => 'm10-thumbs', 'kind' => 'news', 'order' => $block['order'], 'name' => $block['name'], 'limit' => '3', 'publishedSections' => $publishedSections])
        @component('front.dabory.pro.news.dbrx2610.families.m10.partials.content', ['sectionKey' => $block['key'], 'publishedSections' => $publishedSections])
        {!! $m10Head($block['key'], $block['name']) !!}
        <div class="m10-thumbs__grid">
            @foreach($block['posts'] as $post)
                <article class="m10-thumbs__item">
                    <a href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="" loading="lazy"><h3><span class="m10-title-text">{{ $post['PostTitle'] ?? '' }}</span></h3></a>
                </article>
            @endforeach
        </div>
        @endcomponent
    @endcomponent
@endforeach

@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'right-ad-3', 'class' => 'm10-ad m10-ad--right' . $m10BannerClass('right-ad-3'), 'tag' => 'div', 'kind' => 'widget', 'order' => '280', 'name' => '우측 중단 배너 2', 'limit' => '1', 'publishedSections' => $publishedSections])
    @include('front.dabory.pro.news.dbrx2610.families.m10.partials.widget', ['sectionKey' => 'right-ad-3', 'showTitle' => false])
@endcomponent

<div class="m10-split">
    <div class="m10-split__narrow">
        @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'news-circle', 'class' => 'm10-circle', 'kind' => 'news', 'order' => '300', 'name' => '뉴스', 'limit' => '4', 'publishedSections' => $publishedSections])
            @component('front.dabory.pro.news.dbrx2610.families.m10.partials.content', ['sectionKey' => 'news-circle', 'publishedSections' => $publishedSections])
            {!! $m10Head('news-circle', '뉴스') !!}
            @foreach($circlePosts as $post)
                <article class="m10-circle__item">
                    <a class="m10-circle__thumb" href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="" loading="lazy"></a>
                    <h3><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] ?? '' }}</a></h3>
                </article>
            @endforeach
            @endcomponent
        @endcomponent
        @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'entertainment', 'class' => 'm10-star', 'kind' => 'news', 'order' => '310', 'name' => '연예', 'limit' => '2', 'publishedSections' => $publishedSections])
            @component('front.dabory.pro.news.dbrx2610.families.m10.partials.content', ['sectionKey' => 'entertainment', 'publishedSections' => $publishedSections])
            {!! $m10Head('entertainment', '연예') !!}
            @foreach($starPosts as $post)
                <article class="m10-star__item">
                    <a href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="" loading="lazy"><h3><span class="m10-title-text">{{ $post['PostTitle'] ?? '' }}</span></h3></a>
                </article>
            @endforeach
            @endcomponent
        @endcomponent

        @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'right-ad-5', 'class' => 'm10-ads m10-ad' . $m10BannerClass('right-ad-5'), 'tag' => 'div', 'kind' => 'widget', 'order' => '910', 'name' => '우측 좁은 열 하단 배너', 'limit' => '1', 'publishedSections' => $publishedSections])
            @include('front.dabory.pro.news.dbrx2610.families.m10.partials.widget', ['sectionKey' => 'right-ad-5', 'showTitle' => false])
        @endcomponent

    </div>
    <div class="m10-split__wide">
        @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'sports', 'class' => 'm10-sports', 'kind' => 'news', 'order' => '320', 'name' => '스포츠', 'limit' => '4', 'publishedSections' => $publishedSections])
            @component('front.dabory.pro.news.dbrx2610.families.m10.partials.content', ['sectionKey' => 'sports', 'publishedSections' => $publishedSections])
            {!! $m10Head('sports', '스포츠') !!}
            @foreach($sportsPosts->take(1) as $post)
                <article class="m10-sports__lead">
                    <a href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="" loading="lazy"><h3><span class="m10-title-text">{{ $post['PostTitle'] ?? '' }}</span></h3></a>
                </article>
            @endforeach
            <ul class="m10-sports__rows">
                @foreach($sportsPosts->slice(1) as $post)
                    <li><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] ?? '' }}</a>@if(! empty($post['PostExcerpt'])){{--<span>{{ $post['PostExcerpt'] }}</span>--}}@endif</li>
                @endforeach
            </ul>
            @endcomponent
        @endcomponent
        @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'right-ad-4', 'class' => 'm10-ad m10-ad--right' . $m10BannerClass('right-ad-4'), 'tag' => 'div', 'kind' => 'widget', 'order' => '330', 'name' => '우측 하단 배너', 'limit' => '1', 'publishedSections' => $publishedSections])
            @include('front.dabory.pro.news.dbrx2610.families.m10.partials.widget', ['sectionKey' => 'right-ad-4', 'showTitle' => false])
        @endcomponent
        @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'card-news', 'class' => 'm10-card', 'kind' => 'news', 'order' => '340', 'name' => '카드뉴스', 'limit' => '4', 'publishedSections' => $publishedSections])
            @component('front.dabory.pro.news.dbrx2610.families.m10.partials.content', ['sectionKey' => 'card-news', 'publishedSections' => $publishedSections])
            {!! $m10Head('card-news', '카드뉴스') !!}
            <div class="m10-slider m10-slider--card" data-m10-slider data-per-view="1" data-autoplay-ms="4800">
                <div class="m10-slider__viewport">
                    <div class="m10-slider__track">
                        @foreach($cardPosts as $post)
                            <article class="m10-slider__slide"><a href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="{{ $post['PostTitle'] ?? '' }}" loading="lazy"></a></article>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="m10-card__thumbs">
                @foreach($cardPosts as $post)
                    <a href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="{{ $post['PostTitle'] ?? '' }}" loading="lazy"></a>
                @endforeach
            </div>
            @endcomponent
        @endcomponent

        @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'right-ad-6', 'class' => 'm10-ads m10-ad' . $m10BannerClass('right-ad-6'), 'tag' => 'div', 'kind' => 'widget', 'order' => '920', 'name' => '우측 넓은 열 하단 배너 모음', 'limit' => '4', 'publishedSections' => $publishedSections])
            @include('front.dabory.pro.news.dbrx2610.families.m10.partials.widget', ['sectionKey' => 'right-ad-6', 'showTitle' => false])
        @endcomponent

    </div>
</div>
