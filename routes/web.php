<?php

use App\Http\Controllers\SolicitudController;
use App\Http\Middleware\GuardarOrigen;
use App\Support\Portfolio;
use Illuminate\Support\Facades\Route;

Route::middleware(GuardarOrigen::class)->group(function () {
    Route::get('/', function (Portfolio $portfolio) {
        return view('welcome', [
            'p' => $portfolio,
            'story' => config('story'),
            'archive' => $portfolio->archive(),
            'rutas' => config('rutas'),
        ]);
    });

    // Slugs anteriores al mockup v2 (dic 2026): pueden estar compartidos por WhatsApp o redes
    foreach ([
        'salar' => 'salar-de-uyuni', 'amazonia' => 'pampas-del-yacuma', 'condoriri' => 'pico-austria',
        'sajama' => 'sajama-cosmico', 'illimani' => null,
    ] as $viejo => $nuevo) {
        Route::permanentRedirect("/rutas/{$viejo}", $nuevo ? "/rutas/{$nuevo}" : '/rutas');
    }

    // Rutas. /rutas/{slug} es el enlace que se comparte: las rutas listas tienen página propia;
    // las que están en preparación (y 'a-medida') abren su popup sobre la lista.
    Route::get('/rutas/{ruta?}', function (Portfolio $portfolio, ?string $ruta = null) {
        $rutas = config('rutas');
        abort_if($ruta !== null && $ruta !== 'a-medida' && ! isset($rutas[$ruta]), 404);

        if ($ruta && ($rutas[$ruta]['estado'] ?? null) === 'lista') {
            return view('ruta', ['p' => $portfolio, 'rutas' => $rutas, 'slug' => $ruta, 'ruta' => $rutas[$ruta]]);
        }

        return view('rutas', ['p' => $portfolio, 'rutas' => $rutas, 'abrir' => $ruta]);
    })->name('rutas');
});

Route::get('/sitemap.xml', function (Portfolio $portfolio) {
    $fotos = fn (array $ids) => collect($ids)->map(fn ($id) => $portfolio->ogImage($id))->filter()->values()->all();
    $listas = collect(config('rutas'))->filter(fn ($r) => $r['estado'] === 'lista');

    $paginas = [
        ['loc' => url('/'), 'fotos' => $fotos([config('story.hero.desktop'), ...$portfolio->archive()->pluck('id')])],
        ['loc' => route('rutas'), 'fotos' => $fotos($listas->pluck('foto')->all())],
        ...$listas->map(fn ($r, $slug) => [
            'loc' => route('rutas', $slug),
            'fotos' => $fotos([$r['foto'], ...($r['fotos'] ?? [])]),
        ])->values(),
    ];

    return response()->view('sitemap', ['paginas' => $paginas])->header('Content-Type', 'application/xml');
});

Route::post('/solicitudes',[SolicitudController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('solicitudes.store');
