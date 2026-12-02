<?php

namespace App\Support;

use Illuminate\Support\Collection;

/**
 * Junta el inventario (resources/data/inventario.json), las fotos extra que no vienen del xlsx
 * (resources/data/extra.json: rutas y testimonios), las versiones web generadas
 * (resources/data/photos.json) y el storyboard (config/story.php).
 */
class Portfolio
{
    private Collection $photos;

    public function __construct()
    {
        $inventario = collect(json_decode(file_get_contents(resource_path('data/inventario.json')), true))->keyBy('id');
        // Las extra no van al archivo: se usan solo donde se piden por ID
        $extra = collect(json_decode(file_get_contents(resource_path('data/extra.json')), true))
            ->map(fn ($p) => $p + ['shot' => 'Terrestre', 'storyboard' => null, 'duplicate_of' => null, 'discard' => false, 'extra' => true])
            ->keyBy('id');
        $inventario = $inventario->merge($extra);
        $web = json_decode(@file_get_contents(resource_path('data/photos.json')) ?: '{}', true);
        $captions = config('story.captions');
        $peaks = config('story.peaks');

        // Solo las fotos que ya tienen versión web
        $this->photos = $inventario
            ->filter(fn ($p) => isset($web[$p['id']]))
            ->map(function ($p) use ($web, $captions, $peaks) {
                $w = $web[$p['id']];
                $caption = $captions[$p['id']] ?? ($p['place'] ?: $p['category']);

                return $p + [
                    'w' => $w['w'], 'h' => $w['h'], 'widths' => $w['widths'], 'color' => $w['color'],
                    'caption' => $caption,
                    'peak' => $peaks[$p['id']] ?? null,
                    'alt' => $p['alt'] ?? trim($caption.', '.mb_strtolower($p['category']).($p['shot'] === 'Drone' ? ' (vista aérea)' : '')),
                ];
            });
    }

    public function photo(string $id): ?array
    {
        return $this->photos->get($id);
    }

    /** URL absoluta de una versión ~1200-1600px de la foto, para Open Graph (vista previa al compartir). */
    public function ogImage(string $id): ?string
    {
        $photo = $this->photo($id);
        if (! $photo) {
            return null;
        }
        $w = collect($photo['widths'])->filter(fn ($w) => $w <= 1600)->last() ?? last($photo['widths']);

        return url("/img/web/{$id}-{$w}.webp");
    }

    /** @param  array<string>  $ids */
    public function many(array $ids): array
    {
        return array_values(array_filter(array_map(fn ($id) => $this->photo($id), $ids)));
    }

    /** Todo lo que no está en el storyboard, sin duplicados ni descartes, agrupado por categoría. */
    public function archive(): Collection
    {
        return $this->photos
            ->filter(fn ($p) => ! $p['storyboard'] && ! $p['duplicate_of'] && ! $p['discard'] && empty($p['extra']))
            ->sortBy([['category', 'asc'], ['place', 'asc'], ['id', 'asc']])
            ->values();
    }
}
