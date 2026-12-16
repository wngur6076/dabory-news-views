@php($posts = $publishedSections->posts('editor-picks', $m04Fallback('headlines', 5))->values())
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'editor-picks', 'class' => 'm04-ranking', 'kind' => 'news', 'order' => 200, 'name' => 'NEWS TOP 5', 'limit' => 5, 'publishedSections' => $publishedSections])
    <h2>@if($publishedSections->has('editor-picks')){{ $publishedSections->field('editor-picks', 'SectionName', 'NEWS TOP 5') }}@else NEWS <span>TOP 5</span>@endif</h2>
    <ol>
        @foreach($posts as $post)
            <li>
                <a href="{{ $newsUrl($post) }}">
                    <img src="{{ $imageUrl($post) }}" alt="" loading="lazy">
                    <strong><em>{{ $loop->iteration }}</em><span>{{ $post['PostTitle'] ?? '' }}</span></strong>
                </a>
            </li>
        @endforeach
    </ol>
@endcomponent
