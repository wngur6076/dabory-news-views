@php
    $publishedSections = $publishedSections ?? new \App\Services\NewsPublishedSections();
    $selectedCategory = trim((string)request('category', ''));
    $themeAssetPath = '/themes/' . env('DBR_THEME', '') . '/pro/resources';
    $logoPath = $themeAssetPath . '/assets/brand-images/logo-small.png';
    $h10Menus = collect($mainMenuList ?? [])->values()->all();
    if ($h10Menus === []) {
        $h10Subcategories = $newsThemeService->contentConfig('Subcategories');
        $h10Aliases = $newsThemeService->contentConfig('SubcategoryAliases');
        foreach ($newsThemeService->contentConfig('PostTypes') as $h10Code => $h10Name) {
            $h10Uri = '/list-webzine?category=' . $h10Code;
            $h10Children = [];
            foreach ($h10Subcategories[$h10Code] ?? [] as $h10Child) {
                $h10Children[] = ['MenuName' => $h10Child, 'PageUri' => $h10Uri . '&subcategory=' . rawurlencode($h10Aliases[$h10Code][$h10Child] ?? $h10Child)];
            }
            $h10Menus[] = ['MenuName' => $h10Name, 'PageUri' => $h10Uri, 'TypeCode' => $h10Code, 'child' => $h10Children];
        }
    }
    $h10Weekday = ['일', '월', '화', '수', '목', '금', '토'][now()->dayOfWeek];
@endphp

<div class="h10-top" id="h10-top">
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'header', 'class' => 'h10-top__core', 'tag' => 'header', 'kind' => 'common', 'order' => '0', 'name' => '상단 로고·메뉴', 'limit' => '8', 'publishedSections' => $publishedSections])
    <div class="h10-top__utility">
        <div class="h10-wrap h10-top__utility-inner">
            <span class="h10-top__left">
                <!--<button type="button" class="h10-top__bookmark" data-h10-bookmark>즐겨찾기추가</button>-->
                <span class="h10-top__date">{{ now()->format('Y.m.d') }} ({{ $h10Weekday }})</span>
            </span>
            <span class="h10-top__member-links">
                <!--
				<a href="/lead-inquiry">기사제보</a>
                <a href="/lead-inquiry">문의하기</a>
				-->
                @if(session()->missing('member.is_member'))
                    <a href="{{ route('member-login') }}">로그인</a>
                    <a href="{{ route('member-signup-verify.index') }}">회원가입</a>
                @else
                    <a href="{{ route('member-logout') }}">로그아웃</a>
                @endif
            </span>
        </div>
    </div>

    <div class="h10-wrap h10-top__masthead">
        <a class="h10-top__logo" href="{{ route('index') }}" aria-label="홈으로 이동">
            <img src="{{ $publishedSections->image('header') ?: msset($logoPath) }}" alt="{{ $newsUi['PublicationName'] }}">
        </a>
    </div>

    <div class="h10-top__nav">
        <div class="h10-wrap h10-top__nav-inner">
            <button type="button" class="h10-top__menu-button" aria-controls="h10-top__panel" aria-expanded="false" aria-label="전체 메뉴"><span></span><span></span><span></span></button>
            <nav class="h10-top__navigation" aria-label="주 메뉴">
                <ul>
                    @foreach($h10Menus as $menu)
                        @php
                            $pageUri = (string)($menu['PageUri'] ?? '#');
                            $typeCode = trim((string)($menu['TypeCode'] ?? ''));
                            $isActive = $selectedCategory !== '' && ($selectedCategory === $typeCode || strpos($pageUri, 'category=' . $selectedCategory) !== false);
                        @endphp
                        <li class="{{ empty($menu['child']) ? '' : 'has-children' }}" data-h10-menu="{{ $loop->index }}">
                            <a href="{{ $pageUri }}" class="{{ $isActive ? 'active' : '' }}" {!! App\Helpers\Utils::menuTargetBlankAttrs($menu, $pageUri) !!}>{{ $menu['MenuName'] ?? '' }}</a>
                        </li>
                    @endforeach
                </ul>
            </nav>
            <form class="h10-top__search" action="/list-webzine" method="GET" role="search">
                <input type="hidden" name="category" value="all">
                <label for="h10-top__search-input" class="dbr-news-sr-only">검색어</label>
                <input id="h10-top__search-input" type="search" name="keyword" placeholder="통합검색" maxlength="20">
                <button type="submit" aria-label="검색">
					<svg class="icon-search" viewBox="0 0 24 24" fill="none" xmlns="http://w3.org">
						<circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M20 20L16 16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>	
				</button>
            </form>
        </div>
    </div>
    <div class="h10-wrap h10-top__substrip">
        @foreach($h10Menus as $h10Index => $h10Menu)
            @php $h10Active = $selectedCategory !== '' && (($h10Menu['TypeCode'] ?? '') === $selectedCategory || strpos(json_encode($h10Menu['child'] ?? []), 'category=' . $selectedCategory) !== false); @endphp
            @if(! empty($h10Menu['child']))
                <div class="h10-top__subgroup{{ $h10Active ? ' is-default' : '' }}" data-h10-sub="{{ $h10Index }}">
                    @foreach($h10Menu['child'] as $childMenu)
                        <a href="{{ $childMenu['PageUri'] ?? '#' }}">{{ $childMenu['MenuName'] ?? '' }}</a>
                    @endforeach
                </div>
            @endif
        @endforeach
    </div>

    <div class="h10-top__panel" id="h10-top__panel" aria-hidden="true">
        <div class="h10-top__panel-head">
            <img src="{{ msset($logoPath) }}" alt="{{ $newsUi['PublicationName'] }}">
            <button type="button" class="h10-top__panel-close" aria-label="메뉴 닫기">×</button>
        </div>
        <ul class="h10-top__panel-list">
            @foreach($h10Menus as $menu)
                <li>
                    <div class="h10-top__panel-row">
                        <a href="{{ $menu['PageUri'] ?? '#' }}">{{ $menu['MenuName'] ?? '' }}</a>
                        @if(! empty($menu['child']))
                            <button type="button" class="h10-top__panel-toggle" aria-controls="h10-top__panel-submenu-{{ $loop->index }}" aria-expanded="false" aria-label="{{ $menu['MenuName'] ?? '' }} 하위 메뉴"><span aria-hidden="true"></span></button>
                        @endif
                    </div>
                    @if(! empty($menu['child']))
                        <ul class="h10-top__panel-submenu" id="h10-top__panel-submenu-{{ $loop->index }}" hidden>
                            @foreach($menu['child'] as $childMenu)
                                <li><a href="{{ $childMenu['PageUri'] ?? '#' }}">{{ $childMenu['MenuName'] ?? '' }}</a></li>
                            @endforeach
                        </ul>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
    <div class="h10-top__backdrop"></div>
