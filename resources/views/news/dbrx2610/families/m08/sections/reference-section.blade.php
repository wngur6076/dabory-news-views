@php
    $sectionKey = $m08Key($slot);
    $sectionName = $publishedSections->field($sectionKey, 'SectionName', $displayTitle ?: ($m08SectionNames[$slot] ?? $slot));
    $sectionKind = $publishedSections->field($sectionKey, 'SectionKind', 'news');
    $fallbackSlots = ['hot-issue' => 'features', 'ranking' => 'headlines', 'photo' => 'photos', 'economy' => 'topics', 'headlines' => 'headlines', 'opinion' => 'opinion', 'deep-news' => 'features'];
    $sectionPosts = $publishedSections->posts($sectionKey, $homeSections[$fallbackSlots[$slot] ?? $slot] ?? [])->values();
    $sectionCategory = $m08CategoryCodes[$sectionPosts->first()['Category'] ?? ''] ?? 'all';
@endphp
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => $sectionKey, 'class' => 'm08-reference-section m08-reference-' . $variant, 'tag' => 'section', 'kind' => $sectionKind === 'widget' ? 'widget' : 'news', 'order' => '200', 'name' => $sectionName, 'limit' => (string) $publishedSections->field($sectionKey, 'DisplayCount', 6), 'publishedSections' => $publishedSections])
    @if($sectionKind === 'widget')
        @include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => $sectionKey, 'fallbackImage' => '', 'showTitle' => false])
    @else
        <div class="m08-reference-carousel" data-m08-carousel data-m08-manual role="region" aria-label="{{ $displayTitle ?: $sectionName }}">
            @if($variant === 'focus')
                <div class="m08-focus-intro">
                    <h2>{{ $displayTitle }}</h2>
                    <p>지금 가장 주목받는 <br>이슈를 깊이 있게 <br>전해드립니다.</p>
                    <div class="m08-carousel-controls" hidden><button type="button" data-m08-prev aria-label="이전 포커스">‹</button><button type="button" data-m08-next aria-label="다음 포커스">›</button></div>
                </div>
            @elseif($displayTitle !== '' && $variant !== 'news')
                <header class="m08-reference-heading"><h2>@if($variant === 'issues')<svg class="m08-issue-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M14 2H8L3 13h7l-2 9L21 8h-8z"/></svg> @endif{{ $displayTitle }}</h2>@if($variant !== 'issues')<a href="{{ route('list-webzine', ['category' => $sectionCategory]) }}" aria-label="{{ $displayTitle }} 전체 뉴스">더보기 →</a>@endif</header>
            @endif
            <div class="m08-carousel-viewport">
                @foreach($sectionPosts->chunk($pageSize) as $page)
                    <div class="m08-tile-slide m08-reference-page" @if(!$loop->first) hidden @endif>
                        @foreach($page as $postIndex => $post)
                            <article class="m08-reference-card">
                                @if($variant !== 'issues' && $variant !== 'headlines')
                                    <a class="m08-reference-image" href="{{ $newsUrl($post) }}" tabindex="-1" aria-hidden="true"><img src="{{ $imageUrl($post) }}" alt="" width="600" height="390" loading="lazy"></a>
                                @endif
                                @if($variant === 'issues')<span class="m08-reference-rank {{ $postIndex > 2 ? 'is-muted' : '' }}">{{ $postIndex + 1 }}</span>@endif
                                <div class="m08-reference-copy">
                                    <h3><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a></h3>
                                    @if(in_array($variant, ['news', 'feature'], true))<p>{{ $post['PostExcerpt'] ?? '' }}</p>@endif
                                    @if(in_array($variant, ['voices', 'interview'], true) && !empty($post['Reporter']))<small>{{ $post['Reporter'] }}</small>@endif
                                    @if($variant !== 'issues' && !empty($post['OfficialDate']))<time>{{ $dateText($post) }}</time>@endif
                                </div>
                                @if($variant === 'issues')<span class="m08-reference-out" aria-hidden="true">↗</span>@endif
                                @if($variant === 'interview' && !empty($post['IsVideo']))<span class="m08-reference-play" aria-hidden="true">▶</span>@endif
                            </article>
                        @endforeach
                    </div>
                @endforeach
            </div>
            @if(!in_array($variant, ['focus', 'headlines', 'voices'], true))
                <div class="m08-carousel-controls" hidden><button type="button" data-m08-prev aria-label="{{ $displayTitle ?: $sectionName }} 이전 기사">‹</button><button type="button" data-m08-next aria-label="{{ $displayTitle ?: $sectionName }} 다음 기사">›</button></div>
            @endif
        </div>
    @endif
@endcomponent
