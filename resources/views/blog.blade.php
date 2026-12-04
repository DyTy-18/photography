@php
    // /blog: el relato más nuevo destacado y el resto en cuadrícula. Variables: $posts, $p.
    $wrap = 'mx-auto w-full max-w-[1280px] px-4 md:px-10';
    $destacado = $posts->first();
    $resto = $posts->slice(1);
    $title = 'Blog: relatos del camino por Bolivia · MarKual';
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    @include('partials.meta', [
        'description' => 'Relatos, guías y consejos de foto de Marco: montaña, salar, Amazonía y las rutas que hace por Bolivia.',
        'canonical' => route('blog'),
        'image' => $destacado ? $p->ogImage($destacado['foto']) : null,
        // Mientras todos los relatos sean de ejemplo, la lista tampoco se indexa
        'noindex' => $posts->every(fn ($post) => $post['ejemplo']),
    ])
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=hanken-grotesk:300,400,500&display=swap" rel="stylesheet"/>
    <script>
        if (matchMedia('(prefers-reduced-motion: no-preference)').matches) document.documentElement.classList.add('motion-ok');
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-paper">

    <div id="page">

    <x-nav home="/" theme="light" actual="/blog" :soloEscritorio="['/#ciudades', '/#archivo', '/#sobre-mi']" :links="[
        '/#ciudades' => 'Viaje', '/rutas' => 'Rutas', '/blog' => 'Blog', '/#archivo' => 'Archivo', '/#sobre-mi' => 'Sobre mí', '/#contacto' => 'Contacto',
    ]" />

    <main>
        <section data-nav="light" class="bg-paper pb-24 text-ink md:pb-38">
            <div class="{{ $wrap }} pt-36 md:pt-48">
                <p class="text-caption">Blog</p>
                <div class="mt-10 grid gap-y-8 md:grid-cols-12 md:gap-x-8">
                    <h1 class="max-w-[14ch] text-statement font-light md:col-span-7" data-reveal>Relatos del camino.</h1>
                    <p class="max-w-[42ch] text-base leading-[1.6] text-gray-light md:col-span-4 md:col-start-9 md:self-end" data-reveal=".1">
                        Lo que no entra en una foto: cómo llegué, qué salió mal, qué llevar y qué haría distinto la próxima vez.
                    </p>
                </div>

                @if ($destacado)
                    {{-- El más nuevo, a lo ancho: foto grande a la izquierda y el texto abajo a la derecha --}}
                    @php $foto = $p->photo($destacado['foto']); @endphp
                    <article class="group relative mt-16 grid gap-y-8 md:mt-24 md:grid-cols-12 md:gap-x-8" data-reveal>
                        <div class="aspect-[3/2] overflow-hidden md:col-span-8">
                            @if ($foto)
                                <x-picture :photo="$foto" sizes="(min-width: 768px) 66vw, 100vw" priority class="block size-full"
                                           imgClass="size-full object-cover transition-[scale] duration-700 ease-glide group-hover:scale-[1.03]" />
                            @endif
                        </div>
                        <div class="md:col-span-4 md:self-end">
                            <p class="text-caption text-gray-light">
                                {{ $destacado['categoria'] }} · <time datetime="{{ $destacado['fecha'] }}">{{ $destacado['fecha_legible'] }}</time> · {{ $destacado['lectura'] }} min
                            </p>
                            <h2 class="mt-3 text-[clamp(1.75rem,3vw,2.75rem)] leading-[1.05] font-light tracking-[-.025em]">
                                <a href="{{ route('blog.post', $destacado['slug']) }}" class="after:absolute after:inset-0">{{ $destacado['titulo'] }}</a>
                            </h2>
                            <p class="mt-4 max-w-[42ch] text-base leading-[1.6] text-gray-light">{{ $destacado['resumen'] }}</p>
                            <span aria-hidden="true" class="mt-6 inline-flex items-baseline gap-2 border-b border-ink pb-1 text-base transition-opacity duration-200 ease-out group-hover:opacity-60">
                                Leer el relato <span class="inline-block transition-transform duration-200 ease-out group-hover:translate-x-1">→</span>
                            </span>
                        </div>
                    </article>
                @endif

                @if ($resto->isNotEmpty())
                    <ul class="mt-24 grid gap-x-8 gap-y-16 border-t border-rule-light pt-16 md:mt-32 md:grid-cols-2 md:pt-24 lg:grid-cols-3">
                        @foreach ($resto as $post)
                            <li data-reveal="{{ ($loop->index % 3) * .08 }}">
                                @include('partials.blog-card', ['post' => $post, 'h' => 'h2'])
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </section>
    </main>

    @include('partials.footer')

    </div>{{-- /#page --}}

</body>
</html>
