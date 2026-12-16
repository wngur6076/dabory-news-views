@php($publishedSections = $publishedSections ?? new \App\Services\NewsPublishedSections())
<div class="ref05-main dbr-news-width">
@include('front.dabory.pro.news.dbrx2610.families.m05.sections.hero')
@include('front.dabory.pro.news.dbrx2610.families.m05.sections.breaking', ['m05SectionKey' => 'breaking'])
@include('front.dabory.pro.news.dbrx2610.families.m05.sections.editors', ['m05SectionKey' => 'editor-picks'])
@include('front.dabory.pro.news.dbrx2610.families.m05.sections.season')
@include('front.dabory.pro.news.dbrx2610.families.m05.sections.editors', ['m05SectionKey' => 'banner-strip'])
@include('front.dabory.pro.news.dbrx2610.families.m05.sections.feed')
@include('front.dabory.pro.news.dbrx2610.families.m05.sections.media')
</div>
