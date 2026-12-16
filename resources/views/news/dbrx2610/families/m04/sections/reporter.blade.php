@php($posts = $publishedSections->posts('reporter-notes', $m04Fallback('exclusive', 4))->values())
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'reporter-notes', 'class' => 'm04-focus m04-block', 'kind' => 'news', 'order' => 400, 'name' => '포커스뉴스', 'limit' => 4, 'publishedSections' => $publishedSections])
    @include($m04View . 'partials.heading', ['title' => $publishedSections->field('reporter-notes', 'SectionName', '포커스뉴스'), 'category' => 'all', 'more' => false])
    @foreach($posts as $post)
        @include($m04View . 'partials.compact', ['excerpt' => true])
    @endforeach
@endcomponent
