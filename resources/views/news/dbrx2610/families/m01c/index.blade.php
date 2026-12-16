@php($publishedSections = $publishedSections ?? new \App\Services\NewsPublishedSections())
<div class="m62-main dbr-news-width" @if($publishedSections->configured()) data-published-sections @endif>
    @include('front.dabory.pro.news.dbrx2610.families.m01c.sections.lead')
    @include('front.dabory.pro.news.dbrx2610.families.m01c.sections.grid')
    @include('front.dabory.pro.news.dbrx2610.families.m01.sections.photo')
    @include('front.dabory.pro.news.dbrx2610.families.m01c.sections.bottom')
</div>