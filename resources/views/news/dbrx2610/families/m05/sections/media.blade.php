@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'photo-hot', 'class' => 'ref05-photos', 'tag' => 'section', 'kind' => 'news', 'order' => '100', 'name' => 'PHOTO INSIGHT | 사진으로 본 핫이슈', 'limit' => '4', 'displayMax' => 4, 'publishedSections' => $publishedSections])
<h2>PHOTO INSIGHT <span class="ref05-heading-divider">|</span> 사진으로 본 핫이슈</h2><div class="ref05-media-grid">
@foreach($publishedSections->posts('photo-hot')->take(4) as $post)
<article><a href="{{ $newsUrl($post) }}"><div class="ref05-media-image"><img src="{{ $imageUrl($post) }}" alt="{{ $post['PostTitle'] }}" loading="lazy"></div><h3>{{ $post['PostTitle'] }}</h3></a></article>
@endforeach</div>
@endcomponent
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'video-news', 'class' => 'ref05-videos', 'tag' => 'section', 'kind' => 'news', 'order' => '100', 'name' => 'VIDEO NEWS | 영상 뉴스', 'limit' => '4', 'displayMax' => 4, 'publishedSections' => $publishedSections])
<h2>VIDEO NEWS <span class="ref05-heading-divider">|</span> 영상 뉴스</h2><div class="ref05-media-grid">
@foreach($publishedSections->posts('video-news')->take(4) as $post)
<article><a href="{{ $newsUrl($post) }}"><div class="ref05-media-image"><img src="{{ $imageUrl($post) }}" alt="{{ $post['PostTitle'] }}" loading="lazy"><i aria-hidden="true">▶</i></div><h3>{{ $post['PostTitle'] }}</h3></a></article>
@endforeach</div>
@endcomponent
