<?php

namespace App\Http\Controllers;

use App\Models\Frame;
use App\Models\PhotoFilter;
use App\Models\PhotoLayout;
use App\Models\Sticker;
use App\Support\Entitlements;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StudioController extends Controller
{
    public function index()
    {
        return view('studio');
    }

    /**
     * Catalog for the studio. Frames, stickers and filters the user is NOT entitled to
     * are returned without their drawing data (config / svg), so the browser cannot
     * render or export them. Layout geometry is not sensitive and is always returned.
     */
    public function catalog(Request $request): JsonResponse
    {
        $rank = Entitlements::userRank($request->user());
        $locked = fn (?string $tier) => ! Entitlements::allows($rank, $tier);

        $layouts = PhotoLayout::active()->get()->map(fn ($l) => [
            'slug' => $l->slug, 'name' => $l->name, 'subtitle' => $l->subtitle, 'tier' => $l->tier,
            'locked' => $locked($l->tier), 'config' => $l->config,
        ]);

        $frames = Frame::active()->get()->map(function ($f) use ($locked) {
            $isLocked = $locked($f->tier);

            return [
                'slug' => $f->slug, 'name' => $f->name, 'category' => $f->category, 'tier' => $f->tier,
                'painter' => $isLocked ? null : $f->painter, 'locked' => $isLocked,
                'config' => $isLocked ? null : $f->config,
                'swatch' => array_slice($f->config['colors'] ?? ['#EAF4FF', '#8DBCE5'], 0, 2),
            ];
        });

        $stickers = Sticker::active()->get()->map(fn ($s) => [
            'slug' => $s->slug, 'name' => $s->name, 'category' => $s->category, 'tier' => $s->tier,
            'locked' => $locked($s->tier), 'svg' => $locked($s->tier) ? null : $s->svg,
        ]);

        $filters = PhotoFilter::active()->get()->map(fn ($f) => [
            'slug' => $f->slug, 'name' => $f->name, 'tier' => $f->tier,
            'locked' => $locked($f->tier), 'config' => $locked($f->tier) ? null : $f->config,
        ]);

        return response()->json([
            'tier' => Entitlements::tierName($rank),
            'rank' => $rank,
            'auth' => (bool) $request->user(),
            'features' => collect(config('aerosnap.features'))->map(fn ($t) => Entitlements::rankOf($t)),
            'layouts' => $layouts, 'frames' => $frames, 'stickers' => $stickers, 'filters' => $filters,
        ])->header('Cache-Control', 'private, no-store');
    }

    /** Server-side gate run before the browser renders and downloads the final image. */
    public function export(Request $request): JsonResponse
    {
        $data = $this->validateUsed($request);
        $violation = Entitlements::violation(Entitlements::userRank($request->user()), $data);

        if ($violation) {
            return response()->json($violation, 403);
        }

        return response()->json(['ok' => true]);
    }

    public static function usedRules(): array
    {
        return [
            'layout' => ['required', 'string', 'max:80'],
            'frame' => ['nullable', 'string', 'max:80'],
            'filter' => ['nullable', 'string', 'max:80'],
            'stickers' => ['nullable', 'array', 'max:60'],
            'stickers.*' => ['string', 'max:80'],
            'features' => ['nullable', 'array'],
            'features.*' => ['nullable'],
            'format' => ['required', 'in:png,jpeg'],
            'quality' => ['required', 'in:standard,high,ultra'],
        ];
    }

    private function validateUsed(Request $request): array
    {
        $data = $request->validate(self::usedRules());
        // Form-data booleans arrive as "0"/"1": normalise.
        $data['features'] = collect($data['features'] ?? [])->map(fn ($v) => filter_var($v, FILTER_VALIDATE_BOOLEAN))->all();

        return $data;
    }
}
