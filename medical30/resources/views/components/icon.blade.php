@props(['name'])
<svg {{ $attributes->class('icon') }} viewBox="0 0 24 24" aria-hidden="true">
    @switch($name)
        @case('phone') <path d="M5 4h4l2 5-2.5 1.500a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/> @break
        @case('pin') <path d="M12 21s-7-6.200-7-11.500a7 7 0 0 1 14 0C19 14.800 12 21 12 21z"/><circle cx="12" cy="9.500" r="2.500"/> @break
        @case('clock') <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.500 2"/> @break
        @case('mail') <rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/> @break
        @case('search') <circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/> @break
        @case('licence') <path d="M6 3h9l4 4v14H6zM14 3v5h5M9 13h7M9 17h7"/> @break
        @case('person') <circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.500 3.500-7 8-7s8 2.500 8 7"/> @break
        @case('lock') <rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/> @break
        @case('pill') <rect x="2.500" y="8.500" width="19" height="7" rx="3.500" transform="rotate(-45 12 12)"/><path d="m9 9 6 6"/> @break
    @endswitch
</svg>
