<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Service;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // ეს უნდა იყოს ცალკე HomeCoontroller
    public function home()
    {
        $services = Service::latest()->take(4)->get();
        $blogPosts = Post::latest()->take(3)->get();

        return view('front.pages.home.index', compact('services', 'blogPosts'));
    }


    public function index()
    {
        $posts = Post::latest()->paginate(10);
        return view('posts.index', compact('posts'));
    }

    public function show(Post $post)
    {
        // Frontend-ში არ გჭირდება admin.posts.show, front.pages.posts.show და შესაბამისი view- ი.
        return view('admin.posts.show', compact('post'));
    }


    // დანარჩენი მეთოდები უნდა იყოს Admin\PostController-ში, რადგან ეს არის frontend-ის PostController და აქ არ გჭირდება create, store, edit, update, destroy მეთოდები.

    public function create()
    {
        return view('admin.posts.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required',
            'content' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('posts', 'public');
        }

        Post::create($data);

        return redirect()->route('posts.index')
            ->with('success', 'Post created successfully');
    }

    public function edit(Post $post)
    {
        return view('admin.posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $post->update($validated);

        return redirect()->route('posts.index')
            ->with('success', 'Post updated successfully.');
    }

    public function destroy(Post $post)
    {
        $post->delete();

        return redirect()->route('posts.index')
            ->with('success', 'Post deleted successfully.');
    }
}

