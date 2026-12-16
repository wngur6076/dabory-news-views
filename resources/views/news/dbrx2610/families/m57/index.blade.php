@php
    $publishedSections = $publishedSections ?? new \App\Services\NewsPublishedSections();
    $heroPosts = $publishedSections->posts('hero', collect($hero ? [$hero] : [])->concat($homeSections['headlines'] ?? collect())->unique('PostSlug'))->take(5);
    $latestFallback = collect($homeSections['features'] ?? [])->concat($homeSections['topics'] ?? [])->unique('PostSlug')->take(10);
    $latestPosts = $publishedSections->posts('breaking', $latestFallback)->filter(function ($post) {
        return is_array($post) && trim((string)($post['PostTitle'] ?? '')) !== '';
    })->take(10)->values();
@endphp
<div class="m57-main dbr-news-width" @if($publishedSections->configured()) data-published-sections @endif>
    @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'hero', 'class' => 'm57-hero', 'kind' => 'news', 'order' => '100', 'name' => '메인 헤드라인', 'limit' => '5', 'publishedSections' => $publishedSections])
        <div class="m57-hero__grid">
            @foreach($heroPosts as $post)
                <a class="m57-hero__card" href="{{ $newsUrl($post) }}">
                    <img src="{{ $imageUrl($post) }}" alt="{{ $post['PostTitle'] ?? '' }}">
                    <h2>{{ $post['PostTitle'] ?? '' }}</h2>
                </a>
            @endforeach
        </div>
    @endcomponent
    <div class="m57-lead">
        <div class="m57-lead__main">
            @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'breaking', 'class' => 'm57-breaking', 'kind' => 'news', 'order' => '110', 'name' => '최신뉴스', 'limit' => '10', 'publishedSections' => $publishedSections])
                <h2 class="m57-breaking__title">{{ $publishedSections->field('breaking', 'SectionName', '최신뉴스') }}</h2>
                <div class="m57-breaking__track" data-m63-breaking data-rotate-ms="3000" data-transition-ms="600">
                    @foreach($latestPosts as $post)
                        <a href="{{ $newsUrl($post) }}" data-m63-breaking-item="{{ $loop->index }}" @if(! $loop->first) hidden @endif>{{ $post['PostTitle'] }}</a>
                    @endforeach
                </div>
                <button type="button" class="m57-breaking__toggle" data-m63-breaking-toggle aria-expanded="false" aria-label="최신뉴스 10개 펼치기" data-expand-label="최신뉴스 10개 펼치기" data-collapse-label="최신뉴스 접기"><span></span></button>
            @endcomponent
            @include('front.dabory.pro.news.dbrx2610.families.m57.block', ['key' => 'headline-news', 'name' => '주요뉴스', 'order' => '120', 'limit' => '10', 'mode' => 'headlines', 'fallback' => 'features'])
        </div>
        <aside class="m57-rail">
            @include('front.dabory.pro.news.dbrx2610.families.m57.block', ['key' => 'most-viewed', 'name' => '많이 본 뉴스', 'order' => '130', 'limit' => '5', 'mode' => 'rank', 'fallback' => 'headlines'])
            @include('front.dabory.pro.news.dbrx2610.families.m57.banner', ['key' => 'rank-ad', 'name' => '인기뉴스 하단 배너', 'order' => '140'])
        </aside>
    </div>
    @include('front.dabory.pro.news.dbrx2610.families.m57.block', ['key' => 'recommended', 'name' => '추천뉴스', 'order' => '200', 'limit' => '8', 'mode' => 'recommended', 'fallback' => 'features'])
    @include('front.dabory.pro.news.dbrx2610.families.m57.block', ['key' => 'photo-news', 'name' => '포토뉴스', 'order' => '300', 'limit' => '4', 'mode' => 'photos', 'fallback' => 'photos'])
    <div class="m57-columns">
        <div class="m57-columns__feed">
            @include('front.dabory.pro.news.dbrx2610.families.m57.block', ['key' => 'news-feed', 'name' => '뉴스 피드', 'order' => '400', 'limit' => '10', 'mode' => 'rows', 'fallback' => 'feed'])
        </div>
        <div class="m57-columns__topics">
            @include('front.dabory.pro.news.dbrx2610.families.m57.block', ['key' => 'politics', 'name' => '정치', 'order' => '410', 'limit' => '3', 'mode' => 'topic', 'fallback' => 'topics'])
            @include('front.dabory.pro.news.dbrx2610.families.m57.banner', ['key' => 'topic-ad', 'name' => '분야별 뉴스 배너', 'order' => '420'])
            @include('front.dabory.pro.news.dbrx2610.families.m57.block', ['key' => 'society', 'name' => '사회', 'order' => '430', 'limit' => '3', 'mode' => 'topic', 'fallback' => 'exclusive'])
        </div>
        <aside class="m57-rail">
            @include('front.dabory.pro.news.dbrx2610.families.m57.banner', ['key' => 'opinion-top-ad', 'name' => '오피니언 상단 배너', 'order' => '440'])
            @include('front.dabory.pro.news.dbrx2610.families.m57.block', ['key' => 'opinion', 'name' => '오피니언', 'order' => '450', 'limit' => '4', 'mode' => 'opinion', 'fallback' => 'opinion'])
            @include('front.dabory.pro.news.dbrx2610.families.m57.banner', ['key' => 'opinion-bottom-ad', 'name' => '오피니언 하단 배너', 'order' => '460'])
        </aside>
    </div>
    <div class="m57-bottom">
        @include('front.dabory.pro.news.dbrx2610.families.m57.block', ['key' => 'interviews', 'name' => '인터뷰', 'order' => '500', 'limit' => '2', 'mode' => 'interview', 'fallback' => 'interviews'])
        @include('front.dabory.pro.news.dbrx2610.families.m57.block', ['key' => 'issue-focus', 'name' => '이슈포커스', 'order' => '510', 'limit' => '1', 'mode' => 'focus', 'fallback' => 'exclusive'])
    </div>
</div>
