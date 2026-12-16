@php
    $detailBodyMode = $detailBodyMode ?? 'all';
    $shareIconPath = '/themes/' . env('DBR_THEME', '') . '/pro/resources/assets/' . ($newsThemeService->themeDefaults()['SampleAssetDirectory'] ?? '') . '/news/';
@endphp
@if($detailBodyMode !== 'content')
<div class="b01-detail__meta">
    <strong>{{ $postReporter }}</strong>
    <span>입력 {{ $post['C7'] }}</span>
    <span>댓글 {{ $comments->total() }}</span>
    <button type="button" class="dbr-news-google-news">
						<svg  viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
							<mask id="mask0_38_129" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0" width="20" height="20">
								<path d="M20 0H0V20H20V0Z" fill="white"/>
							</mask>
							<g mask="url(#mask0_38_129)">
								<path d="M19.6 10.2273C19.6 9.51822 19.5364 8.83642 19.4182 8.18182H10V12.05H15.3818C15.15 13.3 14.4455 14.3591 13.3864 15.0682V17.5773H16.6182C18.5091 15.8364 19.6 13.2727 19.6 10.2273Z" fill="#4285F4"/>
								<path d="M10 20C12.7 20 14.9636 19.1045 16.6181 17.5773L13.3863 15.0682C12.4909 15.6682 11.3454 16.0227 10 16.0227C7.3954 16.0227 5.1909 14.2636 4.4045 11.9H1.0636V14.4909C2.7091 17.7591 6.0909 20 10 20Z" fill="#34A853"/>
								<path d="M4.4045 11.9C4.2045 11.3 4.0909 10.6591 4.0909 9.99999C4.0909 9.34089 4.2045 8.69999 4.4045 8.09999V5.50909H1.0636C0.3864 6.85909 0 8.38639 0 9.99999C0 11.6136 0.3864 13.1409 1.0636 14.4909L4.4045 11.9Z" fill="#FBBC04"/>
								<path d="M10 3.9773C11.4681 3.9773 12.7863 4.4818 13.8227 5.4727L16.6909 2.6045C14.9591 0.9909 12.6954 0 10 0C6.0909 0 2.7091 2.2409 1.0636 5.5091L4.4045 8.1C5.1909 5.7364 7.3954 3.9773 10 3.9773Z" fill="#E94235"/>
							</g>
						</svg>
                        구글 선호 출처 추가 ↗</button>
	<div class="dbr-news-share-rail"  aria-label="기사 도구">
		<button type="button" class="dbr-news-share-button" aria-label="기사 공유" data-tooltip="공유" aria-haspopup="dialog" aria-controls="dbr-news-share-dialog">
			<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none">
			  <path stroke="#121212" stroke-linecap="round" stroke-linejoin="round" d="M17.326 10.506c.204-.174.305-.261.343-.365a.42.42 0 0 0 0-.282c-.038-.104-.14-.19-.343-.365l-7.059-6.05c-.35-.3-.525-.45-.673-.455a.42.42 0 0 0-.334.154c-.093.115-.093.345-.093.806v3.58a8.055 8.055 0 0 0-6.667 7.93v.51a9.5 9.5 0 0 1 6.667-3.41v3.492c0 .46 0 .691.093.806.082.1.205.157.334.154.148-.004.323-.154.673-.454z" />
			</svg>
		</button>
		<button type="button" class="dbr-news-fontsize-button" aria-label="글자 크기 조절" data-tooltip="글자 크기" aria-haspopup="dialog" aria-controls="dbr-news-font-dialog">
			<svg xmlns="http://www.w3.org/2000/svg" width="14" height="15" fill="none">
				<path fill="#000" d="M9.712 0h1.328v14.464H9.712zm.976 5.872h2.656v1.104h-2.656zm-4.672-4.32h1.296q0 2.064-.672 3.952-.672 1.872-2.112 3.472-1.44 1.584-3.792 2.752L0 10.704q2.016-1.008 3.344-2.352 1.344-1.36 2-3.008.672-1.665.672-3.584zm-5.344 0h6.016v1.104H.672z" />
			</svg>
		</button>
		<button type="button" class="dbr-news-print-button" aria-label="프린트" data-tooltip="프린트" onclick="window.print()">			
			<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none">
				<path stroke="#121212" stroke-linecap="round" stroke-linejoin="round" d="M15 5.833v-1.5c0-.933 0-1.4-.182-1.756a1.67 1.67 0 0 0-.728-.729c-.357-.181-.823-.181-1.757-.181H7.667c-.934 0-1.4 0-1.757.181-.314.16-.569.415-.728.729C5 2.933 5 3.4 5 4.333v1.5M5 15c-.775 0-1.162 0-1.48-.085a2.5 2.5 0 0 1-1.768-1.768c-.085-.318-.085-.705-.085-1.48V9.833c0-1.4 0-2.1.272-2.635a2.5 2.5 0 0 1 1.093-1.092c.534-.273 1.235-.273 2.635-.273h8.666c1.4 0 2.1 0 2.635.273a2.5 2.5 0 0 1 1.093 1.092c.272.535.272 1.235.272 2.635v1.834c0 .775 0 1.162-.085 1.48a2.5 2.5 0 0 1-1.768 1.768C16.163 15 15.775 15 15 15m-2.5-6.25H15m-7.333 9.583h4.666c.934 0 1.4 0 1.757-.181.314-.16.569-.415.728-.729.182-.356.182-.823.182-1.756v-1.334c0-.933 0-1.4-.182-1.756a1.67 1.67 0 0 0-.728-.729c-.357-.181-.823-.181-1.757-.181H7.667c-.934 0-1.4 0-1.757.181-.314.16-.569.415-.728.729C5 12.933 5 13.4 5 14.333v1.334c0 .933 0 1.4.182 1.756.16.314.414.569.728.729.357.181.823.181 1.757.181" />
			</svg>
		</button>
	</div>
