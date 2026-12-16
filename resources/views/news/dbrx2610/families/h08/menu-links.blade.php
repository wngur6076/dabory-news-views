@foreach($h08Menus as $h08Menu)
    <li>
        <a href="{{ $h08Menu['PageUri'] ?? '#' }}" {!! App\Helpers\Utils::menuTargetBlankAttrs($h08Menu, $h08Menu['PageUri'] ?? '#') !!}>{{ $h08Menu['MenuName'] ?? '' }}</a>
        @if(!empty($h08Menu['child']))
            @if($h08Collapsible ?? false)
                <details class="h08-menu__children">
                    <summary>{{ $h08Menu['MenuName'] ?? '' }} 하위 메뉴</summary>
                    <ul>@include('front.dabory.pro.news.dbrx2610.families.h08.menu-links', ['h08Menus' => $h08Menu['child'], 'h08Collapsible' => true])</ul>
                </details>
            @else
                <ul>@include('front.dabory.pro.news.dbrx2610.families.h08.menu-links', ['h08Menus' => $h08Menu['child'], 'h08Collapsible' => false])</ul>
            @endif
        @endif
    </li>
@endforeach
