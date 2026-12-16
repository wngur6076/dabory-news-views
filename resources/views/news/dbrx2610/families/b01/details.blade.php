@php
    $useSharedSectionLayout = isset($publishedSections);
    $publishedSections = $publishedSections ?? new \App\Services\NewsPublishedSections();
    $newsUi = $newsThemeService->resolve();
    $decodeText = [$newsThemeService, 'decodeText'];
    $postDetailsUi = is_array($postDetailsUi ?? null) ? $postDetailsUi : [];
    $relatedPosts = $relatedPosts ?? [];
    $pslaPosts = $psla ?? [];
    $pslbPosts = ! empty($pslb ?? []) ? $pslb : ($psla ?? []);
    $pslcPosts = $pslc ?? [];
    $fallbackImage = $newsUi['FallbackImage'];
    $newsUrl = function ($sectionPost) {
        if (! empty($sectionPost['Url']) && \App\Services\NewsSectionArticleService::safeUrl($sectionPost['Url'])) return $sectionPost['Url'];
        $slug = trim((string)($sectionPost['PostSlug'] ?? ''));
        return $slug === '' ? '#' : route('news.details', ['slug' => $slug]);
    };
    $imageUrl = function ($sectionPost) use ($fallbackImage) {
        return trim((string)($sectionPost['ImageUrl'] ?? '')) ?: $fallbackImage;
    };
    $postTitle = $decodeText($post['C5'] ?? '');
    $postCategory = $decodeText($post['Category'] ?? '');
    $postReporter = $decodeText($post['C11'] ?? '');
@endphp



@if($useSharedSectionLayout)
    <article class="dbr-news b01-detail b01-list dbr-news-width b01-layout-{{ $newsUi['ListLayout'] }} b01-sidebar-{{ $newsUi['ListSidebar'] }}" data-fallback-image="{{ $fallbackImage }}">
        @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'article-list', 'class' => 'b01-list__main b01-detail__main', 'tag' => 'div', 'kind' => 'common', 'order' => 100, 'name' => '기사 본문', 'limit' => 10, 'publishedSections' => $publishedSections])
            @include('front.dabory.pro.news.dbrx2610.partials.detail-header')
            @include('front.dabory.pro.news.dbrx2610.partials.detail-body')
        @endcomponent
        @if($newsUi['ListSidebar'] !== 'none')
            @include('front.dabory.pro.news.dbrx2610.partials.sidebar', ['sidebarContext' => 'list'])
        @endif
    </article>
@else
    <article class="dbr-news b01-detail dbr-news-width b01-layout-{{ $newsUi['DetailLayout'] }} b01-sidebar-{{ $newsUi['DetailSidebar'] }}" data-fallback-image="{{ $fallbackImage }}">
        @include($newsThemeService->layoutView('details', $newsUi))
    </article>
@endif

<div>
</div>
