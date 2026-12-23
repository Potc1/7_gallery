<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Picture;
use App\Models\User;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    /**
     * Show the authors list.
     */
    public function index()
    {
        // Get users who have pages (authors) with their pages and properties
        $authors = User::whereHas('page')
            ->with(['page', 'properties', 'pictures'])
            ->get();

        return view('authors', compact('authors'));
    }

    /**
     * Show the author profile page.
     */
    public function show($id)
    {
        $author = User::with(['page', 'properties', 'pictures'])->findOrFail($id);

        // Get author's pictures (public only for visitors, all for owner/admin)
        $pictures = $author->pictures()
            ->when(!auth()->check() || auth()->id() !== $author->id, function ($query) {
                $query->public();
            })
            ->latest()
            ->get();

        return view('profile', compact('author', 'pictures'));
    }
}
