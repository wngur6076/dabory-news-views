@if($count > 1)
    <div class="m04-slider__controls">
		<span><b data-m04-current>1</b> / {{ $count }}</span>
        <button type="button" data-m04-prev aria-label="이전 {{ $label }}">
			<svg class="icon-chevron" viewBox="0 0 24 24" fill="none" xmlns="http://w3.org">
				<path d="M15 18L9 12L15 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
			</svg>
		</button>
        <button type="button" data-m04-next aria-label="다음 {{ $label }}">
			<svg class="icon-chevron" viewBox="0 0 24 24" fill="none" xmlns="http://w3.org">
				<path d="M9 18L15 12L9 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
			</svg>
		</button>        
        <button type="button" data-m04-pause aria-label="{{ $label }} 자동 넘김 일시정지" aria-pressed="false">Ⅱ</button>
    </div>
@endif
