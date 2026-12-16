<div class="b01-detail__grid">
    <div class="b01-detail__main">
        @include('front.dabory.pro.news.dbrx2610.partials.detail-header')
        @include('front.dabory.pro.news.dbrx2610.partials.detail-body')
    </div>
    @if($newsUi['DetailSidebar'] !== 'none')
        @include('front.dabory.pro.news.dbrx2610.partials.sidebar', ['sidebarContext' => 'details'])
    @endif
</div>
