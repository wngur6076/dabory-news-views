@if($sectionPosts->isNotEmpty())
<div class="m08-photo-group-carousel" data-m08-carousel data-m08-interval="5000" data-m08-duration="600" data-m08-hover-pause="true" role="region" aria-label="{{ $sectionName }}">
    <a class="m08-photo-group-label" href="{{ route('list-webzine', ['category' => 'all']) }}">{{ $sectionName }}＋</a>
    <div class="m08-carousel-viewport">
        @foreach($sectionPosts as $post)
            <div class="m08-tile-slide" @if(!$loop->first) hidden @endif><a href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="" width="300" height="340" loading="lazy"><span>{{ $post['PostTitle'] }}</span></a></div>
        @endforeach
    </div>
    <div class="m08-carousel-controls" hidden>
        <div class="m08-photo-group-thumbs" data-m08-thumbnails>
            @foreach($sectionPosts as $post)
                <button type="button" data-m08-slide="{{ $loop->index }}" aria-current="{{ $loop->first ? 'true' : 'false' }}" aria-label="{{ $post['PostTitle'] }}"><img src="{{ $imageUrl($post) }}" alt="" width="100" height="64" loading="lazy"></button>
            @endforeach
        </div>
        <button type="button" data-m08-pause aria-label="사진 자동 전환 일시정지" aria-pressed="false">Ⅱ</button>
    </div>
</div>
@endif
