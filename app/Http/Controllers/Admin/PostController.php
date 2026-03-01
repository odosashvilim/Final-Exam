<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        // აქ ცვლადი საერთოდ არ გჭირდება
        // $posts = Post::latest()->paginate(10);
        // return view('admin.posts.index', compact('posts'));

        // პირდაპირ ვაბრუნებთ ცვლადს view-ში
        return view('admin.posts.index', [
            'posts' => Post::latest()->paginate(10)
        ]);
    }

    public function create()
    {
        return view('admin.posts.create');
    }

    public function store(Request $request)
    {

        // ეს გასატანია Request-ში და უნდა იყოს შესაბამისი ვალიდაციით
        // PostStoreRequest.php
        // შემდეგ შეგიძლია გამოიყენო $request->validated() და არ გჭირდება ცვლადი $data
        // იგივეს დაგიბრუნებს რასაც ეხლა $data
        $data = $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'icon' => 'nullable|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('posts', 'public');
        }

        Post::create($data);
        // გექნება Post::create($request->validated()) - ის მსგავსი ლოგიკა მას შემდეგ რაც რექვესტი PostStoreRequest.php - ში გაიტან.

        return redirect()->route('admin.posts.index')->with('success', 'Post created!');
    }

    // Model Binding- ების გამოენება გაგჭედავს სადღაც დიდი პროექტში
    // ჯობია int $id და მერე $post = Post::findOrFail($id);
    public function edit(Post $post)
    {
        // იგივე ლოგიკა რაც index() მეთოდში, პირდაპირ ვაბრუნებთ ცვლადს view-ში
        return view('admin.posts.edit', compact('post'));
    }

    // Model Binding- ების გამოენება გაგჭედავს სადღაც დიდი პროექტში
    // ჯობია int $id და მერე $post = Post::findOrFail($id);
    public function update(Request $request, Post $post)
    {
        // ეს გასატანია Request-ში და უნდა იყოს შესაბამისი ვალიდაციით
        // PostUpdateRequest.php
        $data = $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'icon' => 'nullable|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('posts', 'public');
        }

        // ეს კარგი გამოსავალია უბრალოდ ჯობია ცლვადი არ გქონდეს და პირდაპირ $post->update($request->validated()) გამოიყენო
        // მას შემდეგ როცა რექვესტი PostUpdateRequest.php - ში გაიტან.
        // იგივეს დაგიბრუნებს რასაც ეხლა $data
        // ასევე ამდებნი ლოგიკა controller-ში და არ გჭირდება რექვესტის კლასში, უბრალოდ ვალიდაციას გააკეთებ და მერე $request->validated() - ით აიღებ ვალიდირებულ მონაცემებს
        $post->update($data);
        // $post->update($request->validated());
        

        return redirect()->route('admin.posts.index')->with('success', 'Post updated!');
    }

    // Model Binding- ების გამოენება გაგჭედავს სადღაც დიდი პროექტში
    // ჯობია int $id და მერე Post::findOrFail($id)->delete();
    public function destroy(Post $post)
    {
        // Post::findOrFail($id)->delete() პირდაპირ გააკეთებს თავის საქმეს.
        // შეცდომა არაა, უბფრალოდ Model Binding- ების გამოენება გაგჭედავს კიდევ ერთხელ.
        $post->delete();
        return redirect()->route('admin.posts.index')->with('success', 'Post deleted!');
    }
}
