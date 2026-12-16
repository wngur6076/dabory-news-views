{{-- The thumbnail belongs to cards/metadata; only authored images belong in the article. --}}
@if(!empty($post['YoutubeEmbedUrl']))
    <div class="dbr-news-youtube">
        <iframe src="{{ $post['YoutubeEmbedUrl'] }}" title="{{ $post['C5'] ?? '' }}"
                width="560" height="315" referrerpolicy="strict-origin-when-cross-origin"
                allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture; web-share"
                allowfullscreen></iframe>
    </div>
@endif
{!! $post['C6'] !!}
