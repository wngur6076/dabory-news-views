@if($publishedSections->hasPlacement('side-photo') || ($newsUi['PhotoNewsCaption'] !== '' && !empty($pslbPosts)))
    @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'side-photo', 'class' => 'dbr-news-side-photo-news', 'tag' => 'section', 'kind' => 'news', 'order' => '220', 'name' => '포토뉴스', 'limit' => '8', 'publishedSections' => $publishedSections ?? null])
        <h2>{{ $publishedSections->field('side-photo', 'SectionName', $newsUi['PhotoNewsCaption']) }}</h2>
        @if($publishedSections->widgetHtml('side-photo') !== null)
            {!! $publishedSections->widgetHtml('side-photo') !!}
        @else
        <div data-news-slider data-slider-loop="true">
            <div class="m62-main__slider-viewport" data-slider-viewport>
                <div class="m62-main__slider-track" data-slider-track>
                    @foreach($pslbPosts as $sectionPost)
                        <article class="m62-main__slide" data-news-slide>
                            <a href="{{ $newsUrl($sectionPost) }}" draggable="false"><img src="{{ $imageUrl($sectionPost) }}" alt="{{ $decodeText($sectionPost['PostTitle'] ?? '') }}" loading="lazy" draggable="false"></a>
                            <h3><a href="{{ $newsUrl($sectionPost) }}">{{ $decodeText($sectionPost['PostTitle'] ?? '') }}</a></h3>
                        </article>
                    @endforeach
                </div>
            </div>
            <div class="dbr-news-slider-count" @if(count($pslbPosts) < 2) hidden @endif>
                <button type="button" data-slide-prev aria-label="이전 포토뉴스">‹</button>
                <span aria-live="polite" aria-atomic="true"><strong data-slide-current>{{ count($pslbPosts) ? 1 : 0 }}</strong> / <span data-slide-total>{{ count($pslbPosts) }}</span></span>
                <button type="button" data-slide-next aria-label="다음 포토뉴스">›</button>
            </div>
        </div>
        @endif
    @endcomponent
@endif
