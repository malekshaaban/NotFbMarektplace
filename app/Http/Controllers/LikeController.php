<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class LikeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function toggle(Request $request, Post $post)
    {
        $userId = auth()->id();

        $existing = $post->likes()->where('user_id', $userId)->first();

        if ($existing) {
            $existing->delete();
            $status = 'removed';
            $message = 'Like removed.';
        } else {
            $post->likes()->create(['user_id' => $userId]);
            $status = 'added';
            $message = 'Like added.';
        }

        $likesCount = $post->likes()->count();

        if ($request->expectsJson()) {
            return response()->json([
                'status' => $status,
                'likes_count' => $likesCount,
            ]);
        }

        return back()->with('success', $message);
    }
}