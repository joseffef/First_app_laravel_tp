<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
public function index()
{
    return view('welcome', [
        'posts' => Post::latest()->get(),
        'title' => 'Welcome',
    ]);
}

public function create()
{
    return view('about', ['title' => 'About']);
}

public function store(Request $request)
{
    $data = $request->validate([
        'title'   => ['required', 'max:255'],
        'content' => ['required', 'min:5'],
    ]);

    Post::create([
        'titre'       => $data['title'],
        'slug'        => Post::generateSlug($data['title']),
        'contenu'     => $data['content'],
        'user_id'     => auth()->id(),
        'category_id' => null,
    ]);

    return redirect()->route('welcome')->with('success', 'Post created successfully');
}

public function show(Post $post)
{
    return view('show', ['title' => $post->titre, 'post' => $post]);
}

public function edit(Post $post)
{
    return view('edit', ['title' => 'Edit Post', 'post' => $post]);
}
}
