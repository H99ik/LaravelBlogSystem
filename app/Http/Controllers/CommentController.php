<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    // If you want only authenticated users to post comments, enable auth middleware.
    public function __construct()
    {
        // Uncomment the next line if you require login for commenting:
        // $this->middleware('auth')->only('store', 'destroy');
    }

    /**
     * Store a new comment for a post.
     */
    public function store(Request $request, Post $post)
    {
        $data = $request->validate([
            'content' => 'required|string|max:2000',
        ]);

        // If you want anonymous comments, change this logic accordingly.
        $userId = Auth::check() ? Auth::id() : null;

        $comment = Comment::create([
            'user_id' => $userId,
            'post_id' => $post->id,
            'content' => $data['content'],
        ]);

        // Optionally flash a message
        $request->session()->flash('success', 'Comment submitted.');

        return redirect()->back();
    }

    /**
     * Destroy a comment (admin or owner).
     */
    public function destroy(Comment $comment)
    {
        // Authorization: allow admin or comment owner to delete
        $user = Auth::user();
        if (!$user || (! $user->isAdmin() && $user->id !== $comment->user_id)) {
            abort(403);
        }

        $comment->delete();

        return redirect()->back()->with('success', 'Comment deleted.');
    }
}