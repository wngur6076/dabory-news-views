@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'hero', 'class' => 'm06-hero', 'tag' => 'section', 'kind' => 'news', 'order' => '100', 'name' => '헤드라인 뉴스', 'limit' => '5', 'publishedSections' => $publishedSections])
    @if($publishedSections->widgetHtml('hero') !== null)
        {!! $publishedSections->widgetHtml('hero') !!}
    @else
        @if($publishedSections->image('hero') !== '')
            <img class="dbr-news-section-image" src="{{ $publishedSections->image('hero') }}" alt="{{ $publishedSections->field('hero', 'SectionName', '헤드라인 뉴스') }}" loading="lazy">
        @endif
        <div class="m06-hero__carousel" data-m06-carousel data-m06-bounded role="region" aria-roledescription="carousel" aria-label="헤드라인 뉴스">
            <div class="m06-viewport">
                @foreach($m06Hero as $post)
                    <article class="m06-slide" @if(!$loop->first) hidden @endif>
                        <a class="m06-hero__link" href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="" width="890" height="593" @if($loop->first) fetchpriority="high" @else loading="lazy" @endif><div class="m06-hero__copy">
                            <h1>{{ $post['PostTitle'] }}</h1>
                            <p>{{ $post['PostExcerpt'] ?? '' }}</p>
                            <time>{{ $dateText($post) }}</time>
                        </div></a>
                    </article>
                @endforeach
            </div>
            @include('front.dabory.pro.news.dbrx2610.families.m06.partials.controls')
        </div>
    @endif
@endcomponent
