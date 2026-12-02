@props(['links', 'home' => '/', 'theme' => 'dark', 'soloEscritorio' => [], 'actual' => null, 'cta' => null])

{{--
    Barra principal: transparente sobre las bandas oscuras y clara (papel translúcido) sobre las
    claras; nav.js cambia data-theme según la banda que tiene debajo (data-nav). Logo a la izquierda,
    menú centrado y el enlace activo subrayado. 'actual' marca la página; en la portada, nav.js
    marca además la sección que se está viendo. 'cta' = [href, texto]: botón opcional a la derecha.
--}}
<header id="mainNav" data-theme="{{ $theme }}"
        class="group fixed inset-x-0 top-0 z-[200] border-b border-transparent text-paper transition-[color,background-color,border-color] duration-300 ease-out data-[theme=light]:border-rule-light data-[theme=light]:bg-paper/85 data-[theme=light]:text-ink data-[theme=light]:backdrop-blur-md">
    <nav aria-label="Principal" class="flex h-[64px] items-center justify-between gap-4 px-4 md:grid md:h-[72px] md:grid-cols-[1fr_auto_1fr] md:px-10">
        <a href="{{ $home }}" aria-label="markualko, inicio" class="block shrink-0">
            {{-- Logo crema; sobre la barra clara se oscurece con un filtro --}}
            <img src="/img/logos/markualko.svg" alt="markualko" width="2375" height="417"
                 class="h-7 w-auto transition-[filter] duration-300 ease-out group-data-[theme=light]:brightness-[.18] md:h-9">
        </a>

        {{-- En móvil no caben todos los enlaces junto al logo: los de $soloEscritorio se quedan fuera --}}
        <ul class="flex gap-5 text-sm font-medium whitespace-nowrap md:gap-7 md:text-base">
            @foreach ($links as $href => $text)
                <li @class(['hidden md:block' => in_array($href, $soloEscritorio)])>
                    <a href="{{ $href }}" data-nav-link @if ($href === $actual) aria-current="page" @endif
                       class="block border-b-2 border-transparent py-1 transition-[opacity,border-color] duration-200 ease-out hover:opacity-70 aria-[current=page]:border-current data-active:border-current">{{ $text }}</a>
                </li>
            @endforeach
        </ul>

        <div @class(['flex justify-end', 'hidden md:flex' => ! $cta])>
            @if ($cta)
                <a href="{{ $cta[0] }}" class="rounded-full border border-current px-4 py-1.5 text-sm font-medium whitespace-nowrap transition-[opacity,scale] duration-200 ease-out hover:opacity-70 active:scale-[.97] md:px-5 md:py-2">{{ $cta[1] }}</a>
            @endif
        </div>
    </nav>
</header>
