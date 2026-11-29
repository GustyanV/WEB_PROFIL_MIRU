@php
    $name = $siteProfile?->name ?: 'MI Raudlatul Ulum Jabung Wetan';
    $description = \App\Support\SchoolContent::text($siteProfile?->footer_text) ?: $siteProfile?->about;
    $links = [
        'profile' => 'Profil Madrasah', 'profile.vision' => 'Visi dan Misi', 'programs' => 'Program Unggulan',
        'extracurriculars' => 'Ekstrakurikuler', 'news' => 'Berita', 'activities' => 'Kegiatan', 'gallery' => 'Galeri',
    ];
    $isApplicant = auth()->user()?->role === 'pendaftar';
    $signup = auth()->guest() ? route('register') : ($isApplicant ? route('applicant.dashboard') : null);
    $status = $isApplicant ? route('applicant.status') : (auth()->guest() ? route('login') : null);
    $directions = null;
    if ($publicMapsUrl) {
        parse_str(parse_url($publicMapsUrl, PHP_URL_QUERY) ?? '', $mapParams);
        $destination = $mapParams['q'] ?? null;
        if (!is_string($destination) || trim($destination) === '') {
            $destination = implode(', ', array_filter([$name, $publicContact?->address]));
        }
        $directions = 'https://www.google.com/maps/dir/?api=1&destination='.rawurlencode($destination);
    }
@endphp

<footer id="contact" class="bg-primary-dark text-teal-50">
    <section aria-labelledby="footer-spmb-title" class="border-y border-white/15 bg-primary">
        <div class="mx-auto flex max-w-7xl flex-col items-start gap-4 px-4 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
            <div>
                <h2 id="footer-spmb-title" class="text-xl font-extrabold text-white sm:text-2xl">Mari Bergabung Bersama Kami!</h2>
                <p class="mt-1 text-sm leading-6 text-teal-50">Wujudkan generasi cerdas, beriman, dan berakhlakul karimah.</p>
            </div>
            @if ($signup)
                <a href="{{ $footerRegistrationOpen ? $signup : route('announcements') }}" class="inline-flex min-h-11 max-w-full items-center gap-2 rounded-xl bg-accent px-4 py-2 text-sm font-extrabold text-slate-900 hover:brightness-95 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white">
                    {{ $footerRegistrationOpen ? ($isApplicant ? 'Buka Dashboard SPMB' : 'Daftar SPMB') : 'Lihat Pengumuman SPMB' }}
                    <x-site-icon name="arrow" class="h-4 w-4 shrink-0" />
                </a>
            @endif
        </div>
    </section>

    <div class="mx-auto grid max-w-7xl gap-7 px-4 py-7 sm:grid-cols-2 sm:px-6 lg:grid-cols-4 lg:px-8">
        <section aria-label="Identitas Madrasah" class="min-w-0">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3 text-sm font-extrabold text-white hover:text-accent">
                <img src="{{ $siteProfile?->site_logo_url ?? asset('images/logo-miru.png') }}" alt="" width="52" height="52" class="h-[3.25rem] w-[3.25rem] shrink-0 rounded-xl bg-white object-contain p-1">
                <span class="break-words leading-5">{{ $name }}</span>
            </a>
            @if ($description)
                <p class="mt-3 break-words text-sm leading-6 text-teal-100">{{ \Illuminate\Support\Str::limit(\Illuminate\Support\Str::squish($description), 180) }}</p>
            @endif
            @if ($siteProfile?->npsn || $siteProfile?->nsm)
                <dl class="mt-3 flex flex-wrap gap-x-3 gap-y-1 text-xs text-teal-100">
                    @foreach (['NPSN' => $siteProfile->npsn, 'NSM' => $siteProfile->nsm] as $label => $value)
                        @if ($value)
                            <div class="flex flex-wrap gap-1"><dt class="font-bold text-accent">{{ $label }}</dt><dd>{{ $value }}</dd></div>
                        @endif
                    @endforeach
                </dl>
            @endif
            <x-social-links compact />
        </section>

        <nav aria-labelledby="footer-links-title" class="min-w-0">
            <h2 id="footer-links-title" class="font-bold text-white">Tautan Cepat</h2>
            <ul class="mt-2 grid gap-x-3 gap-y-0.5 text-sm text-teal-100 sm:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2">
                @foreach ($links as $route => $label)
                    <li><a class="inline-block py-1 hover:text-accent hover:underline" href="{{ route($route) }}">{{ $label }}</a></li>
                @endforeach
                @if ($signup)
                    <li><a class="inline-block py-1 hover:text-accent hover:underline" href="{{ $signup }}">{{ $isApplicant ? 'Dashboard SPMB' : 'Pendaftaran SPMB' }}</a></li>
                @endif
                @if ($status)
                    <li><a class="inline-block py-1 hover:text-accent hover:underline" href="{{ $status }}">Cek Status Pendaftaran</a></li>
                @endif
            </ul>
        </nav>

        <section aria-labelledby="footer-contact-title" class="min-w-0">
            <h2 id="footer-contact-title" class="font-bold text-white">Kontak dan Jam Layanan</h2>
            <x-footer-contact :contact="$publicContact" :whatsapp-url="$publicWhatsappUrl" />
            <a href="{{ route('contact') }}" class="mt-2 inline-block py-1 text-sm font-semibold text-accent hover:underline">Halaman Kontak</a>
        </section>

        <section aria-labelledby="footer-location-title" class="min-w-0">
            <h2 id="footer-location-title" class="font-bold text-white">Lokasi Madrasah</h2>
            @if ($publicMapsUrl)
                @unless (request()->routeIs('contact'))
                    <x-school-map :url="$publicMapsUrl" class="mt-3 h-40 lg:h-44" />
                @endunless
                <a href="{{ $directions }}" target="_blank" rel="noopener noreferrer" class="mt-3 inline-flex min-h-11 items-center gap-2 rounded-xl border border-white/25 px-3 py-2 text-sm font-bold text-white hover:border-accent hover:text-accent">
                    <x-site-icon name="pin" class="h-4 w-4 text-accent" />
                    Petunjuk Arah
                </a>
            @else
                <p class="mt-3 text-sm leading-6 text-teal-100">Peta lokasi belum tersedia.</p>
            @endif
        </section>
    </div>

    <div class="border-t border-white/15">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-x-4 gap-y-1 px-4 py-3 text-xs leading-5 text-teal-100 sm:px-6 lg:px-8">
            <p>&copy; {{ now()->year }} {{ $name }}</p>
            @if ($siteProfile?->copyright_text)
                <p>{{ $siteProfile->copyright_text }}</p>
            @endif
        </div>
    </div>
</footer>
