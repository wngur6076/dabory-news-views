@php($sidebarAdImage = $sidebarContext === 'list' ? $newsUi['ListAdImage'] : $newsUi['DetailAdImage'])
@if($publishedSections->has('side-ad') || $sidebarAdImage !== '')
    @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'side-ad', 'class' => 'dbr-news-list-ad', 'tag' => 'div', 'kind' => 'widget', 'order' => '210', 'name' => '사이드 배너', 'limit' => '1', 'publishedSections' => $publishedSections ?? null])
        @include('front.dabory.pro.news.dbrx2610.partials.widget', [
            'sectionKey' => 'side-ad',
            'fallbackImage' => $newsThemeService->imageUrl($sidebarAdImage),
            'showTitle' => false,
            'preferMediaImage' => true,
        ])
    @endcomponent
@endif
