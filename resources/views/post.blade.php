@php
    // Página de un relato del blog (config/blog.php). Variables: $post, $posts, $p.
    $wrap = 'mx-auto w-full max-w-[1280px] px-4 md:px-10';
    $hero = $p->photo($post['foto']);
    $ruta = $post['ruta'] ? config("rutas.{$post['ruta']}") : null;
    $rutaFoto = $ruta && $ruta['foto'] ? $p->photo($ruta['foto']) : null;
    $otros = $posts->reject(fn ($o) => $o['slug'] === $post['slug'])->take(3);
    $full = fn ($photo) => "/img/web/{$photo['id']}-".last($photo['widths']).'.webp';
    $canonical = route('blog.post', $post['slug']);
    $title = "{$post['titulo']} · Blog · MarKual";
    $pill = 'inline-flex items-center gap-2 rounded-full border px-[33px] py-[11px] text-base transition-[background-color,color,scale] duration-200 ease-out active:scale-[.97]';
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    @include('partials.meta', [
        'description' => $post['resumen'],
        'image' => $p->ogImage($post['foto']),
        'noindex' => $post['ejemplo'],
    ])
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'BlogPosting',
        'headline' => $post['titulo'],
        'description' => $post['resumen'],
        'datePublished' => $post['fecha'],
        'inLanguage' => 'es',
        'url' => $canonical,
        'image' => $p->ogImage($post['foto']),
        // Mismo @id que el Person de la portada
        'author' => ['@type' => 'Person', '@id' => url('/').'#marco', 'name' => 'Marco', 'url' => url('/')],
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

    <x-nav home="/" actual="/blog" :soloEscritorio="['/#ciudades', '/#archivo', '/#sobre-mi']" :links="[
        '/#ciudades' => 'Viaje', '/rutas' => 'Rutas', '/blog' => 'Blog', '/#archivo' => 'Archivo', '/#sobre-mi' => 'Sobre mí', '/#contacto' => 'Contacto',
    ]" />

    <main>

    <!-- HERO: foto a sangre con parallax (data-band), como en las rutas -->
    <section data-nav="dark" aria-labelledby="post-titulo" class="bg-ink text-paper">
        <div data-band class="relative flex min-h-[80svh] items-end overflow-hidden">
            @if ($hero)
                <x-picture :photo="$hero" sizes="100vw" priority class="absolute inset-x-0 -top-[15%] block h-[130%]" imgClass="size-full object-cover" />
            @endif
            <div class="absolute inset-0 bg-[linear-gradient(to_top,rgb(12_12_11/.85)_0%,rgb(12_12_11/.25)_50%,transparent_75%),linear-gradient(to_bottom,rgb(12_12_11/.4)_0%,transparent_20%)]"></div>

            <div class="{{ $wrap }} relative pt-32 pb-12 md:pb-16">
                <div class="max-w-[880px]">
                    <nav aria-label="Ubicación" class="text-sm text-paper/75" data-reveal>
                        <a href="{{ route('blog') }}" class="transition-colors duration-200 ease-out hover:text-paper">Blog</a>
                        <span aria-hidden="true" class="mx-1.5">›</span>
                        <span aria-current="page" class="text-paper">{{ $post['categoria'] }}</span>
                    </nav>
                    <p class="kicker mt-6" data-reveal=".05">
                        <time datetime="{{ $post['fecha'] }}">{{ $post['fecha_legible'] }}</time> · {{ $post['lectura'] }} min de lectura
                    </p>
                    <h1 id="post-titulo" class="mt-3 text-title font-light" data-reveal=".1">{{ $post['titulo'] }}</h1>
                    <p class="mt-6 max-w-[48ch] text-[clamp(1.125rem,1.6vw,1.375rem)] leading-[1.5] font-light text-paper/85" data-reveal=".15">{{ $post['resumen'] }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- EL RELATO: datos a la izquierda (fijos en escritorio) y el texto a la derecha -->
    <article data-nav="light" aria-labelledby="post-titulo" class="bg-paper text-ink">
        <div class="{{ $wrap }} grid gap-y-12 py-24 md:grid-cols-12 md:gap-x-8 md:py-32">
            <aside class="md:col-span-3">
                <dl class="grid grid-cols-2 gap-6 border-t border-rule-light pt-6 md:sticky md:top-28 md:grid-cols-1">
                    <div>
                        <dt class="text-caption text-gray-light">Escrito por</dt>
                        <dd class="mt-1 text-base">Marco · <a href="https://www.instagram.com/markualko" target="_blank" rel="noopener" class="underline underline-offset-4 transition-opacity duration-200 ease-out hover:opacity-60">@markualko</a></dd>
                    </div>
                    <div>
                        <dt class="text-caption text-gray-light">Publicado</dt>
                        <dd class="mt-1 text-base"><time datetime="{{ $post['fecha'] }}">{{ $post['fecha_legible'] }}</time></dd>
                    </div>
                    <div>
                        <dt class="text-caption text-gray-light">Tema</dt>
                        <dd class="mt-1 text-base">{{ $post['categoria'] }}</dd>
                    </div>
                    @if ($ruta)
                        <div>
                            <dt class="text-caption text-gray-light">Ruta</dt>
                            <dd class="mt-1 text-base"><a href="{{ route('rutas', $post['ruta']) }}" class="underline underline-offset-4 transition-opacity duration-200 ease-out hover:opacity-60">{{ $ruta['titulo'] }}</a></dd>
                        </div>
                    @endif
                </dl>
            </aside>

            <div data-lb-group class="md:col-span-8 md:col-start-5">
                @foreach ($post['cuerpo'] as $bloque)
                    @if (is_string($bloque))
                        <p @class([
                            'max-w-[62ch]',
                            'text-[clamp(1.25rem,2vw,1.6rem)] leading-[1.45] font-light' => $loop->first,
                            'mt-6 text-[1.0625rem] leading-[1.75] text-gray-light' => ! $loop->first,
                        ]) data-reveal>{{ $bloque }}</p>
                    @elseif (isset($bloque['h2']))
                        <h2 class="mt-16 max-w-[24ch] text-[clamp(1.5rem,2.4vw,2rem)] leading-[1.15] font-light tracking-[-.02em] md:mt-20" data-reveal>{{ $bloque['h2'] }}</h2>
                    @elseif (isset($bloque['cita']))
                        <blockquote class="my-16 max-w-[30ch] border-t border-ink pt-8 text-[clamp(1.5rem,2.8vw,2.25rem)] leading-[1.25] font-light tracking-[-.015em] md:my-20" data-reveal>
                            {{ $bloque['cita'] }}
                        </blockquote>
                    @elseif (isset($bloque['foto']) && ($foto = $p->photo($bloque['foto'])))
                        <figure class="my-12 md:my-16" data-reveal>
                            <button type="button" data-lb-item data-full="{{ $full($foto) }}" data-caption="{{ $foto['caption'] }}" data-alt="{{ $foto['alt'] }}"
                                    aria-label="Ampliar: {{ $foto['caption'] }}"
                                    class="group block w-full cursor-zoom-in overflow-hidden" style="aspect-ratio: {{ $foto['w'] }} / {{ $foto['h'] }}">
                                <x-picture :photo="$foto" sizes="(min-width: 768px) 66vw, 100vw" class="block size-full"
                                           imgClass="size-full object-cover transition-[scale] duration-700 ease-glide group-hover:scale-[1.03]" />
                            </button>
                            <figcaption class="mt-4 text-caption text-gray-light">{{ $foto['caption'] }}</figcaption>
                        </figure>
                    @endif
                @endforeach
            </div>
        </div>
    </article>

    <!-- LA RUTA DEL RELATO: lleva a su página (o a su popup, si está en preparación) -->
    @if ($ruta)
        <section data-nav="dark" aria-labelledby="t-ruta" class="bg-ink text-paper">
            <div class="{{ $wrap }} grid items-center gap-y-10 py-24 md:grid-cols-12 md:gap-x-8 md:py-32">
                @if ($rutaFoto)
                    <div class="aspect-[4/3] overflow-hidden md:col-span-6" data-reveal>
                        <x-picture :photo="$rutaFoto" sizes="(min-width: 768px) 50vw, 100vw" class="block size-full" imgClass="size-full object-cover" />
                    </div>
                @endif
                <div class="md:col-span-5 md:col-start-8" data-reveal=".1">
                    <x-section-label tone="dark">Haz esta ruta conmigo</x-section-label>
                    <h2 id="t-ruta" class="mt-10 text-title font-light">{{ $ruta['titulo'] }}</h2>
                    <p class="mt-4 text-caption text-gray-dark">{{ $ruta['duracion'] }}@if ($ruta['dificultad'] ?? null) · dificultad {{ $ruta['dificultad'] }} de 5 @endif</p>
                    <p class="mt-6 max-w-[40ch] text-base leading-[1.6] text-paper/80">{{ $ruta['resumen'] }}</p>
                    <a href="{{ route('rutas', $post['ruta']) }}" class="{{ $pill }} mt-10 border-paper hover:bg-paper hover:text-ink">
                        {{ $ruta['estado'] === 'lista' ? 'Ver la ruta' : 'Avísame cuando esté lista' }}
                    </a>
                </div>
            </div>
        </section>
    @endif

    <!-- MÁS RELATOS -->
    @if ($otros->isNotEmpty())
        <section data-nav="light" aria-labelledby="t-otros" class="bg-paper text-ink">
            <div class="{{ $wrap }} py-24 md:py-32">
                <div class="flex items-baseline justify-between gap-6">
                    <x-section-label id="t-otros">Más relatos</x-section-label>
                    <a href="{{ route('blog') }}" class="text-caption underline underline-offset-4 transition-opacity duration-200 ease-out hover:opacity-60">Ver todos</a>
                </div>
                <ul class="mt-12 grid gap-x-8 gap-y-16 md:grid-cols-3">
                    @foreach ($otros as $otro)
                        <li data-reveal="{{ $loop->index * .08 }}">
                            @include('partials.blog-card', ['post' => $otro, 'sizes' => '(min-width: 768px) 33vw, 100vw'])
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
