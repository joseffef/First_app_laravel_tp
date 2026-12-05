<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::all();
        return view('welcome', [
            'posts' => $posts,
            'title' => 'Posts',
        ]);
    }

    public function create()
    {
        return view('about', [
            'title' => 'Create Post',
        ]);
    }

    public function store(Request $request)
    {
        $validateData = $request->validate([
            'title' => ['required', 'max: 255'],
            'slug' => ['required', 'unique:posts', 'max:255'],
            'content' => ['required', 'min:5'],
        ]);
        Post::create($validateData);

        return back()->with('success', 'Post created successfully');
    }
}
