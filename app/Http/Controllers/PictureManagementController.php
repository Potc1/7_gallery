<?php

namespace App\Http\Controllers;

use App\Models\Picture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PictureManagementController extends Controller
{
    /**
     * Display a listing of the user's pictures.
     */
    public function index()
    {
        $pictures = Auth::user()->pictures()->latest()->paginate(12);
        return view('pictures.index', compact('pictures'));
    }

    /**
     * Show the form for creating a new picture.
     */
    public function create()
    {
        return view('pictures.create');
    }

    /**
     * Store a newly created picture in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'image' => ['required', 'image', 'max:10240'], // 10MB max
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'visibility' => ['required', Rule::in(['public', 'private'])],
        ]);

        $user = Auth::user();

        // Store the image
        $path = $request->file('image')->store('pictures/' . $user->id, 'public');

        $picture = Picture::create([
            'user_id' => $user->id,
            'picture_path' => $path,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'visibility' => $validated['visibility'],
        ]);

        // If user has a page, link the picture to it
        if ($user->page) {
            \App\Models\UsersPage::create([
                'user_id' => $user->id,
                'page_id' => $user->page->page_id,
                'picture_id' => $picture->picture_preset_id,
            ]);
        }

        return redirect()->route('pictures.index')
            ->with('success', 'Изображение успешно загружено!');
    }

    /**
     * Show the form for editing the specified picture.
     */
    public function edit(Picture $picture)
    {
        $this->authorize('update', $picture);
        return view('pictures.edit', compact('picture'));
    }

    /**
     * Update the specified picture in storage.
     */
    public function update(Request $request, Picture $picture)
    {
        $this->authorize('update', $picture);

        $validated = $request->validate([
            'image' => ['nullable', 'image', 'max:10240'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'visibility' => ['required', Rule::in(['public', 'private'])],
        ]);

        if ($request->hasFile('image')) {
            // Delete old image
            if ($picture->picture_path) {
                Storage::disk('public')->delete($picture->picture_path);
            }

            // Store new image
            $path = $request->file('image')->store('pictures/' . Auth::id(), 'public');
            $validated['picture_path'] = $path;
        }

        $picture->update($validated);

        return redirect()->route('pictures.index')
            ->with('success', 'Изображение успешно обновлено!');
    }

    /**
     * Remove the specified picture from storage.
     */
    public function destroy(Picture $picture)
    {
        $this->authorize('delete', $picture);

        // Delete image file
        if ($picture->picture_path) {
            Storage::disk('public')->delete($picture->picture_path);
        }

        $picture->delete();

        return redirect()->route('pictures.index')
            ->with('success', 'Изображение успешно удалено!');
    }
}
