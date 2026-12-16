@php
    $videoFallback = collect($homeSections['photos'] ?? [])->concat($homeSections['features'] ?? [])->unique('PostSlug')->take(4);
    $photoFallback = collect($homeSections['photos'] ?? [])->concat($homeSections['feed'] ?? [])->unique('PostSlug')->take(4);
    $photoHotPosts = $publishedSections->posts('photo-hot', $photoFallback)->take(4)->values();
    $photoHotBackground = $photoHotPosts->first();
@endphp

@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'video-news', 'class' => 'm63-main__video', 'tag' => 'section', 'kind' => 'news', 'order' => '500', 'name' => '영상으로 본 뉴스', 'limit' => '4', 'publishedSections' => $publishedSections ?? null])
    <h2>{{ $publishedSections->field('video-news', 'SectionName', '영상으로 본 뉴스') }}</h2>
    <div class="m63-main__video-grid">
        @foreach($publishedSections->posts('video-news', $videoFallback) as $post)
            <article>
                <a href="{{ $newsUrl($post) }}"><span><img src="{{ $imageUrl($post) }}" alt="{{ $post['PostTitle'] }}"><i aria-hidden="true">▶</i></span><strong>{{ $post['PostTitle'] }}</strong><small>{{ ($post['Reporter'] ?? '') ?: ($post['Category'] ?? '') }}</small></a>
            </article>
        @endforeach
    </div>
@endcomponent

@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'photo-hot', 'class' => 'm63-main__photo-hot', 'tag' => 'section', 'kind' => 'news', 'order' => '600', 'name' => '사진으로 본 핫이슈', 'limit' => '4', 'publishedSections' => $publishedSections ?? null])
    @if($photoHotBackground)
        <span class="m63-main__photo-hot-bg" aria-hidden="true"><img src="{{ $imageUrl($photoHotBackground) }}" alt=""></span>
    @endif
    <h2>{{ $publishedSections->field('photo-hot', 'SectionName', '사진으로 본 핫이슈') }}</h2>
    <div class="m63-main__photo-hot-grid">
        @foreach($photoHotPosts as $post)
            <article class="{{ $loop->first ? 'is-featured' : '' }}"><a href="{{ $newsUrl($post) }}"><span class="m63-main__photo-hot-image"><img src="{{ $imageUrl($post) }}" alt="{{ $post['PostTitle'] }}"></span><strong>{{ $post['PostTitle'] }}</strong></a></article>
        @endforeach
    </div>
@endcomponent
