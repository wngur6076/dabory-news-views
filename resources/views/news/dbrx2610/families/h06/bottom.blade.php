@php
    $newsThemeService = $newsThemeService ?? app('App\Services\NewsThemeService');
    $newsUi = $newsUi ?? $newsThemeService->resolve();
    $publishedSections = $publishedSections ?? new \App\Services\NewsPublishedSections();
    $mainMenuPerm = $mainMenuPerm ?? App\Helpers\Utils::getProMainMenu();
    $h06FooterMenus = $newsThemeService->footerMenus($mainMenuPerm['Page'] ?? []);
    $h06FooterLogo = $publishedSections->image('footer') ?: msset('/themes/' . env('DBR_THEME', '') . '/pro/resources/assets/brand-images/logo-small.png');
@endphp
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'footer', 'class' => 'h06-bottom', 'tag' => 'footer', 'kind' => 'common', 'order' => '900', 'name' => '하단 회사정보', 'limit' => '8', 'publishedSections' => $publishedSections])
    <div class="footer-wrap">
	<div class="h06-width h06-footer-main">
        <a href="{{ route('index') }}" class="h06-footer-logo"><img src="{{ $h06FooterLogo }}" alt="{{ $newsUi['PublicationName'] ?? env('APP_NAME') }} 홈" loading="lazy"></a>
        <div class="h06-footer-company">
            <nav class="h06-footer-links" aria-label="하단 정책 메뉴">
                @foreach($h06FooterMenus as $menu)
                    <a href="{{ $menu['PageUri'] ?? '#' }}" {!! App\Helpers\Utils::menuTargetBlankAttrs($menu, $menu['PageUri'] ?? '#') !!}>@if(!empty($menu['IsEmphasized']))<strong>{{ $menu['MenuName'] ?? '' }}</strong>@else{{ $menu['MenuName'] ?? '' }}@endif</a>
                @endforeach
            </nav>
            <div class="h06-footer-info">
                @if($publishedSections->widgetHtml('footer') !== null)
                    {!! $publishedSections->widgetHtml('footer') !!}
                @else
                    @foreach($publishedSections->posts('footer') as $footerPost)
                        <p><a href="{{ $footerPost['Url'] ?? $newsUrl($footerPost) }}">{{ $footerPost['PostTitle'] ?? '' }}</a></p>
                    @endforeach
                    @foreach($newsThemeService->contentConfig('FooterLines') as $line)
                        <p class="h06-footer-details">@foreach($line as $text)@php($h06Field = explode(': ', $text, 2))<span>@if(count($h06Field) === 2)<strong>{{ $h06Field[0] }}</strong>{{ $h06Field[1] }}@else{{ $text }}@endif</span>@endforeach</p>
                    @endforeach
                    @if(($newsThemeService->themeDefaults()['FooterCopyright'] ?? '') !== '' || ($newsThemeService->themeDefaults()['FooterNotice'] ?? '') !== '')
                        <div class="h06-footer-copyright">
                            @if(($newsThemeService->themeDefaults()['FooterCopyright'] ?? '') !== '')<p>{{ $newsThemeService->themeDefaults()['FooterCopyright'] }}</p>@endif
                            @if(($newsThemeService->themeDefaults()['FooterNotice'] ?? '') !== '')<p>{{ $newsThemeService->themeDefaults()['FooterNotice'] }}</p>@endif
                        </div>
                    @endif
                @endif
            </div>
			<div class="poweredby">
				Powered by <strong><span class="blue">Sun</span><span class="red">M</span>edia</strong>
			</div>
        </div>
    </div>
	</div>
    <a class="h06-back-top" href="#h06-top" aria-label="맨 위로">Top</a>
@endcomponent
