@php
    $editorsFallback = collect($homeSections['features'] ?? [])->concat($homeSections['feed'] ?? [])->unique('PostSlug')->take(6);
    $editorPosts = $publishedSections->posts('editor-picks', $editorsFallback)->take(6);
@endphp

@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'editor-picks', 'class' => 'm63-main__editors', 'tag' => 'section', 'kind' => 'news', 'order' => '200', 'name' => '에디터가 직접 고른 뉴스', 'limit' => '6', 'publishedSections' => $publishedSections ?? null])
    <header class="m63-main__section-intro">
        <h2>{{ $publishedSections->field('editor-picks', 'SectionName', '에디터가 직접 고른 뉴스') }}</h2>
        <p>에디터가 엄선한 기사입니다.</p>
        <a href="{{ route('list-webzine', ['category' => 'all']) }}">바로가기 <span aria-hidden="true">→</span></a>
    </header>
    <div class="m63-main__editor-grid">
        @foreach($editorPosts as $post)
            <article>
                <a class="m63-main__editor-image" href="{{ $newsUrl($post) }}"><img src="{{ $imageUrl($post) }}" alt="{{ $post['PostTitle'] }}"></a>
                <h3><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a></h3>
            </article>
        @endforeach
    </div>
@endcomponent

@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'banner-strip', 'class' => 'm63-main__banner-strip', 'tag' => 'section', 'kind' => 'widget', 'order' => '210', 'name' => '가로 배너 모음', 'limit' => '4', 'publishedSections' => $publishedSections ?? null])
    @include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => 'banner-strip'])
@endcomponent
