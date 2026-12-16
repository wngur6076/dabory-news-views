@php
    $editorialCategory = $m08CategoryCodes[$sectionPosts->first()['Category'] ?? ''] ?? 'all';
    $editorialListUrl = route('list-webzine', ['category' => $editorialCategory]);
@endphp
<header class="m08-section-heading"><h2>{{ $sectionName }}</h2><a href="{{ $editorialListUrl }}" aria-label="{{ $sectionName }} 전체 뉴스">더보기</a></header>
@if($sectionPosts->isNotEmpty())
<div class="m08-editorial-carousel" data-m08-carousel data-m08-interval="5000" data-m08-duration="600" tabindex="0" role="region" aria-roledescription="carousel" aria-label="{{ $sectionName }}">
    <div class="m08-carousel-viewport">
        @foreach($sectionPosts as $post)
            <div class="m08-tile-slide" @if(!$loop->first) hidden @endif>
                <a class="m08-editorial-picture" href="{{ $newsUrl($post) }}" tabindex="-1" aria-hidden="true"><img src="{{ $imageUrl($post) }}" alt="" width="590" height="320" loading="lazy"></a>
                <div class="m08-editorial-caption"><h3><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a></h3><p>{{ $post['PostExcerpt'] ?? '' }}</p></div>
            </div>
        @endforeach
    </div>
    <div class="m08-carousel-controls" hidden>
        <button type="button" data-m08-prev aria-label="이전 기사"><svg viewBox="0 0 32 60" aria-hidden="true"><path d="M29 3 3 30l26 27"/></svg></button>
        <button type="button" data-m08-next aria-label="다음 기사"><svg viewBox="0 0 32 60" aria-hidden="true"><path d="m3 3 26 27L3 57"/></svg></button>
        <button type="button" data-m08-pause aria-label="자동 전환 일시정지" aria-pressed="false">Ⅱ</button>
    </div>
</div>
<div class="m08-editorial-footnote">
    <a href="{{ $editorialListUrl }}">{{ $sectionName }} <span>전체보기</span></a>
    <div class="m08-editorial-ticker" data-m08-carousel data-m08-direction="vertical" data-m08-interval="3500" data-m08-duration="500" data-m08-hover-pause="true">
        <div class="m08-carousel-viewport">
            @foreach($sectionPosts as $tickerIndex => $tickerUnused)
                @php($footnotePost = $sectionPosts->get(($tickerIndex + 1) % $sectionPosts->count()))
                <div class="m08-tile-slide" @if(!$loop->first) hidden @endif><a href="{{ $newsUrl($footnotePost) }}">{{ $footnotePost['PostTitle'] }}</a></div>
            @endforeach
        </div>
        <div class="m08-carousel-controls" hidden><button type="button" data-m08-pause aria-label="뉴스 자동 전환 일시정지" aria-pressed="false">Ⅱ</button></div>
    </div>
</div>
@endif
