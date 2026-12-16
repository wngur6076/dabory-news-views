@php
    $feedFallback = collect($homeSections['feed'] ?? [])->concat($homeSections['topics'] ?? [])->unique('PostSlug')->take(5);
    $feedPosts = $publishedSections->posts('news-feed', $feedFallback)->take(5);
    $popularFallback = collect($homeSections['headlines'] ?? [])->concat($homeSections['features'] ?? [])->unique('PostSlug')->take(5);
    $popularPosts = $publishedSections->posts('most-viewed', $popularFallback)->take(5);
@endphp

<div class="m63-main__feed-layout">
    @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'news-feed', 'class' => 'm63-main__feed', 'tag' => 'section', 'kind' => 'news', 'order' => '400', 'name' => '최신 뉴스', 'limit' => '5', 'publishedSections' => $publishedSections ?? null])
        @foreach($feedPosts as $post)
            <article>
                <a class="m63-main__feed-image" href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="{{ $post['PostTitle'] }}"></a>
                <div>
                    <h3><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a></h3>
                    <p>{{ Str::limit($post['PostExcerpt'] ?? '', 115) }}</p>
                    <span>{{ $post['Category'] ?? '뉴스' }} · {{ $dateText($post) }}</span>
                </div>
            </article>
        @endforeach
        <a class="m63-main__more" href="{{ route('list-webzine', ['category' => 'all']) }}">기사 더보기</a>
    @endcomponent

    <aside class="m63-main__feed-sidebar">
        <div class="m63-main__feed-sidebar-inner">
            @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'feed-side-ad', 'class' => 'm63-main__side-ad', 'tag' => 'div', 'kind' => 'widget', 'order' => '410', 'name' => '피드 사이드 배너', 'limit' => '1', 'publishedSections' => $publishedSections ?? null])
                @include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => 'feed-side-ad', 'showTitle' => false])
            @endcomponent
            @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'most-viewed', 'class' => 'm63-main__popular', 'tag' => 'section', 'kind' => 'news', 'order' => '420', 'name' => '많이 본 뉴스', 'limit' => '5', 'publishedSections' => $publishedSections ?? null])
                <h2>{{ $publishedSections->field('most-viewed', 'SectionName', '많이 본 뉴스') }}</h2>
                <ol>
                    @foreach($popularPosts as $post)
                        <li><em>{{ $loop->iteration }}</em><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a><img src="{{ $imageUrl($post) }}" alt=""></li>
                    @endforeach
                </ol>
            @endcomponent
        </div>
    </aside>
</div>
