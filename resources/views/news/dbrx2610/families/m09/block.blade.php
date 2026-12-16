@php
    $blockPosts = $publishedSections->posts($key, $publishedSections->configured() ? [] : collect($homeSections[$fallback ?? 'feed'] ?? [])->take((int)$limit));
    $blockMode = $mode ?? 'rows';
    $blockKind = $publishedSections->field($key, 'SectionKind', 'news');
    $blockCaption = $publishedSections->field($key, 'SectionName', $name);
    if ($key === 'news-feed') {
        $preferred = ['제주', '울주', '천안', '고흥', '70억'];
        $selected = collect();
        foreach ($preferred as $term) {
            $match = $blockPosts->first(function ($post) use ($term) { return mb_strpos($post['PostTitle'] ?? '', $term) !== false; });
            if ($match) $selected->push($match);
        }
        $blockPosts = $selected->concat($blockPosts)->unique('PostTitle')->take(5);
    }
    if ($key === 'politics') $blockPosts = $blockPosts->take(1);
    if ($key === 'photo-news' && $blockPosts->count() > 1) $blockPosts = $blockPosts->slice(1)->concat($blockPosts->take(1))->values();
@endphp
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => $key, 'class' => 'm57-block m57-block--' . $blockMode, 'kind' => $blockKind === 'widget' ? 'widget' : 'news', 'order' => $order, 'name' => $name, 'limit' => $key === 'politics' ? 1 : ($key === 'news-feed' ? 5 : $limit), 'displayMax' => $key === 'politics' ? 1 : ($key === 'news-feed' ? 5 : 100), 'publishedSections' => $publishedSections])
    @if($blockCaption !== '' && ($publishedSections->has($key) || ! in_array($name, ['뉴스 피드', '주요뉴스'], true)))
        <h2>{{ $blockCaption }}</h2>
    @endif
    @if($blockKind === 'widget')
        @if(trim((string) $publishedSections->widgetHtml($key)) !== '')
            {!! $publishedSections->widgetHtml($key) !!}
        @else
            @include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => $key])
        @endif
    @elseif($blockMode === 'photos' && $blockPosts->isNotEmpty())
        <div class="m57-photo-carousel" data-m57-photo-slider data-autoplay-ms="5000" data-slide-index="0">
            <div class="m57-photo-carousel__viewport" data-m57-photo-viewport>
                <div class="m57-block__items m57-photo-carousel__track" data-m57-photo-track>
                    @foreach($blockPosts as $post)
                        <article class="m57-card" data-m57-photo-slide>
                            <a class="m57-card__image" href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="" loading="lazy"></a>
                            <div class="m57-card__copy"><h3><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] ?? '' }}</a></h3></div>
                        </article>
                    @endforeach
                </div>
            </div>
            <button type="button" class="m57-photo-carousel__arrow prev" data-m57-photo-prev aria-label="이전 포토뉴스"><span aria-hidden="true"></span></button>
            <button type="button" class="m57-photo-carousel__arrow next" data-m57-photo-next aria-label="다음 포토뉴스"><span aria-hidden="true"></span></button>
        </div>
    @elseif($blockPosts->isNotEmpty())
        <div class="m57-block__items">
            @foreach($blockPosts as $post)
                @if($blockMode === 'interview')
                    <article class="m57-card">
                        <div class="m57-card__copy">
                            @if(! empty($post['Category']))<small>{{ $post['Category'] }}</small>@endif
                            <h3><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] ?? '' }}</a></h3>
                            <div class="m57-card__interview-content">
                                <p>{{ $post['PostExcerpt'] ?? '' }}</p>
                                <a class="m57-card__image" href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="" loading="lazy"></a>
                            </div>
                        </div>
                    </article>
                @else
                    <article class="m57-card">
                        @if($blockMode === 'rank')<em>{{ $loop->iteration }}</em>@endif
                        <a class="m57-card__image" href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="" loading="lazy"></a>
                        <div class="m57-card__copy">
                            @if($blockMode === 'opinion')
                                <small>{{ ! empty($post['Category']) && ! is_numeric($post['Category']) ? $post['Category'] : '오피니언' }}</small>
                            @elseif($blockMode === 'focus' && ! empty($post['Category']))
                                <small>{{ $post['Category'] }}</small>
                            @endif
                            <h3><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] ?? '' }}</a></h3>
                            @if($blockMode === 'focus')<p>{{ $post['PostExcerpt'] ?? '' }}</p>@endif
                        </div>
                    </article>
                @endif
            @endforeach
        </div>
    @endif
@endcomponent
