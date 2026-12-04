@php
    // Página de una ruta lista (config/rutas.php, estado 'lista'). Variables: $slug, $ruta, $rutas, $p.
    $wrap = 'mx-auto w-full max-w-[1280px] px-4 md:px-10';
    $hero = $p->photo($ruta['foto']);
    $fotos = $p->many($ruta['fotos'] ?? []);
    $testimonio = $ruta['testimonio'] ? config("testimonios.{$ruta['testimonio']}") : null;
    $tFoto = $testimonio ? $p->photo($testimonio['foto']) : null;
    $otras = collect($rutas)->filter(fn ($r, $s) => $s !== $slug && $r['estado'] === 'lista')->take(3);
    $full = fn ($photo) => "/img/web/{$photo['id']}-".last($photo['widths']).'.webp';

    $ficha = array_filter([
        'Duración' => $ruta['duracion'],
        'Altitud máxima' => $ruta['altitud'] ?? null,
        'Dificultad' => $ruta['dificultad'] ? "{$ruta['dificultad']} de 5" : null,
        'Mejor época' => $ruta['mejor_epoca'] ?? null,
        'Punto de partida' => $ruta['partida'] ?? null,
    ]);
    // Migas: Viaje › región › ruta. La región enlaza a su capítulo si la portada lo tiene.
    $regiones = ['ciudades' => 'Ciudades', 'lago' => 'Lago', 'amazonia' => 'Amazonía', 'altiplano' => 'Altiplano',
        'sajama' => 'Sajama', 'lagunas' => 'Lagunas', 'cumbre' => 'Subida a la cumbre', 'salar' => 'Salar'];
    $region = $regiones[$ruta['region']] ?? 'Rutas';
    $regionEnPortada = in_array($ruta['region'], ['ciudades', 'lago', 'amazonia', 'altiplano', 'lagunas', 'cumbre', 'salar']); // TODO(fase 3): capítulo Sajama
    // Clases completas para que Tailwind las encuentre
    $fichaCols = [3 => 'md:grid-cols-3', 4 => 'md:grid-cols-4', 5 => 'md:grid-cols-5'][count($ficha)] ?? 'md:grid-cols-5';

    $title = "{$ruta['titulo']} · Rutas por Bolivia · MarKual";
    $description = "{$ruta['resumen']} {$ruta['duracion']}".($ruta['dificultad'] ? ", dificultad {$ruta['dificultad']} de 5" : '').'. Pide fechas por WhatsApp.';
    $canonical = route('rutas', $slug);

    $pill = 'inline-flex items-center gap-2 rounded-full border px-[33px] py-[11px] text-base transition-[background-color,color,scale] duration-200 ease-out active:scale-[.97]';
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    @include('partials.meta', ['image' => $p->ogImage($ruta['foto'])])
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'TouristTrip',
        'name' => $ruta['titulo'],
        'description' => $ruta['resumen'],
        'url' => $canonical,
        'image' => $p->ogImage($ruta['foto']),
        'touristType' => $ruta['tipo'],
        // Mismo @id que el Person de la portada
        'provider' => ['@type' => 'Person', '@id' => url('/').'#marco', 'name' => 'Marco', 'url' => url('/')],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=hanken-grotesk:300,400,500&display=swap" rel="stylesheet"/>
    <script>
        if (matchMedia('(prefers-reduced-motion: no-preference)').matches) document.documentElement.classList.add('motion-ok');
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-ink">

    <div id="page">

    <x-nav home="/" actual="/rutas" :cta="['#reservar', 'Reservar']" :soloEscritorio="['/#ciudades', '/blog', '/#archivo', '/#sobre-mi']" :links="[
        '/#ciudades' => 'Viaje', '/rutas' => 'Rutas', '/blog' => 'Blog', '/#archivo' => 'Archivo', '/#sobre-mi' => 'Sobre mí',
    ]" />

    <main>

    <!-- HERO: foto a sangre con parallax (data-band) y el texto encima, abajo a la izquierda.
         La ficha sigue debajo, en la misma banda oscura. -->
    <section data-nav="dark" aria-labelledby="ruta-titulo" class="bg-ink text-paper">
        <div data-band class="relative flex min-h-[86svh] items-end overflow-hidden">
            <x-picture :photo="$hero" sizes="100vw" priority class="absolute inset-x-0 -top-[15%] block h-[130%]" imgClass="size-full object-cover" />
            <div class="absolute inset-0 bg-[linear-gradient(to_top,rgb(12_12_11/.85)_0%,rgb(12_12_11/.25)_50%,transparent_75%),linear-gradient(to_bottom,rgb(12_12_11/.4)_0%,transparent_20%)]"></div>

            <div class="{{ $wrap }} relative pt-32 pb-12 md:pb-16">
                <div class="max-w-[820px]">
                    <nav aria-label="Ubicación" class="text-sm text-paper/75" data-reveal>
                        <a href="/" class="transition-colors duration-200 ease-out hover:text-paper">Viaje</a>
                        <span aria-hidden="true" class="mx-1.5">›</span>
                        @if ($regionEnPortada)
                            <a href="/#{{ $ruta['region'] }}" class="transition-colors duration-200 ease-out hover:text-paper">{{ $region }}</a>
                        @else
                            <span>{{ $region }}</span>
                        @endif
                        <span aria-hidden="true" class="mx-1.5">›</span>
                        <span aria-current="page" class="text-paper">{{ $ruta['titulo'] }}</span>
                    </nav>
                    <p class="kicker mt-6" data-reveal=".05">{{ $ruta['tipo'] }} · {{ $ruta['duracion'] }}</p>
                    <h1 id="ruta-titulo" class="mt-3 text-title font-light" data-reveal=".1">{{ $ruta['titulo'] }}</h1>
                    <p class="mt-6 max-w-[44ch] text-[clamp(1.125rem,1.6vw,1.375rem)] leading-[1.5] font-light text-paper/85" data-reveal=".15">{{ $ruta['resumen'] }}</p>
                </div>
            </div>
        </div>

        <div class="{{ $wrap }}">
            <dl aria-label="Ficha de la ruta" class="grid grid-cols-2 gap-x-8 gap-y-8 border-b border-rule-dark py-10 md:py-12 {{ $fichaCols }}">
                @foreach ($ficha as $dt => $dd)
                    <div data-reveal="{{ $loop->index * .05 }}">
                        <dt class="text-caption text-gray-dark">{{ $dt }}</dt>
                        <dd class="mt-2 text-[clamp(1.25rem,2vw,1.75rem)] leading-[1.15] font-light">{{ $dd }}</dd>
                        @if ($dt === 'Dificultad')
                            <div aria-hidden="true" class="mt-3 flex max-w-[120px] gap-1">
                                @for ($i = 1; $i <= 5; $i++)
                                    <span @class(['h-1 flex-1 rounded-full', 'bg-paper' => $i <= $ruta['dificultad'], 'bg-rule-dark' => $i > $ruta['dificultad']])></span>
                                @endfor
                            </div>
                        @endif
                    </div>
                @endforeach
            </dl>
            <div class="h-16 md:h-20"></div>
        </div>
    </section>

    <!-- EL RECORRIDO: hitos a la izquierda (fijos al hacer scroll en escritorio) y el relato a la derecha -->
    <section data-nav="light" aria-labelledby="recorrido" class="bg-paper text-ink">
        <div class="{{ $wrap }} grid gap-y-12 py-24 md:grid-cols-12 md:gap-x-8 md:py-32">
            <div class="md:col-span-4">
                <div class="md:sticky md:top-28">
                    <x-section-label id="recorrido">El recorrido</x-section-label>
                    @if (! empty($ruta['hitos']))
                        {{-- La línea se dibuja tramo a tramo con el scroll (story.js → hitos); sin movimiento se ve completa --}}
                        <ol data-hitos class="mt-10">
                            @foreach ($ruta['hitos'] as $hito)
                                @php $top = ! empty($hito['destacado']); @endphp
                                <li class="relative pb-7 pl-8 last:pb-0" data-reveal="{{ $loop->index * .06 }}">
                                    @unless ($loop->last)
                                        {{-- Tramo hasta el punto siguiente: gris de fondo y, encima, el que se dibuja --}}
                                        <span aria-hidden="true" class="absolute top-[1rem] -bottom-[.3rem] left-[5px] w-px bg-rule-light"></span>
                                        <span aria-hidden="true" data-hitos-seg class="absolute top-[1rem] -bottom-[.3rem] left-[5px] w-px origin-top bg-ink"></span>
                                    @endunless
                                    <span aria-hidden="true" @class([
                                        'absolute top-[.3rem] left-0 size-[11px] rounded-full border border-ink',
                                        'bg-ink' => $top, 'bg-paper' => ! $top,
                                    ])></span>
                                    <p class="text-caption text-gray-light">{{ $hito['cuando'] }}</p>
                                    <p @class(['mt-1 leading-[1.3] font-light', 'text-xl' => $top, 'text-lg' => ! $top])>{{ $hito['que'] }}</p>
                                </li>
                            @endforeach
                        </ol>
                    @endif
                </div>
            </div>
            <div class="space-y-6 md:col-span-7 md:col-start-6">
                @foreach ($ruta['recorrido'] as $parrafo)
                    <p @class(['max-w-[58ch]', 'text-[clamp(1.25rem,2vw,1.6rem)] leading-[1.45] font-light' => $loop->first, 'text-base leading-[1.7] text-gray-light' => ! $loop->first]) data-reveal>{{ $parrafo }}</p>
                @endforeach
            </div>
        </div>

        @if (! empty($ruta['itinerario']))
            {{-- Itinerario: una columna por día, a todo el ancho --}}
            <div class="{{ $wrap }} border-t border-rule-light py-24 md:py-32">
                <x-section-label>Día por día</x-section-label>
                <ol class="mt-12 grid gap-x-8 gap-y-14 {{ count($ruta['itinerario']) >= 3 ? 'md:grid-cols-3' : 'md:grid-cols-2' }}">
                    @foreach ($ruta['itinerario'] as $dia)
                        <li class="border-t border-ink pt-6" data-reveal="{{ $loop->index * .08 }}">
                            <p class="text-caption text-gray-light">{{ $dia['dia'] }}</p>
                            <h3 class="mt-2 max-w-[20ch] text-[clamp(1.25rem,2vw,1.6rem)] leading-[1.2] font-light">{{ $dia['titulo'] }}</h3>
                            <ul class="mt-6 space-y-3 text-base leading-[1.6] text-gray-light">
                                @foreach ($dia['pasos'] as $paso)
                                    <li class="flex gap-3"><span aria-hidden="true">—</span><span>{{ $paso }}</span></li>
                                @endforeach
                            </ul>
                        </li>
                    @endforeach
                </ol>
            </div>
        @endif
    </section>

    <!-- QUÉ VAS A VER: galería sobre banda oscura, abre el lightbox -->
    @if ($fotos)
        <section data-nav="dark" aria-labelledby="galeria" class="bg-ink py-24 text-paper md:py-32">
            <div class="{{ $wrap }}">
                <div class="flex items-baseline justify-between">
                    <x-section-label id="galeria" tone="dark">Qué vas a ver</x-section-label>
                    <p class="text-caption text-gray-dark">{{ count($fotos) }} {{ count($fotos) === 1 ? 'foto' : 'fotos' }}</p>
                </div>
                <div data-lb-group @class(['mt-12 gap-3', 'columns-2 md:columns-3' => count($fotos) > 2, 'grid sm:grid-cols-2' => count($fotos) <= 2])>
                    @foreach ($fotos as $foto)
                        <button type="button" data-lb-item data-full="{{ $full($foto) }}" data-caption="{{ $foto['caption'] }}" data-alt="{{ $foto['alt'] }}"
                                aria-label="Ampliar: {{ $foto['caption'] }}" data-reveal="{{ ($loop->index % 3) * .06 }}"
                                class="group mb-3 block w-full cursor-zoom-in break-inside-avoid overflow-hidden"
                                style="aspect-ratio: {{ $foto['w'] }} / {{ $foto['h'] }}">
                            <x-picture :photo="$foto" sizes="(min-width: 768px) 33vw, 50vw" class="block size-full"
                                       imgClass="size-full object-cover transition-[scale] duration-700 ease-glide group-hover:scale-[1.03]" />
                        </button>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- QUÉ ESPERAR (+ equipo, si lo hay) -->
    <section data-nav="light" aria-labelledby="esperar" class="bg-paper text-ink">
        <div class="{{ $wrap }} py-24 md:py-32">
            <x-section-label id="esperar">Qué esperar</x-section-label>
            <div class="mt-12 grid gap-x-8 gap-y-12 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($ruta['esperar'] as $tema => $texto)
                    <div class="border-t border-rule-light pt-6" data-reveal="{{ ($loop->index % 3) * .06 }}">
                        <h3 class="text-xl font-light">{{ $tema }}</h3>
                        <p class="mt-3 max-w-[44ch] text-base leading-[1.6] text-gray-light">{{ $texto }}</p>
                    </div>
                @endforeach
            </div>

            @if (! empty($ruta['equipo']))
                <div class="mt-24 grid gap-y-8 border-t border-rule-light pt-12 md:grid-cols-12 md:gap-x-8">
                    <h3 class="text-xl font-light md:col-span-3">Equipo de foto recomendado</h3>
                    <ul class="grid gap-x-8 gap-y-3 text-base leading-[1.6] text-gray-light sm:grid-cols-2 md:col-span-8 md:col-start-5" data-reveal>
                        @foreach ($ruta['equipo'] as $item)
                            <li class="flex gap-3"><span aria-hidden="true">—</span><span>{{ $item }}</span></li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </section>

    <!-- TESTIMONIO de alguien que hizo esta ruta -->
    @if ($testimonio && $tFoto)
        <section data-nav="light" aria-labelledby="testimonio" class="bg-paper text-ink">
            <div class="{{ $wrap }} grid items-center gap-y-10 border-t border-rule-light py-24 md:grid-cols-12 md:gap-x-8 md:py-32">
                <div class="overflow-hidden md:col-span-4" data-reveal>
                    <x-picture :photo="$tFoto" sizes="(min-width: 768px) 33vw, 100vw" class="block aspect-[4/5]" imgClass="size-full object-cover" />
                </div>
                <figure class="md:col-span-7 md:col-start-6" data-reveal=".1">
                    <x-section-label id="testimonio">Lo dijo alguien que fue</x-section-label>
                    <blockquote lang="{{ $testimonio['lang'] }}" class="mt-10 text-[clamp(1.5rem,2.8vw,2.5rem)] leading-[1.25] font-light tracking-[-.015em]">
                        «{{ $testimonio['texto'] }}»
                    </blockquote>
                    <figcaption class="mt-8 text-base">
                        {{ $testimonio['nombre'] }} · {{ $testimonio['pais'] }}
                        <span class="mt-1 block text-caption text-gray-light">
                            {{ $ruta['titulo'] }} · {{ $testimonio['fecha'] }} ·
                            <a href="https://www.instagram.com/{{ $testimonio['instagram'] }}/" target="_blank" rel="noopener" class="underline underline-offset-4 transition-opacity duration-200 ease-out hover:opacity-60">{{ '@'.$testimonio['instagram'] }}</a>
                        </span>
                    </figcaption>
                </figure>
            </div>
        </section>
    @endif

    <!-- RESERVAR: el formulario de siempre, con esta ruta ya elegida -->
    <section id="reservar" data-nav="dark" aria-labelledby="t-reservar" class="scroll-mt-16 bg-ink text-paper">
        <div class="{{ $wrap }} grid gap-y-12 py-24 md:grid-cols-12 md:gap-x-8 md:py-32">
            <div class="md:col-span-5">
                <x-section-label tone="dark">Reservar</x-section-label>
                <h2 id="t-reservar" class="mt-10 max-w-[12ch] text-[clamp(2.25rem,4.6vw,4.5rem)] leading-[.95] font-light tracking-[-.03em]" data-reveal>
                    ¿Quieres hacer esta ruta?
                </h2>
                <p class="mt-8 max-w-[38ch] text-base leading-[1.6] text-paper/80" data-reveal=".1">
                    Dime cuándo y cuántos van, y lo conversamos por WhatsApp. Pedir información no te compromete a nada.
                </p>
            </div>
            <div class="md:col-span-6 md:col-start-7" data-reveal=".1">
                @include('partials.reserva-form', ['rutaSel' => $slug])
            </div>
        </div>
    </section>

    <!-- OTRAS RUTAS -->
    @if ($otras->isNotEmpty())
        <section data-nav="light" aria-labelledby="otras" class="bg-paper text-ink">
            <div class="{{ $wrap }} py-24 md:py-32">
                <div class="flex items-baseline justify-between gap-6">
                    <x-section-label id="otras">Otras rutas</x-section-label>
                    <a href="/rutas" class="text-caption underline underline-offset-4 transition-opacity duration-200 ease-out hover:opacity-60">Ver todas</a>
                </div>
                <ul class="mt-12 grid gap-x-8 gap-y-14 md:grid-cols-3">
                    @foreach ($otras as $s => $r)
                        @php $f = $p->photo($r['foto']); @endphp
                        <li class="group relative" data-reveal="{{ $loop->index * .08 }}">
                            <div class="aspect-[4/3] overflow-hidden">
                                <x-picture :photo="$f" sizes="(min-width: 768px) 33vw, 100vw" class="block size-full"
                                           imgClass="size-full object-cover transition-[scale] duration-700 ease-glide group-hover:scale-[1.03]" />
                            </div>
                            <p class="mt-5 text-caption text-gray-light">{{ $r['duracion'] }}@if ($r['dificultad']) · dificultad {{ $r['dificultad'] }} de 5 @endif</p>
                            <h3 class="mt-2 text-[clamp(1.4rem,2vw,1.75rem)] leading-[1.1] font-light tracking-[-.02em]">
                                <a href="{{ route('rutas', $s) }}" class="after:absolute after:inset-0">{{ $r['titulo'] }}</a>
                            </h3>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    </main>

    @include('partials.footer')

    </div>{{-- /#page --}}

    @include('partials.lightbox')

</body>
</html>
