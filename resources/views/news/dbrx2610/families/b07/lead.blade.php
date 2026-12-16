@php
    $leadRows = $publishedSections->posts('list-lead', $newsPosts->getCollection()->take(5));
    $photoRows = $publishedSections->posts('list-highlights', collect($pslcPosts)->concat($pslaPosts)->unique('PostSlug')->take(3));
@endphp
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'list-lead', 'class' => 'b07-lead', 'tag' => 'section', 'kind' => 'news', 'order' => '80', 'name' => '섹션 주요뉴스', 'limit' => '5', 'publishedSections' => $publishedSections])
    @foreach($leadRows as $item)
        <article class="{{ $loop->first ? 'b07-lead__primary' : 'b07-lead__small' }}">
            <a href="{{ $newsUrl($item) }}"><img src="{{ $imageUrl($item) }}" alt="" @if(!$loop->first) loading="lazy" @endif></a>
            <div><h2><a href="{{ $newsUrl($item) }}">{{ $item['PostTitle'] }}</a></h2><p>{{ $item['PostExcerpt'] ?? '' }}</p></div>
        </article>
    @endforeach
@endcomponent
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'list-highlights', 'class' => 'b07-highlights', 'tag' => 'section', 'kind' => 'news', 'order' => '85', 'name' => '섹션 포토뉴스', 'limit' => '3', 'publishedSections' => $publishedSections])
    @foreach($photoRows as $item)
        <article><a href="{{ $newsUrl($item) }}"><div class="b07-highlights__image"><img src="{{ $imageUrl($item) }}" alt="" loading="lazy"><span>{{ $item['Category'] ?? '' }}</span></div><h2>{{ $item['PostTitle'] }}</h2></a></article>
    @endforeach
@endcomponent
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'list-banner', 'class' => 'b07-banner', 'tag' => 'div', 'kind' => 'widget', 'order' => '90', 'name' => '섹션 중단 배너', 'limit' => '1', 'publishedSections' => $publishedSections])
    @include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => 'list-banner', 'fallbackImage' => $leadRows->isNotEmpty() ? msset('/themes/' . env('DBR_THEME', 'nsh07m07b01x') . '/pro/resources/assets/m07/list-ad.jpg') : ''])
@endcomponent
