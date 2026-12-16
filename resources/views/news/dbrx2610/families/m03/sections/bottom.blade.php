<div class="m03-bottom-grid">
    @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'deep-news', 'class' => 'm03-section m03-bottom-section', 'kind' => 'news', 'order' => '600', 'name' => '문화', 'limit' => '7', 'publishedSections' => $publishedSections])
        <h2 class="m03-heading">{{ $publishedSections->field('deep-news', 'SectionName', '문화') }}<a class="m03-more" href="{{ route('list-webzine', ['category' => 'all']) }}" aria-label="뉴스 더보기">MORE ›</a></h2>
        <div class="m03-compact-list">
            @foreach($publishedSections->posts('deep-news', $m03Fallback('photos', 7)) as $post)
                @include('front.dabory.pro.news.dbrx2610.families.m03.partials.compact', ['compactPost' => $post, 'textOnly' => false, 'roundImage' => false, 'showExcerpt' => false])
            @endforeach
        </div>
    @endcomponent
    @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'interview', 'class' => 'm03-section m03-bottom-section', 'kind' => 'news', 'order' => '610', 'name' => '미디어', 'limit' => '7', 'publishedSections' => $publishedSections])
        <h2 class="m03-heading">{{ $publishedSections->field('interview', 'SectionName', '미디어') }}<a class="m03-more" href="{{ route('list-webzine', ['category' => 'all']) }}" aria-label="뉴스 더보기">MORE ›</a></h2>
        <div class="m03-compact-list">
            @foreach($publishedSections->posts('interview', $m03Fallback('interviews', 7)) as $post)
                @include('front.dabory.pro.news.dbrx2610.families.m03.partials.compact', ['compactPost' => $post, 'textOnly' => false, 'roundImage' => false, 'showExcerpt' => false])
            @endforeach
        </div>
    @endcomponent
    @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'feed', 'class' => 'm03-section m03-bottom-section', 'kind' => 'news', 'order' => '620', 'name' => '전국·지역', 'limit' => '7', 'publishedSections' => $publishedSections])
        <h2 class="m03-heading">{{ $publishedSections->field('feed', 'SectionName', '전국·지역') }}<a class="m03-more" href="{{ route('list-webzine', ['category' => 'news-national']) }}" aria-label="전국·지역 더보기">MORE ›</a></h2>
        <div class="m03-compact-list">
            @foreach($publishedSections->posts('feed', $m03Fallback('feed', 7)) as $post)
                @include('front.dabory.pro.news.dbrx2610.families.m03.partials.compact', ['compactPost' => $post, 'textOnly' => false, 'roundImage' => false, 'showExcerpt' => false])
            @endforeach
        </div>
    @endcomponent
</div>

    @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'wide-ad', 'class' => 'm03-widget m03-widget--wide', 'kind' => 'widget', 'order' => '400', 'name' => '와이드 배너', 'limit' => '1', 'publishedSections' => $publishedSections])
        @include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => 'wide-ad', 'showTitle' => false, 'preferMediaImage' => true])
    @endcomponent
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'photo', 'class' => 'm03-section m03-society', 'kind' => 'news', 'order' => '500', 'name' => '사회', 'limit' => '4', 'publishedSections' => $publishedSections])
    <h2 class="m03-heading">{{ $publishedSections->field('photo', 'SectionName', '사회') }}<a class="m03-more" href="{{ route('list-webzine', ['category' => 'news-society']) }}" aria-label="사회 더보기">MORE ›</a></h2>
    <div class="m03-card-grid m03-card-grid--four">
        @foreach($publishedSections->posts('photo', collect($homeSections['photos'] ?? [])->concat($homeSections['features'] ?? [])->unique('PostSlug')->take(4)) as $post)
            @include('front.dabory.pro.news.dbrx2610.families.m03.partials.card', ['cardPost' => $post, 'videoCard' => false, 'showExcerpt' => false])
        @endforeach
    </div>
@endcomponent
