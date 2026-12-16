@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'most-viewed', 'class' => 'm07-ranking', 'tag' => 'section', 'kind' => 'news', 'order' => '230', 'name' => '가장 많이 본 뉴스', 'limit' => '5', 'publishedSections' => $publishedSections])
        <h2 class="m07-heading">{{ $publishedSections->field('most-viewed', 'SectionName', '가장 많이 본 뉴스') }}</h2>
        @if($publishedSections->widgetHtml('most-viewed') !== null)
            {!! $publishedSections->widgetHtml('most-viewed') !!}
        @else
        <ol>
            @foreach($publishedSections->posts('most-viewed', $homeSections['headlines']->concat($m07Pool)->unique('PostSlug')->take(5)) as $post)
                <li><a href="{{ $newsUrl($post) }}"><span class="m07-ranking__number">{{ $loop->iteration }}</span><h3>{{ $post['PostTitle'] }}</h3><small>{{ $post['Reporter'] ?? '' }}</small></a></li>
            @endforeach
        </ol>
        @endif
    @endcomponent
