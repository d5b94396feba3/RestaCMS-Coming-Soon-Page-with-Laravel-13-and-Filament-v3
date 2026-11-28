<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Page;
use App\Models\Setting;
use App\Models\Testimonial;

class HomeController extends Controller
{
    /**
     * Display the dynamic Home Page (slug = 'home').
     */
    public function index()
    {
        $page = Page::published()->where('slug', 'home')->first();

        if (! $page) {
            abort(404);
        }

        $categories = Category::with('menuItems')->get();
        $settings = Setting::pluck('value', 'key')->toArray();
        $testimonials = Testimonial::where('is_active', 1)->get();

        return view('page', compact('page', 'categories', 'settings', 'testimonials'));
    }

    /**
     * Display any dynamic CMS Page by slug.
     */
    public function show($slug)
    {
        if ($slug === 'home') {
            return redirect('/', 301);
        }

        $page = Page::published()->where('slug', $slug)->first();

        if (! $page) {
            abort(404);
        }

        $categories = Category::with('menuItems')->get();
        $settings = Setting::pluck('value', 'key')->toArray();
        $testimonials = Testimonial::where('is_active', 1)->get();

        return view('page', compact('page', 'categories', 'settings', 'testimonials'));
    }
}