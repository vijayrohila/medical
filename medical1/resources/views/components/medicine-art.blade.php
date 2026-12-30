@props(['type'])
<span class="art art-{{ $type }}" aria-hidden="true">
    <svg viewBox="0 0 48 48">
        @switch($type)
            @case('capsule')
                <g transform="rotate(-45 24 24)"><rect x="7" y="16" width="34" height="16" rx="8" fill="#fff"/><path d="M15 16h9v16h-9a8 8 0 0 1 0-16z" fill="currentColor"/><rect x="7" y="16" width="34" height="16" rx="8" fill="none" stroke="currentColor" stroke-width="2.500"/></g> @break
            @case('syrup')
                <rect x="18" y="6" width="12" height="7" rx="2" fill="currentColor"/><path d="M17 13h14l4 7v19a3 3 0 0 1-3 3H16a3 3 0 0 1-3-3V20z" fill="#fff" stroke="currentColor" stroke-width="2.500"/><rect x="13" y="25" width="22" height="10" fill="currentColor" opacity=".35"/> @break
            @case('inhaler')
                <path d="M15 8h12v20h11a3 3 0 0 1 3 3v6a3 3 0 0 1-3 3H18a3 3 0 0 1-3-3z" fill="#fff" stroke="currentColor" stroke-width="2.500" stroke-linejoin="round"/><rect x="15" y="8" width="12" height="9" fill="currentColor"/> @break
            @case('tube')
                <path d="M15 9h18l-3 27H18z" fill="#fff" stroke="currentColor" stroke-width="2.500" stroke-linejoin="round"/><rect x="19" y="36" width="10" height="6" rx="1.500" fill="currentColor"/><path d="M24 17v10M19 22h10" stroke="currentColor" stroke-width="3"/> @break
            @case('sachet')
                <rect x="12" y="8" width="24" height="32" rx="3" fill="#fff" stroke="currentColor" stroke-width="2.500"/><path d="M12 14h24" stroke="currentColor" stroke-width="2" stroke-dasharray="3 3"/><path d="M24 21c4 5 6 8 6 10a6 6 0 0 1-12 0c0-2 2-5 6-10z" fill="currentColor"/> @break
            @default
                <circle cx="24" cy="24" r="15" fill="#fff" stroke="currentColor" stroke-width="2.500"/><path d="m14 34 20-20" stroke="currentColor" stroke-width="2.500"/><path d="M13.500 34.500a15 15 0 0 0 21-21z" fill="currentColor" opacity=".3"/>
        @endswitch
    </svg>
</span>
