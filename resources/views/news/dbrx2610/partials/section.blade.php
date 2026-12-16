@php
    $sections = $publishedSections ?? new \App\Services\NewsPublishedSections();
    $beforeAds = $sections->ads($key, 'before');
    $afterAds = $sections->ads($key, 'after');
    $wrapped = ! empty($beforeAds) || ! empty($afterAds);
    $sectionTag = $tag ?? 'section';
    $sectionOrder = $key === 'article-list' ? 0 : (int) $sections->field($key, 'SortOrder', $order);
@endphp
@if($sections->visible($key))
    @if($wrapped)
        <div class="dbr-news-placement{{ $key === 'article-list' ? ' dbr-news-main-placement' : '' }}" style="order: {{ $sectionOrder }}">
        @include('front.dabory.pro.news.dbrx2610.partials.dable', ['ads' => $beforeAds])
    @endif
    <{{ $sectionTag }} class="{{ $class }}" @if(isset($elementId)) id="{{ $elementId }}" @endif aria-label="{{ $sections->field($key, 'SectionName', $name) }}"
        data-news-section="{{ $key }}" data-news-kind="{{ $kind }}" data-news-order="{{ $order }}" data-news-name="{{ $name }}" data-news-limit="{{ $limit }}"
        @if(isset($settingsType)) data-news-settings="{{ $settingsType }}" @endif
        @if(isset($numberingKind)) data-news-number-kind="{{ $numberingKind }}" @endif
        @if(isset($displayMax)) data-news-display-max="{{ $displayMax }}" @endif
        @if($sections->has($key)) data-section-content-kind="{{ $sections->field($key, 'SectionKind') }}" data-section-number="{{ $sections->field($key, 'PostTaxoNo') }}" data-media-size="{{ $sections->field($key, 'MediaSize') }}" style="order: {{ $sectionOrder }}" @endif>
        @if($sections->has($key) && ! in_array($key, ['header', 'footer', 'hero'], true) && $kind !== 'widget' && $sections->widgetHtml($key) === null && $sections->image($key) !== '')
            <img class="dbr-news-section-image" src="{{ $sections->image($key) }}" alt="{{ $sections->field($key, 'SectionName', $name) }}" loading="lazy">
        @endif
        {{ $slot }}
        @if($sections->has($key) && $sections->field($key, 'Remarks') !== '')
            <p class="dbr-news-section-description{{ in_array($key, ['header', 'footer'], true) ? ' dbr-news-width' : '' }}">{{ $sections->field($key, 'Remarks') }}</p>
        @endif
    </{{ $sectionTag }}>
    @if($wrapped)
        @include('front.dabory.pro.news.dbrx2610.partials.dable', ['ads' => $afterAds])
        </div>
    @endif
@endif
