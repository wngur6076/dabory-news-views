@php
    $publishedSections = $publishedSections ?? new \App\Services\NewsPublishedSections();
    $homeSections = $homeSections ?? [];
    $m04Pool = collect($homeSections)->flatten(1)->filter(function ($post) {
        return is_array($post) && !empty($post['PostSlug']);
    })->unique('PostSlug')->values();
    // Preview only: published sections retain their own records, order and display counts.
    $m04Fallback = function ($slot, $limit, $offset = 0) use ($homeSections, $m04Pool) {
        return collect($homeSections[$slot] ?? [])->concat($m04Pool)->unique('PostSlug')->slice($offset, $limit)->values();
    };
    $m04View = 'front.dabory.pro.news.dbrx2610.families.m04.';
@endphp
<div class="m04-main ref04-main" @if($publishedSections->configured()) data-published-sections @endif>
    @include($m04View . 'partials.wings')
    <div class="m04-frame">
        @include('front.dabory.pro.news.dbrx2610.families.m04.sections.hero')
        <div class="m04-columns">
            <div class="m04-primary">
                @include($m04View . 'sections.featured')
                @include('front.dabory.pro.news.dbrx2610.families.m04.sections.column')
                @include($m04View . 'sections.local')
            </div>
            <aside class="m04-side" aria-label="주요 뉴스">
                <div class="wrap">
                    @include($m04View . 'sections.opinion')
                    @include($m04View . 'sections.video')
                    @include($m04View . 'sections.politics')
                    @include($m04View . 'partials.banner', ['key' => 'sidebar-ad', 'name' => '사이드 광고', 'order' => 240])
                    @include($m04View . 'sections.broadcast')
                    @include($m04View . 'sections.sports')
                    @include($m04View . 'sections.lower-recommend')
                    @include($m04View . 'partials.banner', ['key' => 'sidebar-ad-2', 'name' => '사이드 광고 2', 'order' => 260])
                </div>
            </aside>
        </div>
    </div>
    @include($m04View . 'sections.photos')
    <div class="m04-frame m04-columns m04-lower">
        <div class="m04-primary">
            @include($m04View . 'sections.reporter')
        </div>
        <aside class="m04-side" aria-label="방송과 추천 기사">
            @include($m04View . 'sections.shorts')
        </aside>
    </div>
    @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'partner-banners', 'class' => 'm04-partners', 'kind' => 'widget', 'order' => 920, 'name' => '하단 제휴 배너', 'limit' => 4, 'publishedSections' => $publishedSections])
        <div class="m04-frame m04-partners__grid">
            @include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => 'partner-banners', 'showTitle' => false, 'preferMediaImage' => true])
        </div>
    @endcomponent
</div>
