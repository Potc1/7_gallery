<?php

namespace App\Http\Controllers;

use App\Models\Picture;
use App\Models\Page;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Show the home page with featured pictures.
     */
    public function index()
    {
        // Get featured pictures (public, latest first)
        $featuredPictures = Picture::public()
            ->with('user')
            ->latest()
            ->take(8)
            ->get();

        // Get featured pages (visible author profiles)
        $featuredPages = Page::visible()
            ->with('user')
            ->latest()
            ->take(4)
            ->get();

        return view('welcome', compact('featuredPictures', 'featuredPages'));
    }
}
