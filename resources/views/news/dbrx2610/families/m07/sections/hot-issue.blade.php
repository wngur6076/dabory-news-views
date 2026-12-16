@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'hot-issue', 'class' => 'm07-issue-section', 'tag' => 'section', 'kind' => 'news', 'order' => '200', 'name' => '라이프 & 피처', 'limit' => '3', 'publishedSections' => $publishedSections])
    <h2 class="m07-heading">{{ $m07Caption('hot-issue', '라이프 & 피처', ['핫이슈', '라이프']) }}</h2>
    @if($publishedSections->widgetHtml('hot-issue') !== null)
        {!! $publishedSections->widgetHtml('hot-issue') !!}
    @else
    <div class="m07-issue">
        @foreach($publishedSections->posts('hot-issue', $homeSections['features']->take(3)) as $post)
            <article>
                <div><span>{{ $post['Category'] ?? '' }}</span><h3><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a></h3><p>{{ $post['PostExcerpt'] ?? '' }}</p>@include('front.dabory.pro.news.dbrx2610.families.m07.partials.meta')</div>
                <a href="{{ $newsUrl($post) }}" tabindex="-1" aria-hidden="true"><img src="{{ $imageUrl($post) }}" alt="" width="350" height="200" loading="lazy"></a>
            </article>
        @endforeach
    </div>
    @endif
@endcomponent
