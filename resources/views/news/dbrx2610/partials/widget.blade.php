@php
    $widgetHtml = $publishedSections->widgetHtml($sectionKey);
    $widgetPosts = $publishedSections->posts($sectionKey);
    $widgetRows = $widgetPosts->filter(function ($post) use ($widgetHtml) {
        return ! empty($post['WidgetRow']) && ($widgetHtml === null || ! empty($post['ImageUrl']));
    });
@endphp
@if($widgetHtml !== null && (trim($widgetHtml) !== '' || $widgetRows->isEmpty()) && !(($preferMediaImage ?? false) && $widgetRows->contains(function ($post) { return !empty($post['ImageUrl']); })))
    {!! $widgetHtml !!}
@else
@php
    $widgetImage = $publishedSections->image($sectionKey, $fallbackImage ?? '');
    $renderPosts = $widgetRows->isNotEmpty() ? $widgetRows : $widgetPosts;
    $showWidgetTitle = $showTitle ?? true;
@endphp
@if($widgetRows->isEmpty() && $widgetImage !== '')
    <img src="{{ $widgetImage }}" alt="{{ $publishedSections->field($sectionKey, 'SectionName', '') }}" loading="{{ !empty($eagerLoad) ? 'eager' : 'lazy' }}">
@endif
@foreach($renderPosts as $widgetPost)
    @if(($widgetPost['Url'] ?? '') !== '')<a href="{{ $widgetPost['Url'] }}">@endif
        @if($widgetPost['ImageUrl'] !== '')<img src="{{ $widgetPost['ImageUrl'] }}" alt="" loading="{{ !empty($eagerLoad) ? 'eager' : 'lazy' }}">@endif
        @if($showWidgetTitle && ($widgetPost['PostTitle'] ?? '') !== '')<span>{{ $widgetPost['PostTitle'] }}</span>@endif
    @if(($widgetPost['Url'] ?? '') !== '')</a>@endif
@endforeach
@endif
