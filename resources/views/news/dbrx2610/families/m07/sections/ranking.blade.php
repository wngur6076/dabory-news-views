@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'ranking', 'class' => 'm07-ranking', 'tag' => 'section', 'kind' => 'news', 'order' => '410', 'name' => '랭킹뉴스', 'limit' => '25', 'publishedSections' => $publishedSections])
        @php
            $rankingPosts = $publishedSections->allPosts('ranking', $homeSections['topics']->concat($m07Pool)->unique('PostSlug')->take(25))->values();
            $rankingLimit = $publishedSections->has('ranking') ? max(1, min(100, (int) $publishedSections->field('ranking', 'DisplayCount', 1))) : 5;
            $rankingCategories = $rankingPosts->pluck('Category')->filter()->unique();
        @endphp
        <div data-m07-filter data-m07-limit="{{ $rankingLimit }}">
            <h2 class="m07-heading">{{ $publishedSections->field('ranking', 'SectionName', '랭킹뉴스') }}</h2>
            @if($rankingCategories->count() > 1)
                <div class="m07-filters" role="group" aria-label="{{ $publishedSections->field('ranking', 'SectionName', '랭킹뉴스') }}">
                    <button type="button" data-m07-category="" aria-pressed="true">종합</button>
                    @foreach($rankingCategories as $category)<button type="button" data-m07-category="{{ $category }}" aria-pressed="false">{{ $category }}</button>@endforeach
                </div>
            @endif
            @if($publishedSections->widgetHtml('ranking') !== null)
                {!! $publishedSections->widgetHtml('ranking') !!}
            @else
            <ol aria-live="polite">
                @foreach($rankingPosts as $post)
                    <li data-m07-card="{{ $post['Category'] ?? '' }}" @if($loop->index >= $rankingLimit) hidden @endif><a href="{{ $newsUrl($post) }}"><span class="m07-ranking__number">{{ $loop->iteration }}</span><h3>{{ $post['PostTitle'] }}</h3><img src="{{ $imageUrl($post) }}" alt="" width="70" height="55" loading="lazy"></a></li>
                @endforeach
            </ol>
            @endif
        </div>
    @endcomponent