@endcomponent

@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'header-left-ad', 'class' => 'h10-top__ad h10-top__ad--left', 'tag' => 'div', 'kind' => 'widget', 'order' => '10', 'name' => '상단 로고 좌측 배너', 'limit' => '1', 'publishedSections' => $publishedSections])
    @include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => 'header-left-ad', 'showTitle' => false, 'preferMediaImage' => true, 'eagerLoad' => true])
@endcomponent

@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'header-right-ad', 'class' => 'h10-top__ad h10-top__ad--right', 'tag' => 'div', 'kind' => 'widget', 'order' => '20', 'name' => '상단 로고 우측 배너', 'limit' => '1', 'publishedSections' => $publishedSections])
    @include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => 'header-right-ad', 'showTitle' => false, 'preferMediaImage' => true, 'eagerLoad' => true])
@endcomponent

@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'wing-left-ad', 'class' => 'h10-top__wing h10-top__wing--left', 'tag' => 'div', 'kind' => 'widget', 'order' => '30', 'name' => '좌측 날개 배너', 'limit' => '1', 'publishedSections' => $publishedSections])
    @include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => 'wing-left-ad', 'showTitle' => false, 'preferMediaImage' => true, 'eagerLoad' => true])
@endcomponent

@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'wing-right-ad', 'class' => 'h10-top__wing h10-top__wing--right', 'tag' => 'div', 'kind' => 'widget', 'order' => '40', 'name' => '우측 날개 배너', 'limit' => '1', 'publishedSections' => $publishedSections])
    @include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => 'wing-right-ad', 'showTitle' => false, 'preferMediaImage' => true, 'eagerLoad' => true])
@endcomponent
</div>
