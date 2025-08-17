<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
public function index()
{
    // Eager load both user and comments relationships
    $posts = Post::with(['user', 'comments.user']) // load comments and their user (if you want commenter info)
                 ->latest()
                 ->paginate(10);

    return view('user.posts.index', compact('posts'));
}


public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|max:255',
        'content' => 'required',
    ]);

    $request->user()->posts()->create($validated);

    return redirect()->route('posts.index')
        ->with('success', 'Post created successfully!');
}

public function update(Request $request, Post $post)
{
    // Ensure only the owner can update
    if ($post->user_id !== auth()->id()) {
        abort(403, 'Unauthorized action.');
    }

    $validated = $request->validate([
        'title' => 'required|max:255',
        'content' => 'required',
    ]);

    $post->update($validated);

    return redirect()->route('posts.index')
        ->with('success', 'Post updated successfully!');
}

}
