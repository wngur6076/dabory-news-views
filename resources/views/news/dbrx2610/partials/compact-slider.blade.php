<div class="m62-main__compact-slider" data-news-slider data-slider-loop="true">
    <header>
        <h2>{{ $sliderTitle }}</h2>
        <div class="m62-main__dots" @if($sliderPosts->count() < 2) hidden @endif>
            @foreach($sliderPosts as $post)
                <button type="button" data-slide-to="{{ $loop->index }}" aria-label="{{ $sliderTitle }} {{ $loop->iteration }}" aria-controls="news-slide-{{ $sliderKey }}-{{ $loop->index }}" aria-current="{{ $loop->first ? 'true' : 'false' }}"></button>
            @endforeach
        </div>
    </header>
    <div class="m62-main__slider-viewport" data-slider-viewport>
        <div class="m62-main__slider-track" data-slider-track>
            @foreach($sliderPosts as $post)
                <article class="m62-main__slide" data-news-slide id="news-slide-{{ $sliderKey }}-{{ $loop->index }}">
                    <h3><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a></h3>
                    <a href="{{ $newsUrl($post) }}" class="pic"><img class="large" src="{{ $imageUrl($post) }}" alt="{{ $post['PostTitle'] }}" draggable="false"></a>
                </article>
            @endforeach
        </div>
    </div>
</div>
