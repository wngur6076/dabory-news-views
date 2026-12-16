@php
    $publishedSections = $publishedSections ?? new \App\Services\NewsPublishedSections();
    $selectedCategory = trim((string)request('category', ''));
    $selectedSubcategory = trim((string)request('subcategory', ''));
    $themeAssetPath = '/themes/' . env('DBR_THEME', '') . '/pro/resources';
    $logoPath = $themeAssetPath . '/assets/brand-images/logo-small.png';
@endphp

@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'header', 'class' => 'h09-top', 'tag' => 'header', 'kind' => 'common', 'order' => '0', 'name' => '상단 로고·메뉴', 'limit' => '8', 'elementId' => 'h09-top', 'publishedSections' => $publishedSections ?? null])
<span class="h09-top__publish-date">
    H09 TEMPLATE LOADED
</span>
    <div class="dbr-news-width h09-top__header-top">
        <a class="h09-top__logo" href="{{ route('index') }}" aria-label="홈으로 이동">
            <img src="{{ $publishedSections->image('header') ?: msset($logoPath) }}" alt="{{ $newsUi['PublicationName'] }}">
        </a>
        <span class="h09-top__publish-date">발행일: {{ now()->format('Y-m-d H:i') }} ({{ ['일','월','화','수','목','금','토'][now()->dayOfWeek] }})</span>
        <button class="h09-top__mobile-menu-button" type="button" aria-controls="h09-top__mobile-panel" aria-expanded="false">
            <span></span><span></span><span></span>
            <span class="dbr-news-sr-only">메뉴 열기</span>
        </button>
    </div>

    <div class="dbr-news-width h09-top__navigation-row">
        <nav class="h091-top__navigation" aria-label="주 메뉴">
            <ul>
                @foreach($mainMenuList ?? [] as $menu)
                    @php
                        $pageUri = (string)($menu['PageUri'] ?? '#');
                        $typeCode = trim((string)($menu['TypeCode'] ?? ''));
                        $isActive = ($selectedCategory !== '' && ($selectedCategory === $typeCode || strpos($pageUri, 'category=' . $selectedCategory) !== false));
                    @endphp
                    <li class="{{ empty($menu['child']) ? '' : 'has-children' }}">
                        <a href="{{ $pageUri }}" class="{{ $isActive ? 'active' : '' }}" {!! App\Helpers\Utils::menuTargetBlankAttrs($menu, $pageUri) !!}>
                            {{ $menu['MenuName'] ?? '' }}
                        </a>
                        @if(! empty($menu['child']))
                            <ul class="h09-top__submenu">
                                @foreach($menu['child'] as $childMenu)
                                    <li>
                                        <a href="{{ $childMenu['PageUri'] ?? '#' }}">
                                            {{ $childMenu['MenuName'] ?? '' }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>
        </nav>
        <div class="h09-top__header-tools">
            <button type="button" class="h09-top__tool-button h09-top__search-open" aria-label="검색">
                <span class="h09-top__icon-search"></span>
            </button>
            @if(session()->missing('member.is_member'))
                <a class="h09-top__tool-button" href="{{ route('member-login') }}" aria-label="로그인"><span class="h09-top__icon-user"></span></a>
            @else
                <a class="h09-top__tool-button" href="{{ route('member-logout') }}" aria-label="로그아웃"><span class="h09-top__icon-user"></span></a>
            @endif
            <button type="button" class="h09-top__tool-button h09-top__mobile-menu-button desktop-button" aria-controls="h09-top__mobile-panel" aria-expanded="false" aria-label="전체 메뉴">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>

    <div class="h09-top__search-panel" aria-hidden="true">
        <form action="/list-webzine" method="GET" class="dbr-news-width">
            <input type="hidden" name="category" value="all">
            <label for="h09-top__search-input" class="dbr-news-sr-only">검색어</label>
            <input id="h09-top__search-input" type="search" name="keyword" placeholder="검색어를 입력하세요">
            <button type="submit">검색</button>
            <button type="button" class="h09-top__search-close" aria-label="검색 닫기">×</button>
        </form>
    </div>

    <div class="h09-top__mobile-panel" id="h09-top__mobile-panel" aria-hidden="true">
        <div class="h09-top__mobile-panel-head">
            <img src="{{ $logoPath }}" alt="{{ $newsUi['PublicationName'] }}">
            <button type="button" class="h09-top__mobile-close" aria-label="메뉴 닫기">×</button>
        </div>
        <ul>
            @foreach($mainMenuList ?? [] as $menu)
                <li>
                    <div class="h091-top__mobile-menu-row">
                        <a href="{{ $menu['PageUri'] ?? '#' }}">{{ $menu['MenuName'] ?? '' }}</a>
                        @if(! empty($menu['child']))
                            <button type="button" class="h09-top__mobile-submenu-toggle" aria-controls="h09-top__mobile-submenu-{{ $loop->index }}" aria-expanded="false" aria-label="{{ $menu['MenuName'] ?? '' }} 하위 메뉴">
                                <span class="h09-top__mobile-submenu-arrow" aria-hidden="true"></span>
                            </button>
                        @endif
                    </div>
                    @if(! empty($menu['child']))
                        <ul class="h09-top__mobile-submenu" id="h09-top__mobile-submenu-{{ $loop->index }}" hidden>
                            @foreach($menu['child'] as $childMenu)
                                <li><a href="{{ $childMenu['PageUri'] ?? '#' }}">{{ $childMenu['MenuName'] ?? '' }}</a></li>
                            @endforeach
                        </ul>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
    <div class="h09-top__panel-backdrop"></div>
@endcomponent
