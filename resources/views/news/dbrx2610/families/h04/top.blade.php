@php
    $publishedSections = $publishedSections ?? new \App\Services\NewsPublishedSections();
    $selectedCategory = trim((string)request('category', ''));
    $themeAssetPath = '/themes/' . env('DBR_THEME', '') . '/pro/resources';
    $logoPath = $themeAssetPath . '/assets/brand-images/logo-small.png';
    $h04Icon = [
        'search' => '<svg viewBox="0 0 512 512" aria-hidden="true"><path d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376C296.3 401.1 253.9 416 208 416 93.1 416 0 322.9 0 208S93.1 0 208 0 416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 1 0 0 288z"/></svg>',
        'bars' => '<svg viewBox="0 0 448 512" aria-hidden="true"><path d="M0 96c0-17.7 14.3-32 32-32h384c17.7 0 32 14.3 32 32s-14.3 32-32 32H32C14.3 128 0 113.7 0 96zm0 160c0-17.7 14.3-32 32-32h384c17.7 0 32 14.3 32 32s-14.3 32-32 32H32c-17.7 0-32-14.3-32-32zm448 160c0 17.7-14.3 32-32 32H32c-17.7 0-32-14.3-32-32s14.3-32 32-32h384c17.7 0 32 14.3 32 32z"/></svg>',
    ];
@endphp

<div class="h04-top" id="h04-top">
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'header', 'class' => 'h04-top__core', 'tag' => 'header', 'kind' => 'common', 'order' => '0', 'name' => '상단 로고·메뉴', 'limit' => '8', 'publishedSections' => $publishedSections ?? null])
    <div class="h04-top__utility">
        <div class="dbr-news-width h04-top__utility-inner">
            <span class="h04-top__date">{{ now()->format('Y-m-d H:i') }} ({{ ['일','월','화','수','목','금','토'][now()->dayOfWeek] }})</span>
            <span class="h04-top__member-links">
                @if(session()->missing('member.is_member'))
                    <a href="{{ route('member-login') }}">로그인</a>
                    <a href="{{ route('member-signup-verify.index') }}">회원가입</a>
                @else
                    <a href="{{ route('member-logout') }}">로그아웃</a>
                @endif
            </span>
        </div>
    </div>

    <div class="dbr-news-width h04-top__masthead">
        <a class="h04-top__logo" href="{{ route('index') }}" aria-label="홈으로 이동">
            <img src="{{ $publishedSections->image('header') ?: msset($logoPath) }}" alt="{{ $newsUi['PublicationName'] }}">
        </a>
    </div>

    <div class="dbr-news-width h04-top__navigation-row">
        <nav class="h04-top__navigation" aria-label="주 메뉴">
            <ul>
                @foreach($mainMenuList ?? [] as $menu)
                    @php
                        $pageUri = (string)($menu['PageUri'] ?? '#');
                        $typeCode = trim((string)($menu['TypeCode'] ?? ''));
                        $isActive = $selectedCategory !== '' && ($selectedCategory === $typeCode || strpos($pageUri, 'category=' . $selectedCategory) !== false);
                        if (! $isActive && $selectedCategory !== '') {
                            foreach ($menu['child'] ?? [] as $childMenu) {
                                if (strpos((string)($childMenu['PageUri'] ?? ''), 'category=' . $selectedCategory) !== false) {
                                    $isActive = true;
                                    break;
                                }
                            }
                        }
                    @endphp
                    <li class="{{ empty($menu['child']) ? '' : 'has-children' }}">
                        <a href="{{ $pageUri }}" class="{{ $isActive ? 'active' : '' }}" {!! App\Helpers\Utils::menuTargetBlankAttrs($menu, $pageUri) !!}>{{ $menu['MenuName'] ?? '' }}</a>
                        @if(! empty($menu['child']))
                            <ul class="h04-top__submenu">
                                @foreach($menu['child'] as $childMenu)
                                    <li><a href="{{ $childMenu['PageUri'] ?? '#' }}">{{ $childMenu['MenuName'] ?? '' }}</a></li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>
        </nav>
        <div class="h04-top__tools">
            <form class="h04-top__search" action="/list-webzine" method="GET" role="search">
                <input type="hidden" name="category" value="all">
                <label for="h04-top__search-input" class="dbr-news-sr-only">검색어</label>
                <input id="h04-top__search-input" type="search" name="keyword" placeholder="검색어를 입력하세요" minlength="2" maxlength="20">
                <button type="submit" class="h04-top__search-submit" aria-label="검색">{!! $h04Icon['search'] !!}</button>
            </form>
            <button type="button" class="h04-top__search-open" aria-label="검색" aria-expanded="false">{!! $h04Icon['search'] !!}</button>
            <button type="button" class="h04-top__menu-button" aria-controls="h04-top__panel" aria-expanded="false" aria-label="전체 메뉴">{!! $h04Icon['bars'] !!}</button>
        </div>
    </div>

    <div class="h04-top__panel" id="h04-top__panel" aria-hidden="true">
        <div class="h04-top__panel-head">
            <img src="{{ msset($logoPath) }}" alt="{{ $newsUi['PublicationName'] }}">
            <button type="button" class="h04-top__panel-close" aria-label="메뉴 닫기">×</button>
        </div>
        <ul class="h04-top__panel-list">
            @foreach($mainMenuList ?? [] as $menu)
                <li>
                    <div class="h04-top__panel-row">
                        <a href="{{ $menu['PageUri'] ?? '#' }}">{{ $menu['MenuName'] ?? '' }}</a>
                        @if(! empty($menu['child']))
                            <button type="button" class="h04-top__panel-toggle" aria-controls="h04-top__panel-submenu-{{ $loop->index }}" aria-expanded="false" aria-label="{{ $menu['MenuName'] ?? '' }} 하위 메뉴"><span aria-hidden="true"></span></button>
                        @endif
                    </div>
                    @if(! empty($menu['child']))
                        <ul class="h04-top__panel-submenu" id="h04-top__panel-submenu-{{ $loop->index }}" hidden>
                            @foreach($menu['child'] as $childMenu)
                                <li><a href="{{ $childMenu['PageUri'] ?? '#' }}">{{ $childMenu['MenuName'] ?? '' }}</a></li>
                            @endforeach
                        </ul>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
    <div class="h04-top__backdrop"></div>
