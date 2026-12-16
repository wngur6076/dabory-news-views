@php($publishedSections = $publishedSections ?? new \App\Services\NewsPublishedSections())
<div class="m62-main dbr-news-width" @if($publishedSections->configured()) data-published-sections @endif>
    @include('front.dabory.pro.news.dbrx2610.families.m62.sections.lead')
    @include('front.dabory.pro.news.dbrx2610.families.m62.sections.grid')
    @include('front.dabory.pro.news.dbrx2610.families.m62.sections.photo')
    @include('front.dabory.pro.news.dbrx2610.families.m62.sections.bottom')
</div>
