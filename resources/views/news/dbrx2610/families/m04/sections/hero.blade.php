@php
    $leadPosts = $publishedSections->posts('hero', $m04Fallback('hero', 3))->values();
    $slides = $publishedSections->posts('headline-news', $m04Fallback('headlines', 4))->values();
    $railPosts = $publishedSections->posts('breaking', $m04Fallback('topics', 5))->values();
@endphp
<div class="m04-headline">
    @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'hero', 'class' => 'm04-headline__text', 'kind' => 'news', 'order' => 100, 'name' => '주요뉴스', 'limit' => 3, 'publishedSections' => $publishedSections])
        @foreach($leadPosts as $post)
            <article><span class="ref04-eyebrow">{{ sprintf('%02d', $loop->iteration) }} · {{ !empty($post['Category']) && !is_numeric($post['Category']) ? $post['Category'] : '주요뉴스' }}</span><a href="{{ $newsUrl($post) }}"><h3>{{ $post['PostTitle'] ?? '' }}</h3><p>{{ strip_tags($post['PostExcerpt'] ?? '') }}</p></a></article>
        @endforeach
    @endcomponent
    @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'headline-news', 'class' => 'm04-headline__visual', 'kind' => 'news', 'order' => 110, 'name' => '헤드라인', 'limit' => 4, 'publishedSections' => $publishedSections])
        <div class="m04-slider" data-m04-slider aria-roledescription="carousel" aria-label="헤드라인">
            <div class="m04-slider__panels">
                @foreach($slides as $post)
                    <div data-m04-panel @if(!$loop->first) hidden @endif>
                        @include($m04View . 'partials.card', ['overlay' => true, 'excerpt' => true, 'eager' => $loop->first])
                    </div>
                @endforeach
            </div>
            @include($m04View . 'partials.slider-controls', ['count' => $slides->count(), 'label' => '헤드라인'])
        </div>
    @endcomponent
    @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'breaking', 'class' => 'm04-headline__rail', 'kind' => 'news', 'order' => 120, 'name' => '최신 주요뉴스', 'limit' => 5, 'publishedSections' => $publishedSections])
        <h2 class="ref04-rail-heading">실시간 주요 뉴스</h2>
        @foreach($railPosts as $post)
            @include($m04View . 'partials.compact')
        @endforeach
    @endcomponent
</div>
