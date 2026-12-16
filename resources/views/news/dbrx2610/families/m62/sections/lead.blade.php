@php
    $heroPosts = $publishedSections->posts('hero', $hero ? [$hero] : []);
    $heroPost = $heroPosts->first();
    $heroRelatedPosts = $publishedSections->configured() ? $heroPosts->slice(1) : $homeSections['headlines']->take(2);
    $configuredRelatedLinks = $newsThemeService->contentConfig('HeroRelatedLinks');
    if ($configuredRelatedLinks !== []) {
        $heroRelatedPosts = collect($configuredRelatedLinks);
    }
@endphp
    <section class="m62-main__lead-section">
        <div class="m62-main__lead-column">
            @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'hero', 'class' => 'm62-main__lead-main', 'tag' => 'div', 'kind' => 'news', 'order' => '100', 'name' => '메인 헤드라인', 'limit' => '3', 'publishedSections' => $publishedSections ?? null])
                @if($heroPost)
                <a class="m62-main__lead-image" href="{{ $newsUrl($heroPost) }}">
                    <img src="{{ $imageUrl($heroPost) }}" alt="{{ $heroPost['PostTitle'] ?? '' }}">
                </a>
                <div class="m62-main__lead-copy">
                    <h1><a href="{{ $newsUrl($heroPost) }}">{{ $heroPost['PostTitle'] ?? '' }}</a></h1>
                    <h2>{{ Str::limit($heroPost['PostExcerpt'] ?? '', 60) }}</h2>
                    <p>{{ $heroPost['PostExcerpt'] ?? '' }}</p>
                    @if($heroRelatedPosts->isNotEmpty())
                    <ul class="m62-main__lead-related">
                        @foreach($heroRelatedPosts as $post)
                            <li><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a></li>
                        @endforeach
                    </ul>
                    @endif
                </div>
                @endif
            @endcomponent
            @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'headline-strip', 'class' => 'm62-main__headline-strip', 'tag' => 'div', 'kind' => 'news', 'order' => '120', 'name' => '헤드라인 요약', 'limit' => '3', 'publishedSections' => $publishedSections ?? null])
                @foreach($publishedSections->posts('headline-strip', $homeSections['headlines']->take(3)) as $post)
                    <article>
                        <h3><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a></h3>
                        <p>{{ Str::limit($post['PostExcerpt'] ?? '', 78) }}</p>
                    </article>
                @endforeach
            @endcomponent
        </div>
        @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'lead-side', 'class' => 'm62-main__lead-side', 'tag' => 'aside', 'kind' => 'news', 'order' => '110', 'name' => '주요뉴스', 'limit' => '2', 'publishedSections' => $publishedSections ?? null])
            @foreach($publishedSections->posts('lead-side', $homeSections['headlines']->slice(2, 2)) as $post)
                <article class="m62-main__side-card">
                    <a href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="{{ $post['PostTitle'] }}"></a>
                    <h3><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a></h3>
                    <span>{{ $post['Category'] ?? '뉴스' }}　|　{{ $dateText($post) }}</span>
                </article>
            @endforeach
        @endcomponent
    </section>
