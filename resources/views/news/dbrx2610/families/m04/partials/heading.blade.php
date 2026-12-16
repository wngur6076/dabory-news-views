<div class="m04-heading">
    @if(!empty($linked))
        <h2><a href="{{ route('list-webzine', array_merge(['category' => $category ?? 'all'], $query ?? [])) }}">{{ $title }}<i class="m04-heading__arrow" aria-hidden="true">›</i></a></h2>
    @else
        <h2><span>{{ $title }}</span></h2>
        @if(($more ?? true) !== false)
            <a class="m04-heading__more{{ ($more ?? true) === 'plain' ? ' m04-heading__more--plain' : '' }}" href="{{ route('list-webzine', array_merge(['category' => $category ?? 'all'], $query ?? [])) }}" aria-label="{{ $title }} 더보기">more +</a>
        @endif
    @endif
</div>
