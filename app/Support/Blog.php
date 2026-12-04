<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Relatos del blog (config/blog.php), del más nuevo al más viejo, con el slug, la fecha legible
 * y los minutos de lectura ya calculados.
 */
class Blog
{
    public function all(): Collection
    {
        return collect(config('blog'))
            ->map(function ($post, $slug) {
                $texto = collect($post['cuerpo'])
                    ->map(fn ($b) => is_string($b) ? $b : ($b['h2'] ?? $b['cita'] ?? ''))
                    ->implode(' ');

                return $post + [
                    'slug' => $slug,
                    'fecha_legible' => Carbon::parse($post['fecha'])->locale('es')->translatedFormat('j \d\e F \d\e Y'),
                    // ~200 palabras por minuto, mínimo 1
                    'lectura' => max(1, (int) round(count(preg_split('/\s+/u', trim($texto))) / 200)),
                    'ejemplo' => $post['ejemplo'] ?? false,
                    'ruta' => $post['ruta'] ?? null,
                ];
            })
            ->sortByDesc('fecha');
    }

    public function find(string $slug): ?array
    {
        return $this->all()->get($slug);
    }
}
