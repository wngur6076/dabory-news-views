@php
    $pslaPosts = $publishedSections->posts('most-viewed', $pslaPosts)->all();
    $pslbPosts = $publishedSections->posts('side-photo', $pslbPosts)->all();
    $pslcPosts = $publishedSections->posts('side-latest', collect($pslcPosts)->take(5))->all();
@endphp
<aside class="{{ $sidebarClass ?? ($sidebarContext === 'list' ? 'b01-list__sidebar' : 'b01-detail__sidebar') }}" @if($publishedSections->configured()) data-published-sections @endif>
    @foreach($newsUi['SidebarModules'] as $sidebarModule)
        @include('front.dabory.pro.news.dbrx2610.sidebar.' . $sidebarModule)
    @endforeach
</aside>
