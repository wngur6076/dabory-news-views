@if(!empty($newsLayoutCatalog) || !in_array($key, ($newsThemeService ?? app('App\Services\NewsThemeService'))->contentConfig('ExcludedSections'), true))
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => $key, 'class' => 'm04-banner', 'kind' => 'widget', 'order' => $order, 'name' => $name, 'limit' => 1, 'publishedSections' => $publishedSections])
    @include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => $key, 'showTitle' => false, 'preferMediaImage' => true])
@endcomponent
@endif
