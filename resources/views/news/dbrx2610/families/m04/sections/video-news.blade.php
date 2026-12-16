@php($videoNews = $publishedSections->posts('video-news', $m04Fallback('feed', 1, 2))->filter($newsUrl)->values())
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'video-news', 'class' => 'm04-video-news m04-block', 'kind' => 'news', 'order' => 450, 'name' => '동영상뉴스', 'limit' => 1, 'publishedSections' => $publishedSections])
    @include($m04View . 'partials.heading', ['title' => $publishedSections->field('video-news', 'SectionName', '동영상뉴스'), 'category' => 'all'])
    @foreach($videoNews as $row)
        <div class="m04-video-news__box">
            <a href="{{ $newsUrl($row) }}">
                <span class="m04-video-news__media" aria-hidden="true">@if($imageUrl($row) !== '')<img src="{{ $imageUrl($row) }}" alt="" loading="lazy">@endif @if(!empty($row['IsVideo']))<span class="m04-video-news__play" aria-hidden="true"></span>@endif</span>
                <h3>{{ $row['PostTitle'] ?? '' }}</h3>
            </a>
        </div>
    @endforeach
@endcomponent
