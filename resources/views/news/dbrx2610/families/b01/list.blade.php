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
    if (trim((string) request('keyword', '')) !== '') {
        $routeParams['keyword'] = trim((string) request('keyword'));
    }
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



    <div class="dbr-news dbr-news-width b01-list b01-layout-{{ $newsUi['ListLayout'] }} b01-sidebar-{{ $newsUi['ListSidebar'] }} {{ $displayMode === 'text' ? 'is-text-mode' : '' }} {{ $displayMode === 'gallery' ? 'b01-list--gallery' : '' }}" data-fallback-image="{{ $fallbackImage }}">
        @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'article-list', 'class' => 'b01-list__main', 'tag' => 'section', 'kind' => 'common', 'order' => '100', 'name' => '기사 목록', 'limit' => '10', 'publishedSections' => $publishedSections ?? null])
            <header class="b01-list__header">
                <div>
                    <h1>{{ $selectedNewsCategory['TypeTitle'] }} <small>총 <strong>{{ $newsPosts->total() }}</strong>건의 기사가 있습니다.</small></h1>
                </div>
                <div class="b01-list__view-switch" aria-label="목록 보기 방식">
                    <a href="{{ route('list-text', $routeParams) }}" class="{{ $displayMode === 'text' ? 'active' : '' }}" title="제목형"><span class="bars"></span></a>
                    <a href="{{ route('list-webzine', $routeParams) }}" class="{{ $displayMode === 'webzine' ? 'active' : '' }}" title="요약형"><span class="list"></span></a>
                    <a href="{{ route('list-webzine', array_merge($routeParams, ['view' => 'gallery'])) }}" class="{{ $displayMode === 'gallery' ? 'active' : '' }}" title="갤러리형"><span class="grid"></span></a>
                </div>
            </header>

            @if(! empty($newsSubcategories))
                <nav class="b01-list__categories" aria-label="{{ $selectedNewsCategory['TypeTitle'] }} 하위 분류">
                    <a href="{{ route($displayMode === 'text' ? 'list-text' : 'list-webzine', array_merge(['category' => $selectedNewsCategory['PostCode']], $displayMode === 'gallery' ? ['view' => 'gallery'] : [])) }}" class="{{ empty($selectedNewsCategory['Subcategory']) ? 'active' : '' }}">전체</a>
                    @foreach($newsSubcategories as $subcategory)
                        <a href="{{ $subcategory['Url'] }}{{ $displayMode === 'gallery' ? '&view=gallery' : '' }}" class="{{ $subcategory['IsActive'] ? 'active' : '' }}">{{ $subcategory['Title'] }}</a>
                    @endforeach
                </nav>
            @endif

            <div class="b01-list__items">
                @forelse($newsPosts as $post)
                    <article class="b01-list__item">
                        @if($displayMode !== 'text')
                            <a class="b01-list__thumb" href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="{{ $post['PostTitle'] }}" loading="lazy"></a>
                        @endif
                        <div class="b01-list__copy">
                            <h2><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a></h2>
                            @if($displayMode === 'webzine')
                                <p>{{ Str::limit($post['PostExcerpt'] ?? '', 150) }}</p>
                            @endif
                            <div class="b01-list__meta"><span>{{ $post['Category'] }}</span><span>{{ $post['Reporter'] }}</span><time>{{ $post['OfficialDate'] }}</time></div>
                        </div>
                    </article>
                @empty
                    <div class="dbr-news-empty">등록된 뉴스가 없습니다.</div>
                @endforelse
            </div>

            <div class="bottom-paginate">
                {{ $newsPosts->links() }}
            </div>
        @endcomponent

        @if($newsUi['ListSidebar'] !== 'none')
            @include('front.dabory.pro.news.dbrx2610.partials.sidebar', ['sidebarContext' => 'list'])
        @endif
    </div>
