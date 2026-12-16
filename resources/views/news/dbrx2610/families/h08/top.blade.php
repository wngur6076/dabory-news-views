@php
    $newsThemeService = $newsThemeService ?? app('App\Services\NewsThemeService');
    $newsUi = $newsUi ?? $newsThemeService->resolve();
    $publishedSections = $publishedSections ?? new \App\Services\NewsPublishedSections();
    $mainMenuPerm = $mainMenuPerm ?? App\Helpers\Utils::getProMainMenu();
    $mainMenuList = $mainMenuList ?? App\Helpers\Utils::formatMenuList(collect($mainMenuPerm['Page'] ?? [])->where('Sort', 'primary')->toArray(), 'MenuCode');
    $topMenuList = $topMenuList ?? App\Helpers\Utils::formatMenuList(collect($mainMenuPerm['Page'] ?? [])->where('Sort', 'top')->toArray(), 'MenuCode');
    $h08Name = $newsUi['PublicationName'] ?? env('APP_NAME');
    $h08Logo = $publishedSections->image('header') ?: msset('/themes/' . env('DBR_THEME', '') . '/pro/resources/assets/brand-images/logo-small.png');
    $h08Selected = trim((string) request('category', ''));
    $h08AssetBase = 'themes/' . env('DBR_THEME', 'nsh08m08b01x') . '/pro/resources/assets/';
@endphp
@once
    @push('js')
        @foreach(['h08.js', 'h08-ranking.js'] as $h08Asset)
            <script src="{{ msset('/' . $h08AssetBase . $h08Asset) }}?v={{ filemtime(daboryPath($h08AssetBase . $h08Asset)) }}" defer></script>
        @endforeach
    @endpush
