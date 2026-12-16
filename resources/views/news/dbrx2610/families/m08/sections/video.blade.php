<header class="m08-video-heading"><h2>{{ $sectionName }}</h2><a href="{{ route('list-webzine', ['category' => 'all']) }}">더보기</a></header>
<div class="m08-video-frame">
    @if($publishedSections->widgetHtml($sectionKey) !== null)
        {!! $publishedSections->widgetHtml($sectionKey) !!}
    @elseif($sectionKind === 'widget')
        @include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => $sectionKey, 'fallbackImage' => '', 'eagerLoad' => false])
    @elseif($sectionPosts->isNotEmpty())
        <div data-m08-carousel data-m08-interval="6000" role="region" aria-roledescription="carousel" aria-label="{{ $sectionName }}">
            <div class="m08-carousel-viewport">
                @foreach($sectionPosts as $post)
                    <article class="m08-video-card m08-tile-slide" @if(!$loop->first) hidden @endif>
                        <a class="m08-video-picture" href="{{ $newsUrl($post) }}" tabindex="-1" aria-hidden="true">
                            <img src="{{ $imageUrl($post) }}" alt="" width="330" height="328" loading="lazy">
                            @if(!empty($post['IsVideo']))<span class="m08-video-play" aria-hidden="true"></span>@endif
                        </a>
                        <h3><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a></h3>
                    </article>
                @endforeach
            </div>
            <div class="m08-carousel-controls" hidden><button type="button" data-m08-prev aria-label="이전 기사">‹</button><button type="button" data-m08-pause aria-pressed="false" aria-label="자동 전환 일시정지">Ⅱ</button><button type="button" data-m08-next aria-label="다음 기사">›</button></div>
        </div>
    @endif
</div>
