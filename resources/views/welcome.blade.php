@php
    $wrap = 'mx-auto w-full max-w-[1280px] px-4 md:px-10';
    $pillLight = 'inline-flex items-center gap-2 rounded-full border border-ink px-[33px] py-[11px] text-base text-ink transition-[background-color,color,scale] duration-200 ease-out hover:bg-ink hover:text-paper active:scale-[.97]';
    $c = $story['chapters'];

    $heroD = $p->photo($story['hero']['desktop']);
    $heroM = $p->photo($story['hero']['mobile']);
    $set = fn ($photo, $ext) => collect($photo['widths'])->map(fn ($w) => "/img/web/{$photo['id']}-{$w}.{$ext} {$w}w")->implode(', ');

    $archiveCats = $archive->countBy('category')->sortKeys();
    $pageSize = 24;
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MarKual (@markualko) · Fotógrafo de viajes en Bolivia</title>
    @include('partials.meta', [
        'title' => 'MarKual (@markualko) · Fotógrafo de viajes en Bolivia',
        'description' => 'Marco (@markualko), fotógrafo boliviano. Fotos y vídeo de viajes por Bolivia, Argentina y Chile, y rutas por el Salar de Uyuni, Huayna Potosí y Sajama.',
        'canonical' => url('/'),
        'image' => $p->ogImage($story['hero']['desktop']),
    ])
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'WebSite',
                '@id' => url('/').'#web',
                'url' => url('/'),
                'name' => 'MarKual',
                'inLanguage' => 'es',
                'publisher' => ['@id' => url('/').'#marco'],
            ],
            [
                '@type' => 'Person',
                '@id' => url('/').'#marco',
                'name' => 'Marco',
                'alternateName' => 'markualko',
                'jobTitle' => 'Fotógrafo de viajes',
                'description' => 'Fotógrafo boliviano de viajes y montaña. Organiza rutas por Bolivia.',
                'nationality' => ['@type' => 'Country', 'name' => 'Bolivia'],
                'homeLocation' => ['@type' => 'Country', 'name' => 'Bolivia'],
                'telephone' => '+'.config('contacto.whatsapp'),
                'email' => config('contacto.email'),
                'url' => url('/'),
                'image' => url('/img/profile/foto_mark.jpeg'),
                'sameAs' => ['https://www.instagram.com/markualko'],
                'knowsAbout' => ['Fotografía de viajes', 'Fotografía de paisaje', 'Vídeo', 'Montañismo', 'Bolivia', 'Salar de Uyuni'],
            ],
        ],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=hanken-grotesk:300,400,500&display=swap" rel="stylesheet"/>
    <link rel="preload" as="image" type="image/avif"
          imagesrcset="{{ $set($heroD, 'avif') }}" imagesizes="100vw" media="(min-width: 768px)">
    {{-- Antes del primer pintado: la intro empieza siempre arriba y ya en niebla (ver app.css) --}}
    <script>
        if ('scrollRestoration' in history) history.scrollRestoration = 'manual';
        if (matchMedia('(prefers-reduced-motion: no-preference)').matches) document.documentElement.classList.add('motion-ok');
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-ink">

    <div id="page">

    <!-- NAV: barra sólida del mockup v2; subraya la sección que se está viendo (nav.js) -->
    <x-nav home="#inicio" :soloEscritorio="['#ciudades', '#blog', '#sobre-mi']" :links="[
        '#ciudades' => 'Viaje', '#experimenta' => 'Rutas', '#blog' => 'Blog', '#archivo' => 'Archivo', '#sobre-mi' => 'Sobre mí', '#contacto' => 'Contacto',
    ]" />

    <main>

    <!-- 01 · INTRO + HERO -->
    <section id="inicio" data-intro data-nav="dark" class="relative h-svh bg-ink text-paper motion-ok:h-[180vh]">
        <div class="sticky top-0 h-svh overflow-hidden">
            <div data-intro-photo class="absolute inset-0">
                <picture style="background-color: {{ $heroD['color'] }}">
                    <source media="(max-width: 767px)" type="image/avif" srcset="{{ $set($heroM, 'avif') }}" sizes="100vw">
                    <source media="(max-width: 767px)" type="image/webp" srcset="{{ $set($heroM, 'webp') }}" sizes="100vw">
                    <source type="image/avif" srcset="{{ $set($heroD, 'avif') }}" sizes="100vw">
                    <img src="/img/web/{{ $heroD['id'] }}-{{ $heroD['widths'][1] ?? $heroD['widths'][0] }}.webp"
                         srcset="{{ $set($heroD, 'webp') }}" sizes="100vw"
                         width="{{ $heroD['w'] }}" height="{{ $heroD['h'] }}" alt="{{ $heroD['alt'] }}"
                         fetchpriority="high" decoding="async" class="absolute inset-0 size-full object-cover">
                </picture>
            </div>
            <canvas id="fog" data-intro-fog class="absolute inset-0 hidden size-full motion-ok:block" aria-hidden="true"></canvas>
            {{-- Sombra para el texto: abajo a la izquierda, donde va; y arriba, para la barra --}}
            <div class="absolute inset-0 bg-[linear-gradient(to_top,rgb(12_12_11/.8)_0%,rgb(12_12_11/.2)_50%,transparent_72%),linear-gradient(to_bottom,rgb(12_12_11/.35)_0%,transparent_18%)]"></div>

            {{-- Texto sobre la foto. Cada bloque sale de la niebla con el scroll (data-intro-line, story.js → intro) --}}
            <div class="absolute inset-x-0 bottom-0">
                <div class="{{ $wrap }} pb-10 md:pb-14">
                    <div class="max-w-[860px]">
                        <p data-intro-line class="kicker">Fotografía y rutas por Bolivia</p>
                        <h1 class="mt-4 text-[clamp(2.125rem,5.6vw,5.75rem)] leading-[1] font-light tracking-[-.035em]">
                            <span data-intro-line class="block">Caminos que ni sabía</span>
                            <span data-intro-line class="block">que existían.</span>
                        </h1>
                        <p data-intro-line class="mt-5 text-[clamp(1.125rem,1.6vw,1.5rem)] leading-[1.4] font-light text-paper/85">Experimenta Bolivia conmigo.</p>
                        <div data-intro-line class="mt-8 flex flex-wrap gap-3">
                            <a href="#ciudades" class="inline-flex items-center gap-2 rounded-full border border-paper bg-paper px-[28px] py-[11px] text-base text-ink transition-[background-color,color,scale] duration-200 ease-out hover:bg-transparent hover:text-paper active:scale-[.97]">
                                Empezar el viaje
                            </a>
                            <a href="#experimenta" class="inline-flex items-center gap-2 rounded-full border border-paper/40 px-[28px] py-[11px] text-base transition-[background-color,color,border-color,scale] duration-200 ease-out hover:border-paper hover:bg-paper hover:text-ink active:scale-[.97]">
                                Ver rutas conmigo
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 02 · CIUDADES: tarjetas con parallax interno + transición cenital -->
    <section id="ciudades" data-chapter="02 Ciudades" data-nav="dark" class="bg-ink pt-24 text-paper md:pt-38">
        @php
            $cards = $p->many($c['ciudades']['cards']);
            $columns = [[], []];
            foreach ($cards as $i => $card) { $columns[$i % 2][] = $card; }
        @endphp
        <div class="{{ $wrap }}">
            <x-chapter :title="$c['ciudades']['title']" :count="(count($cards) + 1).' fotos'" />

            <div class="mt-16 grid gap-16 md:mt-24 md:grid-cols-2 md:gap-x-8 md:gap-y-0">
                @foreach ($columns as $col => $column)
                    <div @class(['flex flex-col gap-16 md:gap-38', 'md:pt-[28vh]' => $col === 1])>
                        @foreach ($column as $photo)
                            <figure data-reveal>
                                <div data-parallax="9" class="overflow-hidden" style="aspect-ratio: {{ $photo['w'] }} / {{ $photo['h'] }}">
                                    <x-picture :photo="$photo" sizes="(min-width: 768px) 50vw, 100vw" class="block size-full" imgClass="size-full scale-[1.2] object-cover" />
                                </div>
                                <figcaption class="mt-4 flex justify-between text-caption text-gray-dark">
                                    <span class="text-paper">{{ $photo['caption'] }}</span>
                                    <span>{{ $photo['shot'] === 'Drone' ? 'Dron' : 'Terrestre' }}</span>
                                </figcaption>
                            </figure>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>

        @php $zoom = $p->photo($c['ciudades']['zoom']); @endphp
        <div data-zoom class="relative mt-24 h-svh md:mt-38 motion-ok:h-[200vh]">
            <div class="sticky top-0 h-svh overflow-hidden">
                <div data-zoom-frame class="absolute inset-0 overflow-hidden">
                    <x-picture :photo="$zoom" sizes="100vw" class="block size-full" imgClass="size-full object-cover" />
                </div>
                <p data-zoom-caption class="{{ $wrap }} absolute inset-x-0 bottom-10 text-caption text-paper">{{ $zoom['caption'] }}</p>
            </div>
        </div>
    </section>

    <!-- 03 · LAGO -->
    <section id="lago" data-chapter="03 Lago" data-nav="dark" class="bg-ink py-24 text-paper md:py-38">
        @php [$lagoA, $lagoB] = $p->many($c['lago']['photos']); @endphp
        <div class="{{ $wrap }}">
            <x-chapter :title="$c['lago']['title']" :count="$lagoA['caption']" />
            <div class="mt-16 grid gap-8 md:mt-24 md:grid-cols-12">
                <figure class="md:col-span-8" data-reveal>
                    <div data-parallax="9" class="overflow-hidden" style="aspect-ratio: {{ $lagoA['w'] }} / {{ $lagoA['h'] }}">
                        <x-picture :photo="$lagoA" sizes="(min-width: 768px) 66vw, 100vw" class="block size-full" imgClass="size-full scale-[1.2] object-cover" />
                    </div>
                </figure>
                <figure class="self-end md:col-span-4 md:-mb-[18vh]" data-speed="0.12">
                    <div data-parallax="9" class="overflow-hidden" style="aspect-ratio: {{ $lagoB['w'] }} / {{ $lagoB['h'] }}">
                        <x-picture :photo="$lagoB" sizes="(min-width: 768px) 33vw, 100vw" class="block size-full" imgClass="size-full scale-[1.2] object-cover" />
                    </div>
                    <figcaption class="mt-4 text-caption text-gray-dark">{{ $lagoB['caption'] }}</figcaption>
                </figure>
            </div>
        </div>
    </section>

    <!-- 04 · AMAZONÍA: rejilla rotada -->
    <section id="amazonia" data-chapter="04 Amazonía" data-nav="dark" class="overflow-hidden bg-ink pt-24 text-paper md:pt-38">
        @php $rows = array_map(fn ($r) => $p->many($r), $c['amazonia']['rows']); @endphp
        <div class="{{ $wrap }}">
            <x-chapter :title="$c['amazonia']['title']" :count="array_sum(array_map('count', $rows)).' fotos'" />
        </div>
        <div data-tiles class="relative mt-16 h-[90vh] md:mt-24 md:h-[120vh]">
            <div class="absolute top-1/2 left-1/2 flex w-[220vw] -translate-1/2 -rotate-[14deg] flex-col gap-3 md:w-[170vw]">
                @foreach ($rows as $row)
                    <div data-tiles-row class="flex justify-center gap-3">
                        @foreach (range(0, 2) as $copy)
                            @foreach ($row as $photo)
                                <div class="aspect-[4/3] w-[44vw] shrink-0 overflow-hidden md:w-[22vw]" @if ($copy) aria-hidden="true" @endif>
                                    <x-picture :photo="$copy ? array_merge($photo, ['alt' => '']) : $photo" sizes="(min-width: 768px) 22vw, 44vw" class="block size-full" imgClass="size-full object-cover" />
                                </div>
                            @endforeach
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 05 · ALTIPLANO: banda a sangre + capas -->
    <section id="altiplano" data-chapter="05 Altiplano" data-nav="dark" class="bg-ink text-paper">
        @php $band = $p->photo($c['altiplano']['band']); $alt = $p->many($c['altiplano']['layers']); @endphp
        <div data-band class="relative h-[110vh] overflow-hidden">
            <x-picture :photo="$band" sizes="100vw" class="absolute inset-x-0 -top-[15%] block h-[130%]" imgClass="size-full object-cover" />
            <div class="absolute inset-0 bg-ink/35"></div>
            <div data-band-title class="absolute inset-0 grid place-items-center text-center">
                <h2 class="text-[clamp(4rem,15vw,15rem)] leading-[.9] font-light tracking-[-.04em]">
                    {{ $c['altiplano']['title'] }}
                </h2>
            </div>
            <p class="{{ $wrap }} absolute inset-x-0 bottom-10 text-caption text-paper/80">{{ $band['caption'] }}</p>
        </div>

        <div class="{{ $wrap }} grid grid-cols-12 gap-x-4 gap-y-16 py-24 md:gap-x-8 md:py-38">
            @foreach ([
                // Cada columna se mueve a una sola velocidad para que las fotos no se monten
                ['col-span-12 md:col-span-5', '0.05'],
                ['col-span-12 md:col-span-6 md:col-start-7 md:mt-[24vh]', '-0.05'],
                ['col-span-12 md:col-span-4 md:col-start-2', '0.05'],
                ['col-span-12 md:col-span-5 md:col-start-7 md:mt-[12vh]', '-0.05'],
            ] as $i => [$cls, $speed])
                @isset($alt[$i])
                    <figure class="{{ $cls }}" data-speed="{{ $speed }}">
                        <div class="overflow-hidden" style="aspect-ratio: {{ $alt[$i]['w'] }} / {{ $alt[$i]['h'] }}">
                            <x-picture :photo="$alt[$i]" sizes="(min-width: 768px) 42vw, 100vw" class="block size-full" imgClass="size-full object-cover" />
                        </div>
                        <figcaption class="mt-4 text-caption text-gray-dark">{{ $alt[$i]['caption'] }}</figcaption>
                    </figure>
                @endisset
            @endforeach
        </div>
    </section>

    <!-- SAJAMA: panorámica en banda a sangre; se desliza de lado mientras pasa -->
    @php $pano = $p->photo($c['panoramica']['pano']); $ratio = round($pano['w'] / $pano['h'], 3); @endphp
    <section id="panoramica" data-drift data-nav="dark" class="relative h-svh overflow-hidden bg-ink text-paper">
        <x-picture :photo="$pano" sizes="calc(100vh * {{ $ratio }})" data-drift-track
                   class="absolute inset-y-0 left-0 block h-full w-full motion-ok:w-(--pano-w) motion-ok:max-w-none"
                   style="--pano-w: calc(100svh * {{ $ratio }})" imgClass="size-full object-cover" />
        <div class="absolute inset-0 bg-linear-to-t from-ink/70 via-transparent via-40% to-ink/30"></div>
        <div class="absolute inset-x-0 bottom-0 flex items-end justify-between gap-6 px-4 pb-10 md:px-10">
            <h2 class="text-title font-light" data-reveal>{{ $c['panoramica']['title'] }}</h2>
            <p class="text-caption text-paper/80" data-reveal=".1">Panorámica desde el dron</p>
        </div>
    </section>

    <!-- 07 · LAGUNAS: texto fijo a la izquierda, fotos con parallax a la derecha -->
    <section id="lagunas" data-chapter="07 Lagunas" data-nav="dark" class="bg-ink py-24 text-paper md:py-38">
        @php $lagunas = $p->many($c['lagunas']['photos']); @endphp
        <div class="{{ $wrap }} grid gap-16 md:grid-cols-12 md:gap-8">
            <div class="md:sticky md:top-32 md:col-span-4 md:self-start">
                <h2 class="text-title font-light" data-reveal>
                    {{ $c['lagunas']['title'] }}
                </h2>
                <ul class="mt-10 border-t border-rule-dark text-caption" data-reveal=".1">
                    @foreach ($lagunas as $photo)
                        <li class="border-b border-rule-dark py-3">{{ $photo['caption'] }}</li>
                    @endforeach
                </ul>
            </div>
            <div class="flex flex-col gap-16 md:col-span-7 md:col-start-6 md:gap-38">
                @foreach ($lagunas as $photo)
                    <figure data-reveal>
                        <div data-parallax="10" class="overflow-hidden" style="aspect-ratio: {{ $photo['w'] }} / {{ $photo['h'] }}">
                            <x-picture :photo="$photo" sizes="(min-width: 768px) 55vw, 100vw" class="block size-full" imgClass="size-full scale-[1.22] object-cover" />
                        </div>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 08 · SUBIDA A LA CUMBRE: pila de fotos fijas -->
    <section id="cumbre" data-chapter="08 Cumbre" data-nav="dark" class="bg-ink text-paper">
        @php $stack = $p->many($c['cumbre']['stack']); @endphp
        <div class="{{ $wrap }} pt-24 pb-16 md:pt-38 md:pb-24">
            <x-chapter :title="$c['cumbre']['title']" :count="count($stack).' fotos'" />
        </div>
        @foreach ($stack as $photo)
            <article data-stack-card class="sticky top-0 h-svh overflow-hidden">
                <div data-stack-inner class="relative size-full origin-top bg-ink">
                    <x-picture :photo="$photo" sizes="100vw" class="absolute inset-0 block" imgClass="size-full object-cover" />
                    {{-- El texto va arriba: la foto siguiente entra desde abajo y lo taparía --}}
                    <div class="absolute inset-0 bg-linear-to-b from-ink/75 via-ink/10 via-35% to-transparent"></div>
                    <div class="absolute inset-x-0 top-0 flex items-start justify-between gap-6 px-4 pt-24 md:px-10 md:pt-28">
                        <h3 class="max-w-[18ch] text-statement font-light">{{ $photo['caption'] }}</h3>
                        @if ($photo['peak'])
                            <p data-peak="{{ $photo['peak'] }}" class="shrink-0 text-[clamp(2rem,5.5vw,5.5rem)] leading-none font-light tracking-[-.04em] tabular-nums">{{ $photo['peak'] }}</p>
                        @endif
                    </div>
                </div>
            </article>
        @endforeach
    </section>

    <!-- 09 · SALAR (clímax): transición cenital + manifiesto + tríptico -->
    <section id="salar" data-chapter="09 Salar" data-nav="dark" class="bg-ink text-paper">
        @php $salZoom = $p->photo($c['salar']['zoom']); $salar = $p->many($c['salar']['photos']); @endphp
        <div class="{{ $wrap }} pt-24 pb-16 md:pt-38 md:pb-24">
            <x-chapter :title="$c['salar']['title']" :count="(count($salar) + 1).' fotos'" />
        </div>
        <div data-zoom class="relative h-svh motion-ok:h-[200vh]">
            <div class="sticky top-0 h-svh overflow-hidden">
                <div data-zoom-frame class="absolute inset-0 overflow-hidden">
                    <x-picture :photo="$salZoom" sizes="100vw" class="block size-full" imgClass="size-full object-cover" />
                </div>
                <p data-zoom-caption class="{{ $wrap }} absolute inset-x-0 bottom-10 text-caption text-paper">{{ $salZoom['caption'] }}</p>
            </div>
        </div>

        <div class="{{ $wrap }} py-24 md:py-38" data-lines>
            <p class="text-[clamp(2.5rem,7.5vw,7.5rem)] leading-[1] font-light tracking-[-.035em]">
                <span class="block overflow-hidden pb-[.1em]"><span data-line class="block">El 2025 me mostró</span></span>
                <span class="block overflow-hidden pb-[.1em]"><span data-line class="block text-gray-dark">caminos que ni sabía</span></span>
                <span class="block overflow-hidden pb-[.1em]"><span data-line class="block">que existían.</span></span>
            </p>
        </div>

        <div class="{{ $wrap }} grid grid-cols-12 items-start gap-4 pb-24 md:gap-8 md:pb-38">
            @foreach ($salar as $photo)
                <figure @class(['col-span-12 md:col-span-4', 'md:mt-[16vh]' => $loop->iteration === 2]) data-speed="{{ [0.06, -0.08, 0.12][$loop->index] }}">
                    <div data-parallax="8" class="overflow-hidden" style="aspect-ratio: {{ $photo['w'] }} / {{ $photo['h'] }}">
                        <x-picture :photo="$photo" sizes="(min-width: 768px) 33vw, 100vw" class="block size-full" imgClass="size-full scale-[1.2] object-cover" />
                    </div>
                </figure>
            @endforeach
        </div>
    </section>

    <!-- ARCHIVO -->
    <section id="archivo" data-nav="light" class="bg-paper py-24 text-ink md:py-38">
        <div class="{{ $wrap }}">
            <div class="flex items-baseline justify-between">
                <x-section-label>Archivo</x-section-label>
                <p class="text-caption text-gray-light">{{ $archive->count() }} fotos</p>
            </div>
            <p class="mt-10 max-w-[22ch] text-statement font-light" data-reveal>El resto del archivo, por categoría.</p>

            <div class="mt-12 flex flex-wrap gap-2" role="group" aria-label="Filtrar por categoría">
                <button type="button" data-archive-filter="all" aria-pressed="true"
                        class="inline-flex items-baseline gap-2 rounded-full border border-ink/20 px-5 py-2.5 text-caption transition-[color,background-color,border-color,scale] duration-200 ease-out hover:border-ink active:scale-[.97] aria-pressed:border-ink aria-pressed:bg-ink aria-pressed:text-paper">
                    Todo<span class="tabular-nums opacity-70">{{ $archive->count() }}</span>
                </button>
                @foreach ($archiveCats as $cat => $n)
                    <button type="button" data-archive-filter="{{ $cat }}" aria-pressed="false"
                            class="inline-flex items-baseline gap-2 rounded-full border border-ink/20 px-5 py-2.5 text-caption transition-[color,background-color,border-color,scale] duration-200 ease-out hover:border-ink active:scale-[.97] aria-pressed:border-ink aria-pressed:bg-ink aria-pressed:text-paper">
                        {{ $cat }}<span class="tabular-nums opacity-70">{{ $n }}</span>
                    </button>
                @endforeach
            </div>

            <div id="archiveGrid" data-lb-group class="mt-12 columns-2 gap-3 md:columns-3 lg:columns-4">
                @foreach ($archive as $photo)
                    <button type="button" data-archive-item data-lb-item data-cat="{{ $photo['category'] }}"
                            data-full="/img/web/{{ $photo['id'] }}-{{ last($photo['widths']) }}.webp"
                            data-caption="{{ $photo['caption'] }}" data-alt="{{ $photo['alt'] }}"
                            aria-label="Ampliar: {{ $photo['caption'] }}"
                            @if ($loop->index >= $pageSize) hidden @endif
                            class="group mb-3 block w-full cursor-zoom-in break-inside-avoid overflow-hidden"
                            style="aspect-ratio: {{ $photo['w'] }} / {{ $photo['h'] }}">
                        <x-picture :photo="$photo" sizes="(min-width: 1024px) 25vw, (min-width: 768px) 33vw, 50vw" class="block size-full"
                                   imgClass="size-full object-cover transition-[scale] duration-700 ease-glide group-hover:scale-[1.03]" />
                    </button>
                @endforeach
            </div>

            <div class="mt-12 flex justify-center">
                <button type="button" id="archiveMore" data-page="{{ $pageSize }}" class="{{ $pillLight }}" @if ($archive->count() <= $pageSize) hidden @endif>
                    Ver más fotos
                </button>
            </div>
        </div>
    </section>

    <!-- 10 · CIERRE: sobre mí -->
    <section id="sobre-mi" data-nav="light" class="bg-paper pb-24 text-ink md:pb-38">
        <div class="{{ $wrap }} grid items-end gap-y-12 border-t border-rule-light pt-24 md:grid-cols-12 md:gap-x-8 md:pt-38">
            <div class="overflow-hidden md:col-span-5" data-reveal>
                <img src="/img/profile/foto_mark.jpeg" alt="Marco, fotógrafo" width="640" height="641"
                     loading="lazy" decoding="async" class="block aspect-square size-full bg-rule-light object-cover">
            </div>
            <div class="md:col-span-6 md:col-start-7" data-reveal=".1">
                <x-section-label>Sobre mí</x-section-label>
                <p class="mt-10 text-statement font-light">Ingeniero civil boliviano que no para de viajar.</p>
                <p class="mt-8 max-w-[48ch] text-base leading-[1.6] text-gray-light">
                    MarKual es boliviano, ingeniero civil de profesión y viajero de vocación. Entre volcanes, selvas y altiplanos, captura los paisajes que la mayoría no llega a ver — a pie, en bote, en helicóptero o caminando sin rumbo fijo. Amante de las montañas y de los caminos que ni sabía que existían.
                </p>
                <a href="#contacto" class="{{ $pillLight }} mt-10">Trabajemos juntos</a>
            </div>
        </div>
    </section>

    @include('partials.rutas')

    <!-- TESTIMONIOS: gente que hizo las rutas con Marco (mockup v2) -->
    @include('partials.testimonios')

    <!-- BLOG: los tres relatos más nuevos; la lista completa está en /blog -->
    @include('partials.blog')

    <!-- 10 · CIERRE: contacto sobre el salar -->
    @php $cta = $p->photo($story['cta']); @endphp
    <section id="contacto" data-band data-nav="dark" class="relative overflow-hidden bg-ink text-paper">
        <x-picture :photo="$cta" sizes="100vw" class="absolute inset-x-0 -top-[15%] block h-[130%]" imgClass="size-full object-cover" />
        <div class="absolute inset-0 bg-ink/70"></div>
        <div class="{{ $wrap }} relative py-24 md:py-38">
            <x-section-label tone="dark">Contacto</x-section-label>
            <h2 class="mt-10 max-w-[14ch] text-[clamp(2.75rem,7vw,7.5rem)] leading-[.95] font-light tracking-[-.035em]" data-reveal>
                Sigue el trabajo en tiempo real.
            </h2>
            <div class="mt-16 grid gap-y-12 md:mt-24 md:grid-cols-12 md:gap-x-8">
                <div class="md:col-span-4" data-reveal>
                    <p class="max-w-[38ch] text-base leading-[1.6] text-paper/80">
                        Expediciones en curso, detrás de cámara y el archivo completo.
                        El mejor lugar para colaborar o hacer una consulta es por mensaje directo.
                    </p>
                    <p class="mt-6 text-base">@markualko</p>
                    <p class="mt-2 text-base"><a href="mailto:{{ config('contacto.email') }}" class="text-paper/80 underline underline-offset-4 transition-opacity duration-200 ease-out hover:opacity-60">{{ config('contacto.email') }}</a></p>
                </div>
                <ul class="md:col-span-7 md:col-start-6" data-reveal=".1">
                    @foreach ([
                        ['https://www.instagram.com/markualko', 'Instagram'],
                        ['https://www.threads.net/@markualko', 'Threads'],
                        ['https://wa.me/'.config('contacto.whatsapp'), 'WhatsApp'],
                    ] as [$href, $name])
                        <li class="border-t border-paper/20 last:border-b">
                            <a href="{{ $href }}" target="_blank" rel="noopener"
                               class="group flex items-baseline justify-between py-6 text-[clamp(1.5rem,3vw,2.5rem)] font-light transition-opacity duration-200 ease-out hover:opacity-70">
                                {{ $name }}
                                <span class="text-xl transition-transform duration-200 ease-out group-hover:translate-x-1 group-hover:-translate-y-1" aria-hidden="true">↗</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    </main>

    @include('partials.footer')

    </div>{{-- /#page --}}

    @include('partials.lightbox')

    <script>
    // ── ARCHIVO: filtros y "ver más" ──
    const items = [...document.querySelectorAll('[data-archive-item]')];
    const filters = document.querySelectorAll('[data-archive-filter]');
    const more = document.getElementById('archiveMore');
    const PAGE = parseInt(more.dataset.page, 10);
    let current = 'all', shown = PAGE;

    function renderArchive(){
        const matching = items.filter(el => current === 'all' || el.dataset.cat === current);
        items.forEach(el => el.hidden = true);
        matching.slice(0, shown).forEach(el => el.hidden = false);
        more.hidden = matching.length <= shown;
        // el alto de la página cambió: los disparadores de scroll que vienen después se recalculan
        window.dispatchEvent(new Event('archive:resize'));
    }
    filters.forEach(btn => btn.addEventListener('click', () => {
        filters.forEach(b => b.setAttribute('aria-pressed', b === btn ? 'true' : 'false'));
        current = btn.dataset.archiveFilter; shown = PAGE;
        renderArchive();
    }));
    more.addEventListener('click', () => { shown += PAGE; renderArchive(); });

    </script>

</body>
</html>
