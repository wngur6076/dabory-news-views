@php
    $feedFallback = $publishedSections->configured() ? [] : collect($homeSections['feed'] ?? [])->concat($homeSections['topics'] ?? [])->unique('PostSlug')->take(5);
    $feedPosts = $publishedSections->posts('news-feed', $feedFallback);
    $popularFallback = $publishedSections->configured() ? [] : collect($homeSections['headlines'] ?? [])->concat($homeSections['features'] ?? [])->unique('PostSlug')->take(5);
    $popularPosts = $publishedSections->posts('most-viewed', $popularFallback);
    $m05SidebarKeys = collect(['feed-side-ad' => 410, 'most-viewed' => 420])
        ->filter(function ($order, $key) use ($publishedSections) { return $publishedSections->visible($key); })
        ->sortBy(function ($order, $key) use ($publishedSections) { return (int) $publishedSections->field($key, 'SortOrder', $order); })->keys();
@endphp

<div class="m63-main__feed-layout" @if(! $publishedSections->visible('news-feed') || $m05SidebarKeys->isEmpty()) style="grid-template-columns: minmax(0, 1fr)" @endif>
    @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'news-feed', 'class' => 'm63-main__feed', 'tag' => 'section', 'kind' => $publishedSections->field('news-feed', 'SectionKind') === 'widget' ? 'widget' : 'news', 'order' => '400', 'name' => 'LATEST STORIES', 'limit' => '5', 'publishedSections' => $publishedSections ?? null])
        <h2>LATEST STORIES</h2>
        @if($publishedSections->field('news-feed', 'SectionKind') === 'widget')
            @include('front.dabory.pro.news.dbrx2610.families.m05.partials.widget', ['sectionKey' => 'news-feed'])
        @else
        @foreach($feedPosts as $post)
            <article>
                <a class="m63-main__feed-image" href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="{{ $post['PostTitle'] }}"></a>
                <div>
                    <h3><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a></h3>
                    <p>{{ Str::limit($post['PostExcerpt'] ?? '', 150) }}</p>
                    <span>{{ $post['Category'] ?? '뉴스' }} · {{ $dateText($post) }}</span>
                </div>
            </article>
        @endforeach

        @endif
    @endcomponent

    @if($m05SidebarKeys->isNotEmpty())
    <aside class="m63-main__feed-sidebar">
        <div class="m63-main__feed-sidebar-inner">
            @foreach($m05SidebarKeys as $m05SidebarKey)
            @if($m05SidebarKey === 'feed-side-ad')
            @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'feed-side-ad', 'class' => 'm63-main__side-ad', 'tag' => 'div', 'kind' => 'widget', 'order' => '410', 'name' => '피드 사이드 배너', 'limit' => '1', 'publishedSections' => $publishedSections ?? null])
                <div class="ref05-promo"><h3>다보리 통합뉴스 센터</h3><p>다보리 통합뉴스에서 다양한 소식과 정보를 만나보세요.</p><a href="{{ route('list-webzine', ['category' => 'all']) }}">통합뉴스 바로가기 <span aria-hidden="true">›</span></a></div>
            @endcomponent
            @else
            @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'most-viewed', 'class' => 'm63-main__popular', 'tag' => 'section', 'kind' => $publishedSections->field('most-viewed', 'SectionKind') === 'widget' ? 'widget' : 'news', 'order' => '420', 'name' => '많이 본 뉴스 | MOST READ', 'limit' => '5', 'publishedSections' => $publishedSections ?? null])
                <h2>많이 본 뉴스 <span class="ref05-heading-divider">|</span> <small>MOST READ</small></h2>
                @if($publishedSections->field('most-viewed', 'SectionKind') === 'widget')
                    @include('front.dabory.pro.news.dbrx2610.families.m05.partials.widget', ['sectionKey' => 'most-viewed'])
                @else
                <ol>
                    @foreach($popularPosts as $post)
                        <li><em>{{ $loop->iteration }}</em><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a><img src="{{ $imageUrl($post) }}" alt=""></li>
                    @endforeach
                </ol>
                @endif
            @endcomponent
            @endif
            @endforeach
        </div>
    </aside>
    @endif
</div>
