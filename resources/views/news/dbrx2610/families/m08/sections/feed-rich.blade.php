@if($sectionPosts->isNotEmpty())
<div class="m08-feed-rich">
    @foreach($sectionPosts as $post)
        <article class="m08-feed-rich__item">
            <span class="m08-feed-rich__icon" aria-hidden="true">{{ mb_substr(($post['Category'] ?? '') !== '' ? $post['Category'] : '뉴스', 0, 1) }}</span>
            <div class="m08-feed-rich__body">
                <h3><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a></h3>
                <p>{{ $post['PostExcerpt'] ?? '' }}</p>
                <small>
                    @if(!empty($post['Reporter'])){{ $post['Reporter'] }} · @endif
                    @if(!empty($post['OfficialDate']))<time>{{ $dateText($post) }}</time>@endif
                </small>
            </div>
        </article>
    @endforeach
</div>
@endif
