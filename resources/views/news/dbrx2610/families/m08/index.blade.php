@php
    $publishedSections = $publishedSections ?? new \App\Services\NewsPublishedSections();
    $m08NewsTheme = app(\App\Services\NewsThemeService::class);
    $m08Defaults = $m08NewsTheme->themeDefaults();
    $m08HomeKeys = $m08Defaults['HomeSectionKeys'] ?? [];
    $m08Key = function ($key) use ($m08HomeKeys) { return $m08HomeKeys[$key] ?? $key; };
    $m08SectionNames = [
        'hero' => '헤드라인', 'most-viewed' => '주요뉴스', 'category-news' => '지금 뜨는 뉴스',
        'hot-issue' => '주요 기사', 'section-news' => '종합', 'ranking' => '뉴스랭킹',
        'photo' => '포토뉴스', 'economy' => '경제', 'feed' => '최신기사', 'opinion' => '칼럼',
        'headlines' => '뉴스 모아보기', 'real-estate' => '부동산', 'defense' => '국방',
        'deep-news' => '꼼꼼히 읽는 뉴스', 'video-news' => '동영상뉴스', 'reporters' => '오늘의 기자',
        'partner-ad' => '하단 제휴 배너', 'gallery-ad' => '오피니언 옆 배너', 'square-ad' => '광고', 'middle-ad' => '광고', 'bottom-ad' => '광고',
    ];
    $m08CategoryCodes = [];
    foreach ($m08NewsTheme->contentConfig('PostTypes') as $code => $title) {
        $m08CategoryCodes[$m08NewsTheme->decodeText($title)] = $code;
    }
@endphp
@once
    @push('js')
        <script src="{{ csset('/front/dabory/pro/js/m08.js') }}?v={{ filemtime(public_path('front/dabory/pro/js/m08.js')) }}" defer></script>
    @endpush
@endonce
<div class="m08-main m08-reference" @if($publishedSections->configured()) data-published-sections @endif>
    @include('front.dabory.pro.news.dbrx2610.families.m08.sections.lead')
    <div class="m08-news-block">
        <header class="m08-news-heading">
            <h2>주요뉴스</h2>
            <nav aria-label="주요뉴스 분야">
                <a class="is-current" href="{{ route('list-webzine', ['category' => 'all']) }}">전체</a>
                @foreach($m08CategoryCodes as $label => $code)
                    <a href="{{ route('list-webzine', ['category' => $code]) }}">{{ $label }}</a>
                @endforeach
            </nav>
        </header>
        <div class="m08-reference-primary">
            @include('front.dabory.pro.news.dbrx2610.families.m08.sections.reference-section', ['slot' => 'hot-issue', 'variant' => 'news', 'displayTitle' => '주요뉴스', 'pageSize' => 3])
            @include('front.dabory.pro.news.dbrx2610.families.m08.sections.reference-section', ['slot' => 'ranking', 'variant' => 'issues', 'displayTitle' => '실시간 이슈', 'pageSize' => 5])
        </div>
    </div>
    @include('front.dabory.pro.news.dbrx2610.families.m08.sections.reference-section', ['slot' => 'photo', 'variant' => 'focus', 'displayTitle' => '오늘의 포커스', 'pageSize' => 3])
    @include('front.dabory.pro.news.dbrx2610.families.m08.sections.content', ['slot' => 'middle-ad', 'layout' => 'widget'])
    <div class="m08-reference-pair m08-reference-pair--feature">
        @include('front.dabory.pro.news.dbrx2610.families.m08.sections.reference-section', ['slot' => 'economy', 'variant' => 'feature', 'displayTitle' => '', 'pageSize' => 1])
        @include('front.dabory.pro.news.dbrx2610.families.m08.sections.reference-section', ['slot' => 'headlines', 'variant' => 'headlines', 'displayTitle' => '', 'pageSize' => 4])
    </div>
    <div class="m08-reference-pair m08-reference-pair--voices">
        @include('front.dabory.pro.news.dbrx2610.families.m08.sections.reference-section', ['slot' => 'opinion', 'variant' => 'voices', 'displayTitle' => '오피니언', 'pageSize' => 3])
        @include('front.dabory.pro.news.dbrx2610.families.m08.sections.reference-section', ['slot' => 'deep-news', 'variant' => 'interview', 'displayTitle' => '인터뷰', 'pageSize' => 1])
    </div>
    <div class="m08-reference-banners">
        @foreach(['square-ad', 'gallery-ad', 'bottom-ad', 'partner-ad'] as $bannerSlot)
            @include('front.dabory.pro.news.dbrx2610.families.m08.sections.content', ['slot' => $bannerSlot, 'layout' => 'widget'])
        @endforeach
    </div>
    {{-- Retain saved editor identities and selections for positions retired by this layout. --}}
    <div hidden>
        @include('front.dabory.pro.news.dbrx2610.families.m08.sections.content', ['slot' => 'feed', 'layout' => 'feed-rich'])
        @include('front.dabory.pro.news.dbrx2610.families.m08.sections.content', ['slot' => 'real-estate', 'layout' => 'gallery'])
        @include('front.dabory.pro.news.dbrx2610.families.m08.sections.content', ['slot' => 'video-news', 'layout' => 'video'])
        @include('front.dabory.pro.news.dbrx2610.families.m08.sections.popular')
        @include('front.dabory.pro.news.dbrx2610.families.m08.sections.content', ['slot' => 'reporters', 'layout' => 'reporters'])
    </div>
</div>
