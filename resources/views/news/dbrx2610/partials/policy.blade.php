@php
    $policyMenus = array_filter($newsThemeService->footerMenus($mainMenuPerm['Page'] ?? []), function ($menu) {
        return !empty($menu['PolicyRoute']);
    });
    $policyTitle = $newsThemeService->decodeText($post['PostTitle'] ?? $title);
    $policyDate = preg_replace('/\D/', '', (string)($post['OfficialDate'] ?? ''));
    $policyDate = strlen($policyDate) === 8 ? substr($policyDate, 0, 4) . '-' . substr($policyDate, 4, 2) . '-' . substr($policyDate, 6, 2) : '';
@endphp
<section class="dbr-news-policy dbr-news-width">
    <nav class="dbr-news-policy__nav" aria-label="정책 메뉴">
        @foreach($policyMenus as $menu)
            <a href="{{ $menu['PageUri'] }}" @if(request()->routeIs(str_replace('.index', '.*', $menu['PolicyRoute']))) aria-current="page" @endif>{{ $menu['MenuName'] }}</a>
        @endforeach
    </nav>
    <article>
        <header class="dbr-news-policy__header">
            <h1>{{ $policyTitle }}</h1>
            @if($policyDate !== '')
                <time>{{ $policyDate }} {{ $post['OfficialTime'] ?? '' }}</time>
            @endif
        </header>
        <div class="dbr-news-policy__body">{!! $post['PostContents'] ?? '' !!}</div>
    </article>
</section>
