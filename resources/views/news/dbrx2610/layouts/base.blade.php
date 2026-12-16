<!DOCTYPE html>
<html lang="ko" class="dbrx2610">
<head>
    @include('front.dabory.pro.partial.device-scale')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        use Illuminate\Support\Facades\Cookie;
        if (! headers_sent() && session()->missing('sessId')) {
            session()->put('sessId', session()->getId());
        }
        if (! Cookie::has('visitor_code')) {
            Cookie::queue('visitor_code', makeRandom(32));
        }

        $env = [
            'MEDIA_URL' => env('MEDIA_URL'),
            'APP_URL' => env('APP_URL'),
        ];
        $member = collect(session('member'))->except([
            'UserId', 'UserPermId', 'MemberId', 'MemberPermId',
            'MemberBuyerId', 'MemberCompanyId', 'SellerId',
        ]);
    @endphp
    <script nonce="{{ $nonce ?? '' }}">
        window.env = @json($env);
        window.Member = @json($member);
        window.IsLoggedIn = @json(session()->has('member.is_member'));
    </script>

    @inject('cacheService', 'App\Services\CacheService')
    @php
        $trackingHtml = $cacheService->getSetup('web-tracking', null, null, false, 30);
        $mainMenuPerm = App\Helpers\Utils::getProMainMenu();
        $mainMenuPermPage = collect($mainMenuPerm['Page'] ?? [])->filter(function ($menu) {
            return ($menu['Sort'] ?? '') === 'primary';
        })->toArray();
        $topMenuPermPage = collect($mainMenuPerm['Page'] ?? [])->filter(function ($menu) {
            return ($menu['Sort'] ?? '') === 'top';
        })->toArray();
        $mainMenuList = App\Helpers\Utils::formatMenuList($mainMenuPermPage, 'MenuCode');
        $topMenuList = App\Helpers\Utils::formatMenuList($topMenuPermPage, 'MenuCode');
        $currentRoute = Route::currentRouteName();
        $menuSeo = App\Helpers\Utils::getCurrentProMenuSeo();
        $themeName = env('DBR_THEME', '');
        $themeAssetPath = '/themes/' . $themeName . '/pro/resources';
        $newsThemeService = $newsThemeService ?? app('App\Services\NewsThemeService');
        $newsUi = $newsThemeService->resolve();
        $themeCssUrl = $newsThemeService->assetUrl('css');
        $themeJsUrl = $newsThemeService->assetUrl('js');
    @endphp

    {!! $trackingHtml['HeadHtml'] ?? '' !!}
    @stack('meta')
    @if(isset($post['Id']))
        <meta property="dable:item_id" content="{{ $post['Id'] }}">
    @endif
    @if(! empty($menuSeo['MetaTag']))
        {!! $menuSeo['MetaTag'] !!}
    @else
        <title>@yield('title', env('APP_NAME'))</title>
    @endif
    @if(! empty($menuSeo['SchemaMarkup']))
        {!! $menuSeo['SchemaMarkup'] !!}
    @endif

    <link rel="icon" type="image/png" href="{{ msset($themeAssetPath . '/assets/brand-images/pavicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Sans+KR:wght@400;500;600;700&family=Noto+Serif+KR:wght@600&family=Oswald:wght@400&family=Prata&display=swap" rel="stylesheet">
    @include('front.dabory.pro.partial.site.meta-partial', ['basePath' => '/front/dabory/pro'])
    <link rel="stylesheet" href="{{ $themeCssUrl }}">
    @stack('vue')
    @stack('css')
	<style>
		.poweredby {position:absolute; bottom:20px; right:10px; text-align:right;}
	</style>
</head>
<body class="dbr-news-site news-header-{{ $newsUi['TopBottomFamily'] }} news-main-{{ $newsUi['MainFamily'] }}{{ request()->is('/') ? ' news-page-home' : (request()->is('list-webzine', 'list-text') ? ' news-page-list' : '') }}" data-media-url="{{ env('MEDIA_URL') }}" data-coming-soon-image="{{ $newsUi['FallbackImage'] }}">
    {!! $trackingHtml['BodyHtml'] ?? '' !!}
    @include('layouts.js-lang')
    @include('vendor.lara-izitoast.toast')
    @include('views.layouts.header-part')

    <main id="app" class="dbr-news-page">
        @if(isset($mainWingSections) && $newsUi['MainFamily'] === 'm04')
            @include('front.dabory.pro.news.dbrx2610.families.m04.partials.wings', ['publishedSections' => $mainWingSections])
        @endif
        @yield('content')		
    </main>

    @include('views.layouts.footer-part')	

    <div id="element_in_which_to_insert">
        @yield('modal')
        @stack('modal')
    </div>
    @include('front.dabory.pro.partial.auth-popup-stack')
    @include('front.dabory.pro.partial.site.scripts-partial', ['basePath' => '/front/dabory/pro'])
    <script src="{{ $themeJsUrl }}" defer></script>
    @yield('js')
    @stack('js')
</body>
</html>
