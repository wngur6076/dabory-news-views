@php($videoPosts = $publishedSections->posts('video', collect($homeSections['features'] ?? [])->take(1)))
<div class="m03-video">
    @if($publishedSections->visible('video') || $publishedSections->visible('general'))
        <h2 class="m03-heading">{{ $publishedSections->field('video', 'SectionName', '영상뉴스') }}<a class="m03-more" href="{{ route('list-webzine', ['category' => 'all']) }}" aria-label="영상뉴스 더보기">MORE ›</a></h2>
    @endif
    <div class="m03-video-grid">
        @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'video', 'class' => 'm03-video-feature', 'kind' => $publishedSections->field('video', 'SectionKind') === 'widget' ? 'widget' : 'news', 'numberingKind' => 'widget', 'order' => '200', 'name' => '영상뉴스', 'limit' => '1', 'publishedSections' => $publishedSections])
            @if($publishedSections->widgetHtml('video') !== null)
                {!! $publishedSections->widgetHtml('video') !!}
            @elseif($publishedSections->field('video', 'SectionKind') === 'widget')
                @include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => 'video'])
            @else
                @foreach($videoPosts as $post)
                    @include('front.dabory.pro.news.dbrx2610.families.m03.partials.card', ['cardPost' => $post, 'videoCard' => !empty($post['IsVideo']), 'showExcerpt' => false])
                @endforeach
            @endif
        @endcomponent
        @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'general', 'class' => 'm03-story-list', 'kind' => 'news', 'order' => '210', 'name' => '주요 소식', 'limit' => '4', 'publishedSections' => $publishedSections])
            @foreach($publishedSections->posts('general', collect($homeSections['headlines'] ?? [])->concat($homeSections['interviews'] ?? [])->unique('PostSlug')->take(4)) as $post)
                @include('front.dabory.pro.news.dbrx2610.families.m03.partials.compact', ['compactPost' => $post, 'textOnly' => false, 'roundImage' => false, 'showExcerpt' => false])
            @endforeach
        @endcomponent
    </div>
</div>
<div class="m03-news-columns">
    @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'economy', 'class' => 'm03-section m03-economy', 'kind' => 'news', 'order' => '300', 'name' => '경제', 'limit' => '11', 'publishedSections' => $publishedSections])
        <h2 class="m03-heading">{{ $publishedSections->field('economy', 'SectionName', '경제') }}<a class="m03-more" href="{{ route('list-webzine', ['category' => 'news-economy']) }}" aria-label="경제 더보기">MORE ›</a></h2>
        <div class="m03-compact-list">
            @foreach($publishedSections->posts('economy', $m03Fallback('features', 11)) as $post)
                @include('front.dabory.pro.news.dbrx2610.families.m03.partials.compact', ['compactPost' => $post, 'textOnly' => !in_array($loop->index, [0, 5], true), 'roundImage' => false, 'showExcerpt' => false])
            @endforeach
        </div>
    @endcomponent
    @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'it', 'class' => 'm03-section m03-it', 'kind' => 'news', 'order' => '310', 'name' => 'IT·과학', 'limit' => '6', 'publishedSections' => $publishedSections])
        <h2 class="m03-heading">{{ $publishedSections->field('it', 'SectionName', 'IT·과학') }}<a class="m03-more" href="{{ route('list-webzine', ['category' => 'all']) }}" aria-label="뉴스 더보기">MORE ›</a></h2>
        @foreach($publishedSections->posts('it', $m03Fallback('topics', 6)) as $post)
            @if($loop->index % 3 === 0)
                @include('front.dabory.pro.news.dbrx2610.families.m03.partials.card', ['cardPost' => $post, 'videoCard' => false, 'showExcerpt' => false])
            @else
                @include('front.dabory.pro.news.dbrx2610.families.m03.partials.compact', ['compactPost' => $post, 'textOnly' => true, 'roundImage' => false, 'showExcerpt' => false])
            @endif
        @endforeach
    @endcomponent
</div>
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'mini-ad', 'class' => 'm03-widget', 'kind' => 'widget', 'order' => '320', 'name' => '경제 배너', 'limit' => '1', 'publishedSections' => $publishedSections])
    @include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => 'mini-ad', 'showTitle' => false, 'preferMediaImage' => true])
@endcomponent
