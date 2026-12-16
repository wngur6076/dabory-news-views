@php
    $publishedSections = $publishedSections ?? new \App\Services\NewsPublishedSections();
    $m06PostKey = function ($post) {
        return ($post['PostSlug'] ?? '') ?: ($post['Url'] ?? $post['PostTitle']);
    };
    $m06Pool = $publishedSections->configured() ? collect()
        : collect($homeSections)->flatMap(function ($posts) { return $posts; })->unique($m06PostKey)->values();
    $m06Fallback = function ($slot, $limit, $complete = false) use ($homeSections, $publishedSections, $m06Pool, $m06PostKey) {
        if ($publishedSections->configured()) {
            return collect();
        }
        $posts = collect($homeSections[$slot] ?? [])->unique($m06PostKey);
        if ($complete && $posts->count() < $limit) {
            $posts = $posts->concat($m06Pool)->unique($m06PostKey);
        }
        return $posts->take($limit)->values();
    };
    $m06Hero = $publishedSections->posts('hero', $m06Fallback('hero', 5));
    $m06Headlines = $publishedSections->posts('headlines', $m06Fallback('headlines', 8, true));
    $m06Latest = $publishedSections->posts('latest-news', $m06Fallback('feed', 12, true));
    $m06Photos = $publishedSections->posts('photo-news', $m06Fallback('photos', 4));
    $m06Hot = $publishedSections->posts('hot-issue', $m06Fallback('exclusive', 8, true));
    $m06RoundupFallback = $m06Fallback('features', 15, true);
    $m06RoundupAll = $publishedSections->allPosts('news-roundup', $m06RoundupFallback);
    $m06RoundupLimit = $publishedSections->has('news-roundup')
        ? max(1, min(100, (int) $publishedSections->field('news-roundup', 'DisplayCount', 1)))
        : $m06RoundupFallback->count();
    $m06Opinion = $publishedSections->posts('opinion', $m06Fallback('opinion', 15));
    $m06Viewed = $publishedSections->posts('most-viewed', $m06Fallback('interviews', 10, true));
    $m06Popular = $publishedSections->posts('popular-news', $m06Fallback('topics', 10, true));
    $m06Categories = $m06RoundupAll->pluck('Category')->filter()->unique()->values();
    $m06ScriptUrl = csset('/front/dabory/pro/js/m06.js');
@endphp
@once
    @push('js')
        <script src="{{ $m06ScriptUrl }}{{ strpos($m06ScriptUrl, '?') === false ? '?' : '&' }}v={{ filemtime(public_path('front/dabory/pro/js/m06.js')) }}" defer></script>
    @endpush
@endonce
<div class="m06-wrap">
    <div class="m06-main dbr-news-width" @if($publishedSections->configured()) data-published-sections @endif>
        <div class="m06-columns m06-top">
            <div class="m06-lead-column">@include('front.dabory.pro.news.dbrx2610.families.m06.sections.lead')</div>
            <aside class="m06-sidebar" aria-label="최신기사">@include('front.dabory.pro.news.dbrx2610.families.m06.sections.sidebar-top')</aside>
        </div>
        @include('front.dabory.pro.news.dbrx2610.families.m06.sections.rising')
        <div class="m06-columns m06-lower">
            <div class="m06-roundup-column">
                @include('front.dabory.pro.news.dbrx2610.families.m06.sections.headlines')
                @include('front.dabory.pro.news.dbrx2610.families.m06.sections.content')
            </div>
            <aside class="m06-sidebar m06-sidebar--lower" aria-label="포토뉴스와 오피니언">
                @include('front.dabory.pro.news.dbrx2610.families.m06.sections.sidebar-content')
            </aside>
        </div>
    </div>
</div>
