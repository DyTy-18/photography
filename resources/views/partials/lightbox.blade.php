{{-- Lightbox: foto ampliada. Lo maneja resources/js/lightbox.js ([data-lb-item]). --}}
<div id="lightbox" role="dialog" aria-modal="true" aria-label="Foto ampliada"
     class="fixed inset-0 z-[2000] hidden flex-col bg-ink text-paper [&.open]:flex">
    <div class="flex items-center justify-between px-4 py-4 md:px-8 md:py-6">
        <span></span>
        <button type="button" id="lbClose"
                class="rounded-full border border-paper/30 px-5 py-2 text-caption transition-[border-color,background-color,color] duration-150 ease-out hover:border-paper hover:bg-paper hover:text-ink">Cerrar</button>
    </div>
    <div class="flex min-h-0 flex-1 items-center justify-center px-4 md:px-8">
        <img id="lbImg" src="" alt="" class="max-h-full max-w-full animate-lb-in object-contain">
    </div>
    <div class="flex items-center justify-between gap-4 px-4 py-4 md:px-8 md:py-6">
        <p id="lbCaption" class="text-base font-light"></p>
        <div class="flex gap-3">
            <button type="button" id="lbPrev" aria-label="Foto anterior"
                    class="rounded-full border border-paper/30 px-6 py-2 text-base transition-[border-color,background-color,color,scale] duration-150 ease-out hover:border-paper hover:bg-paper hover:text-ink active:scale-[.97]">&#8592;</button>
            <button type="button" id="lbNext" aria-label="Foto siguiente"
                    class="rounded-full border border-paper/30 px-6 py-2 text-base transition-[border-color,background-color,color,scale] duration-150 ease-out hover:border-paper hover:bg-paper hover:text-ink active:scale-[.97]">&#8594;</button>
        </div>
    </div>
</div>

