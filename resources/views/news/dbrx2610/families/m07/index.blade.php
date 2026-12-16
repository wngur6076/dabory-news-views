@php
    $publishedSections = $publishedSections ?? new \App\Services\NewsPublishedSections();
    $m07Asset = '/themes/' . env('DBR_THEME', 'nsh07m07b01x') . '/pro/resources/assets/m07';
    $m07Pool = $publishedSections->configured() ? collect() : collect($homeSections)->flatMap(function ($posts) {
        return $posts->all();
    })->unique(function ($post) {
        return ($post['PostSlug'] ?? '') ?: ($post['Url'] ?? $post['PostTitle']);
    })->values();
    $m07Caption = function ($key, $fallback, $legacy = []) use ($publishedSections) {
        $name = $publishedSections->field($key, 'SectionName', $fallback);
        return in_array($name, $legacy, true) ? $fallback : $name;
    };
@endphp
<div class="m07-main m07-reference dbr-news-width" @if($publishedSections->configured()) data-published-sections @endif>
    <div class="m07-band m07-band--lead">
        <div class="m07-lead-layout">
            @include('front.dabory.pro.news.dbrx2610.families.m07.sections.hero')
            @include('front.dabory.pro.news.dbrx2610.families.m07.sections.opinion')
        </div>
    </div>
    <div class="m07-band m07-content">
        @include('front.dabory.pro.news.dbrx2610.families.m07.sections.headlines')
    </div>
    <div class="m07-band m07-band--soft m07-life-layout">
        @include('front.dabory.pro.news.dbrx2610.families.m07.sections.hot-issue')
        <aside class="m07-life-ads" aria-label="라이프 배너">
            @include('front.dabory.pro.news.dbrx2610.families.m07.sections.middle-ad')
            @include('front.dabory.pro.news.dbrx2610.families.m07.sections.square-ad')
        </aside>
    </div>
    <div class="m07-band">
        @include('front.dabory.pro.news.dbrx2610.families.m07.sections.category-news')
    </div>
    <div class="m07-band m07-band--soft">
        <h2 class="m07-band-title">많이 본 뉴스 &amp; 오피니언</h2>
        <div class="m07-opinion-layout">
            @include('front.dabory.pro.news.dbrx2610.families.m07.sections.section-news')
            @include('front.dabory.pro.news.dbrx2610.families.m07.sections.reporters')
            <div class="m07-rank-column">
                @include('front.dabory.pro.news.dbrx2610.families.m07.sections.most-viewed')
                <div hidden>
                    @include('front.dabory.pro.news.dbrx2610.families.m07.sections.ranking')
                </div>
            </div>
        </div>
    </div>
    <div class="m07-band m07-band--video">
        @include('front.dabory.pro.news.dbrx2610.families.m07.sections.video-news')
    </div>
    <div class="m07-band m07-band--soft m07-banner-layout">
        @include('front.dabory.pro.news.dbrx2610.families.m07.sections.bottom-ad')
        @include('front.dabory.pro.news.dbrx2610.families.m07.sections.side-ad')
        @include('front.dabory.pro.news.dbrx2610.families.m07.sections.wide-ad')
        @include('front.dabory.pro.news.dbrx2610.families.m07.sections.bottom-right-ad')
        @include('front.dabory.pro.news.dbrx2610.families.m07.sections.poll')
    </div>
</div>
