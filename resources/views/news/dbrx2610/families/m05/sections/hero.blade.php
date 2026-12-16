@php
    $referencePool = collect();
    foreach (['hero', 'editor-picks', 'season', 'news-feed', 'most-viewed', 'breaking'] as $referenceKey) {
        $referencePool = $referencePool->concat($publishedSections->allPosts($referenceKey));
    }
    $referencePool = $referencePool->unique('PostTitle')->values();
    $referenceFind = function ($term) use ($referencePool) {
        return $referencePool->first(function ($post) use ($term) { return mb_strpos($post['PostTitle'] ?? '', $term) !== false; });
    };
    $referenceLead = $referenceFind('항만') ?: $publishedSections->posts('hero')->first();
    $referenceSides = collect([$referenceFind('고흥군'), $referenceFind('보태니컬')])->filter()->values();
    if ($referenceSides->count() < 2) $referenceSides = $publishedSections->posts('hero')->take(2)->values();
    $referenceSlides = collect($referenceLead ? [$referenceLead] : [])->concat($publishedSections->posts('hero'))->unique('PostTitle')->take(3)->values();
    $referenceStrip = collect([$referenceFind('케이블'), $referenceFind('군사조직'), $referenceFind('스마트제조')])->filter()->values();
    if ($referenceStrip->count() < 3) $referenceStrip = $referenceStrip->concat($publishedSections->posts('season'))->unique('PostTitle')->take(3);
@endphp
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'hero', 'class' => 'ref05-hero', 'tag' => 'section', 'kind' => 'news', 'order' => '100', 'name' => '메인 헤드라인', 'limit' => '5', 'publishedSections' => $publishedSections])
<div class="ref05-lead" data-m63-hero>
<div class="ref05-slides">
@foreach($referenceSlides as $post)
<article data-m63-hero-slide="{{ $loop->index }}" @if(!$loop->first) hidden @endif>
<a href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="{{ $post['PostTitle'] }}"><div class="ref05-lead-copy"><h1>{!! preg_replace('/(\d+(?:\.\d+)?%\s*(?:감소|증가)?)/u', '<br class="ref05-title-break"><mark>$1</mark>', e($post['PostTitle'])) !!}</h1><p>{{ $post['PostExcerpt'] ?? '' }}</p><time>{{ $dateText($post) }}</time></div></a>
</article>
@endforeach
</div>
<div class="ref05-hero-dots">@foreach($referenceSlides as $post)<button type="button" data-m63-hero-to="{{ $loop->index }}" aria-label="주요 뉴스 {{ $loop->iteration }}" aria-current="{{ $loop->first ? 'true' : 'false' }}"></button>@endforeach</div>
</div>
<div class="ref05-hero-side">@foreach($referenceSides as $post)<article><a class="ref05-side-image" href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt=""></a><div><h3><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a></h3><p>{{ $post['PostExcerpt'] ?? '' }}</p><time>{{ $dateText($post) }}</time><a class="ref05-side-more" href="{{ $newsUrl($post) }}" aria-label="기사 읽기">›</a></div></article>@endforeach</div>
@endcomponent
<div class="ref05-headlines">@foreach($referenceStrip as $post)<article><a href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt=""></a><div><span>{{ $post['Category'] ?? '뉴스' }}</span><h3><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a></h3></div></article>@endforeach</div>
