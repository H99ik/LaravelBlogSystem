<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    // ✅ No static middleware(), no implements HasMiddleware.
    // Access control is handled in routes/web.php via route groups.

    public function index()
    {
        $tags = Tag::latest()->paginate(10);
        return view('tags.index', compact('tags'));
    }

    public function create()
    {
        return view('tags.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255','unique:tags,name'],
            'slug' => ['nullable','string','max:255','unique:tags,slug'],
        ]);

        Tag::create($data);

        return redirect()->route('tags.index')->with('status', 'Tag created.');
    }

    public function show(Tag $tag)
    {
        return view('tags.show', compact('tag'));
    }

    public function edit(Tag $tag)
    {
        return view('tags.edit', compact('tag'));
    }

    public function update(Request $request, Tag $tag)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255','unique:tags,name,'.$tag->id],
            'slug' => ['nullable','string','max:255','unique:tags,slug,'.$tag->id],
        ]);

        $tag->update($data);

        return redirect()->route('tags.index')->with('status', 'Tag updated.');
    }

    public function destroy(Tag $tag)
    {
        $tag->delete();

        return redirect()->route('tags.index')->with('status', 'Tag deleted.');
    }
}