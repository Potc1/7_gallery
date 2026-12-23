<?php

namespace App\Http\Controllers;

use App\Models\Picture;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    /**
     * Show the gallery with all public pictures.
     */
    public function index(Request $request)
    {
        $query = Picture::public()->with('user');

        // Filter by user if provided
        if ($request->filled('author')) {
            $query->where('user_id', $request->author);
        }

        $pictures = $query->latest()->paginate(12);

        // Get authors for filter dropdown
        $authors = \App\Models\User::whereHas('properties', function ($q) {
            $q->where('role', '!=', 'user');
        })->get();

        return view('gallery', compact('pictures', 'authors'));
    }
}
