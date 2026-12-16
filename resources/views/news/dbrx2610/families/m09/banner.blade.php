@php
    $bannerKind = $publishedSections->field($key, 'SectionKind', 'widget');
    $bannerCaption = $publishedSections->field($key, 'SectionName', '');
@endphp
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => $key, 'class' => 'm57-banner m09-banner', 'kind' => 'widget', 'order' => $order, 'name' => $name, 'limit' => '1', 'publishedSections' => $publishedSections])
    @if($bannerKind !== 'widget' && $bannerCaption !== '')<h2>{{ $bannerCaption }}</h2>@endif
    @include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => $key, 'preferMediaImage' => true, 'showTitle' => $bannerKind !== 'widget'])
@endcomponent
