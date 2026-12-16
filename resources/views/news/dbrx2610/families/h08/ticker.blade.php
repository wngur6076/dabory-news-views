@php
    $h08TickerKey = $newsThemeService->contentConfig('HomeSectionKeys')['ticker'] ?? 'headlines';
    $h08TickerSource = $homeSections['headlines'] ?? collect($psla ?? []);
    $h08TickerPosts = $publishedSections->posts($h08TickerKey, $h08TickerSource);
    $h08TickerUrl = function ($item) {
        if (!empty($item['Url']) && \App\Services\NewsSectionArticleService::safeUrl($item['Url'])) return $item['Url'];
        return empty($item['PostSlug']) ? route('list-webzine') : route('news.details', ['slug' => $item['PostSlug']]);
    };
@endphp
<div class="h08-width h08-ticker-wrap">
    @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => $h08TickerKey, 'class' => 'h08-ticker', 'tag' => 'div', 'kind' => 'news', 'order' => '90', 'name' => '티커뉴스', 'limit' => '5', 'publishedSections' => $publishedSections])
        <strong>{{ $publishedSections->field($h08TickerKey, 'SectionName', '티커뉴스') }}</strong>
        <div class="h08-ticker__carousel" data-m08-carousel data-m08-interval="3000" data-m08-duration="720" data-m08-easing="linear" data-m08-fade="false" data-m08-hover-pause="true" data-m08-direction="vertical" role="region" aria-label="{{ $publishedSections->field($h08TickerKey, 'SectionName', '티커뉴스') }}">
            <div class="m08-carousel-viewport">
            @foreach($h08TickerPosts as $post)
                <a class="m08-slide" href="{{ $h08TickerUrl($post) }}" @if(!$loop->first) hidden @endif>{{ $newsThemeService->decodeText($post['PostTitle'] ?? '') }}</a>
            @endforeach
            </div>
            <div class="m08-carousel-controls" hidden>
                <button type="button" data-m08-pause aria-pressed="false" aria-label="자동 전환 일시정지">Ⅱ</button>
                <button type="button" data-m08-next aria-label="다음 뉴스">›</button>
            </div>
        </div>
    @endcomponent
    <form class="h08-ticker-search" action="{{ url('/list-webzine') }}" method="get" role="search">
        <input type="hidden" name="category" value="all">
        <label for="h08-inline-keyword" class="h08-sr-only">기사 검색</label><input id="h08-inline-keyword" type="search" name="keyword" value="{{ request('keyword') }}" placeholder="검색어를 입력하세요" minlength="2" maxlength="20" required><button type="submit" aria-label="기사 검색"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10" cy="10" r="6.5"/><path d="m15 15 6 6"/></svg></button>
    </form>
</div>
