@php
    $newsThemeService = $newsThemeService ?? app('App\Services\NewsThemeService');
    $newsUi = $newsUi ?? $newsThemeService->resolve();
    $publishedSections = $publishedSections ?? new \App\Services\NewsPublishedSections();
    $mainMenuPerm = $mainMenuPerm ?? App\Helpers\Utils::getProMainMenu();
    $mainMenuList = $mainMenuList ?? App\Helpers\Utils::formatMenuList(collect($mainMenuPerm['Page'] ?? [])->where('Sort', 'primary')->toArray(), 'MenuCode');
    $topMenuList = $topMenuList ?? App\Helpers\Utils::formatMenuList(collect($mainMenuPerm['Page'] ?? [])->where('Sort', 'top')->toArray(), 'MenuCode');
    $h07Name = $newsUi['PublicationName'] ?? env('APP_NAME');
    $h07Logo = $publishedSections->image('header') ?: msset('/themes/' . env('DBR_THEME', '') . '/pro/resources/assets/brand-images/logo-small.png');
    $h07Selected = trim((string) request('category', ''));
@endphp
@once
    @push('js')
        <script src="{{ asset('front/dabory/pro/js/h07.js') }}?v={{ filemtime(public_path('front/dabory/pro/js/h07.js')) }}" defer></script>
        <script src="{{ csset('/front/dabory/pro/js/m07.js') }}?v={{ filemtime(public_path('front/dabory/pro/js/m07.js')) }}" defer></script>
    @endpush
