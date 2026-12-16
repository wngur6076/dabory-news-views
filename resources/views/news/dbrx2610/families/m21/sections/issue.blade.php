@php
    $issuePosts = $m21Posts('issue', 'topics', 8);
    $opinionPosts = $m21Posts('opinion', 'opinion', 5);
    $specialPosts = $m21Posts('special', 'exclusive', 2);
    $columnPosts = $m21Posts('column', 'interviews', 4);
    $videoPosts = $m21Posts('video-news', 'photos', 5, 3);
@endphp
<div class="m21-width m21-issue">
    <div class="m21-issue__main">
        @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'issue', 'class' => 'm21-issues', 'kind' => 'news', 'order' => '200', 'name' => '주요 이슈', 'limit' => '8', 'publishedSections' => $publishedSections])
            <h2 class="m21-title"><a href="{{ $m21MoreUrl }}">{{ $m21Title('issue', '주요 이슈') }} {!! $m21Icon['chevron'] !!}</a></h2>
            <div class="m21-issues__grid">
                @foreach([$issuePosts->take(2), $issuePosts->slice(2)] as $issueColumn)
                    <div class="{{ $loop->first ? 'm21-issues__cards' : 'm21-issues__list' }}">
                        @foreach($issueColumn as $post)
                            <article class="m21-issues__item">
                                <a class="m21-thumb" href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="" loading="lazy"></a>
                                <div class="m21-issues__copy">
                                    <h3 class="{{ $loop->parent->first ? 'm21-clamp-2' : 'm21-clamp-1' }}"><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] ?? '' }}</a></h3>
                                    @if(! empty($post['PostExcerpt']))<p class="{{ $loop->parent->first ? 'm21-clamp-4' : 'm21-clamp-2' }}">{{ $post['PostExcerpt'] }}</p>@endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endforeach
            </div>
        @endcomponent
    </div>
    <div class="m21-issue__rail">
        @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'opinion', 'class' => 'm21-opinion', 'kind' => 'news', 'order' => '210', 'name' => '오피니언', 'limit' => '5', 'publishedSections' => $publishedSections])
            <h2 class="m21-title"><a href="{{ $m21MoreUrl }}">{{ $m21Title('opinion', '오피니언') }} {!! $m21Icon['chevron'] !!}</a></h2>
            @foreach($opinionPosts as $post)
                <article class="m21-opinion__item">
                    <div class="m21-opinion__copy">
                        @if(! empty($post['Category']))<small>{{ $post['Category'] }}</small>@endif
                        <h3 class="m21-clamp-2"><a href="{{ $newsUrl($post) }}">{!! $m21Icon['quote'] !!} {{ $post['PostTitle'] ?? '' }}</a></h3>
                    </div>
                    <a class="m21-thumb m21-opinion__thumb" href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="" loading="lazy"></a>
                </article>
            @endforeach
        @endcomponent
        @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'opinion-ad', 'class' => 'm21-ad m21-ad--rail', 'tag' => 'div', 'kind' => 'widget', 'order' => '220', 'name' => '오피니언 하단 배너', 'limit' => '1', 'publishedSections' => $publishedSections])
            @include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => 'opinion-ad', 'showTitle' => false])
        @endcomponent

    </div>
</div>

@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'wide-ad', 'class' => 'm21-width m21-ad m21-ad--wide', 'tag' => 'div', 'kind' => 'widget', 'order' => '300', 'name' => '가로 배너', 'limit' => '1', 'publishedSections' => $publishedSections])
    @include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => 'wide-ad', 'showTitle' => false])
@endcomponent

<div class="m21-width m21-feature">
    <div class="m21-feature__main">
        @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'special', 'class' => 'm21-special', 'kind' => 'news', 'order' => '310', 'name' => '기획특집', 'limit' => '2', 'publishedSections' => $publishedSections])
            <h2 class="m21-title"><a href="{{ $m21MoreUrl }}">{{ $m21Title('special', '기획특집') }} {!! $m21Icon['chevron'] !!}</a></h2>
            @foreach($specialPosts as $post)
                <article class="m21-special__item">
                    <a class="m21-thumb" href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="" loading="lazy"></a>
                    <div class="m21-special__copy">
                        <h3 class="m21-clamp-2"><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] ?? '' }}</a></h3>
                        @if(! empty($post['PostExcerpt']))<p class="m21-clamp-4">{{ $post['PostExcerpt'] }}</p>@endif
                    </div>
                </article>
            @endforeach
        @endcomponent
    </div>
    <div class="m21-feature__rail">
        @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'column', 'class' => 'm21-column', 'kind' => 'news', 'order' => '320', 'name' => '연재/칼럼', 'limit' => '4', 'publishedSections' => $publishedSections])
            <h2 class="m21-title"><a href="{{ $m21MoreUrl }}">{{ $m21Title('column', '연재/칼럼') }} {!! $m21Icon['chevron'] !!}</a></h2>
            @foreach($columnPosts as $post)
                <article class="m21-row m21-row--thumb-left">
                    <a class="m21-thumb" href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="" loading="lazy"></a>
                    <h3 class="m21-clamp-3"><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] ?? '' }}</a></h3>
                </article>
            @endforeach
        @endcomponent
    </div>
</div>

@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'video-news', 'class' => 'm21-width m21-video', 'kind' => 'news', 'order' => '330', 'name' => '영상뉴스', 'limit' => '5', 'publishedSections' => $publishedSections])
    <h2 class="m21-title"><a href="{{ $m21MoreUrl }}">{{ $m21Title('video-news', '영상뉴스') }} {!! $m21Icon['chevron'] !!}</a></h2>
    <div class="m21-video__grid">
        @foreach($videoPosts as $post)
            <article class="m21-video__item{{ $loop->first ? ' m21-video__item--lead' : '' }}">
                <a class="m21-thumb" href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="" loading="lazy"></a>
                <a class="m21-video__copy" href="{{ $newsUrl($post) }}"><h3 class="m21-clamp-2">{{ $post['PostTitle'] ?? '' }}</h3>{!! $m21Icon['play'] !!}</a>
            </article>
        @endforeach
    </div>
@endcomponent
