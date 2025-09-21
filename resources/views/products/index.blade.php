<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marketplace - Products</title>
    <link href="{{ asset('css/products.css') }}" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    @php
        // Mock categories
        $categories = [
            ['id' => 1, 'name' => 'Education'],
            ['id' => 2, 'name' => 'Development'],
            ['id' => 3, 'name' => 'Design'],
            ['id' => 4, 'name' => 'Business'],
            ['id' => 5, 'name' => 'Marketing'],
            ['id' => 6, 'name' => 'Other'],
        ];

        // Mock products
        $products = [
            [
                'id' => 1,
                'title' => 'Premium Laravel Course',
                'description' => 'Complete Laravel development course from beginner to advanced.',
                'price' => 99.99,
                'category_id' => 1,
                'category_name' => 'Education',
                'rating' => 4.8,
                'reviews' => 124,
                'seller' => 'Tech Academy',
                'image' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=400&h=250&fit=crop',
            ],
            [
                'id' => 2,
                'title' => 'React Component Library',
                'description' => 'Professional React components with TypeScript support.',
                'price' => 149.99,
                'category_id' => 2,
                'category_name' => 'Development',
                'rating' => 4.9,
                'reviews' => 89,
                'seller' => 'UI Masters',
                'image' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=400&h=250&fit=crop',
            ],
            [
                'id' => 3,
                'title' => 'Database Design Masterclass',
                'description' => 'Learn database design principles, normalization, and optimization techniques.',
                'price' => 79.99,
                'category_id' => 1,
                'category_name' => 'Education',
                'rating' => 4.7,
                'reviews' => 203,
                'seller' => 'Data Expert',
                'image' => 'https://images.unsplash.com/photo-1544377193-33dcf4d68fb5?w=400&h=250&fit=crop',
            ],
            [
                'id' => 4,
                'title' => 'Business Analytics Dashboard',
                'description' => 'Analytics solution for business intelligence with real-time reporting.',
                'price' => 199.99,
                'category_id' => 4,
                'category_name' => 'Business',
                'rating' => 4.6,
                'reviews' => 156,
                'seller' => 'Business Pro',
                'image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=400&h=250&fit=crop',
            ],
             [
                'id' => 4,
                'title' => 'Business Analytics Dashboard',
                'description' => 'Analytics solution for business intelligence with real-time reporting.',
                'price' => 199.99,
                'category_id' => 4,
                'category_name' => 'Business',
                'rating' => 4.6,
                'reviews' => 156,
                'seller' => 'Business Pro',
                'image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=400&h=250&fit=crop',
            ],
             [
                'id' => 4,
                'title' => 'Business Analytics Dashboard',
                'description' => 'Analytics solution for business intelligence with real-time reporting.',
                'price' => 199.99,
                'category_id' => 4,
                'category_name' => 'Business',
                'rating' => 4.6,
                'reviews' => 156,
                'seller' => 'Business Pro',
                'image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=400&h=250&fit=crop',
            ],
        ];
    @endphp

    <!-- Navigation -->
    <nav class="nav">
        <div class="container">
            <div class="nav-content">
                <div>
                    <h1>Marketplace</h1>
                </div>
                <div class="nav-actions">
                    <!-- Back to Feed button -->
                    <a href="{{ url('/') }}" class="btn btn--primary">
                        <i class="fas fa-arrow-left"></i>
                        Back to Feed
                    </a>

                    <!-- Add Product button -->
                    <a href="{{ route('products.create') }}" class="btn btn--primary">
                        <i class="fas fa-plus"></i>
                        Add Product
                    </a>

                    <!-- Profile avatar -->
                    <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=40&h=40&fit=crop&crop=face" 
                         alt="Profile" class="avatar">
                </div>
            </div>
        </div>
    </nav>

    <!-- Search and Filters -->
    <div class="container" style="padding-top: 24px;">
        <div class="filters">
            <div class="filters-row">
                <div class="field field--search">
                    <input type="text" placeholder="Search products..." id="search">
                </div>
                
                <div class="field">
                    <select id="category">
                        <option value="all">All Categories</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat['id'] }}">{{ $cat['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="field">
                    <select id="sort">
                        <option value="newest">Newest First</option>
                        <option value="price_low">Price: Low to High</option>
                        <option value="price_high">Price: High to Low</option>
                        <option value="popular">Most Popular</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="grid grid--products">
            @foreach ($products as $product)
                <div class="product-card">
                    <img src="{{ $product['image'] }}" alt="{{ $product['title'] }}" class="product-image">
                    <div class="product-content">
                        <div class="product-meta">
                            <span class="badge badge--category">{{ $product['category_name'] }}</span>
                            <div class="rating">
                                <i class="fas fa-star rating-stars"></i>
                                <span>{{ $product['rating'] }} ({{ $product['reviews'] }})</span>
                            </div>
                        </div>
                        <h3 class="product-title">{{ $product['title'] }}</h3>
                        <p class="product-description">{{ $product['description'] }}</p>
                        <div class="product-footer">
                            <span class="product-price">${{ number_format($product['price'], 2) }}</span>
                            <div class="product-seller">
                                <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=20&h=20&fit=crop&crop=face" 
                                     alt="Seller" class="avatar" style="width: 16px; height: 16px;">
                                <span>{{ $product['seller'] }}</span>
                            </div>
                        </div>
                        <div class="product-actions">
                            <a href="{{ route('products.show') }}" class="btn btn--primary btn--small">
                                <i class="fas fa-eye"></i> View
                            </a>

                            <button class="btn btn--secondary btn--icon btn--small">
                                <i class="fas fa-heart"></i>
                            </button>
                            <button class="btn btn--secondary btn--icon btn--small">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>
