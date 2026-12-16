@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'poll', 'class' => 'm07-poll', 'tag' => 'section', 'kind' => 'widget', 'order' => '320', 'name' => '설문조사', 'limit' => '1', 'publishedSections' => $publishedSections])
        @if($publishedSections->has('poll') || $publishedSections->widgetHtml('poll') !== null)
        <h2 class="m07-heading">{{ $publishedSections->field('poll', 'SectionName', '설문조사') }}</h2>
        @include('front.dabory.pro.news.dbrx2610.families.m07.sections.widget', ['sectionKey' => 'poll', 'fallbackImage' => ''])
        @endif
    @endcomponent
