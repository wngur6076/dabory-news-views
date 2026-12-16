@php($posts = $publishedSections->posts('economy', $m04Fallback('feed', 8))->values())
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'economy', 'class' => 'm04-economy m04-block', 'kind' => 'news', 'order' => 160, 'name' => '경제', 'limit' => 8, 'publishedSections' => $publishedSections])
    @include($m04View . 'partials.heading', ['title' => $publishedSections->field('economy', 'SectionName', '경제'), 'category' => 'news-economy', 'linked' => true])
    <div class="m04-economy__grid">
        @foreach($posts as $post)
            @include($m04View . 'partials.compact')
        @endforeach
    </div>
@endcomponent
@php($posts = $publishedSections->posts('industry', $m04Fallback('topics', 5))->values())
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'industry', 'class' => 'm04-industry m04-block', 'kind' => 'news', 'order' => 170, 'name' => '산업현장', 'limit' => 5, 'publishedSections' => $publishedSections])
    @include($m04View . 'partials.heading', ['title' => $publishedSections->field('industry', 'SectionName', '산업현장'), 'category' => 'news-industry', 'linked' => true])
    <div class="m04-split-feature">
        @if($post = $posts->first())
            @include($m04View . 'partials.card', ['excerpt' => true])
        @endif
        <div>@foreach($posts->skip(1) as $post) @include($m04View . 'partials.compact') @endforeach</div>
    </div>
@endcomponent
@php($posts = $publishedSections->posts('life', $m04Fallback('interviews', 8))->values())
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'life', 'class' => 'm04-life m04-block', 'kind' => 'news', 'order' => 180, 'name' => '라이프', 'limit' => 8, 'publishedSections' => $publishedSections])
    @include($m04View . 'partials.heading', ['title' => $publishedSections->field('life', 'SectionName', '라이프'), 'category' => 'news-life', 'linked' => true])
    <div class="m04-two-cards">
        @foreach($posts->take(2) as $post) @include($m04View . 'partials.card') @endforeach
    </div>
    <div class="m04-text-links m04-two-columns">
        @foreach($posts->skip(2) as $post)<a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] ?? '' }}</a>@endforeach
    </div>
@endcomponent
