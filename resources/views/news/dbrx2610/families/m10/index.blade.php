@php
    $publishedSections = $publishedSections ?? new \App\Services\NewsPublishedSections();
    $homeSections = $homeSections ?? [];
    // PostTaxo slots seed the layout until sections are saved in ERP; a short slot borrows from the others.
    $m10Pool = collect($homeSections)->flatten(1)->filter(function ($post) {
        return is_array($post) && trim((string)($post['PostTitle'] ?? '')) !== '';
    })->unique('PostSlug')->values();
    $m10Posts = function (string $key, string $slot, int $limit, int $skip = 0) use ($publishedSections, $homeSections, $m10Pool) {
        $fallback = collect($homeSections[$slot] ?? [])->filter(function ($post) {
            return is_array($post) && trim((string)($post['PostTitle'] ?? '')) !== '';
        })->concat($m10Pool)->unique('PostSlug')->slice($skip)->take($limit)->values();
        return $publishedSections->posts($key, $fallback)->values();
    };
    $m10Title = function (string $key, string $name) use ($publishedSections) {
        return $publishedSections->field($key, 'SectionName', $name);
    };
    $m10Categories = $newsThemeService->contentConfig('PostTypes');
    $m10MoreUrl = function (string $key) use ($m10Categories) {
        $categories = [
            'local-news' => 'news-national', 'education' => 'news-education',
            'news-plus' => 'news-opinion', 'news-circle' => 'news-life', 'entertainment' => 'news-entertainment',
            'sports' => 'news-sports', 'photo-video' => 'news-photo', 'card-news' => 'news-card',
        ];
        $category = $categories[$key] ?? '';
        return '/list-webzine?category=' . rawurlencode(isset($m10Categories[$category]) ? $category : 'all');
    };
    $m10BannerClass = function (string $key) use ($publishedSections) {
        $html = $publishedSections->widgetHtml($key);
        $hasContent = trim((string) $html) !== '' || $publishedSections->posts($key)->contains(function ($post) {
            return !empty($post['WidgetRow']) && !empty($post['ImageUrl']);
        }) || ($html === null && ($publishedSections->image($key) !== '' || $publishedSections->posts($key)->isNotEmpty()));
        return $hasContent ? '' : ' m10-ad--empty';
    };
@endphp
@once
    @push('js')
        <script src="{{ csset('/front/dabory/pro/js/m10.js') }}?v={{ filemtime(public_path('front/dabory/pro/js/m10.js')) }}" defer></script>
    @endpush
@endonce
<div class="m10-main m10-reference h10-wrap" @if($publishedSections->configured()) data-published-sections @endif>
    @include('front.dabory.pro.news.dbrx2610.families.m10.partials.reference-section', ['key' => 'hero', 'title' => '', 'variant' => 'hero', 'sourceSlot' => 'hero', 'pageSize' => 5, 'limit' => 5])
    <div class="m10-ref-top-banners">
        @include('front.dabory.pro.news.dbrx2610.families.m10.partials.reference-banner', ['key' => 'left-ad-1', 'title' => '상단 가로 배너', 'limit' => 1])
        @include('front.dabory.pro.news.dbrx2610.families.m10.partials.reference-banner', ['key' => 'right-ad-1', 'title' => '상담 안내 배너', 'limit' => 1])
    </div>
    @include('front.dabory.pro.news.dbrx2610.families.m10.partials.reference-section', ['key' => 'news-list', 'title' => '경제 · 산업', 'variant' => 'stories', 'sourceSlot' => 'feed', 'pageSize' => 3, 'limit' => 10])
    @include('front.dabory.pro.news.dbrx2610.families.m10.partials.reference-section', ['key' => 'news-list-2', 'title' => '정치 · 사회 · 국방', 'variant' => 'stories', 'sourceSlot' => 'feed', 'pageSize' => 3, 'limit' => 10])
    <div class="m10-ref-media-band">
        @include('front.dabory.pro.news.dbrx2610.families.m10.partials.reference-section', ['key' => 'photo-video', 'title' => '포토 & 영상', 'variant' => 'media', 'sourceSlot' => 'photos', 'pageSize' => 4, 'limit' => 9])
    </div>
    <div class="m10-ref-opinion-band">
        @include('front.dabory.pro.news.dbrx2610.families.m10.partials.reference-section', ['key' => 'news-plus', 'title' => '오피니언', 'variant' => 'opinion', 'sourceSlot' => 'opinion', 'pageSize' => 3, 'limit' => 4])
    </div>
    <div class="m10-ref-columns">
        @include('front.dabory.pro.news.dbrx2610.families.m10.partials.reference-section', ['key' => 'local-news', 'title' => '지역뉴스', 'variant' => 'regional', 'sourceSlot' => 'feed', 'pageSize' => 4, 'limit' => 3])
        @include('front.dabory.pro.news.dbrx2610.families.m10.partials.reference-section', ['key' => 'news-circle', 'title' => '교육 / 라이프', 'variant' => 'circle', 'sourceSlot' => 'opinion', 'pageSize' => 4, 'limit' => 4])
        @include('front.dabory.pro.news.dbrx2610.families.m10.partials.reference-section', ['key' => 'sports', 'title' => '스포츠 & 연예', 'variant' => 'sports', 'sourceSlot' => 'exclusive', 'pageSize' => 4, 'limit' => 4])
    </div>
    <div class="m10-ref-bottom-row">
        @include('front.dabory.pro.news.dbrx2610.families.m10.partials.reference-section', ['key' => 'entertainment', 'title' => '스포츠 & 연예', 'variant' => 'entertainment', 'sourceSlot' => 'interviews', 'pageSize' => 2, 'limit' => 2])
        <div class="m10-ref-banner-grid">
            @include('front.dabory.pro.news.dbrx2610.families.m10.partials.reference-banner', ['key' => 'right-ad-3', 'title' => '하단 배너', 'limit' => 1])
            @include('front.dabory.pro.news.dbrx2610.families.m10.partials.reference-banner', ['key' => 'right-ad-5', 'title' => '하단 구독 배너', 'limit' => 1])
            @include('front.dabory.pro.news.dbrx2610.families.m10.partials.reference-banner', ['key' => 'right-ad-6', 'title' => '하단 배너 모음', 'limit' => 4])
        </div>
    </div>
    @include('front.dabory.pro.news.dbrx2610.families.m10.partials.reference-banner', ['key' => 'bottom-ad', 'title' => '하단 가로 배너', 'limit' => 1])
    {{-- Keep retired editor identities and their assignments without adding extra public rows. --}}
    <div hidden>
        @foreach([['top-news', '탑뉴스', 'headlines', 2], ['hot-news', '오늘의 핫 뉴스', 'features', 5], ['education', '교육', 'feed', 3], ['card-news', '카드뉴스', 'photos', 4]] as $retired)
            @include('front.dabory.pro.news.dbrx2610.families.m10.partials.reference-section', ['key' => $retired[0], 'title' => $retired[1], 'variant' => 'stories', 'sourceSlot' => $retired[2], 'pageSize' => $retired[3], 'limit' => $retired[3]])
        @endforeach
        @foreach(['left-ad-2', 'right-ad-2', 'right-ad-4'] as $retiredAd)
            @include('front.dabory.pro.news.dbrx2610.families.m10.partials.reference-banner', ['key' => $retiredAd, 'title' => '배너', 'limit' => 1])
        @endforeach
    </div>
</div>
