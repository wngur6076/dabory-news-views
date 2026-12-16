@php
    $h07TickerName = $publishedSections->field('ticker', 'SectionName', '한 줄 뉴스');
    if (($newsUi['MainFamily'] ?? '') === 'm07' && request()->is('/') && $h07TickerName === '한 줄 뉴스') $h07TickerName = '실시간 속보';
    $h07TickerSource = $homeSections['headlines'] ?? collect($psla ?? []);
    $h07Keywords = $newsThemeService->themeDefaults()['RealtimeKeywords'] ?? ['정책', '경제', '사회', '전국', '국방', '산업현장', '오피니언', '라이프'];
    $h07TickerPosts = $publishedSections->posts('ticker', $h07TickerSource)->take(5);
    $h07TickerUrl = function ($item) {
        if (!empty($item['Url']) && \App\Services\NewsSectionArticleService::safeUrl($item['Url'])) return $item['Url'];
        return empty($item['PostSlug']) ? route('list-webzine') : route('news.details', ['slug' => $item['PostSlug']]);
    };
@endphp
<div class="m07-main h07-ticker-wrap">
    @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'ticker', 'class' => 'm07-ticker', 'tag' => 'div', 'kind' => 'news', 'order' => '90', 'name' => '한 줄 뉴스', 'limit' => '5', 'publishedSections' => $publishedSections])
        <strong>{{ $h07TickerName }}</strong>
        <div class="m07-ticker__carousel" data-m07-carousel data-m07-interval="3000" data-m07-duration="720" data-m07-easing="linear" data-m07-fade="false" data-m07-hover-pause="false" data-m07-direction="vertical" role="region" aria-label="한 줄 뉴스">
            <div class="m07-carousel-viewport">
            @foreach($h07TickerPosts as $post)
                <a class="m07-slide" href="{{ $h07TickerUrl($post) }}" @if(!$loop->first) hidden @endif>{{ $newsThemeService->decodeText($post['PostTitle'] ?? '') }}</a>
            @endforeach
            </div>
            <div class="m07-carousel-controls" hidden>
                <button type="button" data-m07-prev aria-label="이전 뉴스"><svg class="icon-chevron-left" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><polyline points="15 18 9 12 15 6"></polyline></svg></button>
                <button type="button" data-m07-pause aria-pressed="false" aria-label="자동 전환 일시정지">Ⅱ</button>
                <button type="button" data-m07-next aria-label="다음 뉴스">
					<svg class="icon-chevron-left" viewBox="0 0 24 24" xmlns="http://w3.org">
						<polyline points="9 18 15 12 9 6"></polyline>
					</svg>
				</button>
            </div>
        </div>
        <div class="m07-ticker__realtime" data-demo-content="search-ranking">
            <button class="m07-realtime-toggle" type="button" aria-expanded="false" aria-controls="m07-realtime-list">실시간 <span aria-hidden="true">›</span></button>
            <div class="m07-ticker__carousel" data-m07-carousel data-m07-interval="3000" data-m07-hover-pause="false" data-m07-direction="vertical" role="region" aria-label="실시간 검색어 샘플">
                <div class="m07-carousel-viewport">
                    @foreach($h07Keywords as $keyword)
                        <a class="m07-slide m07-ticker__keyword" href="{{ route('list-webzine', ['keyword' => $keyword]) }}" @if(!$loop->first) hidden @endif>
                            <span class="m07-ticker__rank">{{ $loop->iteration }}</span>
                            <span>{{ $keyword }}</span>
                        </a>
                    @endforeach
                </div>
                <div class="m07-carousel-controls" hidden>
                    <button type="button" data-m07-pause aria-pressed="false" aria-label="자동 전환 일시정지">Ⅱ</button>
                    <button type="button" data-m07-next aria-label="다음 검색어">
						<svg class="icon-chevron-left" viewBox="0 0 24 24" xmlns="http://w3.org">
							<polyline points="15 18 9 12 15 6"></polyline>
						</svg>
					</button>
                </div>
            </div>
            <div class="m07-realtime-list" id="m07-realtime-list" hidden>
                <strong>인기 검색어</strong>
                <ol>@foreach($h07Keywords as $keyword)<li><a href="{{ route('list-webzine', ['keyword' => $keyword]) }}"><span>{{ $loop->iteration }}</span>{{ $keyword }}</a></li>@endforeach</ol>
            </div>
        </div>
    @endcomponent
</div>
