@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'hot-issue', 'class' => 'm06-hot', 'tag' => 'section', 'kind' => 'news', 'order' => '200', 'name' => 'RISING NEWS', 'limit' => '8', 'publishedSections' => $publishedSections])
    <h2 class="m06-hot__title">{{ $publishedSections->field('hot-issue', 'SectionName', 'RISING NEWS') }}</h2>
    @if($publishedSections->widgetHtml('hot-issue') !== null)
        {!! $publishedSections->widgetHtml('hot-issue') !!}
    @else
        <div data-m06-carousel data-m06-bounded role="region" aria-roledescription="carousel" aria-label="{{ $publishedSections->field('hot-issue', 'SectionName', 'HOT ISSUE') }}">
            <div class="m06-viewport">
                @foreach($m06Hot->chunk(4) as $group)
                    <div class="m06-slide m06-hot__group" @if(!$loop->first) hidden @endif>
                        @foreach($group as $post)<article><span class="m06-hot__category">{{ $post['Category'] ?? '' }}</span><h3><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a></h3></article>@endforeach
                    </div>
                @endforeach
            </div>
            @include('front.dabory.pro.news.dbrx2610.families.m06.partials.controls')
        </div>
    @endif
@endcomponent
