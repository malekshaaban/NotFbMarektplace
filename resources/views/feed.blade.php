@extends('layouts.base')

@section('main_content')
@php
    // Mock posts data (placeholders for backend)
    $posts = [
        [
            'id' => 1,
            'user' => ['name' => 'Sarah Johnson', 'handle' => '@sarah_j', 'profile_photo' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=40&h=40&fit=crop&crop=face'],
            'image' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=400&h=400&fit=crop',
            'caption' => 'Just launched my new handmade jewelry collection! Each piece is crafted with love and attention to detail. Perfect for gifting or treating yourself! 💖',
            'price' => '$45.00',
            'original_price' => '$99.99',
            'likes_count' => 24,
            'comments_count' => 2,
            'shares_count' => 8,
            'views_count' => 3,
            'created_at' => '2h',
        ],
        [
            'id' => 2,
            'user' => ['name' => 'Jane Smith', 'handle' => '@jane_s', 'profile_photo' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=40&h=40&fit=crop&crop=face'],
            'image' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=400&h=400&fit=crop',
            'caption' => 'Exploring the mountains this weekend! 🌄 #NatureLover',
            'price' => null,
            'original_price' => null,
            'likes_count' => 85,
            'comments_count' => 10,
            'shares_count' => 5,
            'views_count' => 12,
            'created_at' => '5h',
        ],
        [
            'id' => 3,
            'user' => ['name' => 'Alex Brown', 'handle' => '@alex_b', 'profile_photo' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=40&h=40&fit=crop&crop=face'],
            'image' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=400&h=400&fit=crop',
            'caption' => 'New project launch! Excited for this one 🚀 #Tech',
            'price' => '$29.99',
            'original_price' => '$49.99',
            'likes_count' => 200,
            'comments_count' => 25,
            'shares_count' => 15,
            'views_count' => 7,
            'created_at' => '1d',
        ],
    ];

    // Mock "Who to follow" data
    $suggestedUsers = [
        ['id' => 'JM', 'name' => 'Jessica Miller', 'handle' => '@jessica_m'],
        ['id' => 'DW', 'name' => 'David Wilson', 'handle' => '@david_w'],
        ['id' => 'LB', 'name' => 'Lisa Brown', 'handle' => '@lisa_b'],
        ['id' => 'MG', 'name' => 'Mike Garcia', 'handle' => '@mike_g'],
        ['id' => 'EL', 'name' => 'Emma Lee', 'handle' => '@emma_l'],
    ];
@endphp

<!-- Include custom feed CSS -->
<link rel="stylesheet" href="{{ asset('css/feed.css') }}">

<!-- Header -->
<div class="header d-flex align-items-center justify-content-between mb-4">
    <h1 class="title" style="font-size: clamp(22px, 3.4vw, 32px); margin: 0; color: var(--text, #e6edf3);">
        Social Feed
    </h1>

    <div class="actions d-flex gap-3 align-items-center">
        <a href="#" class="btn btn-primary" 
           style="background: linear-gradient(180deg, var(--primary, #14B8A6), var(--primary-600, #0D9488)); color: #051d1a; border-color: transparent;">
            <i class="bi bi-plus"></i> Add Post
        </a>

        <!-- User Avatar -->
        <img src="{{ Auth::user()?->avatar_path 
            ? asset('storage/' . Auth::user()->avatar_path) 
            : asset('images/default-avatar.png') }}" 
             alt="Profile" 
             class="rounded-circle" 
             style="width: 32px; height: 32px; border: 1px solid var(--border, rgba(255,255,255,.1)); object-fit: cover;">
    </div>
</div>


<!-- Main Content Layout -->
<div class="feed-layout">
    <!-- Feed Container -->
    <div class="feed-container">
        @foreach ($posts as $post)
            <div class="feed-post">
                <!-- Post Header -->
                <div class="feed-post-header">
                    <img src="{{ $post['user']['profile_photo'] }}" alt="{{ $post['user']['name'] }}" class="feed-user-avatar">
                    <div class="feed-user-info">
                        <span class="feed-username">{{ $post['user']['name'] }}</span>
                        <span class="feed-handle">@{{ $post['user']['handle'] }}</span>
                        <span class="feed-timestamp">{{ $post['created_at'] }}</span>
                    </div>
                </div>
                <!-- Post Image -->
                <div class="feed-post-image">
                    <img src="{{ $post['image'] }}" alt="Post Image">
                </div>
                <!-- Post Content -->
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
                <!-- Post Footer -->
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
                        <span class="follow-handle">{{ $user['handle'] }}</span>
                    </div>
                    <button class="btn btn-follow">Follow</button>
                </div>
            @endforeach
        </div>
    </div>
</div>

@endsection