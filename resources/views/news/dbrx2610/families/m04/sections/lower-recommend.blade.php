@php($recommended = $publishedSections->posts('lower-recommend', $m04Fallback('feed', 5))->filter($newsUrl)->values())
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'lower-recommend', 'class' => 'm04-lower-rec m04-block', 'kind' => 'news', 'order' => 480, 'name' => '추천뉴스', 'limit' => 5, 'publishedSections' => $publishedSections])
    @include($m04View . 'partials.heading', ['title' => $publishedSections->field('lower-recommend', 'SectionName', '추천뉴스'), 'category' => 'all', 'more' => false])
    @if($recommended->isNotEmpty())
        <div class="m04-lower-rec__box">
            @if($featured = $recommended->first())
                <a class="m04-lower-rec__big" href="{{ $newsUrl($featured) }}">
                    @if($imageUrl($featured) !== '')<img src="{{ $imageUrl($featured) }}" alt="" loading="lazy">@endif
                    <h3>{{ $featured['PostTitle'] ?? '' }}</h3>
                </a>
            @endif
            <div class="m04-lower-rec__thumbs">
                @foreach($recommended->skip(1) as $row)
                    <a href="{{ $newsUrl($row) }}" aria-label="{{ $row['PostTitle'] ?? '' }}">@if($imageUrl($row) !== '')<img src="{{ $imageUrl($row) }}" alt="" loading="lazy">@endif</a>
                @endforeach
            </div>
        </div>
    @endif
@endcomponent
