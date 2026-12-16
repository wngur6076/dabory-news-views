@php
    $newsThemeService = $newsThemeService ?? app('App\Services\NewsThemeService');
    $newsUi = $newsUi ?? $newsThemeService->resolve();
    $publishedSections = $publishedSections ?? new \App\Services\NewsPublishedSections();
    $mainMenuPerm = $mainMenuPerm ?? App\Helpers\Utils::getProMainMenu();
    $mainMenuList = $mainMenuList ?? App\Helpers\Utils::formatMenuList(collect($mainMenuPerm['Page'] ?? [])->where('Sort', 'primary')->toArray(), 'MenuCode');
    $topMenuList = $topMenuList ?? App\Helpers\Utils::formatMenuList(collect($mainMenuPerm['Page'] ?? [])->where('Sort', 'top')->toArray(), 'MenuCode');
    $h06Name = $newsUi['PublicationName'] ?? env('APP_NAME');
    $h06Logo = $publishedSections->image('header') ?: msset('/themes/' . env('DBR_THEME', '') . '/pro/resources/assets/brand-images/logo-small.png');
    $h06Selected = trim((string) request('category', ''));
    $h06PreviewPosts = collect();
    if (isset($homeSections)) {
        if (!$publishedSections->configured()) {
            $h06PreviewPosts = collect($homeSections)->flatMap(function ($posts) { return $posts; });
        } else {
            foreach (['hero', 'headlines', 'latest-news', 'photo-news', 'news-roundup', 'opinion'] as $key) {
                $h06PreviewPosts = $h06PreviewPosts->concat($publishedSections->posts($key));
            }
        }
    } else {
        $h06PreviewPosts = collect(isset($newsPosts) ? $newsPosts->items() : [])
            ->concat($psla ?? [])->concat($pslb ?? [])->concat($pslc ?? [])->concat($relatedPosts ?? []);
    }
    $h06Featured = $h06PreviewPosts->first(function ($article) {
        return !empty($article['PostSlug']) || (!empty($article['Url']) && \App\Services\NewsSectionArticleService::safeUrl($article['Url']));
    });
@endphp
@once
    @push('js')
        <script src="{{ asset('front/dabory/pro/js/h06.js') }}?v={{ filemtime(public_path('front/dabory/pro/js/h06.js')) }}" defer></script>
    @endpush
