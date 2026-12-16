@php
    $h08Ranking = array_slice($newsThemeService->contentConfig('SearchRanking'), 0, 10);
@endphp
@if(count($h08Ranking))
<details class="h08-ranking" data-source="configured-preview-keywords">
    <summary aria-label="인기검색어 목록"><span class="h08-ranking__number">1</span><span>{{ $h08Ranking[0]['keyword'] }}</span><span class="h08-ranking__change {{ $h08Ranking[0]['change'] < 0 ? 'is-down' : '' }}">{{ $h08Ranking[0]['change'] < 0 ? '↓' : '↑' }} {{ abs($h08Ranking[0]['change']) }}</span></summary>
    <div class="h08-ranking__panel">
        <h2>실시간 인기검색어</h2>
        <ol>
        @foreach($h08Ranking as $entry)
            <li><a href="{{ url('/list-webzine') }}?{{ http_build_query(['category' => 'all', 'keyword' => $entry['keyword']]) }}"><span class="h08-ranking__number">{{ $loop->iteration }}</span><span>{{ $entry['keyword'] }}</span><span class="h08-ranking__change {{ $entry['change'] < 0 ? 'is-down' : '' }}">@if(!empty($entry['new']))<b>NEW</b>@else{{ $entry['change'] < 0 ? '↓' : '↑' }} {{ abs($entry['change']) }}@endif</span></a></li>
        @endforeach
        </ol>
    </div>
</details>
@endif
