@php
    $popularKey = $m08Key('most-viewed');
    $popularPosts = $publishedSections->posts($popularKey)->values();
@endphp
@if($popularPosts->isNotEmpty())
    <section class="m08-section m08-popular" aria-label="{{ $publishedSections->field($popularKey, 'SectionName', '주요뉴스') }}">
        <header class="m08-section-heading"><h2>{{ $publishedSections->field($popularKey, 'SectionName', $m08SectionNames['most-viewed']) }}</h2><a href="{{ route('list-webzine', ['category' => 'all']) }}">더보기</a></header>
        <ol>
            @foreach($popularPosts as $post)
                <li><span aria-hidden="true">{{ $loop->iteration }}</span><div><h3><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a></h3><p>{{ $post['PostExcerpt'] ?? '' }}</p>@if(!empty($post['OfficialDate']))<time>{{ $dateText($post) }}</time>@endif</div></li>
            @endforeach
        </ol>
    </section>
@elseif(!empty($newsLayoutCatalog))
    <div class="m08-popular m08-editor-mirror"><strong>{{ $m08SectionNames['most-viewed'] }}</strong><p>상단 주요뉴스에 등록한 콘텐츠가 이 위치에도 표시됩니다.</p></div>
@endif
