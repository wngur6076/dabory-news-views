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
@php
    $b07Category = $selectedNewsCategory['PostCode'] ?? 'all';
    $b07Params = request()->only(['keyword', 'view']);
    $b07ShowLead = $displayMode === 'webzine' && !request('keyword') && $newsPosts->currentPage() === 1;
@endphp
<div class="b07-page dbr-news-width" data-fallback-image="{{ $fallbackImage }}">
    <header class="b07-titlebar">
        <h1>{{ $b07Category === 'all' ? '뉴스' : $selectedNewsCategory['TypeTitle'] }}</h1>
        <nav aria-label="뉴스 분야">
            <a href="{{ route('list-webzine', $b07Params) }}" @if($b07Category === 'all') aria-current="page" @endif>전체</a>
            @foreach($newsThemeService->contentConfig('PostTypes') as $code => $title)
                <a href="{{ route('list-webzine', array_merge($b07Params, ['category' => $code])) }}" @if($code === $b07Category) aria-current="page" @endif>{{ $title }}</a>
            @endforeach
        </nav>
    </header>
    <div class="b07-columns">
        <div class="b07-main" @if($publishedSections->configured()) data-published-sections @endif>
            @if($b07ShowLead)
                @include('front.dabory.pro.news.dbrx2610.families.b07.lead')
            @endif
            @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'article-list', 'class' => 'b07-articles b01-list__main', 'tag' => 'section', 'kind' => 'common', 'order' => '100', 'name' => '기사 목록', 'limit' => '10', 'publishedSections' => $publishedSections])
                <div class="b07-list-controls">
                    <span>총 {{ $newsPosts->total() }}건</span>
                    <nav class="b07-modes" aria-label="목록 보기 방식">
                        @foreach(['text' => '제목형', 'webzine' => '요약형', 'gallery' => '갤러리형'] as $mode => $label)
                            <a href="{{ route($mode === 'text' ? 'list-text' : 'list-webzine', array_merge($routeParams, $mode === 'gallery' ? ['view' => 'gallery'] : [])) }}" @if($mode === $displayMode) aria-current="page" @endif>{{ $label }}</a>
                        @endforeach
                    </nav>
                </div>
                @if($newsSubcategories)
                    <nav class="b07-subcategories" aria-label="하위 분류">
                        <a href="{{ route($displayMode === 'text' ? 'list-text' : 'list-webzine', array_merge($routeParams, ['subcategory' => null], $displayMode === 'gallery' ? ['view' => 'gallery'] : [])) }}">전체</a>
                        @foreach($newsSubcategories as $subcategory)
                            <a href="{{ $subcategory['Url'] }}{{ request('keyword') ? '&keyword=' . urlencode(request('keyword')) : '' }}{{ $displayMode === 'gallery' ? '&view=gallery' : '' }}" @if($subcategory['IsActive']) aria-current="page" @endif>{{ $subcategory['Title'] }}</a>
                        @endforeach
                    </nav>
                @endif
                <div class="b07-rows b07-mode-{{ $displayMode }}">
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

                </div>
            @endcomponent
        </div>
        @include('front.dabory.pro.news.dbrx2610.families.b07.sidebar')
    </div>
</div>
