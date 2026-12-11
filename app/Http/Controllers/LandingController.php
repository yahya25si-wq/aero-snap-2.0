<?php

namespace App\Http\Controllers;

use App\Models\Frame;
use App\Models\PhotoFilter;
use App\Models\PhotoLayout;
use App\Models\Plan;
use App\Models\Sticker;
use App\Models\Testimonial;

class LandingController extends Controller
{
    public function index()
    {
        $layout = PhotoLayout::active()->where('slug', 'classic-strip')->first();
        $frame = Frame::active()->where('slug', 'blue-classic')->first();

        return view('welcome', [
            'plans' => Plan::where('is_active', true)->orderBy('sort_order')->orderBy('price')->get(),
            'stats' => [
                'layouts' => PhotoLayout::active()->count(),
                'frames' => Frame::active()->count(),
                'stickers' => Sticker::active()->count(),
                'filters' => PhotoFilter::active()->count(),
            ],
            // Hero uses a free frame, so exposing its config is safe.
            'hero' => ['layout' => $layout?->config, 'frame' => $frame ? ['slug' => $frame->slug, 'painter' => $frame->painter, 'config' => $frame->config] : null],
            'testimonials' => Testimonial::where('is_published', true)->latest()->limit(3)->get(),
        ]);
    }
}
