{{--
    Formulario de reserva (lead → WhatsApp). Lo usan el popup de rutas y la página de cada ruta;
    reserva.js lo maneja en los dos casos. Va sobre fondo oscuro.
    Variables: $rutas; opcional $rutaSel (slug elegido de entrada).
--}}
@php
    $rutaSel = old('ruta', $rutaSel ?? request('ruta'));
    $field = 'mt-2 block w-full rounded-none border-0 border-b border-paper/30 bg-transparent px-0 py-3 text-lg font-light text-paper [color-scheme:dark] transition-[border-color] duration-200 ease-out placeholder:text-gray-dark focus:border-paper focus:outline-none aria-invalid:border-[#ff9b8a]';
    $label = 'block text-caption text-gray-dark';
    $err = 'mt-2 text-caption text-[#ff9b8a]';
@endphp
<div id="reservaOk" tabindex="-1" hidden class="animate-lb-in focus:outline-none">
    <p class="text-[clamp(1.75rem,3vw,2.5rem)] leading-[1.05] font-light">Ya casi.</p>
    <p class="mt-6 max-w-[42ch] text-base leading-[1.6] text-paper/80">
        Tu mensaje está listo en WhatsApp. Si no se abrió solo, toca el botón y envíalo desde ahí.
    </p>
    <a id="reservaWa" href="https://wa.me/{{ config('contacto.whatsapp') }}" target="_blank" rel="noopener"
       class="mt-10 inline-flex items-center gap-2 rounded-full border border-paper px-[33px] py-[11px] text-base transition-[background-color,color,scale] duration-200 ease-out hover:bg-paper hover:text-ink active:scale-[.97]">
        Abrir WhatsApp <span aria-hidden="true">↗</span>
    </a>
</div>

<form id="reservaForm" action="{{ route('solicitudes.store') }}" method="POST" novalidate
      class="grid gap-x-6 gap-y-8 sm:grid-cols-2">
    @csrf
    <p class="text-base leading-[1.6] text-paper/80 sm:col-span-2">
        Completa los datos y se abre WhatsApp con el mensaje ya escrito. Solo tienes que enviarlo.
    </p>
    {{-- Honeypot: invisible para personas --}}
    <div class="absolute -left-[9999px]" aria-hidden="true">
        <label>No llenes este campo <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
    </div>

    <fieldset class="sm:col-span-2">
        <legend class="{{ $label }}">¿Qué necesitas?</legend>
        <div class="mt-4 flex flex-wrap gap-2">
            @foreach (['reservar' => 'Quiero reservar', 'cotizar' => 'Solo cotizar'] as $value => $text)
                <label class="cursor-pointer rounded-full border border-paper/30 px-5 py-2.5 text-base transition-[background-color,color,border-color,scale] duration-200 ease-out hover:border-paper active:scale-[.97] has-checked:border-paper has-checked:bg-paper has-checked:text-ink has-focus-visible:outline-2 has-focus-visible:outline-offset-4 has-focus-visible:outline-paper">
                    <input type="radio" name="tipo" value="{{ $value }}" class="sr-only" @checked(old('tipo', 'cotizar') === $value)>
                    {{ $text }}
                </label>
            @endforeach
        </div>
    </fieldset>

    <div class="sm:col-span-2">
        <label for="f-ruta" class="{{ $label }}">Ruta</label>
        <select id="f-ruta" name="ruta" required class="{{ $field }} [&_option]:bg-ink"
                aria-describedby="e-ruta" @error('ruta') aria-invalid="true" @enderror>
            <option value="" disabled @selected(! $rutaSel)>Elige una ruta</option>
            @foreach ($rutas as $slug => $ruta)
                <option value="{{ $slug }}" @selected($rutaSel === $slug)>{{ $ruta['titulo'] }} · {{ $ruta['duracion'] }}</option>
            @endforeach
            <option value="a-medida" @selected($rutaSel === 'a-medida')>Una ruta a medida</option>
        </select>
        <p id="e-ruta" data-error="ruta" class="{{ $err }}" @unless ($errors->has('ruta')) hidden @endunless>{{ $errors->first('ruta') }}</p>
    </div>

    <div>
        <label for="f-fecha" class="{{ $label }}">Fecha aproximada (opcional)</label>
        <input id="f-fecha" type="date" name="fecha" min="{{ now()->toDateString() }}" value="{{ old('fecha') }}" class="{{ $field }}"
               aria-describedby="e-fecha" @error('fecha') aria-invalid="true" @enderror>
        <p id="e-fecha" data-error="fecha" class="{{ $err }}" @unless ($errors->has('fecha')) hidden @endunless>{{ $errors->first('fecha') }}</p>
    </div>

    <div>
        <label for="f-personas" class="{{ $label }}">Personas</label>
        <select id="f-personas" name="personas" class="{{ $field }} [&_option]:bg-ink">
            @foreach ([...array_map('strval', range(1, 10)), '10+'] as $n)
                <option value="{{ $n }}" @selected(old('personas', '2') === $n)>{{ $n === '10+' ? 'Más de 10' : $n }}</option>
            @endforeach
        </select>
    </div>

    <div class="sm:col-span-2">
        <label for="f-nombre" class="{{ $label }}">Nombre</label>
        <input id="f-nombre" type="text" name="nombre" required autocomplete="name" maxlength="120" value="{{ old('nombre') }}" class="{{ $field }}"
               aria-describedby="e-nombre" @error('nombre') aria-invalid="true" @enderror>
        <p id="e-nombre" data-error="nombre" class="{{ $err }}" @unless ($errors->has('nombre')) hidden @endunless>{{ $errors->first('nombre') }}</p>
    </div>

    <div class="sm:col-span-2">
        <label for="f-mensaje" class="{{ $label }}">Algo más que deba saber (opcional)</label>
        <textarea id="f-mensaje" name="mensaje" rows="3" maxlength="2000" class="{{ $field }} resize-y"
                  placeholder="Experiencia en montaña, si viajas con niños, si tus fechas son flexibles…">{{ old('mensaje') }}</textarea>
    </div>

    <div class="sm:col-span-2">
        <button type="submit"
                class="inline-flex items-center gap-2 rounded-full border border-paper bg-paper px-[33px] py-[11px] text-base text-ink transition-[background-color,color,scale,opacity] duration-200 ease-out hover:bg-transparent hover:text-paper active:scale-[.97] disabled:pointer-events-none disabled:opacity-60">
            Continuar en WhatsApp
        </button>
    </div>
    <p id="reservaError" role="alert" class="{{ $err }} sm:col-span-2" hidden></p>
</form>
