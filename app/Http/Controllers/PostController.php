<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->paginate(5);
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $validated['user_id'] = auth()->id();
        $validated['status'] = 'published';

        Post::create($validated);

        return redirect()->route('posts.index')->with('success', 'Artikel berhasil dibuat!');
    }

    public function edit(Post $post)
    {
        if (auth()->user()->id !== $post->user_id && auth()->user()->role !== 'admin') {
            abort(403);
        }
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        if (auth()->user()->id !== $post->user_id && auth()->user()->role !== 'admin') {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required',
            'content' => 'required',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('thumbnail')) {
            if ($post->thumbnail) {
                Storage::disk('public')->delete($post->thumbnail);
            }
            $validated['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $post->update($validated);

        return redirect()->route('posts.index')->with('success', 'Artikel diperbarui!');
    }

    public function destroy(Post $post)
    {
        if (auth()->user()->id !== $post->user_id && auth()->user()->role !== 'admin') {
            abort(403);
        }

        if ($post->thumbnail) {
            Storage::disk('public')->delete($post->thumbnail);
        }

        $post->delete();

        return redirect()->route('posts.index')->with('success', 'Artikel dihapus.');
    }

    public function show($id)
    {
        $post = Post::with('user')->findOrFail($id);

        // Ambil 5 artikel lain, kecuali yang sedang dibaca
        $relatedPosts = Post::where('id', '!=', $id)
            ->latest()
            ->take(5)
            ->get();

        return view('posts.show', compact('post', 'relatedPosts'));
    }
}
