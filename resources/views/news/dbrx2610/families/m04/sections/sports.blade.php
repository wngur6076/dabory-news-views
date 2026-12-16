@php($sports = $publishedSections->posts('sports', $m04Fallback('feed', 3, 4))->filter($newsUrl)->values())
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'sports', 'class' => 'm04-sports m04-block', 'kind' => 'news', 'order' => 470, 'name' => '스포츠종합', 'limit' => 4, 'publishedSections' => $publishedSections])
    @include($m04View . 'partials.heading', ['title' => $publishedSections->field('sports', 'SectionName', '스포츠종합'), 'category' => 'all'])
    @if($sports->isNotEmpty())
        <ul class="m04-sports__list">
            @foreach($sports as $row)
                <li><a href="{{ $newsUrl($row) }}">{{ $row['PostTitle'] ?? '' }}</a></li>
            @endforeach
        </ul>
    @endif
@endcomponent
