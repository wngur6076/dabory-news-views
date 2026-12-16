<section class="m62-main__news-grid">
    <div class="m62-main__news-grid-main">
        <div class="m62-main__news-grid-row m62-main__news-grid-top">
            <div class="m62-main__news-grid-left">
                @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'general', 'class' => 'm62-main__compact-section', 'tag' => 'section', 'kind' => 'news', 'order' => '200', 'name' => '종합', 'limit' => '3', 'publishedSections' => $publishedSections ?? null])
                    @include('front.dabory.pro.news.dbrx2610.partials.compact-slider', ['sliderKey' => 'general', 'sliderTitle' => $publishedSections->field('general', 'SectionName', '종합'), 'sliderPosts' => $publishedSections->posts('general', $homeSections['features']->take(3))])
                @endcomponent
                @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'economy', 'class' => 'm62-main__compact-section', 'tag' => 'section', 'kind' => 'news', 'order' => '210', 'name' => '경제', 'limit' => '3', 'publishedSections' => $publishedSections ?? null])
                    @include('front.dabory.pro.news.dbrx2610.partials.compact-slider', ['sliderKey' => 'economy', 'sliderTitle' => $publishedSections->field('economy', 'SectionName', '경제'), 'sliderPosts' => $publishedSections->posts('economy', $homeSections['features']->slice(3, 3))])
                @endcomponent
            </div>

            <div class="m62-main__news-grid-center">
                @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'feed', 'class' => 'm62-main__feed-list', 'tag' => 'div', 'kind' => 'news', 'order' => '220', 'name' => '최신 주요뉴스', 'limit' => '4', 'publishedSections' => $publishedSections ?? null])
                    @foreach($publishedSections->posts('feed', $homeSections['feed']) as $post)
                        <article>
                            <a href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="{{ $post['PostTitle'] }}"></a>
                            <div><h3><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a></h3><time>{{ $dateText($post) }}</time></div>
                        </article>
                    @endforeach
                @endcomponent
            </div>
        </div>

        @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'exclusive', 'class' => 'm62-main__exclusive', 'tag' => 'section', 'kind' => 'news', 'order' => '300', 'name' => '단독뉴스', 'limit' => '5', 'publishedSections' => $publishedSections ?? null])
            <h2>{{ $publishedSections->field('exclusive', 'SectionName', '단독뉴스') }}</h2>
            <div class="m62-main__exclusive-grid">
                @foreach($publishedSections->posts('exclusive', $homeSections['exclusive']->take(2)->concat($homeSections['interviews']->take(3)))->take(2) as $post)
                    <article>
                        <a href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="{{ $post['PostTitle'] }}"></a>
                        <h3><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a></h3>
                        <time>{{ $dateText($post) }}</time>
                    </article>
                @endforeach
                <div class="m62-main__exclusive-small">
                    @foreach($publishedSections->posts('exclusive', $homeSections['exclusive']->take(2)->concat($homeSections['interviews']->take(3)))->slice(2) as $post)
                        <article><img src="{{ $imageUrl($post) }}" alt=""><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a></article>
                    @endforeach
                </div>
            </div>
        @endcomponent

        <div class="m62-main__news-grid-row m62-main__news-grid-bottom">
            <div class="m62-main__news-grid-left">
                @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'defense', 'class' => 'm62-main__static-list', 'tag' => 'section', 'kind' => 'news', 'order' => '400', 'name' => '국방', 'limit' => '3', 'publishedSections' => $publishedSections ?? null])
                    <header><h2>{{ $publishedSections->field('defense', 'SectionName', '국방') }}</h2></header>
                    @foreach($publishedSections->posts('defense', collect($staticSports)->map(function ($item) { return ['PostTitle' => $item['title'], 'ImageUrl' => msset($item['image']), 'Url' => '#']; })) as $item)
                        <article><a href="{{ $newsUrl($item) }}"><img src="{{ $imageUrl($item) }}" alt=""><span>{{ $item['PostTitle'] }}</span></a></article>
                    @endforeach
                @endcomponent
                @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'mini-ad', 'class' => 'm62-main__mini-ad', 'tag' => 'div', 'kind' => 'widget', 'order' => '410', 'name' => '좌측 배너', 'limit' => '1', 'publishedSections' => $publishedSections ?? null])
        @include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => 'mini-ad', 'fallbackImage' => msset($themeAsset . '/image/sample/228x80_2.jpg')])
    @endcomponent
                @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'issue', 'class' => 'm62-main__issue-focus', 'tag' => 'section', 'kind' => 'news', 'order' => '420', 'name' => '이슈포커스', 'limit' => '4', 'publishedSections' => $publishedSections ?? null])
                    <h2>{{ $publishedSections->field('issue', 'SectionName', '이슈포커스') }}</h2>
                    @foreach($publishedSections->posts('issue', $homeSections['topics']->take(4)) as $post)
                        <a href="{{ $newsUrl($post) }}">{{ Str::limit($post['PostTitle'], 28) }}</a>
                    @endforeach
                @endcomponent
            </div>

            <div class="m62-main__news-grid-center">
                @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'title-stream', 'class' => 'm62-main__title-stream', 'tag' => 'section', 'kind' => 'news', 'order' => '430', 'name' => '뉴스 모아보기', 'limit' => '12', 'publishedSections' => $publishedSections ?? null])
                    @foreach($publishedSections->posts('title-stream', $homeSections['topics']) as $post)
                        <a href="{{ $newsUrl($post) }}"><strong>{{ Str::limit($post['PostTitle'], 62) }}</strong><time>{{ $dateText($post) }}</time></a>
                    @endforeach
                @endcomponent
            </div>
        </div>
    </div>

    <aside class="m62-main__news-grid-right">
        @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'opinion', 'class' => 'm62-main__opinion', 'tag' => 'section', 'kind' => 'news', 'order' => '230', 'name' => '오피니언', 'limit' => '3', 'publishedSections' => $publishedSections ?? null])
            <h2>{{ $publishedSections->field('opinion', 'SectionName', '오피니언') }}</h2>
            @foreach($publishedSections->posts('opinion', $homeSections['opinion']) as $post)
                <article>
                    <div><span>{{ $post['Reporter'] ?? '칼럼' }}</span><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a></div>
                    <img src="{{ $imageUrl($post) }}" alt="">
                </article>
            @endforeach
        @endcomponent
        @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'square-ad', 'class' => 'm62-main__square-ad', 'tag' => 'div', 'kind' => 'widget', 'order' => '240', 'name' => '우측 상단 배너', 'limit' => '1', 'publishedSections' => $publishedSections ?? null])
        @include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => 'square-ad', 'fallbackImage' => msset($themeAsset . '/image/sample/300x250_1.jpg')])
    @endcomponent
        @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'interview', 'class' => 'm62-main__interview', 'tag' => 'section', 'kind' => 'news', 'order' => '310', 'name' => '인터뷰', 'limit' => '3', 'publishedSections' => $publishedSections ?? null])
            <h2>{{ $publishedSections->field('interview', 'SectionName', '인터뷰') }}</h2>
            @foreach($publishedSections->posts('interview', $homeSections['interviews']->slice(3, 4)) as $post)
                <article><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a><img src="{{ $imageUrl($post) }}" alt=""></article>
            @endforeach
        @endcomponent
        @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'wide-ad', 'class' => 'm62-main__wide-ad', 'tag' => 'div', 'kind' => 'widget', 'order' => '440', 'name' => '우측 하단 배너', 'limit' => '1', 'publishedSections' => $publishedSections ?? null])
        @include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => 'wide-ad', 'fallbackImage' => msset($themeAsset . '/image/sample/300x100_1.jpg')])
    @endcomponent
        @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'real-estate', 'class' => 'm62-main__real-estate', 'tag' => 'section', 'kind' => 'news', 'order' => '450', 'name' => '부동산', 'limit' => '4', 'publishedSections' => $publishedSections ?? null])
            <h2>{{ $publishedSections->field('real-estate', 'SectionName', '부동산') }}</h2>
            <div>
                @if($publishedSections->configured() || isset($homeSections['realEstate']))
                    @foreach($publishedSections->posts('real-estate', collect($homeSections['realEstate'] ?? [])->take(6)) as $post)
                        <article><a href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="{{ $post['PostTitle'] }}"><span>{{ $post['PostTitle'] }}</span></a></article>
                    @endforeach
                @else
                    @foreach($staticEstate as $item)
                        <article><img src="{{ msset($item['image']) }}" alt=""><span>{{ $item['title'] }}</span></article>
                    @endforeach
                @endif
            </div>
        @endcomponent
    </aside>
</section>
