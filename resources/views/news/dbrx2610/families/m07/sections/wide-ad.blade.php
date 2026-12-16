@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'wide-ad', 'class' => 'm07-ad1', 'tag' => 'div', 'kind' => 'widget', 'order' => '440', 'name' => '우측 하단 배너', 'limit' => '1', 'publishedSections' => $publishedSections ?? null])
        @include('front.dabory.pro.news.dbrx2610.families.m07.sections.widget', ['sectionKey' => 'wide-ad', 'fallbackImage' => msset($themeAsset . '/image/sample/300x100_2.jpg')])
    @endcomponent
