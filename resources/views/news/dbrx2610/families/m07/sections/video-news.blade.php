@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'video-news', 'class' => 'm07-video', 'tag' => 'section', 'kind' => 'news', 'order' => '500', 'name' => '동영상 뉴스', 'limit' => '4', 'publishedSections' => $publishedSections])
    <h2 class="m07-heading">{{ $publishedSections->field('video-news', 'SectionName', '동영상 뉴스') }}</h2>
    @if($publishedSections->widgetHtml('video-news') !== null)
        {!! $publishedSections->widgetHtml('video-news') !!}
    @else
    <div class="m07-video-grid">
        @foreach($publishedSections->posts('video-news', $homeSections['photos']->take(4)) as $post)
            <article><a href="{{ $newsUrl($post) }}"><span class="m07-video__image"><img src="{{ $imageUrl($post) }}" alt="" width="200" height="125" loading="lazy">@if(!empty($post['IsVideo']))<span class="m07-play" aria-hidden="true">▶</span>@endif</span><h3>{{ $post['PostTitle'] }}</h3></a>@include('front.dabory.pro.news.dbrx2610.families.m07.partials.meta')</article>
        @endforeach
    </div>
    @endif
@endcomponent
