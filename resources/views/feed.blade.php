@extends('layouts.base')

@section('main_content')
<link rel="stylesheet" href="{{ asset('css/feed.css') }}">

<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px;">
    <h1 style="font-size: clamp(22px, 3.4vw, 32px); margin: 0; color: var(--text, #e6edf3);">
        Social Feed
    </h1>
    <div style="display: flex; gap: 12px; align-items: center;">
        <a href="{{ route('profile.show') }}">
            <img src="{{ auth()->user()->avatar_path ? asset('storage/' . auth()->user()->avatar_path) : asset('images/default-avatar.png') }}" 
                 alt="Profile" 
                 style="width: 32px; height: 32px; border-radius: 50%; border: 1px solid var(--border, rgba(255,255,255,.1)); object-fit: cover;">
        </a>
    </div>
</div>

<div style="display:flex; justify-content: flex-end; align-items:center; margin-bottom:16px;">
    @auth
        <a href="{{ route('feed.create') }}" 
           style="padding:8px 16px; font-weight:600; border-radius:50px; 
                  border: 1px solid var(--border, rgba(255,255,255,.1)); 
                  background: transparent; 
                  color: var(--text, #e6edf3); 
                  text-decoration: none; 
                  transition: all 0.2s ease;">
            + Add Post
        </a>
    @endauth
</div>

<div class="feed-layout">
<div class="feed-container">
    @foreach ($posts as $post)
        <div class="feed-post">
            <div class="feed-post-header">
                <img src="{{ $post->user->avatar_path ? asset('storage/' . $post->user->avatar_path) : asset('images/default-avatar.png') }}" 
                     alt="{{ $post->user->name }}" class="feed-user-avatar">
                <div class="feed-user-info">
                    <span class="feed-username">{{ $post->user->name }}</span>
                    <span class="feed-handle">
                        @ {{ $post->user->username }} • {{ $post->created_at ? $post->created_at->diffForHumans() : 'N/A' }}
                    </span>
                </div>
            </div>

            @if($post->image_path)
            <div class="feed-post-image">
                <img src="{{ asset('storage/' . $post->image_path) }}" alt="Post Image">
            </div>
            @endif

            <div class="feed-post-content">
                <p class="feed-caption">{{ $post->content }}</p>
            </div>

            <div class="feed-post-footer">
                <div class="feed-actions">
                    @auth
                        <form action="{{ route('likes.toggle', $post) }}" method="POST" data-like-form>
                            @csrf
                            <button type="submit" class="feed-action" style="background: none; border: none; cursor: pointer;">
                                <i class="bi bi-heart{{ $post->isLikedBy(auth()->user()) ? '-fill' : '' }}" style="color: {{ $post->isLikedBy(auth()->user()) ? '#ff7a85' : 'inherit' }};"></i> {{ $post->likes_count ?? 0 }}
                            </button>
                        </form>
                    @else
                        <span class="feed-action"><i class="bi bi-heart"></i> {{ $post->likes_count ?? 0 }}</span>
                    @endauth
                    <span class="feed-action"><i class="bi bi-chat"></i> {{ $post->comments_count ?? 0 }}</span>
                </div>
            </div>

            <div class="comments-section" style="margin-top: 16px; padding: 0 16px; border-top: 1px solid var(--border, rgba(255,255,255,.1));">
                @foreach($post->comments as $comment)
                    <div class="comment" style="margin-bottom: 12px; padding: 8px; background: #0b131c; border-radius: 8px; border: 1px solid rgba(255,255,255,.1);">
                        <strong style="color: #cfe6dd;">{{ $comment->user->name }}</strong>: 
                        <span style="color: var(--text, #e6edf3);">{{ $comment->body }}</span>
                        <small style="color: var(--muted, #a2b3c5); display: block; margin-top: 4px;">{{ $comment->created_at->diffForHumans() }}</small>
                    </div>
                @endforeach

                @auth
                    <form action="{{ route('comments.store', $post) }}" method="POST" style="display: flex; gap: 8px; margin-top: 16px;">
                        @csrf
                        <textarea name="body" placeholder="Add a comment..." required style="flex: 1; padding: 8px; background: #0b131c; border: 1px solid rgba(255,255,255,.1); border-radius: 8px; color: var(--text, #e6edf3); resize: none; height: 40px;"></textarea>
                        <button type="submit" style="padding: 8px 16px; background: linear-gradient(180deg, #14B8A6, #0D9488); color: #051d1a; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;">
                            Post
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    @endforeach
</div>
 @vite([ 'resources/js/feed.js'])

@endsection


