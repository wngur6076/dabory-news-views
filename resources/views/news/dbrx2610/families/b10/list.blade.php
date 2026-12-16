@php
    $publishedSections = $publishedSections ?? new \App\Services\NewsPublishedSections();
    $newsUi = $newsThemeService->resolve();
    $decodeText = [$newsThemeService, 'decodeText'];
    $normalizePost = function ($post) use ($decodeText) {
        if (! is_array($post)) {
            return $post;
        }
        foreach (['PostTitle', 'PostExcerpt', 'Reporter', 'Category'] as $field) {
            if (isset($post[$field])) {
                $post[$field] = $decodeText($post[$field]);
            }
        }
        return $post;
    };
    $pslaPosts = collect($psla ?? [])->map($normalizePost)->all();
    $pslbSource = ! empty($pslb ?? []) ? $pslb : ($psla ?? []);
    $pslbPosts = collect($pslbSource)->map($normalizePost)->all();
    $pslcPosts = collect($pslc ?? [])->map($normalizePost)->all();
    $newsPosts = $newsPosts ?? collect();
    if (method_exists($newsPosts, 'getCollection') && method_exists($newsPosts, 'setCollection')) {
        $newsPosts->setCollection($newsPosts->getCollection()->map($normalizePost));
    }
    $newsSubcategories = $newsSubcategories ?? [];
    $selectedNewsCategory = $selectedNewsCategory ?? ['PostCode' => 'all', 'TypeTitle' => '전체기사'];
    $displayMode = in_array($displayMode ?? '', ['text', 'webzine', 'gallery'], true) ? $displayMode : $newsUi['ListMode'];
    $fallbackImage = $newsUi['FallbackImage'];
    $routeParams = ['category' => $selectedNewsCategory['PostCode'] ?? 'all'];
    if (! empty($selectedNewsCategory['Subcategory'])) {
        $routeParams['subcategory'] = $selectedNewsCategory['SubcategoryQuery'] ?? $selectedNewsCategory['Subcategory'];
    }
    $newsUrl = function ($post) {
        if (! empty($post['Url']) && \App\Services\NewsSectionArticleService::safeUrl($post['Url'])) return $post['Url'];
        $slug = trim((string)($post['PostSlug'] ?? ''));
        return $slug === '' ? '#' : route('news.details', ['slug' => $slug]);
    };
    $imageUrl = function ($post) use ($fallbackImage) {
        return trim((string)($post['ImageUrl'] ?? '')) ?: $fallbackImage;
    };
@endphp

<div class="dbr-news b10-page h10-wrap {{ $displayMode === 'text' ? 'is-text-mode' : '' }} {{ $displayMode === 'gallery' ? 'is-gallery-mode' : '' }}" data-fallback-image="{{ $fallbackImage }}">
    <div class="b10-main">
    @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'article-list', 'class' => 'b10-list', 'tag' => 'section', 'kind' => 'common', 'order' => '100', 'name' => '기사 목록', 'limit' => '10', 'publishedSections' => $publishedSections])
        <header class="b10-list__header">
            <h1>{{ $selectedNewsCategory['TypeTitle'] }} <small>({{ number_format($newsPosts->total()) }}건)</small></h1>
            <div class="b10-list__switch" aria-label="목록 보기 방식">
                <a href="{{ route('list-text', $routeParams) }}" class="{{ $displayMode === 'text' ? 'active' : '' }}" title="제목형"><span class="bars"></span></a>
                <a href="{{ route('list-webzine', $routeParams) }}" class="{{ $displayMode === 'webzine' ? 'active' : '' }}" title="요약형"><span class="list"></span></a>
                <a href="{{ route('list-webzine', array_merge($routeParams, ['view' => 'gallery'])) }}" class="{{ $displayMode === 'gallery' ? 'active' : '' }}" title="갤러리형"><span class="grid"></span></a>
            </div>
        </header>

        @if(! empty($newsSubcategories))
            <nav class="b10-list__categories" aria-label="{{ $selectedNewsCategory['TypeTitle'] }} 하위 분류">
                <a href="{{ route($displayMode === 'text' ? 'list-text' : 'list-webzine', array_merge(['category' => $selectedNewsCategory['PostCode']], $displayMode === 'gallery' ? ['view' => 'gallery'] : [])) }}" class="{{ empty($selectedNewsCategory['Subcategory']) ? 'active' : '' }}">전체</a>
                @foreach($newsSubcategories as $subcategory)
                    <a href="{{ $subcategory['Url'] }}{{ $displayMode === 'gallery' ? '&view=gallery' : '' }}" class="{{ $subcategory['IsActive'] ? 'active' : '' }}">{{ $subcategory['Title'] }}</a>
                @endforeach
            </nav>
        @endif

        <div class="b10-list__items">
            @forelse($newsPosts as $post)
                <article class="b10-list__item">
                    @if($displayMode !== 'text')
                        <a class="b10-list__thumb" href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="{{ $post['PostTitle'] }}" loading="lazy"></a>
                    @endif
                    <div class="b10-list__copy">
                        <h2><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a></h2>
                        @if($displayMode === 'webzine')
                            <p>{{ Str::limit($post['PostExcerpt'] ?? '', 150) }}</p>
                        @endif
                        <div class="b10-list__meta"><span>{{ $post['Category'] }}</span>@if(! empty($post['Reporter']))<span>{{ $post['Reporter'] }}</span>@endif<time>{{ $post['OfficialDate'] }}</time></div>
                    </div>
                </article>
            @empty
                <div class="dbr-news-empty">등록된 뉴스가 없습니다.</div>
            @endforelse
        </div>

        <div class="b10-list__paging">
            {{ $newsPosts->links() }}
        </div>

    @endcomponent
        @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'list-ad', 'class' => 'b10-ad b10-ad--list', 'tag' => 'div', 'kind' => 'widget', 'order' => '110', 'name' => '목록 하단 배너', 'limit' => '1', 'publishedSections' => $publishedSections])
            @include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => 'list-ad', 'fallbackImage' => '', 'showTitle' => false])
        @endcomponent
    </div>

    @include('front.dabory.pro.news.dbrx2610.families.b10.sidebar')
</div>
