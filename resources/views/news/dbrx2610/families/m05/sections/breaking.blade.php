@if(! isset($m05SectionKey) || $m05SectionKey === 'breaking')
@php
    $breakingFallback = $publishedSections->configured() ? [] : collect($homeSections['features'] ?? [])->concat($homeSections['topics'] ?? [])->unique('PostSlug')->take(10);
    $breakingPosts = $publishedSections->posts('breaking', $breakingFallback)->values();
@endphp

@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'breaking', 'class' => 'm63-main__breaking', 'tag' => 'section', 'kind' => $publishedSections->field('breaking', 'SectionKind') === 'widget' ? 'widget' : 'news', 'order' => '110', 'name' => '급상승 인기뉴스', 'limit' => '10', 'publishedSections' => $publishedSections ?? null])
    <h2>{{ $publishedSections->field('breaking', 'SectionName', '급상승 인기뉴스') }}</h2>
    @if($publishedSections->field('breaking', 'SectionKind') === 'widget')
        @include('front.dabory.pro.news.dbrx2610.families.m05.partials.widget', ['sectionKey' => 'breaking'])
    @elseif($breakingPosts->isNotEmpty())
    <div class="m63-main__breaking-track" data-m63-breaking data-rotate-ms="3000">
        @foreach($breakingPosts as $post)
            <a href="{{ $newsUrl($post) }}" data-m63-breaking-item="{{ $loop->index }}" @if(! $loop->first) hidden @endif>{{ $post['PostTitle'] }}</a>
        @endforeach
    </div>
    <button type="button" class="m63-main__breaking-toggle" data-m63-breaking-toggle aria-expanded="false" aria-label="{{ $publishedSections->field('breaking', 'SectionName', '급상승 인기뉴스') }} {{ $breakingPosts->count() }}개 펼치기"><span></span></button>
    @endif
@endcomponent
@endif
