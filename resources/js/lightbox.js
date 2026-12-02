// Lightbox (#lightbox, partials/lightbox): abre cualquier [data-lb-item] con data-full,
// data-alt y data-caption. Las flechas recorren los visibles de su grupo ([data-lb-group]):
// en el archivo respeta el filtro activo.

export function initLightbox() {
    const lightbox = document.getElementById('lightbox');
    if (!lightbox) return;
    const page = document.getElementById('page');
    const img = document.getElementById('lbImg');
    const caption = document.getElementById('lbCaption');
    const close = document.getElementById('lbClose');
    let list = [], idx = 0, lastFocus = null;

    function show(i) {
        if (!list.length) return;
        idx = (i + list.length) % list.length;
        const el = list[idx];
        img.src = el.dataset.full;
        img.alt = el.dataset.alt;
        // reinicia la entrada de la foto en cada cambio
        img.style.animation = 'none'; void img.getBoundingClientRect(); img.style.animation = '';
        caption.textContent = el.dataset.caption;
    }

    function open(el) {
        const group = el.closest('[data-lb-group]') ?? document;
        list = [...group.querySelectorAll('[data-lb-item]')].filter((x) => !x.hidden);
        lastFocus = document.activeElement;
        show(list.indexOf(el));
        lightbox.classList.add('open');
        if (page) page.inert = true;
        document.body.style.overflow = 'hidden';
        window.lenis?.stop();
        close.focus();
    }

    function hide() {
        if (!lightbox.classList.contains('open')) return;
        lightbox.classList.remove('open');
        if (page) page.inert = false;
        document.body.style.overflow = '';
        window.lenis?.start();
        lastFocus?.focus();
    }

    document.addEventListener('click', (e) => {
        const el = e.target.closest('[data-lb-item]');
        if (el) open(el);
    });
    close.addEventListener('click', hide);
    document.getElementById('lbPrev').addEventListener('click', () => show(idx - 1));
    document.getElementById('lbNext').addEventListener('click', () => show(idx + 1));
    document.addEventListener('keydown', (e) => {
        if (!lightbox.classList.contains('open')) return;
        if (e.key === 'Escape') hide();
        if (e.key === 'ArrowRight') show(idx + 1);
        if (e.key === 'ArrowLeft') show(idx - 1);
    });
}
