<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Shopping Cart - NotFbMarketplace</title>
  <link rel="stylesheet" href="./resources/css/cart.css">
</head>

<body>
  <div class="app-container">
    <header class="header">
      <div class="brand">
        <div class="logo" aria-hidden="true">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
            <path d="M7 7V6a5 5 0 1 1 10 0v1" stroke="white" stroke-width="2" stroke-linecap="round" />
            <rect x="4" y="7" width="16" height="14" rx="3" stroke="white" stroke-width="2" />
          </svg>
        </div>
        NotFbMarketplace
      </div>

      <div class="user-profile">
        <div class="avatar">JD</div>
        <div>
          <div style="font-size: 14px; font-weight: 600;">John Doe</div>
          <div class="small">Premium Member</div>
        </div>
      </div>
    </header>
    <main class="main-content">
      <div class="cart-content">
        <div class="card">
          <div class="card-header">
            <h2 class="title">Shopping Cart</h2>
            <p class="subtitle"><span id="cart-count">3</span> items in your cart</p>
          </div>
          <div class="card-body">
            <div class="cart-items" id="cart-items">
              <!-- Cart items will be inserted here -->
            </div>
          </div>
        </div>

        <div class="card social-feed">
          <div class="card-header">
            <h3 class="title">Recent Activity</h3>
            <p class="subtitle">See what your friends are buying</p>
          </div>
          <div class="card-body">
            <div class="feed-item">
              <div class="feed-avatar"></div>
              <div>
                <div style="font-size: 14px; font-weight: 600;">Sarah bought</div>
                <div class="small">MacBook Pro M3 • 2 hours ago</div>
              </div>
            </div>
            <div class="feed-item">
              <div class="feed-avatar" style="background: linear-gradient(135deg, #f59e0b, #ef4444);"></div>
              <div>
                <div style="font-size: 14px; font-weight: 600;">Mike added to cart</div>
                <div class="small">iPhone 15 Pro • 4 hours ago</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!--  Sidebar -->
      <div class="cart-sidebar">
        <div class="card cart-summary">
          <div class="card-header">
            <h3 class="title">Order Summary</h3>
          </div>
          <div class="card-body">
            <div class="summary-row">
              <span>Subtotal</span>
              <span id="subtotal">$2,598.00</span>
            </div>
            <div class="summary-row">
              <span>Shipping</span>
              <span id="shipping">$29.99</span>
            </div>
            <div class="summary-row">
              <span>Tax</span>
              <span id="tax">$207.84</span>
            </div>
            <div class="summary-row">
              <label for="coupon" class="small">Discount Code</label>
              <input type="text" id="coupon" class="qty-input" placeholder="Enter code"
                oninput="validateCoupon(this.value)">
            </div>
            <div class="summary-row" id="discount-row" style="display: none;">
              <span>Discount</span>
              <span id="discount-amount">-$0.00</span>
            </div>

            <div class="summary-row">
              <span>Total</span>
              <span id="total">$2,835.83</span>
            </div>

            <button class="checkout-btn" onclick="handleCheckout()">
              <div class="btn-content">
                <svg class="btn-icon progress-ring" viewBox="0 0 16 16">
                  <circle class="progress-ring-circle" cx="8" cy="8" r="7"></circle>
                </svg>
                <svg class="btn-icon success-checkmark" viewBox="0 0 16 16">
                  <path class="checkmark-path" d="M4 8l2.5 2.5L12 5"></path>
                </svg>
                <span class="btn-text">Proceed to Checkout</span>
              </div>
            </button>

            <a href="{{ route('cart.history') }}" class="history-link" onclick="handleHistoryClick(event)">
              <svg class="history-icon" width="16" height="16" viewBox="0 0 24 24" fill="none">
                <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" stroke="currentColor" stroke-width="2"
                  stroke-linecap="round" />
                <path d="M3 3v5h5" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                <path d="M12 7v5l4 2" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
              </svg>
              <span class="history-text">View History</span>
              <div class="history-particles"></div>
            </a>

            <div style="margin-top: 16px; text-align: center;">
              <div class="small">Secure checkout powered by NotFbMarketplace</div>
            </div>
          </div>
        </div>
      </div>
    </main>

    <footer
      style="text-align: center; padding: 20px; color: var(--muted); font-size: 12px; border-top: 1px solid var(--border); margin-top: 40px;">
      © 2025 NotFbMarketplace. All rights reserved.
    </footer>
  </div>

  <script src="./resources/js/cart_UI.js"></script>
</body>

</html>