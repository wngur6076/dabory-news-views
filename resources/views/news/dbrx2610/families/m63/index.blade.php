@php($publishedSections = $publishedSections ?? new \App\Services\NewsPublishedSections())
<div class="m63-main dbr-news-width" @if($publishedSections->configured()) data-published-sections @endif>
    @include('front.dabory.pro.news.dbrx2610.families.m63.sections.hero')
    @include('front.dabory.pro.news.dbrx2610.families.m63.sections.editors')
    @include('front.dabory.pro.news.dbrx2610.families.m63.sections.season')
    @include('front.dabory.pro.news.dbrx2610.families.m63.sections.feed')
    @include('front.dabory.pro.news.dbrx2610.families.m63.sections.media')
</div>
