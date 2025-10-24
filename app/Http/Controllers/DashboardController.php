<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    /**
     * Generic dashboard (for /dashboard)
     */
    public function index()
    {
        $user = auth()->user();

        // Defensive: if middleware is not applied for some reason
        if (! $user) {
            return redirect()->route('home');
        }

        $isAdmin  = ($user->role ?? '') === 'admin';
        $isEditor = ($user->role ?? '') === 'editor';
        $canManagePosts = $isAdmin || $isEditor;

        // Small caching for counts (cache for 30 seconds — adjust as needed)
        $counts = Cache::remember('dashboard_counts_'.$user->id, 30, function () {
            return [
                'posts'     => Post::count(),
                'my_posts'  => Post::where('user_id', auth()->id())->count(),
                'users'     => User::count(),
            ];
        });

        // Eager load relations to avoid N+1
        // show more posts for a grid view
        $recentAll  = Post::with(['category', 'user'])
                          ->latest()
                          ->take(12)
                          ->get();

        $recentMine = Post::with(['category', 'user'])
                          ->where('user_id', $user->id)
                          ->latest()
                          ->take(8)
                          ->get();

        return view('dashboard.index', compact(
            'user', 'counts', 'recentAll', 'recentMine', 'isAdmin', 'isEditor', 'canManagePosts'
        ));
    }

    /**
     * Admin dashboard (for /admin)
     */
    public function admin()
    {
        $user = auth()->user();
        if (! $user) return redirect()->route('home');

        $counts = [
            'posts'    => Post::count(),
            'users'    => User::count(),
            'my_posts' => Post::where('user_id', $user->id)->count(),
        ];

        $recentAll  = Post::with(['category', 'user'])->latest()->take(12)->get();
        $recentMine = Post::with(['category', 'user'])->where('user_id', $user->id)->latest()->take(8)->get();

        return view('dashboard.admin', compact('user', 'counts', 'recentAll', 'recentMine'));
    }

    /**
     * Editor dashboard (for /editor)
     */
    public function editor()
    {
        $user = auth()->user();
        if (! $user) return redirect()->route('home');

        $counts = [
            'posts'    => Post::count(),
            'my_posts' => Post::where('user_id', $user->id)->count(),
            'users'    => User::count(),
        ];

        $recentAll  = Post::with(['category', 'user'])->latest()->take(12)->get();
        $recentMine = Post::with(['category', 'user'])->where('user_id', $user->id)->latest()->take(8)->get();

        return view('dashboard.editor', compact('user', 'counts', 'recentAll', 'recentMine'));
    }

    /**
     * User dashboard (for /user)
     */
    public function user()
    {
        $user = auth()->user();
        if (! $user) return redirect()->route('home');

        $counts = [
            'my_posts' => Post::where('user_id', $user->id)->count(),
            'posts'    => Post::count(),
        ];

        $recentMine = Post::with(['category', 'user'])->where('user_id', $user->id)->latest()->take(8)->get();

        return view('dashboard.user', compact('user', 'counts', 'recentMine'));
    }
}