</div>

<div class="dbr-news-tool-overlay" id="dbr-news-share-dialog" role="dialog" aria-modal="true" aria-labelledby="dbr-news-share-title" hidden>
    <div class="dbr-news-tool-dialog dbr-news-share-dialog">
        <button type="button" class="dbr-news-tool-close" aria-label="공유 창 닫기">×</button>
        <h2 id="dbr-news-share-title" class="dbr-news-sr-only">기사 공유</h2>
        <div class="dbr-news-share-options">
            <button type="button" data-share="kakao">
				<span class="kakao" aria-hidden="true">
					<img src="{{ msset($shareIconPath . 'icon_share_kakaotalk_1.webp') }}" alt="카카오톡">
				</span>
				<small>카카오톡</small>
			</button>
            <button type="button" data-share="facebook">
				<span class="facebook">
					<img src="{{ msset($shareIconPath . 'icon_share_facebook_1.webp') }}" alt="페이스북">
				</span>
				<small>페이스북</small>
			</button>
            <button type="button" data-share="x">
				<span class="x">
					<img src="{{ msset($shareIconPath . 'icon_twitter_cir_x_1.webp') }}" alt="엑스">
				</span>
				<small>엑스</small>
			</button>
            <button type="button" data-share="copy">
				<span class="copy" aria-hidden="true">
					<img src="{{ msset($shareIconPath . 'icon_share_url_1.webp') }}" alt="URL복사">
				</span><small>URL복사</small>
			</button>
            <button type="button" data-share="naver">
				<span class="naver">
					<img src="{{ msset($shareIconPath . 'icon_share_naver_1.webp') }}" alt="네이버">
				</span>
				<small>네이버</small>
			</button>
            <button type="button" data-share="band">
				<span class="band" aria-hidden="true">
					<img src="{{ msset($shareIconPath . 'icon_share_band_1.webp') }}" alt="밴드">
				</span>
				<small>밴드</small>
			</button>
            <button type="button" data-share="email"><span class="email">✉</span><small>메일</small></button>
        </div>
        <p class="dbr-news-share-status" aria-live="polite"></p>
    </div>
</div>

