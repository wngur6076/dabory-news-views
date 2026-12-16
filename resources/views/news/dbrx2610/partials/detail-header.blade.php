<header class="b01-detail__header">
    <span class="section-name">{{ $postCategory }}</span>
    <h1>{!! preg_replace('/([⓪①-⑳])/u', '<span class="circled-number">$1</span>', e($postTitle)) !!}</h1>
    @if(! empty($post['SubTitles']))
        <div class="b01-detail__subtitles">
            @foreach($post['SubTitles'] as $subTitle)
                <p>{!! preg_replace('/([⓪①-⑳])/u', '<span class="circled-number">$1</span>', e($decodeText($subTitle))) !!}</p>
            @endforeach
        </div>
    @endif
</header>
