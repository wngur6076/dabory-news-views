@foreach($ads as $ad)
    <div class="dbr-news-dable" data-news-ad="{{ $ad['SectionKey'] }}" data-news-anchor="{{ $ad['AnchorSectionKey'] }}" data-news-placement="{{ $ad['Placement'] }}"
        style="min-height: {{ max(0, min(800, (int) ($ad['PreviewHeight'] ?? 0))) }}px">
        <div id="dablewidget_{{ $ad['DableWidgetId'] }}" data-widget_id="{{ $ad['DableWidgetId'] }}" data-dable-service="{{ $ad['DableServiceName'] }}"></div>
    </div>
@endforeach
