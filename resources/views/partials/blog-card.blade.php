{{--
    Tarjeta de un relato (portada, /blog y "Más relatos"). Toda la tarjeta es clicable: el enlace
    del título se estira sobre ella con after:inset-0. Variables: $post, $p; opcionales $h
    (etiqueta del título), $sizes y $tone (light = sobre paper, dark = sobre ink).
--}}
@php
    $h ??= 'h3';
    $sizes ??= '(min-width: 1024px) 33vw, (min-width: 768px) 50vw, 100vw';
    $tone ??= 'light';
    $foto = $p->photo($post['foto']);
    $sub = $tone === 'dark' ? 'text-gray-dark' : 'text-gray-light';
@endphp
<article class="group relative flex flex-col">
    <div class="aspect-[3/2] overflow-hidden">
        @if ($foto)
            <x-picture :photo="$foto" :sizes="$sizes" class="block size-full"
                       imgClass="size-full object-cover transition-[scale] duration-700 ease-glide group-hover:scale-[1.03]" />
        @else
            <div @class(['size-full', 'bg-rule-light' => $tone === 'light', 'bg-ink-soft' => $tone === 'dark'])></div>
        @endif
    </div>
    <p class="mt-6 text-caption {{ $sub }}">
        {{ $post['categoria'] }} · <time datetime="{{ $post['fecha'] }}">{{ $post['fecha_legible'] }}</time> · {{ $post['lectura'] }} min
    </p>
    <{{ $h }} class="mt-3 text-[clamp(1.5rem,2.4vw,2rem)] leading-[1.1] font-light tracking-[-.02em]">
        <a href="{{ route('blog.post', $post['slug']) }}" class="after:absolute after:inset-0">{{ $post['titulo'] }}</a>
    </{{ $h }}>
    <p class="mt-4 max-w-[42ch] text-base leading-[1.6] {{ $sub }}">{{ $post['resumen'] }}</p>
    <span aria-hidden="true" @class([
        'mt-6 inline-flex items-baseline gap-2 self-start border-b pb-1 text-base transition-opacity duration-200 ease-out group-hover:opacity-60',
        'border-ink' => $tone === 'light', 'border-paper' => $tone === 'dark',
    ])>
        Leer el relato <span class="inline-block transition-transform duration-200 ease-out group-hover:translate-x-1">→</span>
    </span>
</article>
