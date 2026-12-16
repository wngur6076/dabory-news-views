@php
    $publishedSections = $publishedSections ?? new \App\Services\NewsPublishedSections();
    $homeSections = $homeSections ?? [];
    // PostTaxo slots seed the layout until sections are saved in ERP; a short slot borrows from the others.
    $m02Pool = collect($homeSections)->flatten(1)->filter(function ($post) {
        return is_array($post) && trim((string)($post['PostTitle'] ?? '')) !== '';
    })->unique('PostSlug')->values();
    $m02Posts = function (string $key, string $slot, int $limit, int $skip = 0) use ($publishedSections, $homeSections, $m02Pool) {
        $fallback = collect($homeSections[$slot] ?? [])->filter(function ($post) {
            return is_array($post) && trim((string)($post['PostTitle'] ?? '')) !== '';
        })->concat($m02Pool)->unique('PostSlug')->slice($skip);
        if ($key === 'video-news') {
            $fallback = $fallback->filter(function ($post) { return ($post['IsVideo'] ?? false) === true; });
        }
        $posts = $publishedSections->posts($key, $fallback->take($limit)->values());
        return $posts->values();
    };
    $m02Title = function (string $key, string $name) use ($publishedSections) {
        return $publishedSections->field($key, 'SectionName', $name);
    };
    $m02MoreUrl = function (string $key) {
        $categories = [
            'opinion' => 'news-opinion', 'regional' => 'news-national',
            'summary-1' => 'news-economy', 'summary-2' => 'news-society',
            'summary-3' => 'news-policy', 'summary-4' => 'news-national',
        ];
        return '/list-webzine?category=' . ($categories[$key] ?? 'all');
    };
    $m02Icon = [
        'chevron' => '<svg class="m21-icon" viewBox="0 0 256 512" aria-hidden="true"><path d="M247.1 233.4c12.5 12.5 12.5 32.8 0 45.3l-160 160c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L179.2 256 41.9 118.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l160 160z"/></svg>',
        'quote' => '<svg class="m21-icon m21-icon--quote" viewBox="0 0 448 512" aria-hidden="true"><path d="M0 216C0 149.7 53.7 96 120 96h8c17.7 0 32 14.3 32 32s-14.3 32-32 32h-8c-30.9 0-56 25.1-56 56v8h64c35.3 0 64 28.7 64 64v64c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V216zm256 0c0-66.3 53.7-120 120-120h8c17.7 0 32 14.3 32 32s-14.3 32-32 32h-8c-30.9 0-56 25.1-56 56v8h64c35.3 0 64 28.7 64 64v64c0 35.3-28.7 64-64 64h-64c-35.3 0-64-28.7-64-64V216z"/></svg>',
        'play' => '<svg class="m21-icon m21-icon--play" viewBox="0 0 512 512" aria-hidden="true"><path d="M0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256zm188.3-108.9c-7.6 4.2-12.3 12.3-12.3 20.9v176c0 8.7 4.7 16.7 12.3 20.9s16.8 4.1 24.3-.5l144-88c7.1-4.4 11.5-12.1 11.5-20.5s-4.4-16.1-11.5-20.5l-144-88c-7.4-4.5-16.7-4.7-24.3-.5z"/></svg>',
    ];
@endphp
<div class="m21-main m02-main ref02-main" @if($publishedSections->configured()) data-published-sections @endif>
    @include('front.dabory.pro.news.dbrx2610.families.m02.sections.top')
    @include('front.dabory.pro.news.dbrx2610.families.m02.sections.issue')
    @include('front.dabory.pro.news.dbrx2610.families.m02.sections.regional')
    @include('front.dabory.pro.news.dbrx2610.families.m02.sections.bottom')
</div>