<div class="dbr-news-tool-overlay" id="dbr-news-font-dialog" role="dialog" aria-modal="true" aria-labelledby="dbr-news-font-title" hidden>
    <div class="dbr-news-tool-dialog dbr-news-font-dialog">
        <button type="button" class="dbr-news-tool-close" aria-label="글자 크기 창 닫기">×</button>
        <div class="dbr-news-range-control">
            <label id="dbr-news-font-title" for="dbr-news-font-range">글자크기</label>
            <input id="dbr-news-font-range" type="range" min="1" max="5" value="3" step="1" aria-label="글자 크기 3단계">
            <div class="dbr-news-range-labels" aria-hidden="true"><span>1단계</span><span>2단계</span><span>3단계</span><span>4단계</span><span>5단계</span></div>
        </div>
        <div class="dbr-news-range-control">
            <label id="dbr-news-line-title" for="dbr-news-line-range">글자행간</label>
            <input id="dbr-news-line-range" type="range" min="1" max="3" value="2" step="1" aria-label="글자 행간 2단계">
            <div class="dbr-news-range-labels" aria-hidden="true"><span>1단계</span><span>2단계</span><span>3단계</span></div>
        </div>
    </div>
</div>
@endif

@if($detailBodyMode !== 'tools')
<div class="dbr-news-article-content" id="dbr-news-article-content">
    @include('front.dabory.pro.news.dbrx2610.partials.article-content')
</div>

@if(! empty($relatedPosts))
    <section class="dbr-news-related-news">
        <h2>관련기사</h2>
        <ul>
            @foreach($relatedPosts as $sectionPost)
                <li><a href="{{ $newsUrl($sectionPost) }}">{{ $decodeText($sectionPost['PostTitle'] ?? '') }}</a></li>
            @endforeach
        </ul>
    </section>
@endif

<section class="dbr-news-writer-box">
    @if($newsUi['WriterImage'] !== '')
        <img src="{{ $newsThemeService->imageUrl($newsUi['WriterImage']) }}" alt="">
    @endif
    <div><strong>{{ $postReporter }}</strong><span>{{ $newsUi['PublicationName'] }}</span></div>
    <a href="{{ route('list-webzine', ['category' => 'all']) }}">다른기사 보기</a>
</section>
@if($newsUi['CopyrightNotice'] !== '')
    <p class="dbr-news-copyright">{{ str_replace('{PublicationName}', $newsUi['PublicationName'], $newsUi['CopyrightNotice']) }}</p>
@endif

<!-- 태크 -->
<div class="tag" style="display:none;">
	@foreach ($post['Tags'] as $tag)
		<a href="#">#{{ ltrim($decodeText($tag), '#') }}</a>
	@endforeach
</div>	

