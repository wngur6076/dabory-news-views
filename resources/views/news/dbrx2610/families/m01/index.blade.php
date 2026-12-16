@php($publishedSections = $publishedSections ?? new \App\Services\NewsPublishedSections())
    <div class="ref-main m62-main dbr-news-width" @if($publishedSections->configured()) data-published-sections @endif>
        @include('front.dabory.pro.news.dbrx2610.families.m01.sections.lead')
        @include('front.dabory.pro.news.dbrx2610.families.m01.sections.grid')
        @include('front.dabory.pro.news.dbrx2610.families.m01.sections.extension')
        @include('front.dabory.pro.news.dbrx2610.families.m01.sections.photo')
        @include('front.dabory.pro.news.dbrx2610.families.m01.sections.bottom')
    </div>
