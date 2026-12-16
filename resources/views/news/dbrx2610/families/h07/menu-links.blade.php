@foreach($h07Menus as $h07Menu)
    <li>
        <a href="{{ $h07Menu['PageUri'] ?? '#' }}" {!! App\Helpers\Utils::menuTargetBlankAttrs($h07Menu, $h07Menu['PageUri'] ?? '#') !!}>{{ $h07Menu['MenuName'] ?? '' }}</a>
        @if(!empty($h07Menu['child']))
            @if($h07Collapsible ?? false)
                <details class="h07-menu__children" open>
                    <summary>{{ $h07Menu['MenuName'] ?? '' }} 하위 메뉴</summary>
                    <ul>@include('front.dabory.pro.news.dbrx2610.families.h07.menu-links', ['h07Menus' => $h07Menu['child'], 'h07Collapsible' => true])</ul>
                </details>
            @else
                <ul>@include('front.dabory.pro.news.dbrx2610.families.h07.menu-links', ['h07Menus' => $h07Menu['child'], 'h07Collapsible' => false])</ul>
            @endif
        @endif
    </li>
@endforeach
