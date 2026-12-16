@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'trending', 'class' => 'm03-section m03-ranking', 'kind' => 'news', 'order' => '120', 'name' => '많이 본 뉴스', 'limit' => '5', 'publishedSections' => $publishedSections])
    <h2 class="m03-heading">{{ $publishedSections->field('trending', 'SectionName', '많이 본 뉴스') }}<a class="m03-more" href="{{ route('list-webzine', ['category' => 'all']) }}" aria-label="많이 본 뉴스 더보기">MORE ›</a></h2>
    <ol class="m03-ranking-list">
        @foreach($publishedSections->posts('trending', collect($homeSections['topics'] ?? [])->take(5)) as $post)
            <li><span class="m03-rank" aria-hidden="true">{{ $loop->iteration }}</span><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] ?? '' }}</a></li>
        @endforeach
    </ol>
@endcomponent
@php($industryPosts = $publishedSections->posts('exclusive', collect($homeSections['exclusive'] ?? [])->take(2)->concat(collect($homeSections['interviews'] ?? [])->take(3))))
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'exclusive', 'class' => 'm03-section m03-industry', 'kind' => 'news', 'order' => '220', 'name' => '산업', 'limit' => '5', 'publishedSections' => $publishedSections])
    <h2 class="m03-heading">{{ $publishedSections->field('exclusive', 'SectionName', '산업') }}<a class="m03-more" href="{{ route('list-webzine', ['category' => 'news-industry']) }}" aria-label="산업 더보기">MORE ›</a></h2>
    <div class="m03-industry-grid">
        @foreach($industryPosts->take(2) as $post)
            @include('front.dabory.pro.news.dbrx2610.families.m03.partials.card', ['cardPost' => $post, 'videoCard' => false, 'showExcerpt' => false])
        @endforeach
    </div>
    <div class="m03-compact-list">
        @foreach($industryPosts->slice(2) as $post)
            @include('front.dabory.pro.news.dbrx2610.families.m03.partials.compact', ['compactPost' => $post, 'textOnly' => false, 'roundImage' => false, 'showExcerpt' => false])
        @endforeach
    </div>
@endcomponent
    @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'square-ad', 'class' => 'm03-widget', 'kind' => 'widget', 'order' => '230', 'name' => '사이드 배너', 'limit' => '1', 'publishedSections' => $publishedSections])
        @include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => 'square-ad', 'showTitle' => false, 'preferMediaImage' => true])
    @endcomponent
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'opinion', 'class' => 'm03-section m03-opinion', 'kind' => 'news', 'order' => '330', 'name' => '오피니언', 'limit' => '4', 'publishedSections' => $publishedSections])
    <h2 class="m03-heading">{{ $publishedSections->field('opinion', 'SectionName', '오피니언') }}<a class="m03-more" href="{{ route('list-webzine', ['category' => 'news-opinion']) }}" aria-label="오피니언 더보기">MORE ›</a></h2>
    <div class="m03-compact-list">
        @foreach($publishedSections->posts('opinion', collect($homeSections['opinion'] ?? [])->take(4)) as $post)
            @include('front.dabory.pro.news.dbrx2610.families.m03.partials.compact', ['compactPost' => $post, 'textOnly' => false, 'roundImage' => true, 'showExcerpt' => false])
        @endforeach
    </div>
@endcomponent
