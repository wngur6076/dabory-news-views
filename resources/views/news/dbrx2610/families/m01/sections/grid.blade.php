<div class="ref-middle"><div class="ref-middle-main"><div class="ref-feature-row" data-feature-carousel role="region" aria-label="단독뉴스와 국방">
<button class="ref-feature-prev" type="button" data-feature-prev aria-label="단독뉴스와 국방 이전 기사">‹</button>
<button class="ref-feature-next" type="button" data-feature-next aria-label="단독뉴스와 국방 다음 기사">›</button>
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'exclusive', 'class' => 'ref-exclusive', 'tag' => 'section', 'kind' => 'news', 'order' => '300', 'name' => '단독뉴스', 'limit' => '5', 'publishedSections' => $publishedSections])
@include('front.dabory.pro.news.dbrx2610.families.m01.partials.carousel', ['carouselKey' => 'exclusive', 'carouselTitle' => '단독뉴스', 'carouselPosts' => $publishedSections->allPosts('exclusive')])
@endcomponent
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'defense', 'class' => 'ref-defense', 'tag' => 'section', 'kind' => 'news', 'order' => '300', 'name' => '국방', 'limit' => '3', 'publishedSections' => $publishedSections])
@include('front.dabory.pro.news.dbrx2610.families.m01.partials.carousel', ['carouselKey' => 'defense', 'carouselTitle' => '국방', 'carouselPosts' => $publishedSections->allPosts('defense')])
@endcomponent
</div><div class="ref-text-row">
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'issue', 'class' => 'ref-issues', 'tag' => 'section', 'kind' => 'news', 'order' => '300', 'name' => '이슈포커스', 'limit' => '4', 'displayMax' => 4, 'publishedSections' => $publishedSections])
<h2>이슈포커스</h2>
<div class="ref-text-list">
@foreach($publishedSections->posts('issue')->take(4) as $post)
<a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] ?? '' }}</a>
@endforeach
</div>
@endcomponent
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'opinion', 'class' => 'ref-opinion', 'tag' => 'section', 'kind' => 'news', 'order' => '300', 'name' => '사회', 'limit' => '3', 'displayMax' => 3, 'publishedSections' => $publishedSections])
<h2>{{ $publishedSections->field('opinion', 'SectionName', '사회') }}</h2>
<div class="ref-text-list">
@foreach($publishedSections->posts('opinion')->take(3) as $post)
<article><div><h3><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] ?? '' }}</a></h3><p>{{ $post['Reporter'] ?? '' }}</p></div><a href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="" loading="lazy"></a></article>
@endforeach
</div>
@endcomponent
</div></div><aside class="ref-sidebar">
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'square-ad', 'class' => 'ref-ad', 'tag' => 'section', 'kind' => 'widget', 'order' => '300', 'name' => '우측 상단 배너', 'limit' => '1', 'publishedSections' => $publishedSections])
@include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => 'square-ad', 'preferMediaImage' => true, 'showTitle' => false])
@endcomponent
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'real-estate', 'class' => 'ref-estate', 'tag' => 'section', 'kind' => 'news', 'order' => '300', 'name' => '부동산', 'limit' => '4', 'displayMax' => 4, 'publishedSections' => $publishedSections])
<h2>부동산</h2>
<div class="ref-cards">
@foreach($publishedSections->posts('real-estate')->take(4) as $post)
<article><a href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="" loading="lazy"><h3>{{ $post['PostTitle'] ?? '' }}</h3></a></article>
@endforeach
</div>
@endcomponent
</aside></div>
