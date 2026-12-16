@php
    $referencePool = collect();
    foreach (['hero', 'breaking', 'headline-news', 'recommended', 'photo-news', 'news-feed', 'opinion', 'most-viewed'] as $sectionKey) {
        $referencePool = $referencePool->concat($publishedSections->allPosts($sectionKey));
    }
    $referencePool = $referencePool->concat($heroPosts)->unique('PostTitle')->values();
    $referenceFind = function ($term) use ($referencePool) {
        return $referencePool->first(function ($post) use ($term) { return mb_strpos($post['PostTitle'] ?? '', $term) !== false; });
    };
    $referenceLead = $heroPosts->first();
    $referenceRelated = $heroPosts->slice(1, 2);
    $referenceSide = collect([$referenceFind('항만'), $referenceFind('보태니컬')])->filter()->values();
    $referenceSmall = collect([$referenceFind('케이블'), $referenceFind('군사조직'), $referenceFind('스마트제조')])->filter();
    $referenceSmall = $referenceSmall->concat($heroPosts->slice(3))->unique('PostTitle')->take(3);
@endphp
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'hero', 'class' => 'ref09-hero', 'kind' => 'news', 'order' => '100', 'name' => '메인 헤드라인', 'limit' => '5', 'publishedSections' => $publishedSections])
@if($heroKind === 'widget')
    @include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => 'hero'])
@elseif($referenceLead)
<div class="ref09-hero-main">
    <div class="ref09-lead-copy">
        <h1><a href="{{ $newsUrl($referenceLead) }}">{{ $referenceLead['PostTitle'] }}</a></h1>
        
        <p>{{ $referenceLead['PostExcerpt'] ?? '' }}</p>
        <div class="ref09-related"><strong>연관 뉴스</strong><ul>@foreach($referenceRelated as $post)<li><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a></li>@endforeach</ul></div>
    </div>
    <a class="ref09-lead-image" href="{{ $newsUrl($referenceLead) }}"><img src="{{ $imageUrl($referenceLead) }}" alt="{{ $referenceLead['PostTitle'] }}"></a>
    <div class="ref09-small-grid">@foreach($referenceSmall as $post)<article><a class="ref09-small-image" href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt=""></a><h3><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a></h3><p>{{ $post['PostExcerpt'] ?? '' }}</p></article>@endforeach</div>
</div>
<aside class="ref09-hero-side"><div class="ref09-side-panel">@foreach($referenceSide as $post)<article><a href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt=""><h3>{{ $post['PostTitle'] }}</h3></a><div class="ref09-meta"><time>{{ $dateText($post) }}</time><a href="{{ $newsUrl($post) }}" aria-label="기사 읽기">↗</a></div></article>@endforeach</div></aside>
@endif
@endcomponent
