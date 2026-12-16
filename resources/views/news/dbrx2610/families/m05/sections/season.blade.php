@php
    $seasonFallback = $publishedSections->configured() ? [] : collect($homeSections['topics'] ?? [])->concat($homeSections['features'] ?? [])->unique('PostSlug')->take(19);
    $seasonPosts = $publishedSections->posts('season', $seasonFallback);
@endphp

@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'season', 'class' => 'm63-main__season', 'tag' => 'section', 'kind' => $publishedSections->field('season', 'SectionKind') === 'widget' ? 'widget' : 'news', 'order' => '300', 'name' => 'WEEKLY FOCUS | 이 주의 뉴스', 'limit' => '19', 'publishedSections' => $publishedSections ?? null])
    <h2>WEEKLY FOCUS <span class="ref05-heading-divider">|</span> 이 주의 뉴스</h2>
    @if($publishedSections->field('season', 'SectionKind') === 'widget')
        @include('front.dabory.pro.news.dbrx2610.families.m05.partials.widget', ['sectionKey' => 'season'])
    @elseif($seasonPosts->isNotEmpty())
    <div class="m63-main__season-slider" data-news-slider data-slider-step="4">
        <div class="m63-main__season-viewport" data-slider-viewport>
            <div class="m63-main__season-track" data-slider-track>
                @foreach($seasonPosts as $post)
                    <article class="m63-main__season-card" data-news-slide>
                        <a href="{{ $newsUrl($post) }}" draggable="false"><img src="{{ $imageUrl($post) }}" alt="{{ $post['PostTitle'] }}" draggable="false"><span class="ref05-card-tag">{{ $post['Category'] ?? '뉴스' }}</span><strong>{{ $post['PostTitle'] }}</strong></a><p>{{ $post['PostExcerpt'] ?? '' }}</p>
                    </article>
                @endforeach
            </div>
        </div>
        <button type="button" class="m63-main__season-arrow prev" data-slide-prev aria-label="이전 기사">←</button>
        <button type="button" class="m63-main__season-arrow next" data-slide-next aria-label="다음 기사">→</button>
    </div>
    @endif
@endcomponent
