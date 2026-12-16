@foreach($h06Menus as $h06Menu)
    <li>
        <a href="{{ $h06Menu['PageUri'] ?? '#' }}" {!! App\Helpers\Utils::menuTargetBlankAttrs($h06Menu, $h06Menu['PageUri'] ?? '#') !!}>{{ $h06Menu['MenuName'] ?? '' }}</a>
        @if(!empty($h06Menu['child']))
            @if($h06Collapsible ?? false)
                <details class="h06-menu__children">
                    <summary>{{ $h06Menu['MenuName'] ?? '' }} 하위 메뉴</summary>
                    <ul>@include('front.dabory.pro.news.dbrx2610.families.h06.menu-links', ['h06Menus' => $h06Menu['child'], 'h06Collapsible' => true])</ul>
                </details>
            @else
                <ul>@include('front.dabory.pro.news.dbrx2610.families.h06.menu-links', ['h06Menus' => $h06Menu['child'], 'h06Collapsible' => false])</ul>
            @endif
        @endif
    </li>
@endforeach
