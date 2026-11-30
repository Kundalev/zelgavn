{{-- W-14: the flat on the developer's master-plan render («На генплане»): a wedge of view per side, its windows.
     W-17: the only view (owner 27.10: «Стрелки на планировке убрать совсем»; no rose of ours: the developer's compass
     stays beside the flat's picture); WindowService gives no view without it.
     W-22: the zoom (+/−) back, as the lab's map had it (owner 28.10: «Верни только его»): windows-view.js puts the same
     picture onto the site's map of the master plan at the crop's place (x, y); this static one shows until then. --}}
@php
    $wv = $windowsView;
    $gp = $wv['genplan'];
    $gu = max($gp['width'], $gp['height']) / 100;
    $gpPts = fn (array $ps) => implode(' ', array_map(fn ($q) => $q[0] . ',' . $q[1], $ps));
    $gpDash = round(1.4 * $gu, 1) . ' ' . round(0.9 * $gu, 1);
@endphp
@php($gpMap = isset($gp['x'], $gp['y']))
@if($gpMap)
    @push('scripts')
        <script defer src="{{ timed_asset('/assets/index2024/js/windows-view.js') }}"></script>
    @endpush
@endif
<section class="b-windows-view" @if($gpMap) data-genplan-x="{{ $gp['x'] }}" data-genplan-y="{{ $gp['y'] }}" @endif>
    {{-- the only pane now; the CSS hides panes until a switch picks one, so it shows itself --}}
    <div class="b-windows-view__pane b-windows-view__pane--genplan" style="display: block">
        <svg class="b-windows-view__svg b-windows-view__svg--genplan" viewBox="0 0 {{ $gp['width'] }} {{ $gp['height'] }}" role="img"
             aria-label="{{ $gp['caption'] }} на генплане: {{ $wv['sidesText'] }}">
            <image href="{{ $gp['image'] }}" x="0" y="0" width="{{ $gp['width'] }}" height="{{ $gp['height'] }}" preserveAspectRatio="none"/>
            {{-- a wedge of view per side; dashed where the render does not show those windows --}}
            @foreach($gp['sides'] as $s)
                @if($s['seen'])
                    <polygon points="{{ $gpPts($s['fan']) }}" fill="#7d9a4e" fill-opacity="0.38" stroke="#5f7a36" stroke-width="{{ round(0.35 * $gu, 2) }}" stroke-linejoin="round"/>
                @else
                    <polygon points="{{ $gpPts($s['fan']) }}" fill="none" stroke="#6f8c44" stroke-width="{{ round(0.35 * $gu, 2) }}" stroke-dasharray="{{ $gpDash }}" stroke-linejoin="round"/>
                @endif
            @endforeach
            {{-- the flat on its floor: a plate at its windows' height --}}
            <polygon points="{{ $gpPts($gp['ring']) }}" fill="#6e8c46" fill-opacity="{{ $gp['seen'] ? 0.85 : 0.3 }}" stroke="#fff"
                     stroke-width="{{ round(0.4 * $gu, 2) }}" stroke-linejoin="round" @unless($gp['seen']) stroke-dasharray="{{ $gpDash }}" @endunless/>
            @foreach($gp['wins'] as $w)
                <circle cx="{{ $w[0] }}" cy="{{ $w[1] }}" r="{{ round(0.6 * $gu, 2) }}" fill="{{ $w[2] ? '#6e8c46' : '#fff' }}" fill-opacity="{{ $w[2] ? 1 : 0.7 }}" stroke="#fff" stroke-width="{{ round(0.25 * $gu, 2) }}"/>
            @endforeach
        </svg>
        {{-- W-19: no text under the picture (owner 28.10: «убери вот этот текст под вид из окон везде»); the sides and
             the sun stay in the «Окна» row of the flat's table --}}
    </div>
</section>
