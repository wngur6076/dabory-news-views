<section class="m62-main__bottom-news">
    @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'deep-news', 'class' => 'undefined', 'tag' => 'div', 'kind' => 'news', 'order' => '600', 'name' => '꼼꼼히 읽는 뉴스', 'limit' => '4', 'publishedSections' => $publishedSections ?? null])
        <h2>{{ $publishedSections->field('deep-news', 'SectionName', '꼼꼼히 읽는 뉴스') }}</h2>
        @foreach($publishedSections->posts('deep-news', $homeSections['photos']->take(4)) as $post)
            <article><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a><img src="{{ $imageUrl($post) }}" alt="{{ $post['PostTitle'] }}"></article>
        @endforeach
    @endcomponent
    @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'trending', 'class' => 'undefined', 'tag' => 'div', 'kind' => 'news', 'order' => '610', 'name' => '지금 뜨고 있는 뉴스', 'limit' => '4', 'publishedSections' => $publishedSections ?? null])
        <h2>{{ $publishedSections->field('trending', 'SectionName', '지금 뜨고 있는 뉴스') }}</h2>
        @foreach($publishedSections->posts('trending', $homeSections['topics']->take(4)) as $index => $post)
            <article class="ranked"><em>{{ $index + 1 }}</em><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a><img src="{{ $imageUrl($post) }}" alt="{{ $post['PostTitle'] }}"></article>
        @endforeach
    @endcomponent
    @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'video', 'class' => 'undefined', 'tag' => 'div', 'kind' => 'widget', 'order' => '620', 'name' => '주제가 있는 영상', 'limit' => '1', 'publishedSections' => $publishedSections ?? null])
        <h2>{{ $publishedSections->field('video', 'SectionName', '주제가 있는 영상') }}</h2>
        @if($publishedSections->configured())
            @if($publishedSections->image('video') !== '')
                <img src="{{ $publishedSections->image('video') }}" alt="{{ $publishedSections->field('video', 'SectionName', '') }}" loading="lazy">
            @endif
            @foreach($publishedSections->posts('video') as $videoPost)
                <a class="m62-main__video-card" href="{{ $newsUrl($videoPost) }}">
                    <span class="m62-main__video-image">
                        @if($videoPost['ImageUrl'] !== '')<img src="{{ $videoPost['ImageUrl'] }}" alt="" loading="lazy">@endif
                        <span class="play" aria-hidden="true">▶</span>
                    </span>
                    <span class="m62-main__video-caption">
                        <strong>{{ $videoPost['PostTitle'] }}</strong>
                        @if(($videoPost['Category'] ?? '') !== '' || ($videoPost['PostExcerpt'] ?? '') !== '')
                            <small>{{ ($videoPost['Category'] ?? '') ?: ($videoPost['PostExcerpt'] ?? '') }}</small>
                        @endif
                    </span>
                </a>
            @endforeach
        @else
        <a class="m62-main__video-card" href="#">
            <span class="m62-main__video-image">
                <img src="{{ msset($themeAsset . '/news/photo/202506/113_71_1350.jpg') }}" alt="주제가 있는 영상">
                <span class="play" aria-hidden="true">▶</span>
            </span>
            <span class="m62-main__video-caption">
                <strong>우리지역 신선식품… 브랜드 영상</strong>
                <small>식품·지역</small>
            </span>
        </a>
        @endif
    @endcomponent
</section>
