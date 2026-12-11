<?php

namespace App\Support;

use App\Models\Frame;
use App\Models\PhotoFilter;
use App\Models\PhotoLayout;
use App\Models\Sticker;
use App\Models\User;

/**
 * Single place that decides what a user may use in the studio.
 * Used by the catalog endpoint (to withhold locked assets) and by the
 * export / save endpoints (to reject designs that use locked items).
 */
class Entitlements
{
    public static function tiers(): array
    {
        return config('aerosnap.tiers');
    }

    public static function rankOf(?string $tier): int
    {
        return self::tiers()[$tier ?? 'free'] ?? 0;
    }

    public static function userRank(?User $user): int
    {
        return $user ? $user->tierRank() : 0;
    }

    public static function tierName(int $rank): string
    {
        return array_search($rank, self::tiers(), true) ?: 'free';
    }

    public static function allows(int $userRank, ?string $itemTier): bool
    {
        return $userRank >= self::rankOf($itemTier);
    }

    /**
     * Check a design summary against the user's rank.
     *
     * @param  array{layout:string,frame?:?string,filter?:?string,stickers?:array,features?:array,quality?:string}  $used
     * @return array{message:string,required:string,what:string}|null  null when everything is allowed
     */
    public static function violation(int $rank, array $used): ?array
    {
        $checks = [];

        $layout = PhotoLayout::active()->where('slug', $used['layout'])->first();
        $checks[] = [__('studio.what_layout', ['name' => $layout->name ?? $used['layout']]), $layout?->tier ?? 'premium', $layout !== null];

        if (! empty($used['frame'])) {
            $frame = Frame::active()->where('slug', $used['frame'])->first();
            $checks[] = [__('studio.what_frame', ['name' => $frame->name ?? $used['frame']]), $frame?->tier ?? 'premium', $frame !== null];
        }
        if (! empty($used['filter'])) {
            $filter = PhotoFilter::active()->where('slug', $used['filter'])->first();
            $checks[] = [__('studio.what_filter', ['name' => $filter->name ?? $used['filter']]), $filter?->tier ?? 'premium', $filter !== null];
        }
        $stickerSlugs = array_values(array_unique($used['stickers'] ?? []));
        if ($stickerSlugs) {
            $found = Sticker::active()->whereIn('slug', $stickerSlugs)->get()->keyBy('slug');
            foreach ($stickerSlugs as $slug) {
                $s = $found->get($slug);
                $checks[] = [__('studio.what_sticker', ['name' => $s->name ?? $slug]), $s?->tier ?? 'premium', $s !== null];
            }
        }
        foreach (config('aerosnap.features') as $feature => $tier) {
            if (! empty(($used['features'] ?? [])[$feature])) {
                $checks[] = [__('studio.features.'.$feature), $tier, true];
            }
        }
        $quality = $used['quality'] ?? 'standard';
        $checks[] = [__('studio.what_quality', ['name' => __('studio.quality.'.$quality)]), config('aerosnap.qualities')[$quality] ?? 'premium', isset(config('aerosnap.qualities')[$quality])];

        foreach ($checks as [$what, $tier, $exists]) {
            if (! $exists) {
                return ['message' => __('studio.unavailable', ['what' => $what]), 'required' => 'premium', 'what' => $what];
            }
            if (! self::allows($rank, $tier)) {
                return ['message' => __('studio.requires_plan', ['what' => $what, 'tier' => __('tiers.'.$tier)]), 'required' => $tier, 'what' => $what];
            }
        }

        return null;
    }
}
