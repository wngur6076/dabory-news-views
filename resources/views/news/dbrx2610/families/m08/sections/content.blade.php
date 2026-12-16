@php
    $sectionKey = $m08Key($slot);
    $sectionName = $publishedSections->field($sectionKey, 'SectionName', $m08SectionNames[$slot] ?? $slot);
    $sectionKind = $publishedSections->field($sectionKey, 'SectionKind', $layout === 'widget' ? 'widget' : 'news');
    $fallbackSlots = ['hot-issue' => 'features', 'section-news' => 'exclusive', 'ranking' => 'headlines', 'photo' => 'photos', 'economy' => 'topics', 'opinion' => 'opinion', 'headlines' => 'headlines', 'real-estate' => 'realEstate', 'defense' => 'feed', 'deep-news' => 'features', 'reporters' => 'interviews', 'video-news' => 'photos'];
    $sectionPosts = $publishedSections->posts($sectionKey, $homeSections[$fallbackSlots[$slot] ?? $slot] ?? [])->values();
    $sectionTitle = $sectionName;
    $editorKind = $sectionKind === 'widget' ? 'widget' : ($layout === 'widget' ? 'widget' : 'news');
@endphp
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => $sectionKey, 'class' => 'm08-section m08-' . $layout . ($layout === 'widget' ? ' m08-banner-' . $slot : ''), 'tag' => 'section', 'kind' => $editorKind, 'numberingKind' => $slot === 'video-news' ? 'widget' : $editorKind, 'order' => $slot === 'gallery-ad' ? '210' : '200', 'name' => $sectionName, 'limit' => (string) $publishedSections->field($sectionKey, 'DisplayCount', 6), 'publishedSections' => $publishedSections])
    @if($layout === 'video')
        @include('front.dabory.pro.news.dbrx2610.families.m08.sections.video')
    @elseif($sectionKind === 'widget')
        @if($layout === 'widget')
            @include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => $sectionKey, 'fallbackImage' => '', 'preferMediaImage' => true, 'showTitle' => false, 'eagerLoad' => $slot === 'square-ad'])
        @elseif($publishedSections->widgetHtml($sectionKey) !== null)
            {!! $publishedSections->widgetHtml($sectionKey) !!}
        @else
            @include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => $sectionKey, 'fallbackImage' => '', 'eagerLoad' => $slot === 'square-ad'])
        @endif
    @elseif($layout === 'reporters')
        @include('front.dabory.pro.news.dbrx2610.families.m08.sections.reporters-card')
    @elseif($layout === 'lead-carousel')
        @include('front.dabory.pro.news.dbrx2610.families.m08.sections.editorial-carousel')
    @elseif($layout === 'stream')
        @include('front.dabory.pro.news.dbrx2610.families.m08.sections.stream-pages')
    @elseif($layout === 'gallery')
        @include('front.dabory.pro.news.dbrx2610.families.m08.sections.photo-group')
    @elseif($layout === 'feed-rich')
        @include('front.dabory.pro.news.dbrx2610.families.m08.sections.feed-rich')
    @else
        @if($layout !== 'features' && $layout !== 'list6')
        <header class="m08-section-heading"><h2>{{ $sectionTitle }}</h2><a href="{{ route('list-webzine', ['category' => 'all']) }}" aria-label="{{ $sectionName }} 전체 뉴스">@if(in_array($layout, ['photos', 'ranking', 'opinion', 'feature']))더보기@else MORE <span aria-hidden="true">＋</span>@endif</a></header>
        @endif
        @if($layout === 'photos')
            <div class="m08-photo-controls" hidden><button type="button" data-m08-photo-prev aria-label="이전 사진">‹</button><button type="button" data-m08-photo-next aria-label="다음 사진">›</button></div>
        @endif
        <div class="m08-articles" @if($layout === 'photos') data-m08-photos tabindex="0" aria-label="{{ $sectionName }} 사진 목록" @endif>
            @foreach($sectionPosts as $post)
                @php
                    $category = $post['Category'] ?? '';
                    $categoryCode = $m08CategoryCodes[$category] ?? null;
                @endphp
                <article class="m08-article" @if($layout === 'products') data-m08-card="{{ $category }}" @endif>
                    <a class="m08-article-image" href="{{ $newsUrl($post) }}" tabindex="-1" aria-hidden="true"><img src="{{ $imageUrl($post) }}" alt="" width="{{ $layout === 'features' ? 270 : 590 }}" height="{{ $layout === 'features' ? 180 : 320 }}" loading="lazy"></a>
                    @if($layout === 'photos')
                        <a class="m08-photo-overlay" href="{{ $newsUrl($post) }}" aria-label="{{ $post['PostTitle'] }}"><span>{{ $category !== '' ? $category : '뉴스' }}</span></a>
                    @endif
                    <div class="m08-article-copy">
                        @if($layout === 'ranking')<span class="m08-rank">{{ $loop->iteration }}</span>@endif
                        @if($category !== '' && in_array($layout, ['features', 'products', 'feature', 'gallery'], true))
                            <span class="m08-category">@if($categoryCode !== null)<a href="{{ route('list-webzine', ['category' => $categoryCode]) }}">{{ $category }}</a>@else{{ $category }}@endif</span>
                        @endif
                        <h3><a href="{{ $newsUrl($post) }}" @if($layout === 'photos') tabindex="-1" @endif>{{ $post['PostTitle'] }}</a></h3>
                        <p>{{ $post['PostExcerpt'] ?? '' }}</p>
                        @if($layout === 'list6')
                            <small>{{ $post['Reporter'] ?? '' }} @if(!empty($post['OfficialDate']))<time>{{ $dateText($post) }}</time>@endif</small>
                        @else
                            <small>@if($layout === 'ranking' && $category !== ''){{ $category }} · @endif{{ $post['Reporter'] ?? '' }}@if(!empty($post['OfficialDate'])) · <time>{{ $dateText($post) }}</time>@endif</small>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
        @if($layout === 'feature' && $sectionPosts->isNotEmpty())
            @php($featureNext = $sectionPosts->get(1) ?? $sectionPosts->first())
            <div class="m08-feature-footnote"><a href="{{ route('list-webzine', ['category' => $m08CategoryCodes[$sectionPosts->first()['Category'] ?? ''] ?? 'all']) }}">{{ $sectionTitle }} <span>전체보기</span></a><a href="{{ $newsUrl($featureNext) }}">{{ $featureNext['PostTitle'] }}</a></div>
        @endif
    @endif
@endcomponent