<!-- 기사공감 -->
<div class="empathy"style="display:none;">
	<button type="button" class="btn_like">
		<span class="emoji emoji_like">
			<svg width="146" height="119" viewBox="0 0 146 119" fill="none" stroke="currentColor" stroke-width="6" stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg">
			  <path d="M109.12 42.87C106.28 32.39 100.34 23.01 92.09 15.95C83.84 8.9 73.65 4.49 62.85 3.32C52.06 2.14 41.16 4.25 31.58 9.36C22 14.47 14.18 22.35 9.15 31.97C4.12 41.59 2.1 52.51 3.37 63.29C4.63 74.08 9.12 84.23 16.24 92.42C23.37 100.62 32.79 106.48 43.3 109.23C53.8 111.99 64.89 111.51 75.12 107.87"/>
			  <path d="M23.12 45.87C29.12 39.2 35.12 39.2 41.12 45.87"/>
			  <path d="M67.12 45.87C73.12 39.2 79.12 39.2 85.12 45.87"/>
			  <path d="M41.12 61.87H67.12C67.12 72.53 62.79 77.87 54.12 77.87C45.45 77.87 41.12 72.53 41.12 61.87Z" fill="white"/>
			  <path d="M98.21 74.96C95.78 68.41 97.08 58.32 103.15 55.04C106.03 53.47 111.93 52.8 116.03 57.5C117.24 61.33 116.02 62.67 114.81 65.4C112.74 70.06 118.36 72.78 120.18 74.96C125.35 81.18 126.26 89.53 123.84 99.36C121.41 108.1 117.56 115.32 106.03 115.87H89.7C81.18 114.69 79.39 112.59 79.39 108.22C79.39 105.49 80 105.03 81.82 103.93C76.79 102.51 76.99 94.98 81.82 94.98C81.82 94.98 73.81 89.02 83.03 86.03C79.08 83.45 80.58 79.23 81.82 77.41C84.24 75.77 83.6 74.96 89.7 74.96H98.21Z"/>
			  <path d="M125.12 35.87L133.12 27.87" stroke-width="5"/>
			  <path d="M131.12 49.87H143.12" stroke-width="5"/>
			</svg>
		</span>
		<span class="label">좋아요</span>
		<strong class="count">0,000</strong>
	</button>
	<button type="button" class="btn_hate">
		<span class="emoji emoji_hate">
			<svg width="144" height="120" viewBox="0 0 144 120" fill="none" stroke="currentColor" stroke-width="6" stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg">
			  <path d="M75.96 107.56C64.76 111.76 52.48 112.12 41.05 108.59C29.62 105.06 19.69 97.83 12.82 88.05C5.94 78.26 2.51 66.47 3.06 54.52C3.61 42.57 8.11 31.14 15.86 22.03C23.6 12.91 34.16 6.63 45.86 4.16C57.56 1.69 69.75 3.18 80.52 8.39C91.29 13.6 100.02 22.24 105.35 32.95C108.71 39.71 110.6 47.06 110.94 54.52"/>
			  <path d="M27.96 41.56L45.96 47.56"/>
			  <circle cx="36.96" cy="50.56" r="4.5" fill="currentColor" stroke="none"/>
			  <path d="M81.96 41.56L63.96 47.56"/>
			  <circle cx="72.96" cy="50.56" r="4.5" fill="currentColor" stroke="none"/>
			  <path d="M43.96 73.56C51.29 66.9 58.62 66.9 65.96 73.56"/>
			  <path d="M122.96 35.56L131.96 27.56" stroke-width="5"/>
			  <path d="M128.96 49.56H140.96" stroke-width="5"/>
			  <path d="M110.87 95.47C113.29 102.02 111.99 112.11 105.93 115.39C103.05 116.96 97.14 117.63 93.05 112.93C91.84 109.1 93.06 107.76 94.27 105.03C96.34 100.37 90.72 97.65 88.9 95.47C83.72 89.25 82.81 80.9 85.24 71.07C87.66 62.33 91.52 55.11 103.05 54.56H119.38C127.9 55.74 129.69 57.84 129.69 62.21C129.69 64.94 129.08 65.4 127.26 66.5C132.29 67.92 132.09 75.45 127.26 75.45C127.26 75.45 135.26 81.41 126.05 84.4C129.99 86.98 128.5 91.2 127.26 93.02C124.83 94.66 125.48 95.47 119.38 95.47H110.87Z"/>
			</svg>
		</span>
		<span class="label">싫어요</span>
		<strong class="count">0,000</strong>
	</button>
	<button type="button" class="btn_want">
		<span class="emoji emoji_want">
			<svg width="143" height="130" viewBox="0 0 143 130" fill="none" stroke="currentColor" stroke-width="6" stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg">
			  <path d="M109.8 68.32C112.29 56.69 110.88 44.56 105.77 33.81C100.66 23.07 92.15 14.31 81.55 8.9C70.96 3.5 58.87 1.74 47.17 3.9C35.48 6.07 24.82 12.03 16.86 20.88C8.9 29.72 4.09 40.94 3.16 52.8C2.24 64.66 5.26 76.5 11.75 86.47C18.24 96.43 27.84 103.98 39.06 107.93C50.28 111.89 62.49 112.02 73.8 108.32"/>
			  <circle cx="41.8" cy="48.32" r="5" fill="currentColor" stroke="none"/>
			  <circle cx="75.8" cy="48.32" r="5" fill="currentColor" stroke="none"/>
			  <path d="M51.8 64.32C56.47 68.99 61.13 68.99 65.8 64.32"/>
			  <path d="M114.59 72.4L80.77 68.84C78.03 68.55 75.57 70.55 75.28 73.29L70.68 117.05C70.39 119.8 72.38 122.26 75.13 122.55L108.94 126.1C111.69 126.39 114.15 124.4 114.44 121.65L119.04 77.89C119.33 75.15 117.33 72.69 114.59 72.4Z" fill="white"/>
			  <path d="M84.28 83.29L108.15 85.8" stroke-width="4.5"/>
			  <path d="M83.24 93.23L107.11 95.74" stroke-width="4.5"/>
			  <path d="M82.19 103.18L106.06 105.69" stroke-width="4.5"/>
			  <path d="M81.15 113.13L97.06 114.8" stroke-width="4.5"/>
			  <path d="M120.16 91.09L118.18 90.88C115.7 90.62 113.49 92.41 113.23 94.88C112.97 97.35 114.76 99.57 117.23 99.83L119.22 100.04C121.7 100.3 123.91 98.5 124.17 96.03C124.43 93.56 122.64 91.35 120.16 91.09Z" fill="white" stroke-width="5"/>
			  <path d="M119.12 101.03L117.13 100.82C114.66 100.56 112.44 102.36 112.18 104.83C111.92 107.3 113.72 109.51 116.19 109.77L118.18 109.98C120.65 110.24 122.86 108.45 123.12 105.98C123.38 103.51 121.59 101.29 119.12 101.03Z" fill="white" stroke-width="5"/>
			  <path d="M117.08 110.87L116.09 110.77C113.61 110.51 111.4 112.3 111.14 114.77C110.88 117.24 112.67 119.46 115.14 119.72L116.14 119.82C118.61 120.08 120.82 118.29 121.08 115.82C121.34 113.35 119.55 111.13 117.08 110.87Z" fill="white" stroke-width="5"/>
			  <path d="M121.8 40.32L129.8 32.32" stroke-width="5"/>
			  <path d="M127.8 54.32H139.8" stroke-width="5"/>
			</svg>
		</span>
		<span class="label">후속기사 원해요</span>
		<strong class="count">0,000</strong>
	</button>                        
