@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'headlines', 'class' => 'm07-headline-wrap', 'tag' => 'section', 'kind' => 'news', 'order' => '120', 'name' => '이 시각 주요뉴스', 'limit' => '12', 'publishedSections' => $publishedSections])
        <h2 class="m07-heading">{{ $m07Caption('headlines', '이 시각 주요뉴스', ['주요뉴스']) }}</h2>
        @if($publishedSections->widgetHtml('headlines') !== null)
            {!! $publishedSections->widgetHtml('headlines') !!}
        @else
        @php($headlinePosts = $publishedSections->posts('headlines', $homeSections['headlines']->concat($m07Pool)->unique('PostSlug')->take(12)))
        @php($headlineHalfRows = max(3, (int) ceil(($headlinePosts->count() - 4) / 2)))
        <div class="m07-headline-pages">
            <div class="m07-headlines" style="--m07-half-rows: {{ $headlineHalfRows }}; --m07-total-rows: {{ $headlineHalfRows * 2 }}">
            @foreach($headlinePosts as $post)
                <article class="m07-headline {{ $loop->index < 4 ? 'm07-headline--picture' : 'm07-headline--text' }}" style="--m07-row: {{ $loop->index - 3 }}; --m07-column: {{ $loop->index % 2 + 1 }}; --m07-picture-row: {{ intdiv($loop->index, 2) * $headlineHalfRows + 1 }}">
                    @if($loop->index < 4)
                        <a class="m07-headline__image" href="{{ $newsUrl($post) }}" tabindex="-1" aria-hidden="true"><img src="{{ $imageUrl($post) }}" alt="" width="380" height="200" loading="lazy"></a>
                    @endif
                    <div class="m07-headline__copy">
                        @if($loop->index < 4 && !empty($post['Category']) && !is_numeric($post['Category']))<span class="m07-card-tag">{{ $post['Category'] }}</span>@endif
                        <h2><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a></h2>
                        @if($loop->index < 4)<p>{{ $post['PostExcerpt'] ?? '' }}</p>@endif
                        @include('front.dabory.pro.news.dbrx2610.families.m07.partials.meta')
                    </div>
                </article>
            @endforeach
            </div>
        </div>
        @endif
		@endcomponent
