@include('front.dabory.pro.news.dbrx2610.families.m06.partials.ad', ['adKey' => 'sidebar-ad', 'adOrder' => '120', 'adName' => '상단 사이드 광고', 'adImage' => $newsThemeService->themeDefaults()['HomeSidebarAds'][0] ?? ''])
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'photo-news', 'class' => 'm06-photos', 'tag' => 'section', 'kind' => 'news', 'order' => '140', 'name' => '포토뉴스', 'limit' => '4', 'publishedSections' => $publishedSections])
    <div data-m06-carousel role="region" aria-roledescription="carousel" aria-label="포토뉴스">
        <div class="m06-side-heading"><h2>{{ $publishedSections->field('photo-news', 'SectionName', '포토뉴스') }}</h2>@include('front.dabory.pro.news.dbrx2610.families.m06.partials.controls')</div>
        @if($publishedSections->widgetHtml('photo-news') !== null)
            {!! $publishedSections->widgetHtml('photo-news') !!}
        @else
            <div class="m06-viewport">
                @foreach($m06Photos as $post)
                    <article class="m06-slide" @if(!$loop->first) hidden @endif><a href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="" width="270" height="220" loading="lazy"><h3>{{ $post['PostTitle'] }}</h3></a></article>
                @endforeach
            </div>
        @endif
    </div>
@endcomponent
        @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'opinion', 'class' => 'm06-opinion', 'tag' => 'section', 'kind' => 'news', 'order' => '300', 'name' => '오피니언', 'limit' => '15', 'publishedSections' => $publishedSections])
            <div data-m06-carousel role="region" aria-roledescription="carousel" aria-label="오피니언">
                <div class="m06-side-heading"><h2>{{ $publishedSections->field('opinion', 'SectionName', '오피니언') }}</h2>@include('front.dabory.pro.news.dbrx2610.families.m06.partials.controls')</div>
                @if($publishedSections->widgetHtml('opinion') !== null)
                    {!! $publishedSections->widgetHtml('opinion') !!}
                @else
                    <div class="m06-viewport">@foreach($m06Opinion as $post)<article class="m06-slide" @if(!$loop->first) hidden @endif><a href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="" width="270" height="240" loading="lazy"><span class="m06-opinion__quote" aria-hidden="true">“</span><h3>{{ $post['PostTitle'] }}</h3></a></article>@endforeach</div>
                @endif
            </div>
        @endcomponent
        @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'most-viewed', 'class' => 'm06-viewed', 'tag' => 'section', 'kind' => 'news', 'order' => '320', 'name' => '칼럼 · 사설', 'limit' => '10', 'publishedSections' => $publishedSections])
            <h2 class="m06-side-title">{{ $publishedSections->field('most-viewed', 'SectionName', '칼럼 · 사설') }}</h2>
            @if($publishedSections->widgetHtml('most-viewed') !== null)
                {!! $publishedSections->widgetHtml('most-viewed') !!}
            @else
                <ul>@foreach($m06Viewed as $post)<li><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a></li>@endforeach</ul>
            @endif
        @endcomponent
        @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'popular-news', 'class' => 'm06-popular', 'tag' => 'section', 'kind' => 'news', 'order' => '340', 'name' => '많이 본 뉴스', 'limit' => '10', 'publishedSections' => $publishedSections])
            <h2 class="m06-side-title">{{ $publishedSections->field('popular-news', 'SectionName', '많이 본 뉴스') }}</h2>
            @if($publishedSections->widgetHtml('popular-news') !== null)
                {!! $publishedSections->widgetHtml('popular-news') !!}
            @else
                <ol>@foreach($m06Popular as $post)<li><span>{{ $loop->iteration }}</span><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a></li>@endforeach</ol>
            @endif
        @endcomponent
        @include('front.dabory.pro.news.dbrx2610.families.m06.partials.ad', ['adKey' => 'lower-sidebar-ad', 'adOrder' => '360', 'adName' => '하단 사이드 광고', 'adImage' => $newsThemeService->themeDefaults()['HomeSidebarAds'][1] ?? ''])
        @include('front.dabory.pro.news.dbrx2610.families.m06.partials.ad', ['adKey' => 'bottom-sidebar-ad', 'adOrder' => '380', 'adName' => '하단 배너 광고', 'adImage' => $newsThemeService->themeDefaults()['HomeSidebarAds'][2] ?? ''])
