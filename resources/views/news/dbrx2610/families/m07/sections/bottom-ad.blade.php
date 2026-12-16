@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'bottom-ad', 'class' => 'm07-ad m07-ad--wide', 'tag' => 'div', 'kind' => 'widget', 'order' => '510', 'name' => '하단 배너', 'limit' => '1', 'publishedSections' => $publishedSections])
    @include('front.dabory.pro.news.dbrx2610.families.m07.sections.widget', ['sectionKey' => 'bottom-ad', 'fallbackImage' => msset($m07Asset . '/bottom-ad.jpg')])
@endcomponent
