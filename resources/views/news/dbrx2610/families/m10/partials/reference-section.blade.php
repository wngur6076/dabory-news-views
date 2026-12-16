@php
    $posts = $m10Posts($key, $sourceSlot, $limit);
    $sectionName = $m10Title($key, $title ?: '헤드라인 슬라이드');
    $moreUrl = $m10MoreUrl($key);
    $isWidget = $publishedSections->widgetHtml($key) !== null || $publishedSections->field($key, 'SectionKind') === 'widget';
@endphp
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => $key, 'class' => 'm10-ref-section m10-ref-' . $variant, 'kind' => 'news', 'order' => '200', 'name' => $sectionName, 'limit' => (string) $limit, 'publishedSections' => $publishedSections])
    @if($isWidget)
        @include('front.dabory.pro.news.dbrx2610.families.m10.partials.widget', ['sectionKey' => $key])
    @else
        <div class="m10-ref-carousel" data-m10-reference aria-label="{{ $sectionName }}" tabindex="0">
            @if($title !== '')
                <header class="m10-ref-heading"><h2>{{ $title }}</h2>@if(!in_array($key, ['photo-video', 'card-news'], true))<a class="m10-title__more" href="{{ $moreUrl }}" aria-label="{{ substr($moreUrl, -12) === 'category=all' ? '전체기사 더보기' : $title . ' 더보기' }}">더보기</a>@endif</header>
            @endif
            <div class="m10-ref-viewport">
                @foreach($posts->chunk($pageSize) as $page)
                    <div class="m10-ref-page" @if(!$loop->first) hidden @endif>
                        @foreach($page as $post)
                            @php
                                $categoryLabel = trim((string) ($post['Category'] ?? ''));
                                if (is_numeric($categoryLabel)) $categoryLabel = '';
                                if ($variant === 'opinion' && $categoryLabel === '') $categoryLabel = '오피니언';
                            @endphp
                            <article class="m10-ref-card {{ $variant === 'sports' && !$loop->first ? 'm10-ref-card--text' : '' }}">
                                <a href="{{ $newsUrl($post) }}" data-m10-ref-card-link>
                                    @if($variant !== 'regional' && !($variant === 'sports' && !$loop->first))
                                        <div class="m10-ref-image"><img src="{{ $imageUrl($post) }}" alt="" @if($variant === 'hero' && $loop->parent->first && $loop->first) fetchpriority="high" @else loading="lazy" @endif>
                                            @if($variant === 'media' && !empty($post['IsVideo']))<span class="m10-photo__play" aria-hidden="true"></span>@endif
                                        </div>
                                    @endif
                                    <div class="m10-ref-copy">
                                        @if(in_array($variant, ['stories', 'regional', 'opinion'], true) && $categoryLabel !== '')<span class="m10-ref-category">{{ $categoryLabel }}</span>@endif
                                        <h3>{{ $post['PostTitle'] ?? '' }}</h3>
                                        @if(in_array($variant, ['stories', 'opinion'], true))<p>{{ $post['PostExcerpt'] ?? '' }}</p>@endif
                                        @if(in_array($variant, ['stories', 'regional', 'circle', 'entertainment'], true) && !empty($post['Reporter']))<small>{{ $post['Reporter'] }}</small>@endif
                                    </div>
                                </a>
                            </article>
                        @endforeach
                    </div>
                @endforeach
            </div>
            <div class="m10-ref-controls" hidden><button type="button" data-m10-ref-prev aria-label="{{ $title ?: $sectionName }} 이전 기사">‹</button><button type="button" data-m10-ref-next aria-label="{{ $title ?: $sectionName }} 다음 기사">›</button></div>
        </div>
    @endif
@endcomponent
