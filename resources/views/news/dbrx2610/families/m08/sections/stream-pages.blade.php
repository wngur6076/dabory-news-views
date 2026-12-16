@if($sectionPosts->isNotEmpty())
<div class="m08-stream-pages" data-m08-carousel data-m08-interval="12000" data-m08-duration="400" data-m08-hover-pause="true" tabindex="0" role="region" aria-label="{{ $sectionName }}">
    <div class="m08-carousel-viewport">
        @foreach($sectionPosts->chunk(4) as $pagePosts)
            <div class="m08-tile-slide" @if(!$loop->first) hidden @endif>
                @foreach($pagePosts as $post)
                    <article class="m08-stream-story"><h3><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a></h3><p>{{ $post['PostExcerpt'] ?? '' }}</p><small>{{ $post['Reporter'] ?? '' }} <time>{{ $dateText($post) }}</time></small></article>
                @endforeach
            </div>
        @endforeach
    </div>
    <div class="m08-carousel-controls" hidden><button type="button" data-m08-prev aria-label="이전 기사 목록">‹</button><button type="button" data-m08-pause aria-label="자동 전환 일시정지" aria-pressed="false">Ⅱ</button><button type="button" data-m08-next aria-label="다음 기사 목록">›</button></div>
</div>
@endif
