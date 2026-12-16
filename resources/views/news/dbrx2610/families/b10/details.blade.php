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
    $imageUrl = function ($sectionPost) use ($fallbackImage) {
        return trim((string)($sectionPost['ImageUrl'] ?? '')) ?: $fallbackImage;
    };
    $postTitle = $decodeText($post['C5'] ?? '');
    $postCategory = $decodeText($post['Category'] ?? '');
    $postReporter = $decodeText($post['C11'] ?? '');
@endphp

<article class="dbr-news b01-detail b10-page b10-detail h10-wrap" data-fallback-image="{{ $fallbackImage }}">
    @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'article-list', 'class' => 'b10-list b10-detail__main', 'tag' => 'div', 'kind' => 'common', 'order' => 100, 'name' => '기사 본문', 'limit' => 10, 'publishedSections' => $publishedSections])
        <div class="b10-detail__path">
            <strong>{{ $postCategory !== '' ? $postCategory : '뉴스' }}</strong>
            <ul>
                <li><a href="{{ route('index') }}">홈</a></li>
                <li><a href="{{ route('list-webzine', ['category' => 'all']) }}">뉴스</a></li>
                @if($postCategory !== '')<li><a href="{{ route('list-webzine', ['category' => 'all']) }}">{{ $postCategory }}</a></li>@endif
            </ul>
        </div>
        @include('front.dabory.pro.news.dbrx2610.partials.detail-header')
        @include('front.dabory.pro.news.dbrx2610.partials.detail-body')
        <div class="b10-detail__share" aria-label="공유">
            @foreach(['facebook' => 'f', 'x' => 'X', 'kakao' => 'K', 'naver' => 'N', 'band' => 'B', 'copy' => 'URL'] as $b10Channel => $b10Label)
                <button type="button" class="b10-detail__share-{{ $b10Channel }}" data-b10-share="{{ $b10Channel }}" aria-label="{{ $b10Channel }} 공유">{{ $b10Label }}</button>
            @endforeach
        </div>
    @endcomponent
    @include('front.dabory.pro.news.dbrx2610.families.b10.sidebar')
</article>

@push('js')
    <script nonce="{{ $nonce ?? '' }}">
        document.querySelectorAll('[data-b10-share]').forEach(function (button) {
            button.addEventListener('click', function () {
                var target = document.querySelector('#dbr-news-share-dialog [data-share="' + button.getAttribute('data-b10-share') + '"]');
                if (target) target.click();
            });
        });
    </script>
@endpush
