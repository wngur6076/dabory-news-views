@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'photo', 'class' => 'm62-main__photo-news', 'tag' => 'section', 'kind' => 'news', 'order' => '500', 'name' => '포토뉴스', 'limit' => '8', 'publishedSections' => $publishedSections ?? null])
    <h2>{{ $publishedSections->field('photo', 'SectionName', '포토뉴스') }}</h2>
    <div class="m62-main__photo-carousel" data-news-slider>
        <div class="m62-main__slider-viewport" data-slider-viewport>
            <div class="m62-main__slider-track" data-slider-track>
                @foreach($publishedSections->posts('photo', $homeSections['photos']) as $post)
                    <a class="m62-main__slide" data-news-slide href="{{ $newsUrl($post) }}" draggable="false">
                        <img src="{{ $imageUrl($post) }}" alt="{{ $post['PostTitle'] }}" draggable="false">
                        <span class="m62-main__photo-caption"><strong>{{ $post['PostTitle'] }}</strong><time>{{ $dateText($post) }}</time></span>
                    </a>
                @endforeach
            </div>
        </div>
        <button type="button" class="m62-main__photo-arrow prev" data-slide-prev aria-label="이전 포토뉴스" disabled></button>
        <button type="button" class="m62-main__photo-arrow next" data-slide-next aria-label="다음 포토뉴스"></button>
    </div>
@endcomponent