@endonce
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'header', 'class' => 'h07-top', 'tag' => 'header', 'kind' => 'common', 'order' => '0', 'name' => '상단 로고·메뉴', 'limit' => '8', 'elementId' => 'h07-top', 'publishedSections' => $publishedSections])
    <div class="h07-utility">
        <div class="h07-width h07-utility__inner">
            <time datetime="{{ now()->toDateString() }}">{{ now()->format('Y.m.d') }}({{ ['일','월','화','수','목','금','토'][now()->dayOfWeek] }}요일)</time>
			
			<!-- 즐겨찾기 버튼 HTML -->
			<button type="button" id="bookmark-btn" class="bookmark">
				<svg class="icon-bookmark" viewBox="0 0 24 24" xmlns="http://w3.org">
					<path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"></path>
				</svg> 
				즐겨찾기 추가
			</button>
            <!--
			<nav aria-label="바로가기">
                @foreach($topMenuList as $menu)
                    <a href="{{ $menu['PageUri'] ?? '#' }}" {!! App\Helpers\Utils::menuTargetBlankAttrs($menu, $menu['PageUri'] ?? '#') !!}>{{ $menu['MenuName'] ?? '' }}</a>
                @endforeach
            </nav>
			-->
        </div>
    </div>
    <div class="h07-width h07-masthead">
        <div class="h07-tools">
            <button type="button" class="h07-icon-button" data-h07-open="h07-menu" aria-controls="h07-menu" aria-expanded="false" aria-label="전체 메뉴 열기"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 5h18M3 12h18M3 19h18"/></svg></button>
            <button type="button" class="h07-icon-button" data-h07-open="h07-search" aria-controls="h07-search" aria-expanded="false" aria-label="기사 검색 열기"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10" cy="10" r="6.5"/><path d="m15 15 6 6"/></svg></button>
        </div>
        <a href="{{ route('index') }}" class="h07-logo"><img src="{{ $h07Logo }}" alt="{{ $h07Name }} 홈"></a>
        <nav class="h07-account" aria-label="회원 메뉴">
            @if(session()->missing('member.is_member'))
                <a href="{{ route('member-login') }}">로그인</a><a href="{{ route('member-signup-verify.index') }}">회원가입</a>
            @else
                <a href="{{ url('/my-page/member-edit') }}">마이페이지</a><a href="{{ route('member-logout') }}">로그아웃</a>
            @endif
            <a href="{{ url('/lead-inquiry') }}">문의하기</a>
        </nav>
    </div>
    <nav class="h07-width h07-navigation" aria-label="주 메뉴">
        <ul>
            @foreach($mainMenuList as $menu)
                @php
                    $h07Uri = (string) ($menu['PageUri'] ?? '#');
                    $h07Active = $h07Selected !== '' && ($h07Selected === (string) ($menu['TypeCode'] ?? '') || strpos($h07Uri, 'category=' . $h07Selected) !== false);
                @endphp
                <li>
                    <a href="{{ $h07Uri }}" @if($h07Active) aria-current="page" @endif {!! App\Helpers\Utils::menuTargetBlankAttrs($menu, $h07Uri) !!}>{{ $menu['MenuName'] ?? '' }}</a>
                    @if(!empty($menu['child']))
                        <ul class="h07-submenu">@include('front.dabory.pro.news.dbrx2610.families.h07.menu-links', ['h07Menus' => $menu['child']])</ul>
                    @endif
                </li>
            @endforeach
        </ul>
    </nav>
    <div class="h07-compact">
        <div class="h07-width h07-compact__inner">
            <button type="button" class="h07-icon-button" data-h07-open="h07-menu" aria-controls="h07-menu" aria-expanded="false" aria-label="전체 메뉴 열기"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 5h18M3 12h18M3 19h18"/></svg></button>
            <a class="h07-compact__logo" href="{{ route('index') }}"><img src="{{ $h07Logo }}" alt="{{ $h07Name }} 홈"></a>
            <nav aria-label="스크롤 주 메뉴"><ul>
                @foreach($mainMenuList as $menu)
                    <li><a href="{{ $menu['PageUri'] ?? '#' }}" {!! App\Helpers\Utils::menuTargetBlankAttrs($menu, $menu['PageUri'] ?? '#') !!}>{{ $menu['MenuName'] ?? '' }}</a></li>
                @endforeach
            </ul></nav>
        </div>
        <span class="h07-reading-progress" aria-hidden="true"></span>
    </div>
    <dialog id="h07-menu" class="h07-dialog h07-menu" aria-labelledby="h07-menu-title">
        <div class="h07-dialog__head"><h2 id="h07-menu-title">전체 메뉴</h2><button type="button" class="h07-icon-button" data-h07-close aria-label="전체 메뉴 닫기">×</button></div>
        <nav class="h07-menu__account" aria-label="회원 바로가기">
            @if(session()->missing('member.is_member'))
                <a href="{{ route('member-login') }}">로그인</a><a href="{{ route('member-signup-verify.index') }}">회원가입</a>
            @else
                <a href="{{ url('/my-page/member-edit') }}">마이페이지</a><a href="{{ route('member-logout') }}">로그아웃</a>
            @endif
            <a href="{{ url('/list-webzine') }}?category=all">전체기사</a>
        </nav>
        <nav class="h07-menu__navigation" aria-label="전체 기사 메뉴"><ul>@include('front.dabory.pro.news.dbrx2610.families.h07.menu-links', ['h07Menus' => $mainMenuList, 'h07Collapsible' => true])</ul></nav>
        @if(count($topMenuList))
            <!--<nav class="h07-menu__utility" aria-label="추가 바로가기"><ul>@include('front.dabory.pro.news.dbrx2610.families.h07.menu-links', ['h07Menus' => $topMenuList])</ul></nav>-->
        @endif
    </dialog>
    <dialog id="h07-search" class="h07-dialog h07-search" aria-labelledby="h07-search-title">
        <div class="h07-dialog__head"><h2 id="h07-search-title">기사 검색</h2><button type="button" class="h07-icon-button" data-h07-close aria-label="검색 닫기">×</button></div>
        <form action="{{ url('/list-webzine') }}" method="get" role="search">
            <input type="hidden" name="category" value="all">
            <label for="h07-keyword">검색어</label>
            <div class="h07-search__field"><input id="h07-keyword" type="search" name="keyword" value="{{ request('keyword') }}" placeholder="검색어를 입력하세요" minlength="2" maxlength="20" required><button type="submit">검색</button></div>
        </form>
    </dialog>
@endcomponent
@include('front.dabory.pro.news.dbrx2610.families.h07.ticker')

<!-- 즐겨찾기 동작 스크립트 -->
<script>
  document.getElementById('bookmark-btn').addEventListener('click', function(e) {
    e.preventDefault();
    const bookmarkURL = window.location.href;
    const bookmarkTitle = document.title;

    if (window.sidebar && window.sidebar.addPanel) { 
      // 구형 파이어폭스
      window.sidebar.addPanel(bookmarkTitle, bookmarkURL, '');
    } else if (window.external && ('AddFavorite' in window.external)) { 
      // 구형 인터넷 익스플로러
      window.external.AddFavorite(bookmarkURL, bookmarkTitle);
    } else { 
      // 크롬, 엣지, 사파리 등 최신 브라우저 공통 안내
      const isMac = navigator.userAgent.toUpperCase().indexOf('MAC') >= 0;
      const shortcut = isMac ? 'Cmd + D' : 'Ctrl + D';
      alert(shortcut + ' 키를 누르시면 즐겨찾기에 추가할 수 있습니다.');
    }
  });
</script>