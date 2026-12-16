@php
    $m07Banner = in_array($sectionKey, ['middle-ad', 'side-ad', 'square-ad', 'wide-ad', 'bottom-ad', 'bottom-right-ad'], true);
    $m07StaticBanner = in_array($sectionKey, ['middle-ad', 'wide-ad', 'bottom-ad', 'bottom-right-ad'], true);
    $m07BannerRows = $publishedSections->posts($sectionKey)->filter(function ($row) {
        return !empty($row['ImageUrl']);
    })->values();
@endphp
@if($m07Banner && $m07BannerRows->isNotEmpty())
    @if($m07StaticBanner)
    <div class="m07-banner-stack">
        @foreach($m07BannerRows as $row)
            <div class="m07-banner-entry">
                @if(!empty($row['Url']))<a href="{{ $row['Url'] }}">@endif
                <img src="{{ $row['ImageUrl'] }}" alt="{{ $row['PostTitle'] ?? '' }}" loading="lazy">
                @if(!empty($row['Url']))</a>@endif
            </div>
        @endforeach
    </div>
    @else
    <div class="m07-banner" data-m07-carousel data-m07-interval="4000" data-m07-fade="false" data-m07-hover-pause="false" role="region" aria-roledescription="carousel" aria-label="{{ $publishedSections->field($sectionKey, 'SectionName', '배너') }}">
        <div class="m07-carousel-viewport">
            @foreach($m07BannerRows as $row)
                <div class="m07-slide" @if(!$loop->first) hidden @endif>
                    @if(!empty($row['Url']))<a href="{{ $row['Url'] }}">@endif
                    <img src="{{ $row['ImageUrl'] }}" alt="{{ $row['PostTitle'] ?? '' }}" loading="lazy">
                    @if(!empty($row['Url']))</a>@endif
                </div>
            @endforeach
        </div>
        <div class="m07-carousel-controls" hidden>
            <button type="button" data-m07-prev aria-label="이전 배너">‹</button>
            <button type="button" data-m07-pause aria-pressed="false" aria-label="자동 전환 일시정지">Ⅱ</button>
            <button type="button" data-m07-next aria-label="다음 배너">›</button>
        </div>
        @if($m07BannerRows->count() > 1)
            <div class="m07-banner-dots" aria-label="배너 선택">
                @foreach($m07BannerRows as $row)
                    <button type="button" data-m07-slide-to="{{ $loop->index }}" aria-label="{{ $loop->iteration }}번 배너" aria-pressed="{{ $loop->first ? 'true' : 'false' }}"></button>
                @endforeach
            </div>
        @endif
    </div>
    @endif
@else
    @include('front.dabory.pro.news.dbrx2610.partials.widget', ['preferMediaImage' => $m07Banner, 'showTitle' => !$m07Banner])
@endif
