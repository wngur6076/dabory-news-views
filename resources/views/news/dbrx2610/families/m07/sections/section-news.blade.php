@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'section-news', 'class' => 'm07-section-news', 'tag' => 'section', 'kind' => 'news', 'order' => '400', 'name' => '섹션뉴스', 'limit' => '24', 'publishedSections' => $publishedSections])
    @php
        $sectionPosts = $publishedSections->allPosts('section-news', $homeSections['exclusive']->concat($homeSections['features'])->take(24))->values();
        $sectionLimit = $publishedSections->has('section-news') ? max(1, min(100, (int) $publishedSections->field('section-news', 'DisplayCount', 1))) : 3;
        $sectionCategories = $sectionPosts->pluck('Category')->filter()->unique();
    @endphp
    <div data-m07-filter data-m07-limit="{{ $sectionLimit }}" data-m07-page-size="3">
        <header class="m07-filter-header"><h2 class="m07-heading">{{ $publishedSections->field('section-news', 'SectionName', '섹션뉴스') }}</h2>
            @if($sectionCategories->count() > 1)
                <div class="m07-filters" role="group" aria-label="{{ $publishedSections->field('section-news', 'SectionName', '섹션뉴스') }}">
                    <button type="button" data-m07-category="" aria-pressed="true">종합</button>
                    @foreach($sectionCategories as $category)<button type="button" data-m07-category="{{ $category }}" aria-pressed="false">{{ $category }}</button>@endforeach
                </div>
            @endif
        </header>
        @if($publishedSections->widgetHtml('section-news') !== null)
            {!! $publishedSections->widgetHtml('section-news') !!}
        @else
        <div class="m07-card-grid" aria-live="polite">
            @foreach($sectionPosts as $post)
                <article data-m07-card="{{ $post['Category'] ?? '' }}" @if($loop->index >= min(3, $sectionLimit)) hidden @endif>
                    <a href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="" width="260" height="165" loading="lazy"><h3>{{ $post['PostTitle'] }}</h3></a>
                    
                </article>
            @endforeach
        </div>
        @include('front.dabory.pro.news.dbrx2610.families.m07.partials.pager')
        @endif
    </div>
@endcomponent
