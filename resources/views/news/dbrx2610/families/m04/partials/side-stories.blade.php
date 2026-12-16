@foreach([['side-opinion', 'opinion', '오피니언', 'news-opinion'], ['side-industry', 'topics', '산업현장', 'news-industry']] as [$key, $slot, $title, $category])
    @php($posts = $publishedSections->posts($key, $m04Fallback($slot, 3))->values())
    @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => $key, 'class' => 'm04-side-stories m04-block', 'kind' => 'news', 'order' => 450 + $loop->index, 'name' => $title, 'limit' => 3, 'publishedSections' => $publishedSections])
        @include($m04View . 'partials.heading', ['title' => $publishedSections->field($key, 'SectionName', $title)])
        @foreach($posts as $post) @include($m04View . 'partials.compact') @endforeach
    @endcomponent
@endforeach
@include($m04View . 'partials.banner', ['key' => 'lower-side-ad', 'name' => '하단 사이드 광고', 'order' => 470])
