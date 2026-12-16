<div class="m01-extension">
    <div class="m01-extension-top">
        <div class="ref-text-row">
            @include('front.dabory.pro.news.dbrx2610.families.m01.partials.extension-list', ['key' => 'policy', 'title' => '정책', 'variant' => 'policy', 'sectionClass' => 'ref-issues', 'order' => 460, 'limit' => 4])
            @include('front.dabory.pro.news.dbrx2610.families.m01.partials.extension-list', ['key' => 'economy-brief', 'title' => '라이프', 'variant' => 'brief', 'sectionClass' => 'ref-opinion', 'order' => 470, 'limit' => 3])
        </div>
        @include('front.dabory.pro.news.dbrx2610.families.m01.partials.extension-list', ['key' => 'interview', 'title' => '인터뷰', 'variant' => 'interview', 'sectionClass' => '', 'order' => 480, 'limit' => 3])
    </div>
    <div class="m01-extension-grid">
        <div class="m01-extension-sliders">
            @foreach(['general' => '종합', 'economy' => '경제'] as $sliderKey => $sliderTitle)
                @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => $sliderKey, 'class' => 'm62-main__compact-section', 'kind' => 'news', 'order' => '490', 'name' => $sliderTitle, 'limit' => '3', 'publishedSections' => $publishedSections])
                    @if($publishedSections->widgetHtml($sliderKey) !== null || $publishedSections->field($sliderKey, 'SectionKind') === 'widget')
                        @include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => $sliderKey, 'preferMediaImage' => true, 'showTitle' => false])
                    @else
                        @include('front.dabory.pro.news.dbrx2610.partials.compact-slider', ['sliderKey' => $sliderKey, 'sliderTitle' => $publishedSections->field($sliderKey, 'SectionName', $sliderTitle), 'sliderPosts' => $publishedSections->posts($sliderKey)])
                    @endif
                @endcomponent
            @endforeach
        </div>
        @include('front.dabory.pro.news.dbrx2610.families.m01.partials.extension-list', ['key' => 'feed', 'title' => '최신 주요뉴스', 'variant' => 'feed', 'sectionClass' => '', 'order' => 500, 'limit' => 4])
        <aside class="m01-extension-sidebar">
            @include('front.dabory.pro.news.dbrx2610.families.m01.partials.extension-list', ['key' => 'opinion-extra', 'title' => '오피니언', 'variant' => 'opinion', 'sectionClass' => '', 'order' => 510, 'limit' => 3])
            @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'section-ad', 'class' => 'm01-extension-ad', 'tag' => 'div', 'kind' => 'widget', 'order' => '520', 'name' => '중간 우측 배너', 'limit' => '1', 'publishedSections' => $publishedSections])
                @include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => 'section-ad', 'preferMediaImage' => true, 'showTitle' => false])
            @endcomponent
        </aside>
    </div>
</div>
