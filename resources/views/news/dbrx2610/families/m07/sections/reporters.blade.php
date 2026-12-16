@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'reporters', 'class' => 'm07-reporters', 'tag' => 'section', 'kind' => 'news', 'order' => '420', 'name' => '오피니언', 'limit' => '3', 'publishedSections' => $publishedSections])
        <h2 class="m07-heading">{{ $publishedSections->field('reporters', 'SectionName', '오피니언') }}</h2>
        @if($publishedSections->widgetHtml('reporters') !== null)
            {!! $publishedSections->widgetHtml('reporters') !!}
        @else
        <div>
            @foreach($publishedSections->posts('reporters', $homeSections['interviews']->take(3)) as $post)
                <article><div><strong>{{ $post['Reporter'] ?? '' }}</strong><h3><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a></h3><p>{{ $post['PostExcerpt'] ?? '' }}</p><small>{{ !is_numeric($post['Category'] ?? '') ? ($post['Category'] ?? '') : '' }}</small></div><img src="{{ $imageUrl($post) }}" alt="" width="60" height="60" loading="lazy"></article>
            @endforeach
        </div>
        @endif
    @endcomponent
