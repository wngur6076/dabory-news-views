@php
    $heroPosts = $publishedSections->posts('hero');
    $heroPost = $heroPosts->first();
    $heroRelatedPosts = $heroPosts->slice(1, 2);
@endphp
    <section class="m01__lead-section m62-main__lead-section">
        <div class="m01__lead-column m62-main__lead-column">
            @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'hero', 'class' => 'm01__lead-main m62-main__lead-main', 'tag' => 'div', 'kind' => 'news', 'order' => '100', 'name' => '메인 헤드라인', 'limit' => '3', 'displayMax' => 3, 'publishedSections' => $publishedSections ?? null])
                @if($heroPost)
                <a class="m01__lead-image m62-main__lead-image" href="{{ $newsUrl($heroPost) }}">
                    <img src="{{ $imageUrl($heroPost) }}" alt="{{ $heroPost['PostTitle'] ?? '' }}">
                </a>
                <div class="m01__lead-copy m62-main__lead-copy">
                    <h1><a href="{{ $newsUrl($heroPost) }}">{{ $heroPost['PostTitle'] ?? '' }}</a></h1>
                    <p>{{ $heroPost['PostExcerpt'] ?? '' }}</p>
                    @if($heroRelatedPosts->isNotEmpty())
                    <div class="m01__related-box">
                    <strong>연관 뉴스</strong>
                    <ul class="m01__lead-related m62-main__lead-related">
                        @foreach($heroRelatedPosts as $post)
                            <li><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a></li>
                        @endforeach
                    </ul>
                    </div>
                    @endif
                </div>
                @endif
            @endcomponent
            @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'headline-strip', 'class' => 'm01__headline-strip m62-main__headline-strip', 'tag' => 'div', 'kind' => 'news', 'order' => '120', 'name' => '헤드라인 요약', 'limit' => '3', 'displayMax' => 3, 'publishedSections' => $publishedSections ?? null])
                @foreach($publishedSections->posts('headline-strip')->take(3) as $post)
                    <article>
                        <a class="m01__headline-image" href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="{{ $post['PostTitle'] }}"></a>
                        <div class="m01__headline-card-copy">
                            <h3><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a></h3>
                            <span class="m01__lead-category">{{ $post['Category'] ?? '뉴스' }}</span>
                            <p>{{ Str::limit($post['PostExcerpt'] ?? '', 78) }}</p>
                        </div>
                    </article>
                @endforeach
            @endcomponent
        </div>
        @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'lead-side', 'class' => 'm01__lead-side m62-main__lead-side', 'tag' => 'aside', 'kind' => 'news', 'order' => '110', 'name' => '오늘의 주요 뉴스 | 이슈 브리핑', 'limit' => '2', 'displayMax' => 2, 'publishedSections' => $publishedSections ?? null])
            <h2 class="m01__side-heading">오늘의 주요 뉴스<span class="m01__heading-divider" aria-hidden="true">|</span>이슈 브리핑</h2>
            @foreach($publishedSections->posts('lead-side')->take(2) as $post)
                <article class="m01__side-card m62-main__side-card">
                    <a href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="{{ $post['PostTitle'] }}"></a>
                    <h3><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a></h3>
                    <div class="m01__side-meta">
                        <span class="m01__side-category">{{ $post['Category'] ?? '뉴스' }}</span>
                        <time>{{ $dateText($post) }}</time>
                        <span class="m01__side-tools" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><circle cx="18" cy="5" r="2.5"></circle><circle cx="6" cy="12" r="2.5"></circle><circle cx="18" cy="19" r="2.5"></circle><path d="m8.2 10.8 7.5-4.5M8.2 13.2l7.5 4.5"></path></svg>
                            <svg viewBox="0 0 24 24"><path d="M6 4.5A1.5 1.5 0 0 1 7.5 3h9A1.5 1.5 0 0 1 18 4.5V21l-6-4-6 4z"></path></svg>
                        </span>
                    </div>
                </article>
            @endforeach
        @endcomponent
    </section>
