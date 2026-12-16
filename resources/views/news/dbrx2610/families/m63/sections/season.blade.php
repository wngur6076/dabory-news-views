@php
    $seasonFallback = collect($homeSections['topics'] ?? [])->concat($homeSections['features'] ?? [])->unique('PostSlug')->take(19);
    $seasonPosts = $publishedSections->posts('season', $seasonFallback)->take(19);
@endphp

@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'season', 'class' => 'm63-main__season', 'tag' => 'section', 'kind' => 'news', 'order' => '300', 'name' => '이달의 시승기', 'limit' => '19', 'publishedSections' => $publishedSections ?? null])
    <h2>{{ $publishedSections->field('season', 'SectionName', '이달의 시승기') }}</h2>
    <div class="m63-main__season-slider" data-news-slider data-slider-step="4">
        <div class="m63-main__season-viewport" data-slider-viewport>
            <div class="m63-main__season-track" data-slider-track>
                @foreach($seasonPosts as $post)
                    <article class="m63-main__season-card" data-news-slide>
                        <a href="{{ $newsUrl($post) }}" draggable="false"><img src="{{ $imageUrl($post) }}" alt="{{ $post['PostTitle'] }}" draggable="false"><strong>{{ $post['PostTitle'] }}</strong></a>
                    </article>
                @endforeach
            </div>
        </div>
        <button type="button" class="m63-main__season-arrow prev" data-slide-prev aria-label="이전 기사">←</button>
        <button type="button" class="m63-main__season-arrow next" data-slide-next aria-label="다음 기사">→</button>
        <div class="m63-main__season-dots" aria-hidden="true">
            @for($page = 0; $page < (int) ceil($seasonPosts->count() / 4); $page++)
                <button type="button" data-slide-to="{{ $page * 4 }}"></button>
            @endfor
        </div>
    </div>
@endcomponent
