<div class="m04-digest" style="order: 410">
    @foreach([['economy-bottom', 'feed', '경제', 'news-economy'], ['society-bottom', 'features', '사회', 'news-society']] as [$key, $slot, $title, $category])
        @php($posts = $publishedSections->posts($key, $m04Fallback($slot, 4))->values())
        @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => $key, 'class' => 'm04-block', 'kind' => 'news', 'order' => 410 + $loop->index, 'name' => $title, 'limit' => 4, 'publishedSections' => $publishedSections])
            @include($m04View . 'partials.heading', ['title' => $publishedSections->field($key, 'SectionName', $title), 'more' => 'plain'])
            @if($post = $posts->first())
                @include($m04View . 'partials.card', ['excerpt' => true])
            @endif
            @foreach($posts->skip(1) as $post)
                @include($m04View . 'partials.compact')
            @endforeach
        @endcomponent
    @endforeach
</div>
