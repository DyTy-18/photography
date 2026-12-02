{{--
    Testimonios (config/testimonios.php), como en el mockup v2: foto vertical, cita en su idioma
    original, nombre, país, ruta y @. Variables: $p; opcional $wrap.
--}}
@php
    $wrap ??= 'mx-auto w-full max-w-[1280px] px-4 md:px-10';
    $rutasCfg = config('rutas');
@endphp
<section id="testimonios" data-nav="light" data-nav-owner="#experimenta" aria-labelledby="t-testimonios" class="bg-paper pb-24 text-ink md:pb-38">
    <div class="{{ $wrap }} border-t border-rule-light pt-24 md:pt-38">
        <p class="text-caption text-gray-light">Lo dijo alguien que fue</p>
        <h2 id="t-testimonios" class="mt-10 max-w-[16ch] text-statement font-light" data-reveal>Gente que subió conmigo.</h2>

        <ul class="mt-16 grid gap-x-8 gap-y-16 sm:grid-cols-2 md:mt-24 lg:grid-cols-3">
            @foreach (config('testimonios') as $t)
                @php
                    $foto = $p->photo($t['foto']);
                    $ruta = $rutasCfg[$t['ruta']] ?? null;
                @endphp
                <li data-reveal="{{ ($loop->index % 3) * .08 }}">
                    <figure class="flex h-full flex-col">
                        @if ($foto)
                            <div class="aspect-[4/5] overflow-hidden">
                                <x-picture :photo="$foto" sizes="(min-width: 1024px) 33vw, (min-width: 640px) 50vw, 100vw" class="block size-full" imgClass="size-full object-cover" />
                            </div>
                        @endif
                        <blockquote lang="{{ $t['lang'] }}" class="mt-8 text-[clamp(1.125rem,1.5vw,1.3rem)] leading-[1.5] font-light">
                            «{{ $t['texto'] }}»
                        </blockquote>
                        <figcaption class="mt-6 border-t border-rule-light pt-4 text-base">
                            {{ $t['nombre'] }} · {{ $t['pais'] }}
                            <span class="mt-1 block text-caption text-gray-light">
                                @if ($ruta && $ruta['estado'] === 'lista')
                                    <a href="{{ route('rutas', $t['ruta']) }}" class="underline underline-offset-4 transition-opacity duration-200 ease-out hover:opacity-60">{{ $ruta['titulo'] }}</a>
                                @else
                                    {{ $ruta['titulo'] ?? '' }}
                                @endif
                                · {{ $t['fecha'] }} ·
                                <a href="https://www.instagram.com/{{ $t['instagram'] }}/" target="_blank" rel="noopener" class="underline underline-offset-4 transition-opacity duration-200 ease-out hover:opacity-60">{{ '@'.$t['instagram'] }}</a>
                            </span>
                        </figcaption>
                    </figure>
                </li>
            @endforeach
        </ul>
    </div>
</section>
