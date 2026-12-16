@php
    $h08Posts = $publishedSections->posts('issue')->values();
    $h08Lead = $h08Posts->first();
    $h08ArticleUrl = function ($post) {
        if (!empty($post['Url']) && \App\Services\NewsSectionArticleService::safeUrl($post['Url'])) return $post['Url'];
        return empty($post['PostSlug']) ? '#' : route('news.details', ['slug' => $post['PostSlug']]);
    };
@endphp
<div class="h08-mega">
    <ul class="h08-mega__categories">@include('front.dabory.pro.news.dbrx2610.families.h08.menu-links', ['h08Menus' => $menu['child']])</ul>
    @if($h08Lead)
        <div class="h08-mega__body" aria-label="최신 뉴스">
            <article class="h08-mega__lead">
                <a href="{{ $h08ArticleUrl($h08Lead) }}"><img src="{{ $h08Lead['ImageUrl'] ?? '' }}" alt="" width="250" height="190" loading="lazy"></a>
                <div><h2><a href="{{ $h08ArticleUrl($h08Lead) }}">{{ $h08Lead['PostTitle'] }}</a></h2><p>{{ $h08Lead['PostExcerpt'] ?? '' }}</p><time>{{ $h08Lead['OfficialDate'] ?? '' }}</time></div>
            </article>
            <ul class="h08-mega__news">
                @foreach($h08Posts->slice(1, 5) as $h08Post)
                    <li><a href="{{ $h08ArticleUrl($h08Post) }}">{{ $h08Post['PostTitle'] }}</a><time>{{ $h08Post['OfficialDate'] ?? '' }}</time></li>
                @endforeach
            </ul>
        </div>
    @endif
</div>
