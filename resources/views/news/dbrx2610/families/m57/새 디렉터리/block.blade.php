@php
    $blockPosts = $publishedSections->posts($key, collect($homeSections[$fallback ?? 'feed'] ?? [])->take((int)$limit));
    $blockMode = $mode ?? 'rows';
@endphp
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => $key, 'class' => 'm57-block m57-block--' . $blockMode, 'kind' => 'news', 'order' => $order, 'name' => $name, 'limit' => $limit, 'publishedSections' => $publishedSections])
    @if($blockMode === 'photos' && $blockPosts->isNotEmpty())
        <div class="m57-photo-backdrop" aria-hidden="true">
            <img class="is-active" src="{{ $imageUrl($blockPosts->first()) }}" alt="" fetchpriority="high" data-m57-photo-backdrop>
            <img src="{{ $imageUrl($blockPosts->first()) }}" alt="" decoding="async" data-m57-photo-backdrop>
        </div>
    @endif
    @if($name !== '뉴스 피드' && $name !== '주요뉴스')
        <h2>{{ $publishedSections->field($key, 'SectionName', $name) }}</h2>
    @endif
    @if($blockMode === 'photos')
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
    @else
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
                            @if(in_array($blockMode, ['opinion', 'focus'], true) && ! empty($post['Category']))<small>{{ $post['Category'] }}</small>@endif
                            <h3><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] ?? '' }}</a></h3>
                            @if($blockMode === 'focus')<p>{{ $post['PostExcerpt'] ?? '' }}</p>@endif
                        </div>
                    </article>
                @endif
            @endforeach
        </div>
    @endif
@endcomponent
