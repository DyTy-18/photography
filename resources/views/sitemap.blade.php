{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
{{-- /sitemap.xml. Solo páginas indexables: portada, /rutas, las rutas 'lista' (las demás tienen canonical a /rutas) y los relatos del blog que no son de ejemplo. --}}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
@foreach ($paginas as $pagina)
    <url>
        <loc>{{ $pagina['loc'] }}</loc>
@foreach ($pagina['fotos'] as $foto)
        <image:image><image:loc>{{ $foto }}</image:loc></image:image>
@endforeach
    </url>
@endforeach
</urlset>
