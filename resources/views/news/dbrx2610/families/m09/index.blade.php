@php
    $publishedSections = $publishedSections ?? new \App\Services\NewsPublishedSections();
    $heroFallback = $publishedSections->configured() ? [] : collect($hero ? [$hero] : [])->concat($homeSections['headlines'] ?? collect())->unique('PostSlug')->take(5);
    $heroPosts = $publishedSections->posts('hero', $heroFallback);
    $latestFallback = $publishedSections->configured() ? [] : collect($homeSections['features'] ?? [])->concat($homeSections['topics'] ?? [])->unique('PostSlug')->filter(function ($post) {
        return is_array($post) && trim((string)($post['PostTitle'] ?? '')) !== '';
    })->take(10);
    $latestPosts = $publishedSections->posts('breaking', $latestFallback)->values();
    $heroKind = $publishedSections->field('hero', 'SectionKind', 'news');
    $heroCaption = $publishedSections->field('hero', 'SectionName', '');
    $breakingKind = $publishedSections->field('breaking', 'SectionKind', 'news');
    $breakingCaption = $publishedSections->field('breaking', 'SectionName', '최신뉴스');
    $breakingExpandLabel = $breakingCaption . ' ' . $latestPosts->count() . '개 펼치기';
    $breakingCollapseLabel = $breakingCaption . ' 접기';
    $m09GroupOrder = function (array $slots) use ($publishedSections) {
        $firstOrder = PHP_INT_MAX;
        foreach ($slots as $sectionKey => $defaultOrder) {
            if ($publishedSections->visible($sectionKey)) {
                $firstOrder = min($firstOrder, (int) $publishedSections->field($sectionKey, 'SortOrder', $defaultOrder));
            }
        }
        return $firstOrder;
    };
@endphp
@if($publishedSections->configured())
    <style>
        .m57-main[data-m09-sections] .m57-breaking[data-section-content-kind="widget"] { display: block; height: auto; }
        .m57-main[data-m09-sections] .m57-breaking.is-expanded { height: auto; }
        .m57-main[data-m09-sections] .m57-breaking.is-expanded::before { height: 100%; }
        .m57-main[data-m09-sections] .m57-breaking.is-expanded + .m57-block--headlines .m57-card:nth-child(-n+6) { visibility: visible; pointer-events: auto; }
    </style>
