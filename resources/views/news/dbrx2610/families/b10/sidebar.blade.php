@php
    $b10Pool = collect($pslaPosts)->concat($pslcPosts)->concat($pslbPosts)->filter(function ($post) {
        return is_array($post) && trim((string)($post['PostTitle'] ?? '')) !== '';
    })->unique('PostSlug')->values();
    $b10Photo = $publishedSections->posts('side-photo', collect($pslbPosts)->take(4))->values();
    $b10Hot = $publishedSections->posts('most-viewed', collect($pslaPosts)->take(10))->values();
    $b10News = $publishedSections->posts('side-news', $b10Pool->slice(0, 2))->values();
    $b10Star = $publishedSections->posts('side-star', $b10Pool->slice(2, 6))->values();
    $b10Sports = $publishedSections->posts('side-sports', $b10Pool->slice(8, 5))->values();
    $b10MoreUrl = route('list-webzine', ['category' => 'all']);
    $b10Head = function (string $key, string $name) use ($publishedSections, $b10MoreUrl) {
        return '<div class="b10-side__head"><h2>' . e($publishedSections->field($key, 'SectionName', $name)) . '</h2><a href="' . $b10MoreUrl . '">더보기</a></div>';
    };
@endphp
<aside class="b10-side" @if($publishedSections->configured()) data-published-sections @endif>
    @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'side-photo', 'class' => 'b10-photo', 'tag' => 'section', 'kind' => 'news', 'order' => '210', 'name' => '포토리뷰', 'limit' => '4', 'publishedSections' => $publishedSections])
        <h2 class="b10-photo__title">{{ $publishedSections->field('side-photo', 'SectionName', '포토리뷰') }}</h2>
        <div class="b10-photo__body">
            @foreach($b10Photo->take(1) as $sectionPost)
                <a class="b10-photo__lead" href="{{ $newsUrl($sectionPost) }}"><img src="{{ $imageUrl($sectionPost) }}" alt="" loading="lazy"><span>{{ $decodeText($sectionPost['PostTitle'] ?? '') }}</span></a>
            @endforeach
            <div class="b10-photo__thumbs">
                @foreach($b10Photo->slice(1) as $sectionPost)
                    <a href="{{ $newsUrl($sectionPost) }}"><img src="{{ $imageUrl($sectionPost) }}" alt="{{ $decodeText($sectionPost['PostTitle'] ?? '') }}" loading="lazy"></a>
                @endforeach
            </div>
        </div>
    @endcomponent

    @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'side-ad', 'class' => 'b10-ad', 'tag' => 'div', 'kind' => 'widget', 'order' => '220', 'name' => '사이드 배너', 'limit' => '1', 'publishedSections' => $publishedSections])
        @include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => 'side-ad', 'fallbackImage' => '', 'showTitle' => false])
    @endcomponent

    @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'most-viewed', 'class' => 'b10-hot', 'tag' => 'section', 'kind' => 'news', 'order' => '230', 'name' => '주간 HOT 이슈', 'limit' => '10', 'publishedSections' => $publishedSections])
        @php $b10HotTitle = explode(' ', $publishedSections->field('most-viewed', 'SectionName', '주간 HOT 이슈'), 2); @endphp
        <h2 class="b10-hot__title">@if(count($b10HotTitle) > 1)<span>{{ $b10HotTitle[0] }}</span> {{ $b10HotTitle[1] }}@else{{ $b10HotTitle[0] }}@endif</h2>
        <ol>
            @foreach($b10Hot as $sectionPost)
                <li><em>{{ $loop->iteration }}</em><a href="{{ $newsUrl($sectionPost) }}">{{ $decodeText($sectionPost['PostTitle'] ?? '') }}</a></li>
            @endforeach
        </ol>
    @endcomponent

    @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'side-news', 'class' => 'b10-block b10-block--cards', 'tag' => 'section', 'kind' => 'news', 'order' => '240', 'name' => '뉴스', 'limit' => '2', 'publishedSections' => $publishedSections])
        {!! $b10Head('side-news', '뉴스') !!}
        <div class="b10-cards">
            @foreach($b10News as $sectionPost)
                <article>
                    <a href="{{ $newsUrl($sectionPost) }}"><img src="{{ $imageUrl($sectionPost) }}" alt="" loading="lazy"><h3>{{ $decodeText($sectionPost['PostTitle'] ?? '') }}</h3></a>
                    @if(! empty($sectionPost['PostExcerpt']))<p>{{ $decodeText($sectionPost['PostExcerpt']) }}</p>@endif
                </article>
            @endforeach
        </div>
    @endcomponent

    @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'side-star', 'class' => 'b10-block b10-block--feature', 'tag' => 'section', 'kind' => 'news', 'order' => '250', 'name' => '연예', 'limit' => '6', 'publishedSections' => $publishedSections])
        {!! $b10Head('side-star', '연예') !!}
        @foreach($b10Star->take(1) as $sectionPost)
            <article class="b10-feature">
                <a href="{{ $newsUrl($sectionPost) }}"><img src="{{ $imageUrl($sectionPost) }}" alt="" loading="lazy"><h3>{{ $decodeText($sectionPost['PostTitle'] ?? '') }}</h3></a>
                @if(! empty($sectionPost['PostExcerpt']))<p>{{ $decodeText($sectionPost['PostExcerpt']) }}</p>@endif
            </article>
        @endforeach
        <ul class="b10-bullets">
            @foreach($b10Star->slice(1) as $sectionPost)
                <li><a href="{{ $newsUrl($sectionPost) }}">{{ $decodeText($sectionPost['PostTitle'] ?? '') }}</a></li>
            @endforeach
        </ul>
    @endcomponent

    @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'side-sports', 'class' => 'b10-block', 'tag' => 'section', 'kind' => 'news', 'order' => '260', 'name' => '스포츠', 'limit' => '5', 'publishedSections' => $publishedSections])
        {!! $b10Head('side-sports', '스포츠') !!}
        <ul class="b10-bullets">
            @foreach($b10Sports as $sectionPost)
                <li><a href="{{ $newsUrl($sectionPost) }}">{{ $decodeText($sectionPost['PostTitle'] ?? '') }}</a></li>
            @endforeach
        </ul>
    @endcomponent
</aside>
