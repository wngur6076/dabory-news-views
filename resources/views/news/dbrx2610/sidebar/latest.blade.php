@php
    $latestNewsCaption = (string) $newsUi['LatestNewsCaption'];
    $savedLatestNewsCaption = (string) $publishedSections->field('side-latest', 'SectionName', $latestNewsCaption);
@endphp
@if($publishedSections->hasPlacement('side-latest') || ($latestNewsCaption !== '' && !empty($pslcPosts)))
    @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'side-latest', 'class' => 'dbr-news-latest-side', 'tag' => 'section', 'kind' => 'news', 'order' => '230', 'name' => $latestNewsCaption, 'limit' => '5', 'publishedSections' => $publishedSections ?? null])
        <h2>{{ $savedLatestNewsCaption }}</h2>
        @if($publishedSections->widgetHtml('side-latest') !== null)
            {!! $publishedSections->widgetHtml('side-latest') !!}
        @else
        @foreach($pslcPosts as $sectionPost)
            <a href="{{ $newsUrl($sectionPost) }}">{{ $decodeText($sectionPost['PostTitle'] ?? '') }}</a>
        @endforeach
        @endif
    @endcomponent
@endif
