@php
    $fallbackHero = $hero ?? collect($homeSections['hero'] ?? [])->first() ?? collect($homeSections['headlines'] ?? [])->first();
    $heroPosts = $publishedSections->posts('hero', $fallbackHero ? [$fallbackHero] : []);
@endphp
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'hero', 'class' => 'm03-hero', 'kind' => 'news', 'order' => '100', 'name' => '메인 헤드라인', 'limit' => '1', 'publishedSections' => $publishedSections])
    @if($heroPosts->isNotEmpty())
        @php($heroPost = $heroPosts->first())
        <a class="m03-hero-link" href="{{ $newsUrl($heroPost) }}">
            <img class="m03-hero-image" src="{{ $imageUrl($heroPost) }}" alt="" fetchpriority="high" decoding="async">
            @if(! empty($heroPost['Category']))<span class="m03-kicker">{{ $heroPost['Category'] }}</span>@endif
            <div class="m03-hero-copy">
                <h1>{{ $heroPost['PostTitle'] ?? '' }}</h1>
                @if(! empty($heroPost['PostExcerpt']))<p>{{ Str::limit($heroPost['PostExcerpt'], 140) }}</p>@endif
            </div>
        </a>
        @if($heroPosts->count() > 1)
            <div class="m03-headlines m03-card-grid">
                @foreach($heroPosts->skip(1) as $post)
                    @include('front.dabory.pro.news.dbrx2610.families.m03.partials.card', ['cardPost' => $post, 'showExcerpt' => false, 'videoCard' => false])
                @endforeach
            </div>
        @endif
    @endif
@endcomponent
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'headline-strip', 'class' => 'm03-headlines m03-card-grid', 'kind' => 'news', 'order' => '110', 'name' => '주요뉴스', 'limit' => '3', 'publishedSections' => $publishedSections])
    @foreach($publishedSections->posts('headline-strip', collect($homeSections['headlines'] ?? [])->concat($homeSections['feed'] ?? [])->unique('PostSlug')->take(3)) as $post)
        @include('front.dabory.pro.news.dbrx2610.families.m03.partials.card', ['cardPost' => $post, 'showExcerpt' => false, 'videoCard' => false])
    @endforeach
@endcomponent
