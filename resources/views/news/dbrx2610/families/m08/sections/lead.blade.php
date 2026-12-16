<div class="m08-hero-grid">
@foreach(['hero', 'most-viewed', 'category-news'] as $heroSlot)
    @php
        $heroKey = $m08Key($heroSlot);
        $heroName = $publishedSections->field($heroKey, 'SectionName', $m08SectionNames[$heroSlot]);
        $heroFallbacks = ['hero' => 'hero', 'most-viewed' => 'headlines', 'category-news' => 'topics'];
        $heroPosts = $publishedSections->posts($heroKey, $homeSections[$heroFallbacks[$heroSlot]] ?? [])->values();
        $isMain = $heroSlot === 'hero';
    @endphp
    @if($publishedSections->visible($heroKey))
    @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => $heroKey, 'class' => $isMain ? 'm08-hero' : 'm08-hero-tile', 'tag' => 'section', 'kind' => 'news', 'order' => '100', 'name' => $heroName, 'limit' => (string) $publishedSections->field($heroKey, 'DisplayCount', 1), 'publishedSections' => $publishedSections])
        <div class="m08-hero-carousel {{ $isMain ? 'm08-hero__carousel' : 'm08-tile-carousel' }}" data-m08-carousel data-m08-interval="{{ $isMain ? 4451 : ($heroSlot === 'most-viewed' ? 3941 : 4784) }}" role="region" aria-roledescription="carousel" aria-label="{{ $heroName }}">
            <div class="m08-carousel-viewport">
                @foreach($heroPosts as $post)
                    <article class="{{ $isMain ? 'm08-slide' : 'm08-tile-slide' }}" @if(!$loop->first) hidden @endif>
                        <a class="m08-hero-picture" href="{{ $newsUrl($post) }}" tabindex="-1" aria-hidden="true"><img src="{{ $imageUrl($post) }}" alt="" width="{{ $isMain ? 740 : 460 }}" height="{{ $isMain ? 410 : 205 }}" @if($isMain && $loop->first) fetchpriority="high" @else loading="lazy" @endif></a>
                        <div class="m08-hero-caption">
                            <h2><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a></h2>
                            @if($isMain)<p>{{ $post['PostExcerpt'] ?? '' }}</p>@endif
                            @if(!empty($post['OfficialDate']))<time>{{ $dateText($post) }}</time>@endif
                        </div>
                    </article>
                @endforeach
            </div>
            <div class="m08-carousel-controls" hidden><button type="button" data-m08-prev aria-label="이전 뉴스">‹</button><button type="button" data-m08-pause aria-pressed="false" aria-label="자동 전환 일시정지">Ⅱ</button><button type="button" data-m08-next aria-label="다음 뉴스">›</button></div>
        </div>
    @endcomponent
    @endif
@endforeach
</div>
