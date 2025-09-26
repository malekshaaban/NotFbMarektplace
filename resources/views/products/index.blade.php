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
        <option value="{{ $cat['name'] }}">{{ $cat['name'] }}</option>
    @endforeach
</select>

                </div>
                
                <div class="field">
                   <select id="sort">
                        <option value="sort">Sort by</option>

    <option value="newest">Newest First</option>
    <option value="price_low">Price: Low to High</option>
    <option value="price_high">Price: High to Low</option>
</select>

                </div>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="grid grid--products">
            @foreach ($products as $product)
                <div class="product-card">
<img src="{{ !empty($product->image) ? asset('storage/' . $product->image) : asset('images/default-product.png') }}"
     onerror="this.onerror=null;this.src='{{ asset('/storage/products/default-product.jpg') }}';"
     alt="{{ $product->name }}"
     class="product-image">

                    <div class="product-content">
                        <div class="product-meta">
                            <span class="badge badge--category">{{ $product->category }} </span>
                            <div class="rating">
                                <i class="fas fa-star rating-stars"></i>
                                <span>{{ $product['rating'] }} ({{ $product['reviews'] }})</span>
                            </div>
                        </div>
                        <h3 class="product-title">{{ $product->name }} </h3>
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
                            <a href="{{ route('products.show', $product->id) }}" class="btn btn--primary btn--small">
                                <i class="fas fa-eye"></i> View
                            </a>

                            <!-- <button class="btn btn--secondary btn--icon btn--small">
                                <i class="fas fa-heart"></i>
                            </button> -->
                            <button class="btn btn--secondary btn--icon btn--small">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>


    <!-- Add this at the bottom of your product feed page -->

<!-- Chat Widget -->
<!-- Chat Widget -->
<div id="chat-widget" class="minimized">
    <div id="chat-header">
        AI Chat <span id="chat-toggle">_</span>
    </div>
    <div id="chat-body"></div>
    <input type="text" id="chat-input" placeholder="Ask me about products...">
</div>

<!-- Styles -->
<!-- Styles -->
<style>
/* Chat Widget Container */
/* Chat Widget Container */
#chat-widget {
    position: fixed;
    bottom: 20px;
    right: 20px;
    width: 300px;
    height: 400px;
    border: 1px solid #0f1720; /* card color */
    border-radius: 12px;
    background: #0f1720; /* card background */
    display: flex;
    flex-direction: column;
    font-family: Arial, sans-serif;
    z-index: 1000;
    transition: height 0.3s ease, width 0.3s ease;
    color: #e6edf3; /* primary text */
    cursor: pointer; /* allow click anywhere */
}

/* Minimized */
#chat-widget.minimized {
    height: 50px;
    width: 220px;
}

/* Header */
#chat-header {
    background: #14B8A6; /* primary teal */
    color: #0c1116; /* dark text */
    padding: 10px;
    border-top-left-radius: 12px;
    border-top-right-radius: 12px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-weight: 500;
}

/* Toggle Button */
#chat-toggle {
    font-weight: bold;
}

/* Chat Body */
#chat-body {
    flex: 1;
    padding: 10px;
    overflow-y: auto;
    background: #0c1116; /* app background */
    color: #e6edf3;
}

/* Messages */
#chat-body .message {
    margin: 5px 0;
    padding: 8px 12px;
    border-radius: 12px;
    max-width: 80%;
}

/* User message */
#chat-body .user {
    background: #14B8A6; /* primary teal */
    color: #0c1116; /* dark text */
    align-self: flex-end;
}

/* Bot message */
#chat-body .bot {
    background: #0f1720; /* card background */
    color: #e6edf3; /* primary text */
    align-self: flex-start;
}

/* Input */
#chat-input {
    border: none;
    border-top: 1px solid #0D9488; /* primary-600 */
    padding: 10px;
    width: 100%;
    box-sizing: border-box;
    border-bottom-left-radius: 12px;
    border-bottom-right-radius: 12px;
    background: #0f1720; /* card */
    color: #e6edf3;
}

/* Hide body and input when minimized */
#chat-widget.minimized #chat-body,
#chat-widget.minimized #chat-input {
    display: none;
}

</style>


<!-- Script -->
<script>
const chatWidget = document.getElementById('chat-widget');
const chatBody = document.getElementById('chat-body');
const chatInput = document.getElementById('chat-input');
const chatToggle = document.getElementById('chat-toggle');

// Open/close chat by clicking anywhere on header or minimized widget
chatWidget.addEventListener('click', function(e) {
    if(e.target.id !== 'chat-input') { // ignore typing clicks
        chatWidget.classList.toggle('minimized');
        chatToggle.textContent = chatWidget.classList.contains('minimized') ? '_' : '✖';
    }
});

// Send message on Enter
chatInput.addEventListener('keypress', function(e) {
    if (e.key === 'Enter' && chatInput.value.trim() !== '') {
        const userMessage = chatInput.value;
        addMessage(userMessage, 'user');
        chatInput.value = '';

        fetch('/chat', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ message: userMessage })
        })
        .then(res => res.json())
        .then(data => addMessage(data.reply, 'bot'))
        .catch(err => {
            console.error(err);
            addMessage("Sorry, I can't respond right now.", 'bot');
        });
    }
});

