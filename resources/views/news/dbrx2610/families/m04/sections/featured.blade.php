@php
    $posts = $publishedSections->posts('recommended', $m04Fallback('features', 11))->values();
    $ticker = $publishedSections->posts('news-ticker', $m04Fallback('feed', 4))->values();
@endphp
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'news-ticker', 'class' => 'm04-ticker', 'kind' => 'news', 'order' => 130, 'name' => '실시간뉴스', 'limit' => 4, 'publishedSections' => $publishedSections])
    <h2>{{ $publishedSections->field('news-ticker', 'SectionName', '실시간뉴스') }}</h2>
    <div data-m04-slider class="m04-slider">
        @foreach($ticker as $post)
            <a data-m04-panel href="{{ $newsUrl($post) }}" @if(!$loop->first) hidden @endif>{{ $post['PostTitle'] ?? '' }}</a>
        @endforeach
        @include($m04View . 'partials.slider-controls', ['count' => $ticker->count(), 'label' => '실시간뉴스'])
    </div>
@endcomponent
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'recommended', 'class' => 'm04-recommended', 'kind' => 'news', 'order' => 140, 'name' => '추천뉴스', 'limit' => 11, 'publishedSections' => $publishedSections])
    <div class="m04-three-cards">
        @foreach($posts->take(3) as $post)
            @include($m04View . 'partials.card')
        @endforeach
    </div>
    <div class="m04-news-briefs">
        <div>
            @foreach($posts->slice(3, 2) as $post)
                @include($m04View . 'partials.compact', ['excerpt' => true])
            @endforeach
        </div>
        <div class="m04-text-links">
            @foreach($posts->skip(5) as $post)
                <a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] ?? '' }}</a>
            @endforeach
        </div>
    </div>
@endcomponent
