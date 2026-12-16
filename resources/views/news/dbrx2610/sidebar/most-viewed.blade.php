@if($publishedSections->hasPlacement('most-viewed') || ($newsUi['MostViewedCaption'] !== '' && !empty($pslaPosts)))
    @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'most-viewed', 'class' => 'dbr-news-most-viewed', 'tag' => 'section', 'kind' => 'news', 'order' => '200', 'name' => '많이 본 뉴스', 'limit' => '10', 'publishedSections' => $publishedSections ?? null])
        <h2>{{ $publishedSections->field('most-viewed', 'SectionName', $newsUi['MostViewedCaption']) }}</h2>
        @if($publishedSections->widgetHtml('most-viewed') !== null)
            {!! $publishedSections->widgetHtml('most-viewed') !!}
        @else
        <ol>
            @foreach($pslaPosts as $rank => $sectionPost)
                <li>
                    <em>{{ $rank + 1 }}</em>
                    <a href="{{ $newsUrl($sectionPost) }}">{{ $decodeText($sectionPost['PostTitle'] ?? '') }}</a>
                    <img src="{{ $imageUrl($sectionPost) }}" alt="" loading="lazy">
                </li>
            @endforeach
        </ol>
        @endif
    @endcomponent
@endif
