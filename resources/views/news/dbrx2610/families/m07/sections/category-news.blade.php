@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'category-news', 'class' => 'm07-category-section', 'tag' => 'section', 'kind' => 'news', 'order' => '300', 'name' => '분야별 주요뉴스', 'limit' => '8', 'publishedSections' => $publishedSections])
    <h2 class="m07-heading">{{ $publishedSections->field('category-news', 'SectionName', '분야별 주요뉴스') }}</h2>
    @if($publishedSections->widgetHtml('category-news') !== null)
        {!! $publishedSections->widgetHtml('category-news') !!}
    @else
    @php
        $categoryPosts = $publishedSections->allPosts('category-news', $homeSections['topics']->concat($m07Pool)->unique('PostSlug')->take(8));
        $categoryLimit = $publishedSections->has('category-news') ? max(1, min(100, (int) $publishedSections->field('category-news', 'DisplayCount', 8))) : 8;
    @endphp
    <div data-m07-filter data-m07-limit="{{ $categoryLimit }}" data-m07-page-size="8">
        <div class="m07-filters m07-filters--underline" role="group" aria-label="분야별 주요뉴스">
            <button type="button" data-m07-category="" aria-pressed="true">종합</button>
            @foreach($categoryPosts->pluck('Category')->filter()->unique() as $category)<button type="button" data-m07-category="{{ $category }}" aria-pressed="false">{{ $category }}</button>@endforeach
        </div>
        <div class="m07-category-grid">
            @foreach($categoryPosts as $post)
                <article data-m07-card="{{ $post['Category'] ?? '' }}" @if($loop->index >= min(8, $categoryLimit)) hidden @endif>
                    <a href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="" width="280" height="170" loading="lazy"><h4>{{ $post['PostTitle'] }}</h4></a>
                    @include('front.dabory.pro.news.dbrx2610.families.m07.partials.meta')
                </article>
            @endforeach
        </div>
        @include('front.dabory.pro.news.dbrx2610.families.m07.partials.pager')
    </div>
    @endif
@endcomponent
