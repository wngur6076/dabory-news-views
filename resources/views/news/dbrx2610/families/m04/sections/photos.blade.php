@php($posts = $publishedSections->posts('photo-slide', $m04Fallback('photos', 5))->values())
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'photo-slide', 'class' => 'm04-photo-band', 'kind' => 'news', 'order' => 300, 'name' => 'PHOTO 슬라이드', 'limit' => 5, 'publishedSections' => $publishedSections])
    <div class="m04-frame">
        <div data-m04-slider class="m04-slider" aria-roledescription="carousel" aria-label="PHOTO 슬라이드">
            <h2>@if($publishedSections->has('photo-slide')){{ $publishedSections->field('photo-slide', 'SectionName', 'PHOTO 슬라이드') }}@else<span>PHOTO</span> 슬라이드@endif</h2>
            <div class="m04-photo-band__panels">
                @foreach($posts as $post)
                    <a data-m04-panel class="m04-photo-band__story" href="{{ $newsUrl($post) }}" @if(!$loop->first) hidden @endif>
                        <img src="{{ $imageUrl($post) }}" alt="" loading="lazy">
                        <div><h3>{{ $post['PostTitle'] ?? '' }}</h3><p>{{ strip_tags($post['PostExcerpt'] ?? '') }}</p></div>
                    </a>
                @endforeach
            </div>
            @include($m04View . 'partials.slider-controls', ['count' => $posts->count(), 'label' => 'PHOTO 슬라이드'])
            <div class="m04-photo-band__thumbs">
                @foreach($posts as $post)
                    <button type="button" data-m04-select="{{ $loop->index }}" aria-label="{{ $post['PostTitle'] ?? '' }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                        <img src="{{ $imageUrl($post) }}" alt="" loading="lazy"><span>{{ $post['PostTitle'] ?? '' }}</span>
                    </button>
                @endforeach
            </div>
        </div>
    </div>
@endcomponent
