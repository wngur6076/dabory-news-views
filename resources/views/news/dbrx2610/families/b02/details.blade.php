@php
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
    $imageUrl = function ($sectionPost) use ($fallbackImage) { return trim((string)($sectionPost['ImageUrl'] ?? '')) ?: $fallbackImage; };
    $postTitle = $decodeText($post['C5'] ?? '');
    $postCategory = $decodeText($post['Category'] ?? '');
    $postReporter = $decodeText($post['C11'] ?? '');
@endphp

<article class="dbr-news b01-detail b02-detail dbr-news-width b02-sidebar-{{ $newsUi['DetailSidebar'] }}" data-fallback-image="{{ $fallbackImage }}">
    @include('front.dabory.pro.news.dbrx2610.partials.detail-header')
    @include('front.dabory.pro.news.dbrx2610.partials.detail-body', ['detailBodyMode' => 'tools'])
    <div class="b02-detail__grid">
        @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'article-list', 'class' => 'b02-detail__main', 'tag' => 'div', 'kind' => 'common', 'order' => '100', 'name' => '기사 본문', 'limit' => '10', 'publishedSections' => $publishedSections ?? null])
            @include('front.dabory.pro.news.dbrx2610.partials.detail-body', ['detailBodyMode' => 'content'])
        @endcomponent
        @if($newsUi['DetailSidebar'] !== 'none')
            @include('front.dabory.pro.news.dbrx2610.partials.sidebar', ['sidebarContext' => 'details', 'sidebarClass' => 'b02-detail__sidebar b01-detail__sidebar'])
        @endif
    </div>
</article>
