<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function privacy()
    {
        return view('pages.legal', ['title' => __('pages.privacy.title'), 'updated' => __('pages.privacy.date'), 'sections' => __('pages.privacy.s')]);
    }

    public function terms()
    {
        return view('pages.legal', ['title' => __('pages.terms.title'), 'updated' => __('pages.terms.date'), 'sections' => __('pages.terms.s')]);
    }

    public function contact()
    {
        $email = config('aerosnap.contact_email');

        return view('pages.legal', [
            'title' => __('pages.contact.title'),
            'sections' => [__('pages.contact.h') => [$email ? __('pages.contact.with_email', ['email' => $email]) : __('pages.contact.no_email')]],
        ]);
    }
}
