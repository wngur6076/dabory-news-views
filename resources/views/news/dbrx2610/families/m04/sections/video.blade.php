@php($posts = $publishedSections->posts('photo-news', $m04Fallback('photos', 3))->values())
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'photo-news', 'class' => 'm04-side-photo m04-block', 'kind' => 'news', 'order' => 250, 'name' => '포토뉴스', 'limit' => 3, 'publishedSections' => $publishedSections])
    @include($m04View . 'partials.heading', ['title' => $publishedSections->field('photo-news', 'SectionName', '포토뉴스'), 'category' => 'all', 'query' => ['view' => 'gallery']])
    <div data-m04-slider class="m04-slider" aria-roledescription="carousel" aria-label="포토뉴스">
        @foreach($posts as $post)
            <div data-m04-panel @if(!$loop->first) hidden @endif>@include($m04View . 'partials.card', ['overlay' => true])</div>
        @endforeach
        @include($m04View . 'partials.slider-controls', ['count' => $posts->count(), 'label' => '포토뉴스'])
    </div>
@endcomponent
@include($m04View . 'partials.banner', ['key' => 'sidebar-bottom-ad', 'name' => '사이드 하단 광고', 'order' => 260])
