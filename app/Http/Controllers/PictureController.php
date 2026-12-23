<?php

namespace App\Http\Controllers;

use App\Models\Picture;
use Illuminate\Http\Request;

class PictureController extends Controller
{
    /**
     * Show the picture details (modal/API).
     */
    public function show($id)
    {
        $picture = Picture::with('user', 'pages')->findOrFail($id);

        // Check visibility
        if ($picture->visibility === 'private' && (!auth()->check() || auth()->id() !== $picture->user_id)) {
            abort(403, 'This picture is private.');
        }

        // Return JSON for AJAX modal or view for direct access
        if (request()->expectsJson()) {
            return response()->json([
                'picture' => $picture,
                'user' => $picture->user,
            ]);
        }

        return view('picture.show', compact('picture'));
    }
}