@endonce
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'header', 'class' => 'h06-top', 'tag' => 'header', 'kind' => 'common', 'order' => '0', 'name' => '상단 로고·메뉴', 'limit' => '8', 'elementId' => 'h06-top', 'publishedSections' => $publishedSections])
	<div class="h06-utility">
        <div class="h06-width h06-utility__inner">
            <time datetime="{{ now()->toIso8601String() }}">◷ {{ now()->format('Y-m-d H:i (D)') }}</time>
            <nav class="h06-account" aria-label="회원 메뉴">
                @if(session()->missing('member.is_member'))
                    <a href="{{ route('member-login') }}">로그인</a><a href="{{ route('member-signup-verify.index') }}">회원가입</a>
                @else
                    <a href="{{ url('/my-page/member-edit') }}">마이페이지</a><a href="{{ route('member-logout') }}">로그아웃</a>
                @endif
                {{-- @foreach($topMenuList as $menu) --}}
                {{--     <a href="{{ $menu['PageUri'] ?? '#' }}" {!! App\Helpers\Utils::menuTargetBlankAttrs($menu, $menu['PageUri'] ?? '#') !!}>{{ $menu['MenuName'] ?? '' }}</a> --}}
                {{-- @endforeach --}}
            </nav>
        </div>
    </div>
	<div class="h06-wrap">
    <div class="h06-width h06-masthead">
        <button type="button" class="h06-icon-button h06-menu-toggle" data-h06-open="h06-menu" aria-controls="h06-menu" aria-expanded="false" aria-label="전체 메뉴 열기"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 4h20M2 12h20M2 20h20"/></svg></button>
        <a href="{{ route('index') }}" class="h06-logo"><img src="{{ $h06Logo }}" alt="{{ $h06Name }} 홈"></a>
        <button type="button" class="h06-icon-button h06-search-toggle" data-h06-open="h06-search" aria-controls="h06-search" aria-expanded="false" aria-label="기사 검색 열기"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/></svg></button>
    </div>
    <nav class="h06-width h06-navigation" aria-label="주 메뉴">
        <ul>
            @foreach($mainMenuList as $menu)
                @php
                    $h06Uri = (string) ($menu['PageUri'] ?? '#');
                    $h06Active = $h06Selected !== '' && ($h06Selected === (string) ($menu['TypeCode'] ?? '') || strpos($h06Uri, 'category=' . $h06Selected) !== false);
                    $h06Preview = $h06PreviewPosts->first(function ($article) use ($menu) {
                        return ($article['Category'] ?? '') === ($menu['MenuName'] ?? '')
                            && (!empty($article['PostSlug']) || !empty($article['Url']));
                    });
                    $h06Preview = $h06Preview ?: $h06Featured;
                    $h06PreviewUrl = $h06Preview && !empty($h06Preview['Url']) && \App\Services\NewsSectionArticleService::safeUrl($h06Preview['Url'])
                        ? $h06Preview['Url'] : ($h06Preview && !empty($h06Preview['PostSlug']) ? route('news.details', ['slug' => $h06Preview['PostSlug']]) : '');
                @endphp
                <li>
                    <a href="{{ $h06Uri }}" @if($h06Active) aria-current="page" @endif {!! App\Helpers\Utils::menuTargetBlankAttrs($menu, $h06Uri) !!}>{{ $menu['MenuName'] ?? '' }}</a>
                    @if(!empty($menu['child']))
                        <div class="h06-mega{{ $h06PreviewUrl !== '' ? ' h06-mega--preview' : '' }}">
                            <ul>@include('front.dabory.pro.news.dbrx2610.families.h06.menu-links', ['h06Menus' => $menu['child']])</ul>
                            @if($h06PreviewUrl !== '')
                                <a class="h06-menu-story" href="{{ $h06PreviewUrl }}">
                                    <img src="{{ ($h06Preview['ImageUrl'] ?? '') ?: $newsUi['FallbackImage'] }}" alt="" width="216" height="143" loading="lazy">
                                    <strong>{{ $newsThemeService->decodeText($h06Preview['PostTitle']) }}</strong>
                                    <span>{{ $newsThemeService->decodeText($h06Preview['PostExcerpt'] ?? '') }}</span>
                                </a>
                            @endif
                        </div>
                    @endif
                </li>
            @endforeach
        </ul>
    </nav>
    @if($publishedSections->widgetHtml('header') !== null)
        <div class="h06-width h06-header-content">{!! $publishedSections->widgetHtml('header') !!}</div>
    @else
        @foreach($publishedSections->posts('header') as $headerPost)
            <div class="h06-width h06-header-content"><a href="{{ $headerPost['Url'] ?? $newsUrl($headerPost) }}">{{ $headerPost['PostTitle'] ?? '' }}</a></div>
        @endforeach
    @endif
	</div>

    <dialog id="h06-menu" class="h06-dialog h06-menu" aria-labelledby="h06-menu-title">
        <div class="h06-dialog__head"><h2 id="h06-menu-title">전체 메뉴</h2><button type="button" class="h06-icon-button" data-h06-close aria-label="전체 메뉴 닫기">×</button></div>
        <nav class="h06-menu__account" aria-label="회원 바로가기">
            @if(session()->missing('member.is_member'))
                <a href="{{ route('member-login') }}">로그인</a><a href="{{ route('member-signup-verify.index') }}">회원가입</a>
            @else
                <a href="{{ url('/my-page/member-edit') }}">마이페이지</a><a href="{{ route('member-logout') }}">로그아웃</a>
            @endif
            <a href="{{ url('/list-webzine') }}?category=all">전체기사</a>
        </nav>
        <nav class="h06-menu__navigation" aria-label="전체 기사 메뉴"><ul>@include('front.dabory.pro.news.dbrx2610.families.h06.menu-links', ['h06Menus' => $mainMenuList, 'h06Collapsible' => true])</ul></nav>
        @if(count($topMenuList))
            <nav class="h06-menu__utility" aria-label="추가 바로가기"><ul>@include('front.dabory.pro.news.dbrx2610.families.h06.menu-links', ['h06Menus' => $topMenuList])</ul></nav>
        @endif
    </dialog>
    <dialog id="h06-search" class="h06-dialog h06-search" aria-labelledby="h06-search-title">
        <div class="h06-dialog__head"><h2 id="h06-search-title">기사 검색</h2><button type="button" class="h06-icon-button" data-h06-close aria-label="검색 닫기">×</button></div>
        <form action="{{ url('/list-webzine') }}" method="get" role="search">
            <input type="hidden" name="category" value="all">
            <label for="h06-keyword">검색어</label>
            <div class="h06-search__field"><input id="h06-keyword" type="search" name="keyword" value="{{ request('keyword') }}" placeholder="검색어를 입력하세요" minlength="2" maxlength="20" required><button type="submit">검색</button></div>
        </form>
    </dialog>
@endcomponent
