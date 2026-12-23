<?php

namespace App\Http\Controllers;

use App\Models\Picture;
use App\Models\User;
use App\Models\Page;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    /**
     * Display admin dashboard.
     */
    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::whereHas('properties', fn($q) => $q->where('status', 'active'))->count(),
            'total_pictures' => Picture::count(),
            'public_pictures' => Picture::public()->count(),
            'private_pictures' => Picture::private()->count(),
            'total_pages' => Page::count(),
            'visible_pages' => Page::visible()->count(),
            'admins' => Property::role('admin')->count(),
            'editors' => Property::role('editor')->count(),
        ];

        $recentUsers = User::latest()->take(5)->get();
        $recentPictures = Picture::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'recentPictures'));
    }

    // ==================== USER MANAGEMENT ====================

    /**
     * Display a listing of users.
     */
    public function users(Request $request)
    {
        $query = User::with(['properties', 'page'])
            ->withCount(['pictures', 'accessiblePages']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%");
            });
        }

        // Filter by role
        if ($request->filled('role')) {
            $query->whereHas('properties', fn($q) => $q->where('role', $request->role));
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->whereHas('properties', fn($q) => $q->where('status', $request->status));
        }

        $users = $query->latest()->paginate(20)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function createUser()
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created user.
     */
    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'username' => ['required', 'string', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['user', 'editor', 'admin'])],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
        ]);

        Property::create([
            'user_id' => $user->id,
            'role' => $validated['role'],
            'status' => $validated['status'],
        ]);

        // Create default page for user
        Page::create([
            'user_id' => $user->id,
            'info' => ['bio' => '', 'website' => '', 'social' => []],
            'page_visibility' => true,
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Пользователь успешно создан!');
    }

    /**
     * Display the specified user.
     */
    public function showUser(User $user)
    {
        $user->load(['properties', 'page', 'pictures', 'accessiblePages']);
        return view('admin.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified user.
     */
    public function editUser(User $user)
    {
        $user->load('properties');
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified user.
     */
    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'username' => ['required', 'string', 'max:255', 'unique:users,username,' . $user->id],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['user', 'editor', 'admin'])],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'username' => $validated['username'],
        ]);

        if ($validated['password']) {
            $user->update(['password' => Hash::make($validated['password'])]);
        }

        $user->properties()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'role' => $validated['role'],
                'status' => $validated['status'],
            ]
        );

        return redirect()->route('admin.users.index')
            ->with('success', 'Пользователь успешно обновлен!');
    }

    /**
     * Remove the specified user.
     */
    public function destroyUser(User $user)
    {
        // Prevent deleting yourself
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Нельзя удалить самого себя!');
        }

        // Delete user's pictures files
        foreach ($user->pictures as $picture) {
            if ($picture->picture_path) {
                Storage::disk('public')->delete($picture->picture_path);
            }
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Пользователь успешно удален!');
    }

    // ==================== PICTURE MANAGEMENT ====================

    /**
     * Display a listing of all pictures (admin view).
     */
    public function pictures(Request $request)
    {
        $query = Picture::with('user')
            ->withCount('pages');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('user', fn($q) => $q->where('name', 'like', "%{$search}%")
                                                            ->orWhere('username', 'like', "%{$search}%"));
            });
        }

        // Filter by visibility
        if ($request->filled('visibility')) {
            $query->where('visibility', $request->visibility);
        }

        // Filter by user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $pictures = $query->latest()->paginate(20)->withQueryString();
        $users = User::orderBy('name')->get(['id', 'name', 'username']);

        return view('admin.pictures.index', compact('pictures', 'users'));
    }

    /**
     * Display the specified picture.
     */
    public function showPicture(Picture $picture)
    {
        $picture->load(['user', 'pages.user']);
        return view('admin.pictures.show', compact('picture'));
    }

    /**
     * Update picture visibility (admin can change any picture).
     */
    public function updatePicture(Request $request, Picture $picture)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'visibility' => ['required', Rule::in(['public', 'private'])],
        ]);

        $picture->update($validated);

        return back()->with('success', 'Изображение успешно обновлено!');
    }

    /**
     * Remove the specified picture (admin can delete any).
     */
    public function destroyPicture(Picture $picture)
    {
        if ($picture->picture_path) {
            Storage::disk('public')->delete($picture->picture_path);
        }

        $picture->delete();

        return redirect()->route('admin.pictures.index')
            ->with('success', 'Изображение успешно удалено!');
    }

    // ==================== PAGE MANAGEMENT ====================

    /**
     * Display a listing of pages.
     */
    public function pages(Request $request)
    {
        $query = Page::with('user')
            ->withCount('users', 'pictures');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', fn($q) => $q->where('name', 'like', "%{$search}%")
                                               ->orWhere('username', 'like', "%{$search}%"));
        }

        if ($request->filled('visibility')) {
            $query->where('page_visibility', $request->visibility === 'visible');
        }

        $pages = $query->latest()->paginate(20)->withQueryString();

        return view('admin.pages.index', compact('pages'));
    }

    /**
     * Toggle page visibility.
     */
    public function togglePageVisibility(Page $page)
    {
        $page->update(['page_visibility' => !$page->page_visibility]);

        return back()->with('success', 'Видимость страницы изменена!');
    }

    /**
     * Remove the specified page.
     */
    public function destroyPage(Page $page)
    {
        $page->delete();

        return redirect()->route('admin.pages.index')
            ->with('success', 'Страница успешно удалена!');
    }
}
