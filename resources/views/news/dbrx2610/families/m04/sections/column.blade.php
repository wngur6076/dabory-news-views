@php($posts = $publishedSections->posts('issue-focus', $m04Fallback('exclusive', 3))->concat($publishedSections->posts('recommended', $m04Fallback('features', 8)))->unique(function ($row) use ($newsUrl) { return $newsUrl($row); })->take(4)->values())
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'issue-focus', 'class' => 'm04-hot', 'kind' => 'news', 'order' => 150, 'name' => 'HOT 이슈', 'limit' => 3, 'publishedSections' => $publishedSections])
    @include($m04View . 'partials.heading', ['title' => $publishedSections->field('issue-focus', 'SectionName', 'HOT 이슈'), 'category' => 'all'])
    <div class="m04-hot__box">
        @if($post = $posts->first())
            <div class="m04-hot__lead">@include($m04View . 'partials.compact', ['excerpt' => true])</div>
        @endif
        <div class="m04-hot__related">
            @foreach($posts->skip(1) as $post)
                @include($m04View . 'partials.compact')
            @endforeach
        </div>
    </div>
@endcomponent
