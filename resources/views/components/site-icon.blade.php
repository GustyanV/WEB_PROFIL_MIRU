@props(['name'])

<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes }}>
    @switch($name)
        @case('pin')
            <path d="M20 10c0 5-8 10-8 10s-8-5-8-10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/>
            @break
        @case('phone')
            <path d="M8 3H4a1 1 0 0 0-1 1c0 9.4 7.6 17 17 17a1 1 0 0 0 1-1v-4l-5-2-2 2a14 14 0 0 1-6-6l2-2-2-5Z"/>
            @break
        @case('mail')
            <rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/>
            @break
        @case('whatsapp')
            <path d="M5 18a8.5 8.5 0 1 1 3 2l-4 1 1-3Z"/><path d="M9 8c-1 1 0 3 1.5 4.5S14 15 15 14l1-1-2-1-1 1a6 6 0 0 1-2-2l1-1-1-2-2 0Z"/>
            @break
        @case('clock')
            <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>
            @break
        @case('arrow')
            <path d="M4 12h15m-6-6 6 6-6 6"/>
            @break
        @case('instagram')
            <rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17 7h.01"/>
            @break
        @case('facebook')
            <path d="M15 21v-8h3l.5-3H15V8c0-1 .5-1.5 1.5-1.5h2V3h-3C12.5 3 11 5 11 8v2H8v3h3v8"/>
            @break
        @case('youtube')
            <rect x="3" y="5" width="18" height="14" rx="4"/><path d="m10 9 5 3-5 3V9Z"/>
            @break
        @case('tiktok')
            <path d="M13 3v12a4.5 4.5 0 1 1-4.5-4.5H10m3-7.5c0 3 2.5 5.5 5.5 5.5H20"/>
            @break
    @endswitch
</svg>
