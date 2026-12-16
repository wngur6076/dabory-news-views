<aside class="b07-sidebar" @if($publishedSections->configured()) data-published-sections @endif aria-label="분야별 뉴스">
    @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'most-viewed', 'class' => 'm07-ranking', 'tag' => 'section', 'kind' => 'news', 'order' => '110', 'name' => '가장 많이 본 기사', 'limit' => '5', 'publishedSections' => $publishedSections])
        <h2>가장 많이 본 기사</h2><ol>
            @foreach($publishedSections->posts('most-viewed', collect($pslaPosts)->take(5)) as $item)
                <li><a href="{{ $newsUrl($item) }}"><span class="m07-ranking__number">{{ $loop->iteration }}</span><h3>{{ $item['PostTitle'] }}</h3><img src="{{ $imageUrl($item) }}" alt="" loading="lazy"></a></li>
            @endforeach
        </ol>
    @endcomponent
    @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'side-ad', 'class' => 'b07-side-ad', 'tag' => 'div', 'kind' => 'widget', 'order' => '120', 'name' => '우측 배너', 'limit' => '1', 'publishedSections' => $publishedSections])
        @include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => 'side-ad', 'fallbackImage' => $newsUi['ListAdImage']])
    @endcomponent
    @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'side-latest', 'class' => 'b07-side-latest', 'tag' => 'section', 'kind' => 'news', 'order' => '130', 'name' => '주요뉴스', 'limit' => '4', 'publishedSections' => $publishedSections])
        <h2>{{ $publishedSections->field('side-latest', 'SectionName', '주요뉴스') }} <span aria-hidden="true">›</span></h2>
        @foreach($publishedSections->posts('side-latest', collect($pslcPosts)->take(4)) as $item)
            <a href="{{ $newsUrl($item) }}"><img src="{{ $imageUrl($item) }}" alt="" loading="lazy"><span>{{ $item['PostTitle'] }}</span></a>
        @endforeach
    @endcomponent
    @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'side-photo', 'class' => 'b07-side-photo', 'tag' => 'section', 'kind' => 'news', 'order' => '140', 'name' => '포토·동영상뉴스', 'limit' => '2', 'publishedSections' => $publishedSections])
        <h2>{{ $publishedSections->field('side-photo', 'SectionName', '포토·동영상뉴스') }} <span aria-hidden="true">›</span></h2>
        @foreach($publishedSections->posts('side-photo', collect($pslbPosts)->take(2)) as $item)
            <article><a href="{{ $newsUrl($item) }}"><img src="{{ $imageUrl($item) }}" alt="" loading="lazy"><h3>{{ $item['PostTitle'] }}</h3></a></article>
        @endforeach
    @endcomponent
    @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'side-opinion', 'class' => 'b07-side-opinion m07-opinion', 'tag' => 'section', 'kind' => 'news', 'order' => '150', 'name' => '칼럼', 'limit' => '4', 'publishedSections' => $publishedSections])
        <h2>{{ $publishedSections->field('side-opinion', 'SectionName', '칼럼') }}</h2>
        @foreach($publishedSections->posts('side-opinion', collect($pslaPosts)->slice(5, 4)) as $item)
            <article><div><h3><a href="{{ $newsUrl($item) }}">{{ $item['PostTitle'] }}</a></h3><small>{{ $item['Reporter'] ?? '' }}</small></div><img src="{{ $imageUrl($item) }}" alt="" loading="lazy"></article>
        @endforeach
    @endcomponent
</aside>
