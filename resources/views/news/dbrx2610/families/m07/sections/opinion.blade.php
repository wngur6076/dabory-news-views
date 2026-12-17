@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'opinion', 'class' => 'm07-opinion', 'tag' => 'section', 'kind' => 'news', 'order' => '110', 'name' => '지금 뜨는 뉴스', 'limit' => '8', 'publishedSections' => $publishedSections])
        <h2 class="m07-heading">{{ $m07Caption('opinion', '지금 뜨는 뉴스', ['칼럼']) }}</h2>
        @if($publishedSections->widgetHtml('opinion') !== null)
            {!! $publishedSections->widgetHtml('opinion') !!}
        @else
        @php($trendingPosts = $publishedSections->posts('opinion', $homeSections['opinion']->take(8)))
        <div class="m07-trending-pages" data-m07-filter data-m07-limit="{{ $trendingPosts->count() }}" data-m07-page-size="4">
        @foreach($trendingPosts as $post)
            <article data-m07-card="" @if($loop->index >= 4) hidden @endif>
                <div class="m07-trending-copy">
                    <h3><a href="{{ $newsUrl($post) }}">@if(!empty($post['Category']))<span>{{ $post['Category'] }}</span> @endif{{ $post['PostTitle'] }}</a></h3>
                    <p>{{ $post['PostExcerpt'] ?? '' }}</p>
                    <small>{{ $post['Reporter'] ?? '' }}</small>
                </div>
                <a class="m07-trending-image" href="{{ $newsUrl($post) }}" aria-label="{{ $post['PostTitle'] }}"><img src="{{ $imageUrl($post) }}" alt="" width="90" height="90" loading="lazy"></a>
            </article>
        @endforeach
        @include('front.dabory.pro.news.dbrx2610.families.m07.partials.pager')
        </div>
        @endif
    @endcomponent
