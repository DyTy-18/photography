// Barra principal (#mainNav):
// - cambia de tinta según la banda que pasa por debajo (data-nav="dark" | "light");
// - en la portada subraya el enlace de la sección que se está viendo. Solo mira los enlaces a
//   secciones de esta misma página (#id); 'actual' en el componente cubre el resto.

export function initNav() {
    const nav = document.getElementById('mainNav');
    if (!nav) return;
    tinta(nav);
    seccionActiva();
}

function tinta(nav) {
    const bands = [...document.querySelectorAll('[data-nav]')];
    if (!bands.length) return;
    let ticking = false;
    function update() {
        ticking = false;
        const y = nav.offsetHeight / 2;
        const band = bands.find((b) => { const r = b.getBoundingClientRect(); return r.top <= y && r.bottom > y; });
        if (band) nav.dataset.theme = band.dataset.nav;
    }
    addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(update); } }, { passive: true });
    addEventListener('resize', update, { passive: true });
    update();
}

function seccionActiva() {
    const links = [...document.querySelectorAll('#mainNav [data-nav-link][href^="#"]')];
    const pairs = links
        .map((a) => [a, document.getElementById(a.hash.slice(1))])
        .filter(([, section]) => section);
    if (!pairs.length) return;

    // Bloques que pertenecen al enlace de otra sección: el viaje empieza en #ciudades y sigue
    // por los capítulos hasta el archivo
    const owner = new Map(pairs.map(([a, s]) => [s, a]));
    const viaje = pairs.find(([a]) => a.hash === '#ciudades')?.[0];
    if (viaje) document.querySelectorAll('[data-chapter], #panoramica').forEach((s) => owner.set(s, viaje));
    // y secciones que se declaran parte de otra (data-nav-owner="#id-del-enlace")
    document.querySelectorAll('[data-nav-owner]').forEach((s) => {
        const a = pairs.find(([l]) => l.hash === s.dataset.navOwner)?.[0];
        if (a) owner.set(s, a);
    });

    const visible = new Set();
    const update = () => {
        // la primera sección visible en orden de página decide
        const current = [...owner.keys()].find((s) => visible.has(s));
        const active = current ? owner.get(current) : null;
        links.forEach((a) => a.toggleAttribute('data-active', a === active));
    };
    const io = new IntersectionObserver((entries) => {
        entries.forEach((e) => (e.isIntersecting ? visible.add(e.target) : visible.delete(e.target)));
        update();
    }, { rootMargin: '-40% 0px -55% 0px' }); // franja estrecha a media pantalla
    owner.forEach((_, s) => io.observe(s));
}
