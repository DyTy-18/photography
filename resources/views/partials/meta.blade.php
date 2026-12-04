{{-- Descripción y vista previa al compartir (WhatsApp, Instagram, Facebook...). Variables: $title, $description, $image, $canonical; opcional $ogUrl (si el enlace compartido no es el canonical) y $noindex (páginas con texto provisional). --}}
<meta name="description" content="{{ $description }}">
<link rel="canonical" href="{{ $canonical }}">
@if ($noindex ?? false)
    <meta name="robots" content="noindex">
@endif
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="icon" href="/favicon-96.png" type="image/png" sizes="96x96">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">
<meta property="og:type" content="website">
<meta property="og:locale" content="es_BO">
<meta property="og:site_name" content="MarKual">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ $ogUrl ?? $canonical }}">
@if ($image)
    <meta property="og:image" content="{{ $image }}">
    <meta name="twitter:card" content="summary_large_image">
@endif
