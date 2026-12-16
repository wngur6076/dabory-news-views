@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => $key, 'class' => 'm10-ad m10-ref-banner' . $m10BannerClass($key), 'tag' => 'div', 'kind' => 'widget', 'order' => '400', 'name' => $title, 'limit' => (string) $limit, 'publishedSections' => $publishedSections])
    @include('front.dabory.pro.news.dbrx2610.families.m10.partials.widget', ['sectionKey' => $key, 'showTitle' => false])
@endcomponent
