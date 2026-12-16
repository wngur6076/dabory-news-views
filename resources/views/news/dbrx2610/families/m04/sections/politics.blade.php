@php($posts = $publishedSections->posts('politics', $m04Fallback('photos', 4))->values())
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'politics', 'class' => 'm04-side-grid m04-block', 'kind' => 'news', 'order' => 210, 'name' => '정책', 'limit' => 4, 'publishedSections' => $publishedSections])
    @include($m04View . 'partials.heading', ['title' => $publishedSections->field('politics', 'SectionName', '정책'), 'category' => 'news-policy'])
    <div class="m04-two-cards">
        @foreach($posts as $post) @include($m04View . 'partials.card') @endforeach
    </div>
@endcomponent
