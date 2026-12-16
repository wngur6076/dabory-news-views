@php
    $newsThemeService = $newsThemeService ?? app('App\Services\NewsThemeService');
    $newsUi = $newsUi ?? $newsThemeService->resolve();
    $publishedSections = $publishedSections ?? new \App\Services\NewsPublishedSections();
    $mainMenuPerm = $mainMenuPerm ?? App\Helpers\Utils::getProMainMenu();
    $mainMenuList = $mainMenuList ?? App\Helpers\Utils::formatMenuList(collect($mainMenuPerm['Page'] ?? [])->where('Sort', 'primary')->toArray(), 'MenuCode');
    $topMenuList = $topMenuList ?? App\Helpers\Utils::formatMenuList(collect($mainMenuPerm['Page'] ?? [])->where('Sort', 'top')->toArray(), 'MenuCode');
    $h05Assets = '/themes/' . env('DBR_THEME', '') . '/pro/resources/assets';
    $h05Logo = $publishedSections->image('header') ?: msset($h05Assets . '/brand-images/logo-small.png');
    $h05Name = $newsUi['PublicationName'] ?? env('APP_NAME');
    $h05Selected = trim((string)request('category', ''));
@endphp
<div id="h05-top" class="h05-top">
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'header', 'class' => 'h05-header', 'tag' => 'header', 'kind' => 'common', 'order' => '0', 'name' => '상단 로고·메뉴', 'limit' => '8', 'publishedSections' => $publishedSections])
    <div class="h05-utility">
        <div class="h05-width h05-utility__inner">
            <nav class="h05-utility__links" aria-label="바로가기" style="display:none;">
                @foreach($topMenuList as $menu)
                    <a href="{{ $menu['PageUri'] ?? '#' }}" {!! App\Helpers\Utils::menuTargetBlankAttrs($menu, $menu['PageUri'] ?? '#') !!}>{{ $menu['MenuName'] ?? '' }}</a>
                @endforeach
            </nav>
            <nav class="h05-utility__member" aria-label="회원 메뉴">
                @if(session()->missing('member.is_member'))
                    <a href="{{ route('member-login') }}">로그인</a>
                    <a href="{{ route('member-signup-verify.index') }}">회원가입</a>
                @else
                    <a href="{{ url('/my-page/member-edit') }}">마이페이지</a>
                    <a href="{{ route('member-logout') }}">로그아웃</a>
                @endif
                <a href="{{ url('/list-webzine') }}?category=all">전체기사</a>
            </nav>
        </div>
    </div>
    <div class="h05-width h05-masthead">
        <div class="h05-masthead__banner">
            @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'header-left-ad', 'class' => 'h05-masthead__ad', 'tag' => 'div', 'kind' => 'widget', 'order' => '10', 'name' => '상단 배너', 'limit' => '1', 'publishedSections' => $publishedSections])
                @include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => 'header-left-ad', 'showTitle' => false, 'preferMediaImage' => true])
            @endcomponent
        </div>
        <a href="{{ route('index') }}" class="h05-logo"><img src="{{ $h05Logo }}" alt="{{ $h05Name }} 홈"></a>
        <nav class="h05-actions" aria-label="서비스 바로가기" style="display:none;">
   			<a href="{{ url('/cart') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3h2l2 13h12l2-9H6M9 20h.01M18 20h.01"/></svg><span>장바구니</span></a>
            <a href="{{ url('/my-page/subscribe-manage') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h16v16H4zM8 8h8M8 12h8M8 16h5"/></svg><span>구독관리</span></a>
            <a href="{{ url('/lead-inquiry') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v12H9l-5 4zM8 9h8M8 13h5"/></svg><span>문의하기</span></a>
            <a href="{{ url('/list-webzine') }}?category=all"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h16v16H4zM8 8h3v5H8zM14 8h3M14 12h3M8 16h9"/></svg><span>전체기사</span></a>
        </nav>
        <button class="h05-icon-button h05-mobile-menu" type="button" data-h05-open="h05-menu" aria-controls="h05-menu" aria-expanded="false" aria-label="전체 메뉴 열기"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h18"/></svg></button>
    </div>
    <div class="h05-width h05-navigation">
        <button class="h05-icon-button h05-desktop-menu" type="button" data-h05-open="h05-menu" aria-controls="h05-menu" aria-expanded="false" aria-label="전체 메뉴 열기"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h18"/></svg></button>
        <nav class="h05-nav" aria-label="주 메뉴">
            <ul>
                @foreach($mainMenuList as $menu)
                    @php
                        $h05Uri = (string)($menu['PageUri'] ?? '#');
                        $h05Active = $h05Selected !== '' && ($h05Selected === (string)($menu['TypeCode'] ?? '') || strpos($h05Uri, 'category=' . $h05Selected) !== false);
                    @endphp
                    <li>
                        <a href="{{ $h05Uri }}" @if($h05Active) aria-current="page" @endif {!! App\Helpers\Utils::menuTargetBlankAttrs($menu, $h05Uri) !!}>{{ $menu['MenuName'] ?? '' }}</a>
                        @if(!empty($menu['child']))
                            <div class="h05-subnav"><ul>@include('front.dabory.pro.news.dbrx2610.families.h05.menu-links', ['h05Menus' => $menu['child']])</ul></div>
                        @endif
                    </li>
                @endforeach
            </ul>
        </nav>
        <button class="h05-icon-button" type="button" data-h05-open="h05-search" aria-controls="h05-search" aria-expanded="false" aria-label="기사 검색 열기"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/></svg></button>
    </div>
