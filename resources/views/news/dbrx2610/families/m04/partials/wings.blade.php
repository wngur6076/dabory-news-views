    <div class="m04-wings">
        @foreach(['left' => '좌측 날개 배너', 'right' => '우측 날개 배너'] as $side => $name)
            <aside class="m04-wing-lane m04-wing-lane--{{ $side }}" aria-label="{{ $name }}">
                @component('front.dabory.pro.news.dbrx2610.partials.section', ['key' => 'wing-' . $side . '-ad', 'class' => 'm04-wing', 'kind' => 'widget', 'order' => $side === 'left' ? 900 : 910, 'name' => $name, 'limit' => 1, 'publishedSections' => $publishedSections])
                    @include('front.dabory.pro.news.dbrx2610.partials.widget', ['sectionKey' => 'wing-' . $side . '-ad', 'showTitle' => false, 'preferMediaImage' => true])
                @endcomponent
            </aside>
        @endforeach
    </div>
