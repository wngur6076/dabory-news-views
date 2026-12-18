@php
    $newsThemeService = $newsThemeService ?? app('App\Services\NewsThemeService');
    $newsUi = $newsUi ?? $newsThemeService->resolve();
    $publishedSections = $publishedSections ?? new \App\Services\NewsPublishedSections();
    $mainMenuPerm = $mainMenuPerm ?? App\Helpers\Utils::getProMainMenu();
    $h05FooterMenus = $newsThemeService->footerMenus($mainMenuPerm['Page'] ?? []);
    $h05FooterLogo = $publishedSections->image('footer') ?: msset('/themes/' . env('DBR_THEME', '') . '/pro/resources/assets/brand-images/logo-small.png');
@endphp
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'footer', 'class' => 'h05-footer', 'tag' => 'footer', 'kind' => 'common', 'order' => '900', 'name' => '하단 회사정보', 'limit' => '8', 'publishedSections' => $publishedSections])
    <div class="h05-width">
        <nav class="h05-footer__menu" aria-label="하단 메뉴">
            @foreach($h05FooterMenus as $menu)
                <a href="{{ $menu['PageUri'] ?? '#' }}" {!! App\Helpers\Utils::menuTargetBlankAttrs($menu, $menu['PageUri'] ?? '#') !!}>@if(!empty($menu['IsEmphasized']))<strong>{{ $menu['MenuName'] ?? '' }}</strong>@else{{ $menu['MenuName'] ?? '' }}@endif</a>
            @endforeach
        </nav>
        <div class="h05-footer__main">
            <a href="{{ route('index') }}" class="h05-footer__logo"><img src="{{ $h05FooterLogo }}" alt="{{ $newsUi['PublicationName'] ?? env('APP_NAME') }} 홈" loading="lazy"></a>
            <div class="h05-footer__info">
                @if($publishedSections->widgetHtml('footer') !== null)
                    {!! $publishedSections->widgetHtml('footer') !!}
                @else
                    @foreach($publishedSections->posts('footer') as $footerPost)
                        <p><a href="{{ $footerPost['Url'] ?? '#' }}">{{ $footerPost['PostTitle'] ?? '' }}</a></p>
                    @endforeach
                    @foreach($newsThemeService->contentConfig('FooterLines') as $line)
                        <p>@foreach($line as $text)<span>{{ $text }}</span>@endforeach</p>
                    @endforeach
                    @if(($newsThemeService->themeDefaults()['FooterCopyright'] ?? '') !== '')
                        <p class="h05-footer__copyright">{{ $newsThemeService->themeDefaults()['FooterCopyright'] }}</p>
                    @endif
                @endif
            </div>
			<div class="poweredby">
				Powered by <strong><span class="blue">Sun</span><span class="red">M</span>edia</strong>
			</div>
        </div>		
        <div class="h05-footer__bottom"><span>{{-- $newsUi['PublicationName'] ?? env('APP_NAME') --}}</span><a href="#h05-top">맨 위로 ↑</a></div>
    </div>
@endcomponent
