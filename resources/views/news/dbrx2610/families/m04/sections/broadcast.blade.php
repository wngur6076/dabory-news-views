@php($broadcasts = $publishedSections->posts('broadcast', $m04Fallback('topics', 3))->filter($newsUrl)->values())
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'broadcast', 'class' => 'm04-broadcast m04-block', 'kind' => 'news', 'order' => 460, 'name' => '방송', 'limit' => 3, 'publishedSections' => $publishedSections])
    @include($m04View . 'partials.heading', ['title' => $publishedSections->field('broadcast', 'SectionName', '방송'), 'category' => 'all'])
    @if($broadcasts->isNotEmpty())
        <ul class="m04-broadcast__list">
            @foreach($broadcasts as $row)
                <li><a href="{{ $newsUrl($row) }}">
                    @if($imageUrl($row) !== '')<img src="{{ $imageUrl($row) }}" alt="" loading="lazy">@endif
                    <h3>{{ $row['PostTitle'] ?? '' }}</h3>
                </a></li>
            @endforeach
        </ul>
    @endif
@endcomponent
