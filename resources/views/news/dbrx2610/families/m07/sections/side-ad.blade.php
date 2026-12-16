@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'side-ad', 'class' => 'm07-ad m07-ad--strip', 'tag' => 'div', 'kind' => 'widget', 'order' => '220', 'name' => '우측 배너', 'limit' => '1', 'publishedSections' => $publishedSections])
        @include('front.dabory.pro.news.dbrx2610.families.m07.sections.widget', ['sectionKey' => 'side-ad', 'fallbackImage' => msset($m07Asset . '/side-ad.jpg')])
    @endcomponent
