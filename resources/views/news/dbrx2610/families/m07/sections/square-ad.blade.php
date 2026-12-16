@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'square-ad', 'class' => 'm07-ad m07-ad--square', 'tag' => 'div', 'kind' => 'widget', 'order' => '310', 'name' => '우측 이미지 배너', 'limit' => '1', 'publishedSections' => $publishedSections])
        @include('front.dabory.pro.news.dbrx2610.families.m07.sections.widget', ['sectionKey' => 'square-ad', 'fallbackImage' => msset($themeAsset . '/image/sample/300x250_1.jpg')])
    @endcomponent
