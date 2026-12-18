@php
    $newsThemeService = $newsThemeService ?? app('App\Services\NewsThemeService');
    $newsUi = $newsUi ?? $newsThemeService->resolve();
    $publishedSections = $publishedSections ?? new \App\Services\NewsPublishedSections();
    $mainMenuPerm = $mainMenuPerm ?? App\Helpers\Utils::getProMainMenu();
    $mainMenuList = $mainMenuList ?? App\Helpers\Utils::formatMenuList(collect($mainMenuPerm['Page'] ?? [])->where('Sort', 'primary')->toArray(), 'MenuCode');
    $h07FooterMenus = $newsThemeService->footerMenus($mainMenuPerm['Page'] ?? []);
    $h07FooterLogo = $publishedSections->image('footer') ?: msset('/themes/' . env('DBR_THEME', '') . '/pro/resources/assets/brand-images/logo-small.png');
@endphp
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'footer', 'class' => 'h07-bottom', 'tag' => 'footer', 'kind' => 'common', 'order' => '900', 'name' => '하단 회사정보', 'limit' => '8', 'publishedSections' => $publishedSections])
    <nav class="h07-sitemap" aria-label="하단 전체 메뉴">
        <div class="h07-width"><ul>@include('front.dabory.pro.news.dbrx2610.families.h07.menu-links', ['h07Menus' => $mainMenuList, 'h07Collapsible' => false])</ul></div>
    </nav>
    <div class="h07-footer-bar">
        <div class="h07-width h07-footer-bar__inner">
            <nav class="h07-footer-links" aria-label="하단 정책 메뉴">
                @foreach($h07FooterMenus as $menu)
                    <a href="{{ $menu['PageUri'] ?? '#' }}" {!! App\Helpers\Utils::menuTargetBlankAttrs($menu, $menu['PageUri'] ?? '#') !!}>@if(!empty($menu['IsEmphasized']))<strong>{{ $menu['MenuName'] ?? '' }}</strong>@else{{ $menu['MenuName'] ?? '' }}@endif</a>
                @endforeach
            </nav>
            
			<nav class="h07-footer-services" aria-label="서비스 바로가기"><!--<a href="{{ url('/my-page/subscribe-manage') }}">구독관리</a>--><a href="{{ url('/lead-inquiry') }}">문의하기</a></nav>
			
        </div>
    </div>
    <div class="h07-width h07-footer-main">
        <div class="h07-footer-info">
            @if($publishedSections->widgetHtml('footer') !== null)
                {!! $publishedSections->widgetHtml('footer') !!}
            @else
                @foreach($publishedSections->posts('footer') as $footerPost)
                    <p><a href="{{ $footerPost['Url'] ?? $newsUrl($footerPost) }}">{{ $footerPost['PostTitle'] ?? '' }}</a></p>
                @endforeach
                @foreach($newsThemeService->contentConfig('FooterLines') as $line)
                    <p>@foreach($line as $text)<span>{{ $text }}</span>@endforeach</p>
                @endforeach
                @if(($newsThemeService->themeDefaults()['FooterCopyright'] ?? '') !== '')
                    <p class="h07-footer-copyright">{{ $newsThemeService->themeDefaults()['FooterCopyright'] }}</p>
                @endif
            @endif
        </div>
		<div class="poweredby">
			Powered by <strong><span class="blue">Sun</span><span class="red">M</span>edia</strong>
		</div>
        <a href="{{ route('index') }}" class="h07-footer-logo"><img src="{{ $h07FooterLogo }}" alt="{{ $newsUi['PublicationName'] ?? env('APP_NAME') }} 홈" loading="lazy"></a>
    </div>
    <!--<div class="h07-width h07-footer-end"><a href="#h07-top">맨 위로 ↑</a></div>-->
    <nav class="h07-quick-menu" aria-label="빠른 메뉴">
        <a class="h07-quick-menu__contact" href="{{ url('/lead-inquiry') }}" aria-label="문의하기"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 11a8 8 0 0 1-8 8H8l-5 3 1-6a8 8 0 1 1 16-5Z"/><path d="M8 10h8M8 14h5"/></svg></a>
        <a href="#h07-top" aria-label="맨 위로"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m5 15 7-7 7 7"/></svg></a>
    </nav>
@endcomponent
