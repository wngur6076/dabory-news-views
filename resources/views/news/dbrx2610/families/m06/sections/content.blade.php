@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'news-roundup', 'class' => 'm06-roundup', 'tag' => 'section', 'kind' => 'news', 'order' => '300', 'name' => '분야별 뉴스', 'limit' => '15', 'publishedSections' => $publishedSections])
    <div class="m06-roundup__heading"><h2>{{ $publishedSections->field('news-roundup', 'SectionName', '분야별 뉴스') }}</h2>
        @if($publishedSections->widgetHtml('news-roundup') === null && $m06Categories->count() > 1)
            <div class="m06-filters" role="group" aria-label="분야별 뉴스 분류" hidden><button type="button" data-m06-filter="" aria-pressed="true">전체</button>@foreach($m06Categories as $category)<button type="button" data-m06-filter="{{ $category }}" aria-pressed="false">{{ $category }}</button>@endforeach</div>
        @endif
    </div>
    @if($publishedSections->widgetHtml('news-roundup') !== null)
        {!! $publishedSections->widgetHtml('news-roundup') !!}
    @else
        <div class="m06-roundup__grid" data-m06-limit="{{ $m06RoundupLimit }}" data-m06-page-size="12">
            @foreach($m06RoundupAll as $post)
                <article class="m06-card" data-m06-category="{{ $post['Category'] ?? '' }}" @if($loop->index >= min(12, $m06RoundupLimit)) hidden @endif><a href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="" width="270" height="190" loading="lazy"><h3>{{ $post['PostTitle'] }}</h3></a><div class="m06-card__meta"><time>{{ $dateText($post) }}</time></div></article>
            @endforeach
        </div>
        @if(min($m06RoundupLimit, $m06RoundupAll->count()) > 12)
        <div class="m06-roundup__pages" hidden aria-label="분야별 뉴스 페이지">
            <button type="button" data-m06-page-prev aria-label="이전 뉴스 페이지">‹</button>
            <span data-m06-page-status aria-live="polite"></span>
            <button type="button" data-m06-page-next aria-label="다음 뉴스 페이지">›</button>
        </div>
        @endif
    @endif
@endcomponent
