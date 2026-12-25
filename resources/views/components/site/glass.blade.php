@props(['icon', 'level'])
{{-- A tumbler filled up to "level" (0-100), with the icon floating on the water --}}
<div class="glass" style="--top: {{ 100 - $level }}%">
    <svg viewBox="0 0 200 240" aria-hidden="true">
        <defs>
            <clipPath id="glass-{{ $icon }}"><path d="M10 0 28 214Q30 236 52 236H148Q170 236 172 214L190 0Z" /></clipPath>
            <linearGradient id="water-{{ $icon }}" x2="0" y2="1"><stop stop-color="#b9e2fb" /><stop offset="1" stop-color="#4fabeb" /></linearGradient>
        </defs>
        <g clip-path="url(#glass-{{ $icon }})">
            <rect class="glass-body" width="200" height="240" />
            <g transform="translate(0 {{ 240 - $level * 2.4 }})">
                <path class="glass-back" d="M-200 0q50-14 100 0t100 0 100 0 100 0 100 0 100 0V240H-200z" />
                <path class="glass-water" fill="url(#water-{{ $icon }})" d="M-200 4q50 14 100 0t100 0 100 0 100 0 100 0 100 0V240H-200z" />
            </g>
        </g>
        <path class="glass-shine" d="M31 34 43 184" />
        <path class="glass-rim" d="M10 2 28 214Q30 236 52 236H148Q170 236 172 214L190 2" />
    </svg>
    <span><x-site.icon :name="$icon" /></span>
</div>
