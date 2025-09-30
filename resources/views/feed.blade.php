@extends('layouts.base')

@section('main_content')
@php
    // Mock posts data
    $posts = [
        [
            'id' => 1,
            'user' => ['name' => 'Sarah Johnson', 'handle' => 'sarah_j', 'profile_photo' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=40&h=40&fit=crop&crop=face'],
            'image' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=400&h=400&fit=crop',
            'caption' => 'Just launched my new handmade jewelry collection! Each piece is crafted with love and attention to detail. Perfect for gifting or treating yourself!',
            'price' => '$45.00',
            'original_price' => '$99.99',
            'likes_count' => 24,
            'comments_count' => 2,
            'shares_count' => 8,
            'created_at' => '2h',
        ],
        [
            'id' => 2,
            'user' => ['name' => 'Jane Smith', 'handle' => 'jane_s', 'profile_photo' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=40&h=40&fit=crop&crop=face'],
            'image' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=400&h=400&fit=crop',
            'caption' => 'Exploring the mountains this weekend!',
            'price' => null,
            'original_price' => null,
            'likes_count' => 85,
            'comments_count' => 10,
            'shares_count' => 5,
            'created_at' => '5h',
        ],
    ];

    $suggestedUsers = [
        ['id' => 'JM', 'name' => 'Jessica Miller', 'handle' => 'jessica_m'],
        ['id' => 'DW', 'name' => 'David Wilson', 'handle' => 'david_w'],
        ['id' => 'LB', 'name' => 'Lisa Brown', 'handle' => 'lisa_b'],
    ];
@endphp

<link rel="stylesheet" href="{{ asset('css/feed.css') }}">

<!-- Header matching your other pages -->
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

<!-- Main Content Layout -->
<div class="feed-layout">
    <!-- Feed Container -->
    <div class="feed-container">
        @foreach ($posts as $post)
            <div class="feed-post">
                <div class="feed-post-header">
                    <img src="{{ $post['user']['profile_photo'] }}" alt="{{ $post['user']['name'] }}" class="feed-user-avatar">
                    <div class="feed-user-info">
                        <span class="feed-username">{{ $post['user']['name'] }}</span>
                        <span class="feed-handle">@{{ $post['user']['handle'] }} • {{ $post['created_at'] }}</span>
                    </div>
                </div>
                
                <div class="feed-post-image">
                    <img src="{{ $post['image'] }}" alt="Post Image">
                </div>
                
                <div class="feed-post-content">
                    <p class="feed-caption">{{ $post['caption'] }}</p>
                    @if ($post['price'])
                        <div class="feed-price">
                            <span class="feed-current-price">{{ $post['price'] }}</span>
                            @if ($post['original_price'])
                                <span class="feed-original-price">{{ $post['original_price'] }}</span>
                            @endif
                        </div>
                    @endif
                </div>
                
                <div class="feed-post-footer">
                    <div class="feed-actions">
                        <span class="feed-action"><i class="bi bi-heart"></i> {{ $post['likes_count'] }}</span>
                        <span class="feed-action"><i class="bi bi-chat"></i> {{ $post['comments_count'] }}</span>
                        <span class="feed-action"><i class="bi bi-share"></i> {{ $post['shares_count'] }}</span>
                    </div>
                    <a href="#" class="btn btn-primary feed-view-btn">
                        View Details
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Who to Follow Sidebar -->
    <div class="sidebar-right">
        <div class="who-to-follow">
            <h3 class="who-title">Who to follow</h3>
            @foreach ($suggestedUsers as $user)
                <div class="follow-item">
                    <div class="follow-initials">{{ $user['id'] }}</div>
                    <div class="follow-info">
                        <span class="follow-name">{{ $user['name'] }}</span>
                        <span class="follow-handle">@{{ $user['handle'] }}</span>
                    </div>
                    <button class="btn-follow">Follow</button>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection