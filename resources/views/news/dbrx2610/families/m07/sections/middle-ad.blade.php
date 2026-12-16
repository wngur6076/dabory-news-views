@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'middle-ad', 'class' => 'm07-ad m07-ad--wide', 'tag' => 'div', 'kind' => 'widget', 'order' => '210', 'name' => '중단 배너', 'limit' => '1', 'publishedSections' => $publishedSections])
    @include('front.dabory.pro.news.dbrx2610.families.m07.sections.widget', ['sectionKey' => 'middle-ad', 'fallbackImage' => msset($m07Asset . '/middle-ad.jpg')])
@endcomponent
