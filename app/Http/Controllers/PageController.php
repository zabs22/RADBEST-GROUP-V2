<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Static content pages migrated from the original HTML site.
 */
class PageController extends Controller
{
    /** GET /about - formerly about.html */
    public function about(): View
    {
        return view('pages.about', [
            'wallColumns' => $this->galleryWall(columns: 3, perColumn: 8),
        ]);
    }

    /**
     * Photos for the About hero's moving gallery wall, taken from config/gallery.php.
     *
     * The categories are interleaved (coffee, trading, manufacturing, coffee, …) and
     * each row is rotated by one column, so every column mixes all three businesses.
     *
     * @return array<int, array<int, array{file: string, cat: string, label: string, caption: string, w: int, h: int}>>
     */
    private function galleryWall(int $columns, int $perColumn): array
    {
        $byCat = collect(config('gallery.photos'))->groupBy('cat')->map->values()->values();

        $mixed = collect();
        for ($i = 0, $max = $byCat->max(fn ($list) => $list->count()); $i < $max; $i++) {
            foreach ($byCat as $list) {
                if (isset($list[$i])) {
                    $mixed->push($list[$i]);
                }
            }
        }

        $wall = array_fill(0, $columns, []);
        foreach ($mixed->take($columns * $perColumn)->values() as $i => $photo) {
            $wall[($i + intdiv($i, $columns)) % $columns][] = $photo;
        }

        return $wall;
    }

    /** GET /coffee - formerly coffee.html */
    public function coffee(): View
    {
        return view('pages.coffee', [
            'origins' => config('coffee.origins'),
            'altitudeScale' => config('coffee.altitude_scale'),
        ]);
    }

    /** GET /manufacturing - formerly manufacturing.html */
    public function manufacturing(): View
    {
        return view('pages.manufacturing');
    }

    /** GET /trading - formerly trading.html */
    public function trading(): View
    {
        return view('pages.trading');
    }

    /** GET /gallery - formerly gallery.html */
    public function gallery(): View
    {
        $photos = collect(config('gallery.photos'));
        $byFile = $photos->keyBy('file');

        // One "chapter" card per business: three cover photos + the labels used in it
        $chapters = collect(config('gallery.categories'))->map(fn ($label, $cat) => [
            'label' => $label,
            'count' => $photos->where('cat', $cat)->count(),
            'tags' => $photos->where('cat', $cat)->pluck('label')->unique()->values()->all(),
            'covers' => collect(config("gallery.covers.$cat", []))->map(fn ($file) => $byFile[$file])->all(),
        ]);

        return view('pages.gallery', [
            'photos' => $photos,
            'categories' => config('gallery.categories'),
            'counts' => $photos->countBy('cat'),
            'chapters' => $chapters,
            'ring' => $this->galleryWall(columns: 1, perColumn: 12)[0],
        ]);
    }
}
