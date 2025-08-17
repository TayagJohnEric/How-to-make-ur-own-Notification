<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use App\Models\Notification;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class CommentController extends Controller
{
    
 public function index()
    {
        $comments = Comment::with(['post', 'user'])->paginate(10);
        return view('comments.index', compact('comments'));
    }

    public function create()
    {
        $posts = Post::all();
        return view('comments.create', compact('posts'));
    }

   public function store(Request $request)
{
    $request->validate([
        'post_id' => 'required|exists:posts,id',
        'body' => 'required|string',
    ]);

    $comment = Comment::create([
        'post_id' => $request->post_id,
        'user_id' => Auth::id(),
        'body' => $request->body,
    ]);

    $post = Post::findOrFail($request->post_id);

    // Create a notification for the post owner
    Notification::create([
        'id' => (string) Str::uuid(), // ✅ Ensure UUID is set manually
        'user_id' => $post->user_id,
        'type' => 'new_comment',
        'title' => 'New Comment on Your Post',
        'message' => json_encode([
            'comment_id' => $comment->id,
            'comment_body' => $comment->body,
            'commenter' => Auth::user()->name,
        ]),
        'related_entity_type' => Comment::class,
        'related_entity_id' => $comment->id,
    ]);

    return redirect()->route('posts.index')->with('success', 'Comment added successfully.');
}



    public function show(Comment $comment)
    {
        return view('comments.show', compact('comment'));
    }

    public function edit(Comment $comment)
    {
        $posts = Post::all();
        return view('comments.edit', compact('comment', 'posts'));
    }

    public function update(Request $request, Comment $comment)
    {
        $request->validate([
            'post_id' => 'required|exists:posts,id',
            'body' => 'required|string',
        ]);

        $comment->update([
            'post_id' => $request->post_id,
            'body' => $request->body,
        ]);

        return redirect()->route('comments.index')->with('success', 'Comment updated successfully.');
    }

    public function destroy(Comment $comment)
    {
        $comment->delete();
        return redirect()->route('comments.index')->with('success', 'Comment deleted successfully.');
    }

}
