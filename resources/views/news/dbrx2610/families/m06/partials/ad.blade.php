@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => $adKey, 'class' => 'm06-ad', 'tag' => 'section', 'kind' => 'widget', 'order' => $adOrder, 'name' => $adName, 'limit' => '1', 'publishedSections' => $publishedSections])
    @include('front.dabory.pro.news.dbrx2610.partials.widget', [
        'sectionKey' => $adKey,
        'fallbackImage' => $publishedSections->has($adKey) || $adImage === '' ? '' : $newsThemeService->imageUrl($adImage),
        'showTitle' => false,
        'preferMediaImage' => true,
    ])
@endcomponent
