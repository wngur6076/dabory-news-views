@php
    $publishedSections = $publishedSections ?? new \App\Services\NewsPublishedSections();
    $selectedCategory = trim((string)request('category', ''));
    $themeAssetPath = '/themes/' . env('DBR_THEME', '') . '/pro/resources';
    $logoPath = $themeAssetPath . '/assets/brand-images/logo-small.png';
@endphp

<div class="h02-top" id="h02-top">
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'header', 'class' => 'h02-top__core', 'tag' => 'header', 'kind' => 'common', 'order' => '0', 'name' => '상단 로고·메뉴', 'limit' => '8', 'publishedSections' => $publishedSections ?? null])
    <div class="dbr-news-width h02-top__utility">
        <span>발행일: {{ now()->format('Y-m-d H:i') }} ({{ ['일','월','화','수','목','금','토'][now()->dayOfWeek] }})</span>
        <span class="h02-top__member-links">
            @if(session()->missing('member.is_member'))
                <a href="{{ route('member-login') }}">로그인</a>
                <a href="{{ route('member-signup-verify.index') }}">회원가입</a>
            @else
                <a href="{{ route('member-logout') }}">로그아웃</a>
            @endif
        </span>
    </div>

    <div class="dbr-news-width h02-top__masthead">
        <a class="h02-top__logo" href="{{ route('index') }}" aria-label="홈으로 이동">
            <img src="{{ $publishedSections->image('header') ?: msset($logoPath) }}" alt="{{ $newsUi['PublicationName'] }}">
        </a>
    </div>

    <div class="dbr-news-width h02-top__navigation-row">
        <button type="button" class="h02-top__mobile-menu-button" aria-controls="h02-top__mobile-panel" aria-expanded="false" aria-label="전체 메뉴">
            <span></span><span></span><span></span>
        </button>
        <nav class="h02-top__navigation" aria-label="주 메뉴">
            <ul>
                @foreach($mainMenuList ?? [] as $menu)
                    @php
                        $pageUri = (string)($menu['PageUri'] ?? '#');
                        $typeCode = trim((string)($menu['TypeCode'] ?? ''));
                        $isActive = $selectedCategory !== '' && ($selectedCategory === $typeCode || strpos($pageUri, 'category=' . $selectedCategory) !== false);
                    @endphp
                    <li class="{{ empty($menu['child']) ? '' : 'has-children' }}">
                        <a href="{{ $pageUri }}" class="{{ $isActive ? 'active' : '' }}" {!! App\Helpers\Utils::menuTargetBlankAttrs($menu, $pageUri) !!}>{{ $menu['MenuName'] ?? '' }}</a>
                        @if(! empty($menu['child']))
                            <ul class="h02-top__submenu">
                                @foreach($menu['child'] as $childMenu)
                                    <li><a href="{{ $childMenu['PageUri'] ?? '#' }}">{{ $childMenu['MenuName'] ?? '' }}</a></li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>
        </nav>
        <button type="button" class="h02-top__tool-button h02-top__search-open" aria-label="검색"><span class="h02-top__icon-search"></span></button>
    </div>

    <div class="h02-top__search-panel" aria-hidden="true">
        <form action="/list-webzine" method="GET" class="dbr-news-width">
            <input type="hidden" name="category" value="all">
            <label for="h02-top__search-input" class="dbr-news-sr-only">검색어</label>
            <input id="h02-top__search-input" type="search" name="keyword" placeholder="검색어를 입력하세요">
            <button type="submit">검색</button>
            <button type="button" class="h02-top__search-close" aria-label="검색 닫기">×</button>
        </form>
    </div>

    <div class="h02-top__mobile-panel" id="h02-top__mobile-panel" aria-hidden="true">
        <div class="h02-top__mobile-panel-head">
            <img src="{{ msset($logoPath) }}" alt="{{ $newsUi['PublicationName'] }}">
            <button type="button" class="h02-top__mobile-close" aria-label="메뉴 닫기">×</button>
        </div>
        <ul>
            @foreach($mainMenuList ?? [] as $menu)
                <li>
                    <div class="h02-top__mobile-menu-row">
                        <a href="{{ $menu['PageUri'] ?? '#' }}">{{ $menu['MenuName'] ?? '' }}</a>
                        @if(! empty($menu['child']))
                            <button type="button" class="h02-top__mobile-submenu-toggle" aria-controls="h02-top__mobile-submenu-{{ $loop->index }}" aria-expanded="false" aria-label="{{ $menu['MenuName'] ?? '' }} 하위 메뉴"><span aria-hidden="true"></span></button>
                        @endif
                    </div>
                    @if(! empty($menu['child']))
                        <ul class="h02-top__mobile-submenu" id="h02-top__mobile-submenu-{{ $loop->index }}" hidden>
                            @foreach($menu['child'] as $childMenu)
                                <li><a href="{{ $childMenu['PageUri'] ?? '#' }}">{{ $childMenu['MenuName'] ?? '' }}</a></li>
                            @endforeach
                        </ul>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
    <div class="h02-top__panel-backdrop"></div>
@endcomponent

@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'header-left-ad', 'class' => 'h02-top__masthead-ad h02-top__masthead-ad--left', 'tag' => 'div', 'kind' => 'widget', 'order' => '10', 'name' => '상단 좌측 배너', 'limit' => '1', 'publishedSections' => $publishedSections ?? null])
    @include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => 'header-left-ad', 'showTitle' => false, 'preferMediaImage' => true])
@endcomponent

@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'header-right-ad', 'class' => 'h02-top__masthead-ad h02-top__masthead-ad--right', 'tag' => 'div', 'kind' => 'widget', 'order' => '20', 'name' => '상단 우측 배너', 'limit' => '1', 'publishedSections' => $publishedSections ?? null])
    @include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => 'header-right-ad', 'showTitle' => false, 'preferMediaImage' => true])
@endcomponent
</div>
