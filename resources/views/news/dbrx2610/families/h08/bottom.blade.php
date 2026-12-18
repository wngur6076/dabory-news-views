@php
    $newsThemeService = $newsThemeService ?? app('App\Services\NewsThemeService');
    $newsUi = $newsUi ?? $newsThemeService->resolve();
    $publishedSections = $publishedSections ?? new \App\Services\NewsPublishedSections();
    $mainMenuPerm = $mainMenuPerm ?? App\Helpers\Utils::getProMainMenu();
    $mainMenuList = $mainMenuList ?? App\Helpers\Utils::formatMenuList(collect($mainMenuPerm['Page'] ?? [])->where('Sort', 'primary')->toArray(), 'MenuCode');
    $h08FooterMenus = $newsThemeService->footerMenus($mainMenuPerm['Page'] ?? []);
    $h08FooterLogo = $publishedSections->image('footer') ?: msset('/themes/' . env('DBR_THEME', '') . '/pro/resources/assets/brand-images/logo-small.png');
    $h08Customer = $newsThemeService->contentConfig('CustomerCenter');
    $h08Notice = $newsThemeService->contentConfig('FooterNotice');
    $h08Survey = $newsThemeService->contentConfig('Survey');
@endphp
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'footer', 'class' => 'h08-bottom', 'tag' => 'footer', 'kind' => 'common', 'order' => '900', 'name' => '하단 회사정보', 'limit' => '8', 'publishedSections' => $publishedSections])
    <div class="h08-footer-notice">
        <div class="h08-width h08-footer-notice__inner">
            <p class="h08-notice-label"><svg aria-hidden="true" viewBox="0 0 24 24" width="18" height="18"><path d="M4 9v6h4l5 4V5L8 9H4Zm12.5 3a4.5 4.5 0 0 0-2.5-4v8a4.5 4.5 0 0 0 2.5-4Zm-2.5-8v2a6.5 6.5 0 0 1 0 12v2a8.5 8.5 0 0 0 0-16Z"/></svg>알립니다</p>
            <p class="h08-notice-text"><a href="{{ route('list-webzine', ['category' => 'all']) }}">{{ $h08Notice['text'] ?? '' }}</a> @if(!empty($h08Notice['new']))<span>NEW</span>@endif</p>
            <nav class="h08-notice-links" aria-label="독자 안내 바로가기">
                <a href="{{ route('list-webzine', ['category' => 'all']) }}">뉴스정보보기</a>
                <a href="{{ route('list-webzine', ['category' => 'all']) }}">전체뉴스보기</a>
                <a href="{{ url('/lead-inquiry') }}">뉴스제보</a>
                <a class="h08-notice-register" href="{{ url('/member-login') }}">뉴스등록</a>
            </nav>
        </div>
    </div>
    <div class="h08-footer-body">
        <div class="h08-width h08-footer-grid">
            <nav class="h08-footer-menu" aria-label="하단 뉴스 메뉴">
                <ul>
                    @foreach($mainMenuList as $menu)
                        <li><a href="{{ $menu['PageUri'] ?? '#' }}" {!! App\Helpers\Utils::menuTargetBlankAttrs($menu, $menu['PageUri'] ?? '#') !!}>{{ $menu['MenuName'] ?? '' }}</a></li>
                    @endforeach
                    <li><a href="{{ url('/lead-inquiry') }}">기사제보</a></li>
                </ul>
            </nav>
            <div class="h08-customer">
                <h2>온라인 고객상담</h2>
                <strong>{{ $h08Customer['phone'] ?? '' }}</strong>
                <dl>
                    @if(!empty($h08Customer['email']))<div><dt>E-mail</dt><dd>{{ $h08Customer['email'] }}</dd></div>@endif
                    @if(!empty($h08Customer['fax']))<div><dt>FAX</dt><dd>{{ $h08Customer['fax'] }}</dd></div>@endif
                    @if(!empty($h08Customer['hours']))<div><dt>상담시간</dt><dd>{{ $h08Customer['hours'] }}</dd></div>@endif
                </dl>
                @if(!empty($h08Customer['closed']))<p>{{ $h08Customer['closed'] }}</p>@endif
            </div>
        </div>
    </div>
    <div class="h08-footer-legal">
        <div class="h08-width">
            <nav class="h08-footer-links" aria-label="하단 정책 메뉴">
                @foreach($h08FooterMenus as $menu)
                    <a href="{{ $menu['PageUri'] ?? '#' }}" {!! App\Helpers\Utils::menuTargetBlankAttrs($menu, $menu['PageUri'] ?? '#') !!}>@if(!empty($menu['IsEmphasized']))<strong>{{ $menu['MenuName'] ?? '' }}</strong>@else{{ $menu['MenuName'] ?? '' }}@endif</a>
                @endforeach
            </nav>
            <div class="h08-legal-row">
                <div class="h08-footer-info">
                    @if($publishedSections->widgetHtml('footer') !== null)
                        {!! $publishedSections->widgetHtml('footer') !!}
                    @else
                        @foreach($newsThemeService->contentConfig('FooterLines') as $line)
                            <p>@foreach($line as $text)<span>{{ $text }}</span>@endforeach</p>
                        @endforeach
                        @if(($newsThemeService->themeDefaults()['FooterCopyright'] ?? '') !== '')
                            <p class="h08-footer-copyright">{{ $newsThemeService->themeDefaults()['FooterCopyright'] }}</p>
                        @endif
                    @endif
                </div>
                <a href="{{ route('index') }}" class="h08-footer-logo"><img src="{{ $h08FooterLogo }}" alt="{{ $newsUi['PublicationName'] ?? env('APP_NAME') }} 홈" loading="lazy"></a>
				<div class="poweredby">
					Powered by <strong><span class="blue">Sun</span><span class="red">M</span>edia</strong>
				</div>
            </div>			
        </div>
    </div>
@endcomponent
