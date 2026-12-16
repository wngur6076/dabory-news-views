@foreach($h05Menus as $h05Menu)
    <li>
        <a href="{{ $h05Menu['PageUri'] ?? '#' }}" {!! App\Helpers\Utils::menuTargetBlankAttrs($h05Menu, $h05Menu['PageUri'] ?? '#') !!}>{{ $h05Menu['MenuName'] ?? '' }}</a>
        @if(!empty($h05Menu['child']))
            <ul>@include('front.dabory.pro.news.dbrx2610.families.h05.menu-links', ['h05Menus' => $h05Menu['child']])</ul>
        @endif
    </li>
@endforeach