@endonce
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'header', 'class' => 'h08-top', 'tag' => 'header', 'kind' => 'common', 'order' => '0', 'name' => '상단 로고·메뉴', 'limit' => '8', 'elementId' => 'h08-top', 'publishedSections' => $publishedSections])
    <div class="h08-report-banner">
        <div class="h08-width h08-report-banner__inner">
            <a href="{{ url('/lead-inquiry') }}"><svg viewBox="0 0 64 64" aria-hidden="true"><path d="M12 24h13l25-12v38L25 38H12zM20 39l5 15h10l-6-14M52 24l7-4M53 34h8"/></svg><span><strong>여러분의 이야기가 뉴스가 됩니다</strong><small>우리 이웃의 소식, 현장의 목소리를 제보해 주세요.</small></span><b>기사 제보하기 →</b></a>
            <button type="button" data-h08-banner-close aria-label="제보 안내 닫기">×</button>
        </div>
    </div>
    <div class="h08-utility">
        <div class="h08-width h08-utility__inner">
            <div class="h08-utility__left"><a href="{{ route('index') }}">홈</a><time datetime="{{ now()->toDateString() }}">{{ now()->format('Y.m.d') }}({{ ['일','월','화','수','목','금','토'][now()->dayOfWeek] }}요일)</time>
            <!--
			<nav aria-label="바로가기">
                @foreach($topMenuList as $menu)
                    <a href="{{ $menu['PageUri'] ?? '#' }}" {!! App\Helpers\Utils::menuTargetBlankAttrs($menu, $menu['PageUri'] ?? '#') !!}>{{ $menu['MenuName'] ?? '' }}</a>
                @endforeach
            </nav>
			-->
            </div>
            <nav class="h08-account" aria-label="회원 메뉴">
                @if(session()->missing('member.is_member'))
                    <a href="{{ route('member-login') }}">로그인</a><a href="{{ route('member-signup-verify.index') }}">회원가입</a>
                @else
                    <a href="{{ url('/my-page/member-edit') }}">마이페이지</a><a href="{{ route('member-logout') }}">로그아웃</a>
                @endif
                <!--<a href="{{ url('/my-page/subscribe-manage') }}">구독관리</a><a href="{{ url('/lead-inquiry') }}">문의하기</a>-->
            </nav>
        </div>
    </div>
    <div class="h08-width h08-masthead">
        <a class="h08-teaser" href="{{ url('/list-webzine') }}?category=all"><span class="h08-teaser__icon" aria-hidden="true">N</span><span><strong>우리 지역의 오늘</strong><small>{{ $h08Name }}에서 만나보세요</small></span></a>
        <a href="{{ route('index') }}" class="h08-logo"><img src="{{ $h08Logo }}" alt="{{ $h08Name }} 홈"></a>
        <a class="h08-teaser h08-teaser--report" href="{{ url('/lead-inquiry') }}"><span><strong>당신의 제보를 기다립니다</strong><small>작은 소식도 소중하게 전하겠습니다</small></span><span class="h08-teaser__icon" aria-hidden="true">✎</span></a>
    </div>
    <nav class="h08-width h08-navigation" aria-label="주 메뉴">
        <button type="button" class="h08-icon-button h08-navigation__toggle" data-h08-open="h08-menu" aria-controls="h08-menu" aria-expanded="false" aria-label="전체 메뉴 열기"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 5h18M3 12h18M3 19h18"/></svg></button>
        <ul>
            @foreach($mainMenuList as $menu)
                @php
                    $h08Uri = (string) ($menu['PageUri'] ?? '#');
                    $h08Active = $h08Selected !== '' && ($h08Selected === (string) ($menu['TypeCode'] ?? '') || strpos($h08Uri, 'category=' . $h08Selected) !== false);
                @endphp
                <li>
                    <a href="{{ $h08Uri }}" @if($h08Active) aria-current="page" @endif {!! App\Helpers\Utils::menuTargetBlankAttrs($menu, $h08Uri) !!}>{{ $menu['MenuName'] ?? '' }}</a>
                    @if(!empty($menu['child']))
                        @include('front.dabory.pro.news.dbrx2610.families.h08.mega-menu')
                    @endif
                </li>
            @endforeach
        </ul>
        @include('front.dabory.pro.news.dbrx2610.families.h08.search-ranking')
        <button type="button" class="h08-icon-button h08-navigation__search" data-h08-open="h08-search" aria-controls="h08-search" aria-expanded="false" aria-label="기사 검색 열기"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10" cy="10" r="6.5"/><path d="m15 15 6 6"/></svg></button>
    </nav>
    <div class="h08-compact">
        <div class="h08-width h08-compact__inner">
            <button type="button" class="h08-icon-button" data-h08-open="h08-menu" aria-controls="h08-menu" aria-expanded="false" aria-label="전체 메뉴 열기"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 5h18M3 12h18M3 19h18"/></svg></button>
            <a class="h08-compact__logo" href="{{ route('index') }}"><img src="{{ $h08Logo }}" alt="{{ $h08Name }} 홈"></a>
            <nav aria-label="스크롤 주 메뉴"><ul>
                @foreach($mainMenuList as $menu)
                    <li><a href="{{ $menu['PageUri'] ?? '#' }}" {!! App\Helpers\Utils::menuTargetBlankAttrs($menu, $menu['PageUri'] ?? '#') !!}>{{ $menu['MenuName'] ?? '' }}</a></li>
                @endforeach
            </ul></nav>
        </div>
        <span class="h08-reading-progress" aria-hidden="true"></span>
    </div>
    <dialog id="h08-menu" class="h08-dialog h08-menu" aria-labelledby="h08-menu-title">
        <div class="h08-dialog__head"><h2 id="h08-menu-title">전체 메뉴</h2><button type="button" class="h08-icon-button" data-h08-close aria-label="전체 메뉴 닫기">×</button></div>
        <nav class="h08-menu__account" aria-label="회원 바로가기">
            @if(session()->missing('member.is_member'))
                <a href="{{ route('member-login') }}">로그인</a><a href="{{ route('member-signup-verify.index') }}">회원가입</a>
            @else
                <a href="{{ url('/my-page/member-edit') }}">마이페이지</a><a href="{{ route('member-logout') }}">로그아웃</a>
            @endif
            <a href="{{ url('/list-webzine') }}?category=all">전체기사</a>
        </nav>
        <nav class="h08-menu__navigation" aria-label="전체 기사 메뉴"><ul>@include('front.dabory.pro.news.dbrx2610.families.h08.menu-links', ['h08Menus' => $mainMenuList, 'h08Collapsible' => true])</ul></nav>
        @if(count($topMenuList))
            <nav class="h08-menu__utility" aria-label="추가 바로가기"><ul>@include('front.dabory.pro.news.dbrx2610.families.h08.menu-links', ['h08Menus' => $topMenuList])</ul></nav>
        @endif
    </dialog>
    <dialog id="h08-search" class="h08-dialog h08-search" aria-labelledby="h08-search-title">
        <div class="h08-dialog__head"><h2 id="h08-search-title">기사 검색</h2><button type="button" class="h08-icon-button" data-h08-close aria-label="검색 닫기">×</button></div>
        <form action="{{ url('/list-webzine') }}" method="get" role="search">
            <input type="hidden" name="category" value="all">
            <label for="h08-keyword">검색어</label>
            <div class="h08-search__field"><input id="h08-keyword" type="search" name="keyword" value="{{ request('keyword') }}" placeholder="검색어를 입력하세요" minlength="2" maxlength="20" required><button type="submit">검색</button></div>
        </form>
    </dialog>
@endcomponent
@include('front.dabory.pro.news.dbrx2610.families.h08.ticker')