@endcomponent
</div>
<dialog id="h05-menu" class="h05-dialog h05-menu" aria-labelledby="h05-menu-title">
    <div class="h05-dialog__head"><h2 id="h05-menu-title">전체 메뉴</h2><button type="button" class="h05-icon-button" data-h05-close aria-label="전체 메뉴 닫기">×</button></div>
    <div class="h05-menu__account">
        @if(session()->missing('member.is_member'))<a href="{{ route('member-login') }}">로그인</a><a href="{{ route('member-signup-verify.index') }}">회원가입</a>@else<a href="{{ url('/my-page/member-edit') }}">마이페이지</a><a href="{{ route('member-logout') }}">로그아웃</a>@endif
        <!--<a href="{{ url('/cart') }}">장바구니</a><a href="{{ url('/lead-inquiry') }}">문의하기</a>-->
    </div>
    <nav class="h05-menu__body" aria-label="전체 메뉴">
        @foreach($mainMenuList as $menu)
            <section class="h05-menu__group">
                <h3><a href="{{ $menu['PageUri'] ?? '#' }}" {!! App\Helpers\Utils::menuTargetBlankAttrs($menu, $menu['PageUri'] ?? '#') !!}>{{ $menu['MenuName'] ?? '' }}</a></h3>
                @if(!empty($menu['child']))<ul>@include('front.dabory.pro.news.dbrx2610.families.h05.menu-links', ['h05Menus' => $menu['child']])</ul>@endif
            </section>
        @endforeach
    </nav>
    {{--@if(count($topMenuList))<nav class="h05-menu__utility" aria-label="추가 바로가기"><ul>@include('front.dabory.pro.news.dbrx2610.families.h05.menu-links', ['h05Menus' => $topMenuList])</ul></nav>@endif--}}
</dialog>
<dialog id="h05-search" class="h05-dialog h05-search" aria-labelledby="h05-search-title">
    <div class="h05-dialog__head"><h2 id="h05-search-title">기사 검색</h2><button type="button" class="h05-icon-button" data-h05-close aria-label="검색 닫기">×</button></div>
    <form action="{{ url('/list-webzine') }}" method="get" role="search">
        <input type="hidden" name="category" value="all">
        <label for="h05-keyword">검색어</label>
        <div class="h05-search__field"><input type="search" id="h05-keyword" name="keyword" value="{{ request('keyword') }}" placeholder="검색어를 입력하세요" minlength="2" maxlength="20" required><button type="submit">검색</button></div>
    </form>
</dialog>
@once
@push('js')
<script src="{{ asset(ltrim($h05Assets, '/') . '/m04-header.js') }}?v={{ is_file(daboryPath('themes/' . env('DBR_THEME', '') . '/pro/resources/assets/m04-header.js')) ? filemtime(daboryPath('themes/' . env('DBR_THEME', '') . '/pro/resources/assets/m04-header.js')) : '1' }}" defer></script>
@endpush
@endonce
