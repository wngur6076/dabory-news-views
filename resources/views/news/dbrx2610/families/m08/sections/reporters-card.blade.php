<header class="m08-section-heading"><h2>{{ $sectionName }}</h2><a href="{{ route('list-webzine', ['category' => 'all']) }}">더보기</a></header>
@if($sectionPosts->isNotEmpty())
<div class="m08-reporters-card" data-m08-carousel data-m08-interval="6000" data-m08-duration="400" data-m08-hover-pause="true" role="region" aria-label="{{ $sectionName }}">
    <div class="m08-carousel-viewport">
        @foreach($sectionPosts as $post)
            <div class="m08-tile-slide" @if(!$loop->first) hidden @endif>
                @if(!empty($post['Reporter']))
                <div class="m08-reporter-profile">
                    <span class="m08-reporter-avatar" aria-hidden="true">{{ mb_substr($post['Reporter'], 0, 1) }}</span>
                    <strong>{{ $post['Reporter'] }}</strong>
                    <a class="m08-reporter-button" href="{{ $newsUrl($post) }}">기사보기</a>
                </div>
                @endif
                <ul class="m08-reporter-articles">
                    <li><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a></li>
                </ul>
            </div>
        @endforeach
    </div>
    @if($sectionPosts->count() > 1)
        <div class="m08-carousel-controls" hidden><button type="button" data-m08-prev aria-label="이전 기자"><svg viewBox="0 0 12 24" aria-hidden="true"><path d="M10 2 2 12l8 10"/></svg></button><button type="button" data-m08-next aria-label="다음 기자"><svg viewBox="0 0 12 24" aria-hidden="true"><path d="m2 2 8 10-8 10"/></svg></button></div>
    @endif
</div>
@endif
