@php
    $shorts = $publishedSections->posts('shorts', $m04Fallback('photos', 3))->filter($newsUrl)->values();
@endphp
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'shorts', 'class' => 'm04-shorts m04-block', 'kind' => 'widget', 'numberingKind' => 'news', 'order' => 250, 'name' => '인기숏츠', 'limit' => 3, 'publishedSections' => $publishedSections])
    @include($m04View . 'partials.heading', ['title' => $publishedSections->field('shorts', 'SectionName', '인기숏츠'), 'category' => 'all'])
    @if($shorts->isNotEmpty())
        <div class="m04-shorts__box" data-m04-slider data-m04-autoplay="false" aria-roledescription="carousel" aria-label="인기숏츠">
            <div class="m04-shorts__slides">
                @foreach($shorts as $row)
                    @php
                        $shortEmbed = \App\Services\NewsSectionArticleService::youtubeEmbedUrl($newsUrl($row));
                        $shortTitle = !empty($row['WidgetRow']) ? (trim($row['PostExcerpt'] ?? '') ?: ($row['PostTitle'] ?? '')) : ($row['PostTitle'] ?? '');
                    @endphp
                    @if($shortEmbed !== '')
                    <div class="m04-shorts__slide" data-m04-panel @if(!$loop->first) hidden @endif>
                        <div class="m04-shorts__media">
                            <iframe data-m04-video-src="{{ $shortEmbed }}" @if($loop->first) src="{{ $shortEmbed }}" @endif title="{{ $shortTitle }}" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                        </div>
                        <div class="m04-shorts__caption"><h3><a href="{{ $newsUrl($row) }}" target="_blank" rel="noopener noreferrer">{{ $shortTitle }}</a></h3></div>
                    </div>
                    @else
                    <a class="m04-shorts__slide" href="{{ $newsUrl($row) }}" data-m04-panel @if(!$loop->first) hidden @endif>
                        <span class="m04-shorts__media" aria-hidden="true">@if($imageUrl($row) !== '')<img src="{{ $imageUrl($row) }}" alt="" loading="lazy">@endif</span>
                        <span class="m04-shorts__top" aria-hidden="true"><span class="m04-shorts__meta"><b>{{ $publishedSections->field('shorts', 'SectionName', '인기숏츠') }}</b><small>{{ $row['Category'] ?? '' }}</small></span></span>
                        @if(!empty($row['IsVideo']))<span class="m04-shorts__play" aria-hidden="true"></span>@endif
                        <div class="m04-shorts__caption"><h3>{{ $row['PostTitle'] ?? '' }}</h3></div>
                    </a>
                    @endif
                @endforeach
            </div>
            <div class="m04-shorts__controls">
                <button type="button" data-m04-prev aria-label="이전 숏츠">‹</button>
                <span><b data-m04-current>1</b> / {{ $shorts->count() }}</span>
                <button type="button" data-m04-next aria-label="다음 숏츠">›</button>
            </div>
        </div>
    @endif
@endcomponent
