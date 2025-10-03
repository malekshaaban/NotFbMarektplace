<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller; // must import this
use Illuminate\Http\Request;
use App\Models\Post;


class CommentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(Request $request, Post $post)
    {
        $request->validate([
            'body' => 'required|string|max:1000',
        ]);

        $comment = $post->comments()->create([
            'user_id' => auth()->id(),
            'body'    => $request->input('body'),
        ]);

        if ($request->expectsJson()) {
            $comment->load('user');
            return response()->json(['status' => 'ok', 'comment' => $comment]);
        }

        return back()->with('success', 'Comment added.');
    }
}
