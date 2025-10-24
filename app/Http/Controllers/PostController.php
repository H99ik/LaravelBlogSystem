<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;

class PostController extends Controller
{
    /**
     * List all posts
     */
    public function index()
    {
        $posts = Post::with(['category', 'tags', 'user'])->latest()->paginate(10);
        return view('posts.index', compact('posts'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        return view('posts.create', [
            'categories' => Category::orderBy('name')->get(),
            'tags' => Tag::orderBy('name')->get(),
        ]);
    }

    /**
     * Store new post
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'content'     => ['required', 'string'],
            'category_id' => ['required', 'exists:categories,id'],
            'tags'        => ['array'],
            'tags.*'      => ['exists:tags,id'],
            'image'       => ['nullable', 'image', 'max:2048'],
        ]);

        $data['user_id'] = $request->user()->id;
        $data['slug']    = $this->makeUniqueSlug($data['title']);

        if ($request->hasFile('image')) {
            // store original
            $path = $request->file('image')->store('posts', 'public');
            $data['image'] = $path;

            // create thumbnail (400x250) using ImageManager
            $manager = ImageManager::gd(); // uses GD driver; change to imagick() if desired
            $img = $manager->read($request->file('image')->getRealPath());
            $img = $img->cover(400, 250);

            // store thumbnail
            $thumbPath = 'posts/thumbs/' . basename($path);
            Storage::disk('public')->put($thumbPath, (string) $img->encode());
            $data['thumbnail'] = $thumbPath;
        }

        $post = Post::create($data);

        if (!empty($data['tags'])) {
            $post->tags()->sync($data['tags']);
        }

        return redirect()->route('posts.index')->with('status', 'Post created.');
    }

    /**
     * Show a single post
     */
   public function show(Post $post)
{
    $post->load(['category', 'tags', 'user', 'comments.user']);
    return view('posts.show', compact('post'));
}


    /**
     * Show edit form
     */
    public function edit(Post $post)
    {
        return view('posts.edit', [
            'post' => $post,
            'categories' => Category::orderBy('name')->get(),
            'tags' => Tag::orderBy('name')->get(),
        ]);
    }

    /**
     * Update post
     */
    public function update(Request $request, Post $post)
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'content'     => ['required', 'string'],
            'category_id' => ['required', 'exists:categories,id'],
            'tags'        => ['array'],
            'tags.*'      => ['exists:tags,id'],
            'image'       => ['nullable', 'image', 'max:2048'],
        ]);

        $data['slug'] = $this->makeUniqueSlug($data['title'], $post->id);

        if ($request->hasFile('image')) {
            // delete old original and thumbnail if present
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            if ($post->thumbnail) {
                Storage::disk('public')->delete($post->thumbnail);
            }

            // store new original
            $path = $request->file('image')->store('posts', 'public');
            $data['image'] = $path;

            // create new thumbnail using ImageManager
            $manager = ImageManager::gd();
            $img = $manager->read($request->file('image')->getRealPath());
            $img = $img->cover(400, 250);

            $thumbPath = 'posts/thumbs/' . basename($path);
            Storage::disk('public')->put($thumbPath, (string) $img->encode());
            $data['thumbnail'] = $thumbPath;
        }

        $post->update($data);

        if (isset($data['tags'])) {
            $post->tags()->sync($data['tags']);
        }

        return redirect()->route('posts.index')->with('status', 'Post updated.');
    }

    /**
     * Delete post
     */
    public function destroy(Post $post)
    {
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        if ($post->thumbnail) {
            Storage::disk('public')->delete($post->thumbnail);
        }

        $post->tags()->detach();
        $post->delete();

        return redirect()->route('posts.index')->with('status', 'Post deleted.');
    }

    /**
     * Generate a unique slug for a post title.
     *
     * If $ignoreId is provided, that post ID will be excluded from the uniqueness check
     * (useful when updating the same post).
     */
    private function makeUniqueSlug(string $title, $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $i = 1;

        while (\App\Models\Post::where('slug', $slug)
                ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
                ->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}