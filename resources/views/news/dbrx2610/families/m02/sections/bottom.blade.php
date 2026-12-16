@php
    $summaryBlocks = [
        ['key' => 'summary-1', 'name' => '경제', 'slot' => 'headlines', 'order' => '500', 'skip' => 0],
        ['key' => 'summary-2', 'name' => '사회', 'slot' => 'features', 'order' => '510', 'skip' => 1],
        ['key' => 'summary-3', 'name' => '정책', 'slot' => 'feed', 'order' => '520', 'skip' => 2],
        ['key' => 'summary-4', 'name' => '전국', 'slot' => 'topics', 'order' => '530', 'skip' => 3],
    ];
    $notebookPosts = $m02Posts('notebook', 'interviews', 4, 1);
@endphp
<div class="m21-width m21-bottom">
    <div class="m21-bottom__main">
        @if(! $publishedSections->has('summary-heading') || $publishedSections->visible('summary-heading'))
            <h2 class="m21-title" data-news-section="summary-heading" data-news-kind="common" data-news-settings="heading" data-news-order="490" data-news-name="뉴스종합" data-news-limit="1">{{ $m02Title('summary-heading', '뉴스종합') }}</h2>
        @endif
        <div class="m21-bottom__grid">
            @foreach($summaryBlocks as $block)
                @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => $block['key'], 'class' => 'm21-summary', 'kind' => 'news', 'order' => $block['order'], 'name' => $block['name'], 'limit' => '4', 'publishedSections' => $publishedSections])
                    <h3 class="m21-summary__title">{{ $m02Title($block['key'], $block['name']) }}<a href="{{ $m02MoreUrl($block['key']) }}">더보기 {!! $m02Icon['chevron'] !!}</a></h3>
                    @foreach($m02Posts($block['key'], $block['slot'], 4, $block['skip']) as $post)
                        @if($loop->first)
                            <article class="m21-summary__lead">
                                <a class="m21-thumb" href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="" loading="lazy"></a>
                                <h4 class="m21-clamp-2"><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] ?? '' }}</a></h4>
                            </article>
                        @else
                            <article class="m21-row">
                                <h4 class="m21-clamp-2"><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] ?? '' }}</a></h4>
                                <a class="m21-thumb" href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="" loading="lazy"></a>
                            </article>
                        @endif
                    @endforeach
                @endcomponent
            @endforeach
        </div>
    </div>
    <div class="m21-bottom__rail">
        @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'bottom-ad', 'class' => 'm21-ad m21-ad--stack', 'tag' => 'div', 'kind' => 'widget', 'order' => '540', 'name' => '우측 배너 묶음', 'limit' => '5', 'publishedSections' => $publishedSections])
            @include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => 'bottom-ad', 'showTitle' => false, 'preferMediaImage' => true])
        @endcomponent
        @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'notebook', 'class' => 'm21-notebook', 'kind' => 'news', 'order' => '550', 'name' => '기자수첩', 'limit' => '4', 'publishedSections' => $publishedSections])
            <h2 class="m21-title"><a href="{{ $m02MoreUrl('notebook') }}">{{ $m02Title('notebook', '기자수첩') }} {!! $m02Icon['chevron'] !!}</a></h2>
            @foreach($notebookPosts as $post)
                <article class="m21-row m21-row--thumb-left">
                    <a class="m21-thumb" href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="" loading="lazy"></a>
                    <h3 class="m21-clamp-3"><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] ?? '' }}</a></h3>
                </article>
            @endforeach
        @endcomponent
    </div>
</div>
