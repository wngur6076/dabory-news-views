@php
    $publishedSections = $publishedSections ?? new \App\Services\NewsPublishedSections();
    $homeSections = $homeSections ?? [];
    $m03Pool = collect($homeSections ?? [])->flatten(1)->filter(function ($post) {
        return is_array($post) && !empty($post['PostSlug']);
    })->unique('PostSlug');
    $m03Fallback = function ($slot, $count) use ($homeSections, $m03Pool) {
        return collect($homeSections[$slot] ?? [])->concat($m03Pool)->unique('PostSlug')->take($count);
    };
@endphp
<div class="m03-main ref03-main dbr-news-width" @if($publishedSections->configured()) data-published-sections @endif>
    <div class="m03-layout">
        <div class="m03-primary">
            @include('front.dabory.pro.news.dbrx2610.families.m03.sections.lead')
            @include('front.dabory.pro.news.dbrx2610.families.m03.sections.news')
        </div>
        <aside class="m03-sidebar" aria-label="주요 뉴스와 오피니언">
            <div class="m03-sidebar__sticky">
                @include('front.dabory.pro.news.dbrx2610.families.m03.sections.sidebar')
            </div>
        </aside>
    </div>
    @include('front.dabory.pro.news.dbrx2610.families.m03.sections.bottom')
</div>
