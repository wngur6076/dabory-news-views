@if($publishedSections->widgetHtml($sectionKey) !== null || $publishedSections->field($sectionKey, 'SectionKind') === 'widget')
    @include('front.dabory.pro.news.dbrx2610.families.m10.partials.widget', ['sectionKey' => $sectionKey])
@else
    {{ $slot }}
@endif
