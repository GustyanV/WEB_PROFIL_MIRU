@props(['contact', 'whatsappUrl'])

@php
    $phone = preg_replace('/[^\d+]/', '', $contact?->phone ?? '');
    $normalize = static function ($value) {
        $digits = preg_replace('/\D/', '', $value ?? '');
        return str_starts_with($digits, '0') ? '62'.substr($digits, 1) : $digits;
    };
    $sameNumber = $whatsappUrl && $phone !== '' && $normalize($phone) === $normalize($contact?->whatsapp);

    $hours = [];
    $dayPattern = '/^(Senin|Selasa|Rabu|Kamis|Jumat|Sabtu|Minggu)\s*(?:\s*:\s*|\s+(?=\d))(.+)$/iu';
    foreach (preg_split('/\R/u', trim($contact?->service_hours ?? '')) as $line) {
        $line = trim($line);
        if ($line === '') continue;
        if (preg_match($dayPattern, $line, $parts)) {
            $key = 'schedule:'.preg_replace('/\s+/u', ' ', trim($parts[2]));
            $hours[$key]['days'][] = $parts[1];
            $hours[$key]['text'] ??= trim($parts[2]);
        } else {
            $hours[] = ['days' => [], 'text' => $line];
        }
    }
    $rows = array_filter([
        'pin' => [$contact?->address, null, 'Alamat'],
        'phone' => [$sameNumber ? null : $contact?->phone, $phone ? 'tel:'.$phone : null, 'Telepon'],
        'whatsapp' => [$contact?->whatsapp, $whatsappUrl, $sameNumber ? 'Telepon dan WhatsApp' : 'WhatsApp'],
        'mail' => [$contact?->email, $contact?->email ? 'mailto:'.$contact->email : null, 'Email'],
    ], static fn ($row) => filled($row[0]));
@endphp

@if ($rows || $hours)
    <ul class="mt-3 space-y-2.5 text-sm leading-5 text-teal-100">
        @foreach ($rows as $icon => [$text, $url, $label])
            <li class="flex items-start gap-2">
                <x-site-icon :name="$icon" class="mt-0.5 h-4 w-4 shrink-0 text-accent" />
                <div class="min-w-0">
                    <span class="block text-xs font-semibold text-white">{{ $label }}</span>
                    @if ($url)
                        <a href="{{ $url }}" @if ($icon === 'whatsapp') target="_blank" rel="noopener noreferrer" @endif class="break-words hover:text-accent hover:underline">{{ $text }}</a>
                        @if ($icon === 'whatsapp' && $sameNumber)
                            <a href="tel:{{ $phone }}" class="ml-1 inline-block text-xs text-accent hover:underline">Telepon</a>
                        @endif
                    @else
                        <span class="whitespace-pre-line break-words">{{ $text }}</span>
                    @endif
                </div>
            </li>
        @endforeach
        @if ($hours)
            <li class="flex items-start gap-2">
                <x-site-icon name="clock" class="mt-0.5 h-4 w-4 shrink-0 text-accent" />
                <div class="min-w-0 break-words">
                    <span class="block text-xs font-semibold text-white">Jam layanan</span>
                    @foreach ($hours as $hour)
                        <p>{{ $hour['days'] ? implode(', ', $hour['days']).': ' : '' }}{{ $hour['text'] }}</p>
                    @endforeach
                </div>
            </li>
        @endif
    </ul>
@endif
