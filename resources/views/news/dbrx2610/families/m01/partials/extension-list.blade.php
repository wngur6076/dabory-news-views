@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => $key, 'class' => 'm01-extension-' . $variant . ' ' . $sectionClass, 'kind' => 'news', 'order' => (string) $order, 'name' => $title, 'limit' => (string) $limit, 'publishedSections' => $publishedSections])
    @if($publishedSections->widgetHtml($key) !== null || $publishedSections->field($key, 'SectionKind') === 'widget')
        @include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => $key, 'preferMediaImage' => true, 'showTitle' => false])
    @else
        @if($variant !== 'feed')<h2>{{ $publishedSections->field($key, 'SectionName', $title) }}</h2>@endif
        <div class="m01-extension-list{{ in_array($variant, ['policy', 'brief'], true) ? ' ref-text-list' : '' }}">
            @foreach($publishedSections->posts($key) as $post)
                @if($variant === 'policy')
                    <a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] ?? '' }}</a>
                @else
                    <article>
                        <div class="m01-extension-copy">
                            @if($variant === 'opinion' && !empty($post['Reporter']))<span>{{ $post['Reporter'] }}</span>@endif
                            <h3><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] ?? '' }}</a></h3>
                            @if($variant === 'brief' && !empty($post['Reporter']))<p>{{ $post['Reporter'] }}</p>@endif
                            @if($variant === 'feed')<time>{{ $dateText($post) }}</time>@endif
                        </div>
                        <a class="m01-extension-image" href="{{ $newsUrl($post) }}" tabindex="-1" aria-hidden="true"><img src="{{ $imageUrl($post) }}" alt="" loading="lazy"></a>
                    </article>
                @endif
            @endforeach
        </div>
    @endif
@endcomponent
