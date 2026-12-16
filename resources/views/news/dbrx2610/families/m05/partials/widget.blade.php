@php
    $m05Banner = in_array($sectionKey, ['banner-strip', 'feed-side-ad'], true);
    $m05WidgetHtml = $publishedSections->field($sectionKey, 'SectionKind') === 'widget' ? $publishedSections->widgetHtml($sectionKey) : null;
@endphp
@if(!$m05Banner && trim((string) $m05WidgetHtml) !== '')
    {!! $m05WidgetHtml !!}
@else
    @include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => $sectionKey, 'preferMediaImage' => $m05Banner, 'showTitle' => !$m05Banner])
@endif