@endcomponent

@if(!empty($newsLayoutCatalog) || !in_array('header-right-ad', $newsThemeService->contentConfig('ExcludedSections'), true))
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'header-right-ad', 'class' => 'h04-top__masthead-ad', 'tag' => 'div', 'kind' => 'widget', 'order' => '10', 'name' => '상단 로고 우측 배너', 'limit' => '1', 'publishedSections' => $publishedSections ?? null])
    @include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => 'header-right-ad', 'showTitle' => false, 'preferMediaImage' => true])
@endcomponent
@endif

@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'wing-left-ad', 'class' => 'h04-top__wing-ad h04-top__wing-ad--left', 'tag' => 'div', 'kind' => 'widget', 'order' => '20', 'name' => '좌측 날개 배너', 'limit' => '3', 'publishedSections' => $publishedSections ?? null])
    @include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => 'wing-left-ad', 'showTitle' => false, 'preferMediaImage' => true])
@endcomponent

@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'wing-right-ad', 'class' => 'h04-top__wing-ad h04-top__wing-ad--right', 'tag' => 'div', 'kind' => 'widget', 'order' => '30', 'name' => '우측 날개 배너', 'limit' => '3', 'publishedSections' => $publishedSections ?? null])
    @include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => 'wing-right-ad', 'showTitle' => false, 'preferMediaImage' => true])
@endcomponent
</div>
<a href="#h04-top" class="h04-top__to-top" aria-label="맨 위로">Top</a>
