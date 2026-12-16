@php
    $heroFallback = collect($hero ? [$hero] : [])->concat($homeSections['headlines'] ?? collect())->unique('PostSlug')->take(5);
    $m63HeroPosts = $publishedSections->posts('hero', $heroFallback)->filter(function ($post) {
        return is_array($post) && trim((string)($post['PostTitle'] ?? '')) !== '';
    })->take(5)->values();
    $breakingFallback = collect($homeSections['features'] ?? [])->concat($homeSections['topics'] ?? [])->unique('PostSlug')->take(10);
    $breakingPosts = $publishedSections->posts('breaking', $breakingFallback)->filter(function ($post) {
        return is_array($post) && trim((string)($post['PostTitle'] ?? '')) !== '';
    })->take(10)->values();
@endphp

@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'hero', 'class' => 'm63-main__hero', 'tag' => 'section', 'kind' => 'news', 'order' => '100', 'name' => '메인 헤드라인', 'limit' => '5', 'publishedSections' => $publishedSections ?? null])
    <div class="m63-main__hero-stage" data-m63-hero>
        <div class="m63-main__hero-slides">
            @foreach($m63HeroPosts as $post)
                <article class="m63-main__hero-slide{{ $loop->first ? ' is-active' : '' }}" data-m63-hero-slide="{{ $loop->index }}" @if(! $loop->first) hidden @endif>
                    <a href="{{ $newsUrl($post) }}">
                        <img src="{{ $imageUrl($post) }}" alt="{{ $post['PostTitle'] }}">
                        <span class="m63-main__hero-copy">
                            <strong>{{ $post['PostTitle'] }}</strong>
                            @if(! empty($post['PostExcerpt']))<small>{{ Str::limit($post['PostExcerpt'], 100) }}</small>@endif
                        </span>
                    </a>
                </article>
            @endforeach
        </div>
        <ol class="m63-main__hero-nav">
            @foreach($m63HeroPosts as $post)
                <li><a href="{{ $newsUrl($post) }}" class="{{ $loop->first ? 'is-active' : '' }}" data-m63-hero-to="{{ $loop->index }}" aria-current="{{ $loop->first ? 'true' : 'false' }}"><span>{{ $post['PostTitle'] }}</span></a></li>
            @endforeach
        </ol>
    </div>
@endcomponent

@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'breaking', 'class' => 'm63-main__breaking', 'tag' => 'section', 'kind' => 'news', 'order' => '110', 'name' => '급상승 인기뉴스', 'limit' => '10', 'publishedSections' => $publishedSections ?? null])
    <h2>{{ $publishedSections->field('breaking', 'SectionName', '급상승 인기뉴스') }}</h2>
    <div class="m63-main__breaking-track" data-m63-breaking data-rotate-ms="3000">
        @foreach($breakingPosts as $post)
            <a href="{{ $newsUrl($post) }}" data-m63-breaking-item="{{ $loop->index }}" @if(! $loop->first) hidden @endif>{{ $post['PostTitle'] }}</a>
        @endforeach
    </div>
    <button type="button" class="m63-main__breaking-toggle" data-m63-breaking-toggle aria-expanded="false" aria-label="급상승 인기뉴스 10개 펼치기"><span></span></button>
@endcomponent