function addMessage(message, sender) {
    const msgDiv = document.createElement('div');
    msgDiv.classList.add('message', sender);
    msgDiv.textContent = message;
    chatBody.appendChild(msgDiv);
    chatBody.scrollTop = chatBody.scrollHeight;
}

</script>


<script>
const searchInput   = document.getElementById('search');
const categorySelect = document.getElementById('category');
const productsGrid  = document.querySelector('.grid--products');

let allProducts = []; // store all products on page load

// Fetch all products once on page load
function loadAllProducts() {
    fetch('/products/search') // no search param = all products
        .then(res => res.json())
        .then(data => {
            allProducts = data;
            renderProducts(allProducts);
        })
        .catch(err => console.error(err));
}

// Render products to grid
function renderProducts(products) {
    productsGrid.innerHTML = '';

    if (products.length === 0) {
        productsGrid.innerHTML = '<p>No products found.</p>';
        return;
    }

    products.forEach(product => {
        const img = product.image ? `/storage/${product.image}` : `/images/default-product.png`;

        const card = `
            <div class="product-card">
                <img src="${img}" 
                     onerror="this.onerror=null;this.src='/storage/products/default-product.jpg';"
                     alt="${product.name}" class="product-image">

                <div class="product-content">
                    <div class="product-meta">
                        <span class="badge badge--category">${product.category}</span>
                        <div class="rating">
                            <i class="fas fa-star rating-stars"></i>
                            <span>${product.rating ?? 0} (${product.reviews ?? 0})</span>
                        </div>
                    </div>

                    <h3 class="product-title">${product.name}</h3>
                    <p class="product-description">${product.description ?? ''}</p>

                    <div class="product-footer">
                        <span class="product-price">$${Number(product.price).toFixed(2)}</span>
                        <div class="product-seller">
                            <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=20&h=20&fit=crop&crop=face"
                                 alt="Seller" class="avatar" style="width: 16px; height: 16px;">
                            <span>${product.seller ?? 'Seller'}</span>
                        </div>
                    </div>

                    <div class="product-actions">
                        <a href="/products/${product.id}" class="btn btn--primary btn--small">
                            <i class="fas fa-eye"></i> View
                        </a>
                        <button class="btn btn--secondary btn--icon btn--small">
                            <i class="fas fa-shopping-cart"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
        productsGrid.insertAdjacentHTML('beforeend', card);
    });
}


// Fetch products from backend by search
function fetchProducts(query = '', category = 'all') {
    let url = `/products/search?search=${encodeURIComponent(query)}`;
    fetch(url)
        .then(res => res.json())
        .then(data => {
            // Filter by category if selected
            if (category !== 'all') {
                data = data.filter(p => p.category === category);
            }
            renderProducts(data);
        })
        .catch(err => console.error('Search error:', err));
}

// Trigger search on Enter
searchInput.addEventListener('keypress', e => {
    if (e.key === 'Enter') {
        fetchProducts(searchInput.value.trim(), categorySelect.value);
    }
});

// Trigger filter on category change
categorySelect.addEventListener('change', e => {
    const query = searchInput.value.trim();
    const category = categorySelect.value;
    
    if (!query && category === 'all') {
        renderProducts(allProducts); // reset to original list
    } else {
        fetchProducts(query, category);
    }
});

// Reset products when search is cleared
searchInput.addEventListener('input', e => {
    const category = categorySelect.value;
    if (e.target.value.trim() === '' && category === 'all') {
        renderProducts(allProducts);
    } else {
        fetchProducts(e.target.value.trim(), category);
    }
});

// Initial load
window.addEventListener('DOMContentLoaded', loadAllProducts);




const sortSelect = document.getElementById('sort');

// Sort function
function sortProducts(products, sortBy) {
    let sorted = [...products]; // copy array
    if (sortBy === 'newest') {
        // Assuming 'created_at' exists in product
        sorted.sort((a, b) => new Date(b.created_at) - new Date(a.created_at));
    } else if (sortBy === 'price_low') {
        sorted.sort((a, b) => a.price - b.price);
    } else if (sortBy === 'price_high') {
        sorted.sort((a, b) => b.price - a.price);
    }
    return sorted;
}

// Trigger sorting whenever search or category changes
function applyFilters() {
    const query = searchInput.value.trim();
    const category = categorySelect.value;
    const sortBy = sortSelect.value;

    let filtered = allProducts;

    // Filter by search
    if (query) {
        filtered = filtered.filter(p => 
            p.name.toLowerCase().includes(query.toLowerCase())
        );
    }

    // Filter by category
    if (category !== 'all') {
        filtered = filtered.filter(p => p.category === category);
    }

    // Sort
    filtered = sortProducts(filtered, sortBy);

    renderProducts(filtered);
}

// Update event listeners
searchInput.addEventListener('input', applyFilters);
categorySelect.addEventListener('change', applyFilters);
sortSelect.addEventListener('change', applyFilters);

</script>




</body>
</html>