@endif
<div class="m57-main ref09-main dbr-news-width" @if($publishedSections->configured()) data-published-sections data-m09-sections style="display: flex; flex-direction: column" @endif>
    @include('front.dabory.pro.news.dbrx2610.families.m09.hero')
    @if($publishedSections->visible('breaking') || $publishedSections->visible('headline-news') || $publishedSections->visible('most-viewed') || $publishedSections->visible('rank-ad'))
    <div class="m57-lead" @if($publishedSections->configured()) style="order: {{ $m09GroupOrder(['breaking' => 110, 'headline-news' => 120, 'most-viewed' => 130, 'rank-ad' => 140]) }}" @endif>
        <div class="m57-lead__main" @if($publishedSections->configured()) style="display: flex; flex-direction: column" @endif>
            @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'breaking', 'class' => 'm57-breaking', 'kind' => $breakingKind === 'widget' ? 'widget' : 'news', 'order' => '110', 'name' => '최신뉴스', 'limit' => '10', 'publishedSections' => $publishedSections])
                @if($breakingCaption !== '')<h2 class="m57-breaking__title">{{ $breakingCaption }}</h2>@endif
                @if($breakingKind === 'widget')
                    @if(trim((string) $publishedSections->widgetHtml('breaking')) !== '')
                        {!! $publishedSections->widgetHtml('breaking') !!}
                    @else
                        @include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => 'breaking'])
                    @endif
                @elseif($latestPosts->isNotEmpty())
                    <div class="m57-breaking__track" data-m63-breaking data-rotate-ms="3000" data-transition-ms="600">
                        @foreach($latestPosts as $post)
                            <a href="{{ $newsUrl($post) }}" data-m63-breaking-item="{{ $loop->index }}" @if(! $loop->first) hidden @endif>{{ $post['PostTitle'] }}</a>
                        @endforeach
                    </div>
                    @if($latestPosts->count() > 1)
                        <button type="button" class="m57-breaking__toggle" data-m63-breaking-toggle aria-expanded="false" aria-label="{{ $breakingExpandLabel }}" data-expand-label="{{ $breakingExpandLabel }}" data-collapse-label="{{ $breakingCollapseLabel }}"><span></span></button>
                    @endif
                @endif
            @endcomponent
            @include('front.dabory.pro.news.dbrx2610.families.m09.block', ['key' => 'headline-news', 'name' => '주요뉴스', 'order' => '120', 'limit' => '10', 'mode' => 'headlines', 'fallback' => 'features'])
        </div>
        <aside class="m57-rail">
            @include('front.dabory.pro.news.dbrx2610.families.m09.block', ['key' => 'most-viewed', 'name' => '많이 본 뉴스', 'order' => '130', 'limit' => '5', 'mode' => 'rank', 'fallback' => 'headlines'])
            @include('front.dabory.pro.news.dbrx2610.families.m09.banner', ['key' => 'rank-ad', 'name' => '인기뉴스 하단 배너', 'order' => '140'])
        </aside>
    </div>
    @endif
    @include('front.dabory.pro.news.dbrx2610.families.m09.block', ['key' => 'recommended', 'name' => '추천뉴스', 'order' => '200', 'limit' => '8', 'mode' => 'recommended', 'fallback' => 'features'])
    @include('front.dabory.pro.news.dbrx2610.families.m09.block', ['key' => 'photo-news', 'name' => '포토뉴스', 'order' => '300', 'limit' => '4', 'mode' => 'photos', 'fallback' => 'photos'])
    @if($publishedSections->visible('news-feed') || $publishedSections->visible('politics') || $publishedSections->visible('topic-ad') || $publishedSections->visible('society') || $publishedSections->visible('opinion-top-ad') || $publishedSections->visible('opinion') || $publishedSections->visible('opinion-bottom-ad'))
    <div class="m57-columns" @if($publishedSections->configured()) style="order: {{ $m09GroupOrder(['news-feed' => 400, 'politics' => 410, 'topic-ad' => 420, 'society' => 430, 'opinion-top-ad' => 440, 'opinion' => 450, 'opinion-bottom-ad' => 460]) }}" @endif>
        <div class="m57-columns__feed">
            @include('front.dabory.pro.news.dbrx2610.families.m09.block', ['key' => 'news-feed', 'name' => '뉴스 피드', 'order' => '400', 'limit' => '10', 'mode' => 'rows', 'fallback' => 'feed'])
        </div>
        <div class="m57-columns__topics">
            @include('front.dabory.pro.news.dbrx2610.families.m09.block', ['key' => 'politics', 'name' => '정치', 'order' => '410', 'limit' => '3', 'mode' => 'topic', 'fallback' => 'topics'])
            @include('front.dabory.pro.news.dbrx2610.families.m09.block', ['key' => 'society', 'name' => '사회', 'order' => '430', 'limit' => '3', 'mode' => 'topic', 'fallback' => 'exclusive'])
        </div>
        <aside class="m57-rail">
            @include('front.dabory.pro.news.dbrx2610.families.m09.block', ['key' => 'opinion', 'name' => '오피니언', 'order' => '450', 'limit' => '4', 'mode' => 'opinion', 'fallback' => 'opinion'])
            @include('front.dabory.pro.news.dbrx2610.families.m09.banner', ['key' => 'opinion-bottom-ad', 'name' => '오피니언 하단 배너', 'order' => '460'])
        </aside>
    </div>
    @endif
    @if($publishedSections->visible('interviews') || $publishedSections->visible('issue-focus'))
    <div class="m57-bottom" @if($publishedSections->configured()) style="order: {{ $m09GroupOrder(['interviews' => 500, 'issue-focus' => 510]) }}" @endif>
        @include('front.dabory.pro.news.dbrx2610.families.m09.block', ['key' => 'interviews', 'name' => '인터뷰', 'order' => '500', 'limit' => '2', 'mode' => 'interview', 'fallback' => 'interviews'])
        @include('front.dabory.pro.news.dbrx2610.families.m09.block', ['key' => 'issue-focus', 'name' => '이슈포커스', 'order' => '510', 'limit' => '1', 'mode' => 'focus', 'fallback' => 'exclusive'])
    </div>
    @endif
</div>
