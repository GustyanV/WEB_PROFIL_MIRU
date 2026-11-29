@props(['url'])

<iframe src="{{ $url }}" title="Lokasi Madrasah di Google Maps" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen {{ $attributes->class(['w-full rounded-xl border-0']) }}></iframe>
