@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'headlines', 'class' => 'm06-headlines', 'tag' => 'section', 'kind' => 'news', 'order' => '120', 'name' => '주요뉴스', 'limit' => '8', 'publishedSections' => $publishedSections])
    @if($publishedSections->widgetHtml('headlines') !== null)
        {!! $publishedSections->widgetHtml('headlines') !!}
    @else
        <div class="m06-headlines__grid">
        @foreach($m06Headlines as $post)
            @php($m06HasImage = $loop->index < 2)
            @if($loop->index === 6)
                <div class="m06-headlines__tail" data-m06-carousel data-m06-bounded role="region" aria-roledescription="carousel" aria-label="주요뉴스 더 보기">
                    <div class="m06-viewport">
            @endif
            <article class="m06-headline{{ $m06HasImage ? ' m06-headline--image' : ($loop->index < 6 ? ' m06-headline--brief' : ' m06-headline--wide m06-slide') }}" @if($loop->index > 6) hidden @endif>
                @if($m06HasImage)<a class="m06-headline__image" href="{{ $newsUrl($post) }}" aria-hidden="true" tabindex="-1"><img src="{{ $imageUrl($post) }}" alt="" width="400" height="260" loading="lazy"></a>@endif
                <div class="m06-headline__copy">
                    @if($loop->index < 6)<span class="m06-headline__category">{{ $post['Category'] ?? '' }}</span>@endif
                    <h2><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a></h2>
                    @if($m06HasImage || $loop->index >= 6)<p>{{ $post['PostExcerpt'] ?? '' }}</p>@endif
                    <time>{{ $dateText($post) }}</time>
                </div>
            </article>
        @endforeach
        @if($m06Headlines->count() > 6)
                    </div>
                    @if($m06Headlines->count() > 7)
                        @include('front.dabory.pro.news.dbrx2610.families.m06.partials.controls')
                    @endif
                </div>
        @endif
        </div>
    @endif
@endcomponent
