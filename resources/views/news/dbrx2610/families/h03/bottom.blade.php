@php
    $publishedSections = $publishedSections ?? new \App\Services\NewsPublishedSections();
    $footerMenuPermPage = $newsThemeService->footerMenus($mainMenuPerm['Page'] ?? []);
    $themeAssetPath = '/themes/' . env('DBR_THEME', '') . '/pro/resources';
    $footerLogoPath = $themeAssetPath . '/assets/brand-images/logo-small.png';
@endphp

@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'footer', 'class' => 'h02-bottom h03-bottom', 'tag' => 'footer', 'kind' => 'common', 'order' => '900', 'name' => '하단 회사정보', 'limit' => '8', 'publishedSections' => $publishedSections ?? null])
    <nav class="h02-bottom__menu" aria-label="하단 메뉴">
        <div class="dbr-news-width">
            @foreach($footerMenuPermPage as $menu)
                <a href="{{ $menu['PageUri'] ?? '#' }}" {!! App\Helpers\Utils::menuTargetBlankAttrs($menu, $menu['PageUri'] ?? '#') !!}>@if(!empty($menu['IsEmphasized']))<strong>{{ $menu['MenuName'] ?? '' }}</strong>@else{{ $menu['MenuName'] ?? '' }}@endif</a>
            @endforeach
        </div>
    </nav>
    <div class="dbr-news-width h02-bottom__company">
        <a href="{{ route('index') }}" class="h02-bottom__logo"><img src="{{ $publishedSections->image('footer') ?: msset($footerLogoPath) }}" alt="{{ $newsUi['PublicationName'] }}"></a>
        <div class="h02-bottom__company-info">
            @if($publishedSections->widgetHtml('footer') !== null)
                {!! $publishedSections->widgetHtml('footer') !!}
            @else
                @foreach($publishedSections->posts('footer') as $footerPost)
                    <p><a href="{{ $footerPost['Url'] ?? $newsUrl($footerPost) }}">{{ $footerPost['PostTitle'] }}</a></p>
                @endforeach
                @foreach($newsThemeService->contentConfig('FooterLines') as $line)
                    <p>@foreach($line as $text)<span>{{ $text }}</span>@endforeach</p>
                @endforeach
                @if(($newsThemeService->themeDefaults()['FooterCopyright'] ?? '') !== '')
                    <p class="copyright">{{ $newsThemeService->themeDefaults()['FooterCopyright'] }}</p>
                @endif
            @endif
        </div>
		<div class="poweredby">
			Powered by <strong><span class="blue">Sun</span><span class="red">M</span>edia</strong>
		</div>
    </div>
@endcomponent
