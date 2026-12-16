@if(! isset($m05SectionKey) || $m05SectionKey === 'editor-picks')
@php
    $editorsFallback = $publishedSections->configured() ? [] : collect($homeSections['features'] ?? [])->concat($homeSections['feed'] ?? [])->unique('PostSlug')->take(6);
    $editorPosts = $publishedSections->posts('editor-picks', $editorsFallback);
@endphp

@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'editor-picks', 'class' => 'm63-main__editors', 'tag' => 'section', 'kind' => $publishedSections->field('editor-picks', 'SectionKind') === 'widget' ? 'widget' : 'news', 'order' => '200', 'name' => 'RECOMMENDED NEWS | 추천뉴스', 'limit' => '6', 'publishedSections' => $publishedSections ?? null])
    <header class="m63-main__section-intro">
        <h2>RECOMMENDED NEWS <span class="ref05-heading-divider">|</span> 추천뉴스</h2>
        @if(! $publishedSections->configured())<p>에디터가 엄선한 기사입니다.</p>@endif
        <a href="{{ route('list-webzine', ['category' => 'all']) }}">전체보기 <span aria-hidden="true">→</span></a>
    </header>
    @if($publishedSections->field('editor-picks', 'SectionKind') === 'widget')
        @include('front.dabory.pro.news.dbrx2610.families.m05.partials.widget', ['sectionKey' => 'editor-picks'])
    @else
    <div class="m63-main__editor-grid">
        @foreach($editorPosts as $post)
            <article>
                <a class="m63-main__editor-image" href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="{{ $post['PostTitle'] }}"><span class="ref05-card-tag">{{ $post['Category'] ?? '뉴스' }}</span></a>
                <h3><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a></h3><p>{{ $post['PostExcerpt'] ?? '' }}</p>
            </article>
        @endforeach
    </div>
    @endif
@endcomponent
@endif

@if(! isset($m05SectionKey) || $m05SectionKey === 'banner-strip')
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'banner-strip', 'class' => 'm63-main__banner-strip', 'tag' => 'section', 'kind' => 'widget', 'order' => '210', 'name' => '가로 배너 모음', 'limit' => '4', 'publishedSections' => $publishedSections ?? null])
    @include('front.dabory.pro.news.dbrx2610.families.m05.partials.widget', ['sectionKey' => 'banner-strip'])
@endcomponent
@endif