</div>
<!--// 기사공감 끝 -->

@include('front.dabory.pro.news.dbrx2610.partials.comments')

@push('js')
    <script nonce="{{ $nonce ?? '' }}">
        (() => {
            const root = document.querySelector('.b01-detail');
            if (!root || root.dataset.articleToolsReady === 'true') return;
            root.dataset.articleToolsReady = 'true';

            const shareDialog = root.querySelector('#dbr-news-share-dialog');
            const fontDialog = root.querySelector('#dbr-news-font-dialog');
            const article = root.querySelector('#dbr-news-article-content');
            const shareButton = root.querySelector('.dbr-news-share-button');
            const fontButton = root.querySelector('.dbr-news-fontsize-button');
            if (article) {
                const circledNumberPattern = /[⓪①-⑳]/u;
                const textNodes = [];
                const walker = document.createTreeWalker(article, NodeFilter.SHOW_TEXT, {
                    acceptNode(node) {
                        const parent = node.parentElement;
                        if (!parent || !circledNumberPattern.test(node.nodeValue || '')
                            || parent.closest('.circled-number')
                            || ['SCRIPT', 'STYLE', 'NOSCRIPT', 'TEXTAREA'].includes(parent.tagName)) {
                            return NodeFilter.FILTER_REJECT;
                        }
                        return NodeFilter.FILTER_ACCEPT;
                    },
                });
                while (walker.nextNode()) textNodes.push(walker.currentNode);
                textNodes.forEach((node) => {
                    const fragment = document.createDocumentFragment();
                    (node.nodeValue || '').split(/([⓪①-⑳])/u).forEach((part) => {
                        if (circledNumberPattern.test(part)) {
                            const span = document.createElement('span');
                            span.className = 'circled-number';
                            span.textContent = part;
                            fragment.appendChild(span);
                        } else if (part !== '') {
                            fragment.appendChild(document.createTextNode(part));
                        }
                    });
                    node.replaceWith(fragment);
                });
            }
            const openDialog = (dialog, opener) => {
                dialog.hidden = false;
                dialog.dataset.opener = opener.className;
                dialog.querySelector('.dbr-news-tool-close').focus();
            };
            const closeDialog = (dialog) => {
                if (dialog.hidden) return;
                dialog.hidden = true;
                root.querySelector('.' + dialog.dataset.opener)?.focus();
            };

            shareButton?.addEventListener('click', () => openDialog(shareDialog, shareButton));
            fontButton?.addEventListener('click', () => openDialog(fontDialog, fontButton));
            root.querySelectorAll('.dbr-news-tool-close').forEach((button) => {
                button.addEventListener('click', () => closeDialog(button.closest('.dbr-news-tool-overlay')));
            });
            [shareDialog, fontDialog].forEach((dialog) => {
                dialog?.addEventListener('click', (event) => {
                    if (event.target === dialog) closeDialog(dialog);
                });
            });
            document.addEventListener('keydown', (event) => {
                if (event.key !== 'Escape') return;
                closeDialog(shareDialog);
                closeDialog(fontDialog);
            });

            const shareStatus = shareDialog.querySelector('.dbr-news-share-status');
            shareDialog.querySelectorAll('[data-share]').forEach((button) => {
                button.addEventListener('click', async () => {
                    const url = document.querySelector('link[rel="canonical"]')?.href || window.location.href;
                    const title = document.title;
                    const encodedUrl = encodeURIComponent(url);
                    const encodedTitle = encodeURIComponent(title);
                    if (button.dataset.share === 'kakao' && navigator.share) {
                        try {
                            await navigator.share({ title, text: title, url });
                        } catch (error) {
                            if (error.name !== 'AbortError') shareStatus.textContent = '공유를 시작할 수 없습니다.';
                        }
                        return;
                    }
                    const shareUrls = {
                        kakao: `https://story.kakao.com/share?url=${encodedUrl}`,
                        facebook: `https://www.facebook.com/sharer/sharer.php?u=${encodedUrl}`,
                        x: `https://twitter.com/intent/tweet?url=${encodedUrl}&text=${encodedTitle}`,
                        naver: `https://share.naver.com/web/shareView?url=${encodedUrl}&title=${encodedTitle}`,
                        band: `https://band.us/plugin/share?body=${encodedTitle}%0A${encodedUrl}&route=${encodedUrl}`,
                        email: `mailto:?subject=${encodedTitle}&body=${encodedUrl}`,
                    };
                    const destination = shareUrls[button.dataset.share];
                    if (destination) {
                        if (button.dataset.share === 'email') window.location.href = destination;
                        else window.open(destination, '_blank', 'noopener,noreferrer,width=640,height=640');
                        return;
                    }
                    try {
                        if (navigator.clipboard?.writeText && window.isSecureContext) {
                            await navigator.clipboard.writeText(url);
                        } else {
                            const input = document.createElement('textarea');
                            input.value = url;
                            input.setAttribute('readonly', '');
                            input.style.position = 'fixed';
                            input.style.opacity = '0';
                            document.body.appendChild(input);
                            input.select();
                            let copied = false;
                            try {
                                copied = document.execCommand('copy');
                            } finally {
                                input.remove();
                            }
                            if (!copied) throw new Error('Clipboard copy failed');
                        }
                        shareStatus.textContent = '주소를 복사했습니다.';
                    } catch (error) {
                        shareStatus.textContent = '주소 복사를 사용할 수 없습니다.';
                    }
                });
            });

            const fontRange = fontDialog.querySelector('#dbr-news-font-range');
            const lineRange = fontDialog.querySelector('#dbr-news-line-range');
            const fontSizes = [16, 18, 20, 22, 24];
            const lineHeights = [1.5, 1.72, 1.9];
            fontRange.addEventListener('input', () => {
                const step = Number(fontRange.value) - 1;
                article.style.fontSize = `${fontSizes[step]}px`;
                fontRange.setAttribute('aria-label', `글자 크기 ${fontRange.value}단계`);
            });
            lineRange.addEventListener('input', () => {
                const step = Number(lineRange.value) - 1;
                article.style.setProperty('--dbr-news-article-line-height', lineHeights[step]);
                lineRange.setAttribute('aria-label', `글자 행간 ${lineRange.value}단계`);
            });
        })();
    </script>
@endpush
@endif
