@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'latest-news', 'class' => 'm06-latest', 'tag' => 'section', 'kind' => 'news', 'order' => '100', 'name' => '최신기사', 'limit' => '12', 'publishedSections' => $publishedSections])
    @if($publishedSections->widgetHtml('latest-news') !== null)
        {!! $publishedSections->widgetHtml('latest-news') !!}
    @else
        <div data-m06-carousel data-m06-interval="5000" class="m06-latest__carousel" role="region" aria-roledescription="carousel" aria-label="최신기사">
            <div class="m06-viewport">
                @foreach($m06Latest->chunk(3) as $group)
                    <div class="m06-slide" @if(!$loop->first) hidden @endif>
                        @foreach($group as $post)
                            <article class="m06-latest__item"><span class="m06-category">{{ $post['Category'] ?? '' }}</span><h3><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a></h3><p>{{ $post['PostExcerpt'] ?? '' }}</p></article>
                        @endforeach
                    </div>
                @endforeach
            </div>
            <div class="m06-latest__more">@include('front.dabory.pro.news.dbrx2610.families.m06.partials.controls', ['autoplay' => true])</div>
        </div>
    @endif
@endcomponent
