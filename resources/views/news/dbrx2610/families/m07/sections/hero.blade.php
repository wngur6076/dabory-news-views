@php($leadPosts = $publishedSections->posts('hero', $homeSections['hero']->concat($m07Pool)->unique('PostSlug')->take(4)))
@component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'hero', 'class' => 'm07-hero', 'tag' => 'section', 'kind' => 'news', 'order' => '100', 'name' => '메인 헤드라인', 'limit' => '4', 'publishedSections' => $publishedSections])
    @if($publishedSections->image('hero') !== '' && $publishedSections->widgetHtml('hero') === null)
        <img class="dbr-news-section-image" src="{{ $publishedSections->image('hero') }}" alt="{{ $publishedSections->field('hero', 'SectionName', '메인 헤드라인') }}" loading="lazy">
    @endif
    @if($publishedSections->widgetHtml('hero') !== null)
        {!! $publishedSections->widgetHtml('hero') !!}
    @else
    <div class="m07-hero__carousel" data-m07-carousel data-m07-interval="4000" role="region" aria-roledescription="carousel" aria-label="{{ $publishedSections->field('hero', 'SectionName', '메인 헤드라인') }}">
        <div class="m07-carousel-viewport">
        @foreach($leadPosts as $leadPost)
            <div class="m07-slide" @if(!$loop->first) hidden @endif>
                <div class="m07-hero__body">
                    <a class="m07-hero__image" href="{{ $newsUrl($leadPost) }}"><img src="{{ $imageUrl($leadPost) }}" alt="" width="790" height="370" @if($loop->first) fetchpriority="high" @else loading="lazy" @endif></a>
                    <div class="m07-hero__copy">
                        <h1><a href="{{ $newsUrl($leadPost) }}">{{ $leadPost['PostTitle'] }}</a></h1>
                        <p>{{ $leadPost['PostExcerpt'] ?? '' }}</p>
                        @include('front.dabory.pro.news.dbrx2610.families.m07.partials.meta', ['post' => $leadPost])
                        @if($leadPosts->count() > 1)
                            <ul>
                                @foreach($leadPosts as $post)
                                    @if($loop->index !== $loop->parent->index)
                                        <li><a href="{{ $newsUrl($post) }}">{{ $post['PostTitle'] }}</a></li>
                                    @endif
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
        </div>
        <div class="m07-carousel-controls" hidden>
            <button type="button" data-m07-prev aria-label="이전 뉴스">
				<svg class="icon-chevron-left" viewBox="0 0 24 24" xmlns="http://w3.org">
					<polyline points="15 18 9 12 15 6"></polyline>
				</svg>
			</button>
            <button type="button" data-m07-pause aria-pressed="false" aria-label="자동 전환 일시정지">Ⅱ</button>
            <button type="button" data-m07-next aria-label="다음 뉴스">
				<svg class="icon-chevron-left" viewBox="0 0 24 24" xmlns="http://w3.org">
					<polyline points="9 18 15 12 9 6"></polyline>
				</svg>
			</button>
        </div>
    </div>
    @endif
@endcomponent
