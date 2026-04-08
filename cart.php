<?php require_once 'includes/db.php'; $rootPath=''; $pageTitle='Your Cart'; ?>
<?php include 'includes/header.php'; ?>
<div class="page-hero"><div class="container"><h1>🛒 Your Cart</h1><p>Review your items and place your order</p></div></div>
<section class="section">
  <div class="container">
    <!-- Empty Cart -->
    <div id="emptyCart" style="display:none">
      <div class="empty-cart">
        <div class="empty-cart-emoji">🧺</div>
        <h3>Your cart is empty!</h3>
        <p>Looks like you haven't added anything yet. Let's fix that!</p>
        <a href="category.php" class="btn-hero-primary"><i class="fas fa-store"></i> Browse Menu</a>
      </div>
    </div>

    <!-- Cart Content -->
    <div id="cartContent" class="cart-layout" style="display:none">
      <div>
        <!-- Cart Items -->
        <div class="cart-items">
          <div class="cart-header"><h3>Order Items</h3><a href="category.php" style="font-size:14px;color:var(--amber);font-weight:600">+ Add More</a></div>
          <div id="cartItemsList"></div>
        </div>

        <!-- Delivery Address -->
        <div style="background:white;border-radius:var(--radius);box-shadow:var(--shadow);padding:28px;margin-top:24px">
          <h3 style="font-family:'Playfair Display',serif;font-size:22px;color:var(--brown);margin-bottom:20px">📍 Delivery Address</h3>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
            <div class="form-group"><label>Full Name</label><input type="text" placeholder="Your full name" value="<?= isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : '' ?>"></div>
            <div class="form-group"><label>Phone</label><input type="tel" placeholder="+91 9876543210"></div>
            <div class="form-group" style="grid-column:1/-1"><label>Address</label><input type="text" placeholder="House no, Street name, Area"></div>
            <div class="form-group"><label>City</label><input type="text" value="Rajkot"></div>
            <div class="form-group"><label>Pincode</label><input type="text" placeholder="360001"></div>
          </div>
          <div style="margin-top:16px">
            <label style="font-size:13px;font-weight:600;color:var(--brown);display:block;margin-bottom:8px">Delivery Instructions (optional)</label>
            <input type="text" placeholder="E.g. Leave at door, call on arrival..." style="width:100%;padding:12px 16px;border:2px solid var(--cream-dark);border-radius:var(--radius-sm);font-size:14px;outline:none;font-family:'DM Sans',sans-serif">
          </div>
        </div>
      </div>

      <!-- Order Summary -->
      <div class="cart-summary">
        <h3 class="summary-title">Order Summary</h3>
        <div class="summary-row"><span>Subtotal</span><span id="subtotalAmt">₹0</span></div>
        <div class="summary-row"><span>Delivery</span><span id="deliveryAmt">₹49</span></div>
        <div class="summary-row"><span>Taxes (5%)</span><span>Included</span></div>
        <div class="summary-row" style="color:var(--amber)"><span>Coupon Discount</span><span id="discountAmt">-₹0</span></div>
        <div class="summary-row total"><span>Total</span><span id="totalAmt">₹0</span></div>
        
        <!-- Coupon -->
        <div class="coupon-box">
          <input type="text" id="couponInput" placeholder="Enter coupon code">
          <button onclick="applyCoupon()">Apply</button>
        </div>
        <div style="font-size:12px;color:var(--text-muted);margin-bottom:16px">Try: BREAD20, SWEET10, FIRST15</div>

        <!-- Payment -->
        <button class="btn-checkout" onclick="openPayment()">
          <i class="fas fa-lock"></i> Proceed to Payment · <span id="checkoutTotal">₹0</span>
        </button>
        <div style="display:flex;align-items:center;justify-content:center;gap:8px;margin-top:16px;font-size:12px;color:var(--text-muted)">
          <i class="fas fa-shield-alt" style="color:var(--amber)"></i> Secured by 256-bit SSL encryption
        </div>
        <div style="display:flex;gap:8px;justify-content:center;margin-top:12px;flex-wrap:wrap">
          <span style="background:var(--cream-dark);padding:4px 10px;border-radius:6px;font-size:11px;font-weight:600">💳 Visa</span>
          <span style="background:var(--cream-dark);padding:4px 10px;border-radius:6px;font-size:11px;font-weight:600">💳 Mastercard</span>
          <span style="background:var(--cream-dark);padding:4px 10px;border-radius:6px;font-size:11px;font-weight:600">📱 UPI</span>
          <span style="background:var(--cream-dark);padding:4px 10px;border-radius:6px;font-size:11px;font-weight:600">🏦 Net Banking</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- PAYMENT GATEWAY MODAL -->
<div class="modal-overlay" id="paymentModal" onclick="if(event.target===this)closePayment()">
  <div class="modal">
    <div class="modal-header">
      <h3>🔒 Secure Payment</h3>
      <button class="modal-close" onclick="closePayment()">✕</button>
    </div>
    <div class="modal-body">
      <div style="background:var(--cream);border-radius:var(--radius-sm);padding:16px;margin-bottom:24px;display:flex;justify-content:space-between;align-items:center">
        <span style="color:var(--text-muted);font-size:14px">Order Total</span>
        <span style="font-family:'Playfair Display',serif;font-size:24px;font-weight:900;color:var(--amber)" id="modalTotal">₹0</span>
      </div>
      <div class="payment-tabs">
        <button class="pay-tab active" data-tab="card" onclick="switchPayTab('card')">💳 Card</button>
        <button class="pay-tab" data-tab="upi" onclick="switchPayTab('upi')">📱 UPI</button>
        <button class="pay-tab" data-tab="netbanking" onclick="switchPayTab('netbanking')">🏦 Net Banking</button>
        <button class="pay-tab" data-tab="cod" onclick="switchPayTab('cod')">💵 COD</button>
      </div>

      <!-- Card Form -->
      <div class="pay-form" id="form_card">
        <div class="form-group"><label>Card Number</label><input type="text" placeholder="1234 5678 9012 3456" maxlength="19" oninput="this.value=this.value.replace(/\D/g,'').replace(/(\d{4})/g,'$1 ').trim()"></div>
        <div class="form-row">
          <div class="form-group"><label>Expiry</label><input type="text" placeholder="MM/YY" maxlength="5"></div>
          <div class="form-group"><label>CVV</label><input type="text" placeholder="•••" maxlength="3"></div>
        </div>
        <div class="form-group"><label>Cardholder Name</label><input type="text" placeholder="Name on card"></div>
        <button class="btn-pay" onclick="processPayment()">💳 Pay Now</button>
      </div>

      <!-- UPI Form -->
      <div class="pay-form" id="form_upi" style="display:none">
        <div class="upi-apps">
          <div class="upi-app" onclick="this.style.borderColor='var(--amber)'"><span class="upi-app-icon">📱</span>GPay</div>
          <div class="upi-app" onclick="this.style.borderColor='var(--amber)'"><span class="upi-app-icon">💙</span>Paytm</div>
          <div class="upi-app" onclick="this.style.borderColor='var(--amber)'"><span class="upi-app-icon">🔵</span>PhonePe</div>
        </div>
        <div class="form-group"><label>Or enter UPI ID</label><input type="text" placeholder="yourname@upi"></div>
        <button class="btn-pay" onclick="processPayment()">📱 Pay via UPI</button>
      </div>

      <!-- Net Banking -->
      <div class="pay-form" id="form_netbanking" style="display:none">
        <div class="form-group"><label>Select Bank</label>
          <select><option>State Bank of India</option><option>HDFC Bank</option><option>ICICI Bank</option><option>Axis Bank</option><option>Kotak Mahindra Bank</option><option>Other Bank</option></select>
        </div>
        <button class="btn-pay" onclick="processPayment()">🏦 Pay via Net Banking</button>
      </div>

      <!-- COD -->
      <div class="pay-form" id="form_cod" style="display:none">
        <div style="text-align:center;padding:20px">
          <div style="font-size:60px;margin-bottom:16px">💵</div>
          <h4 style="font-family:'Playfair Display',serif;font-size:22px;color:var(--brown);margin-bottom:8px">Cash on Delivery</h4>
          <p style="color:var(--text-muted);font-size:14px;margin-bottom:24px">Keep exact change ready. Our delivery partner will collect payment.</p>
        </div>
        <button class="btn-pay" onclick="processPayment()">✅ Place Order (COD)</button>
      </div>

      <div class="payment-secure"><i class="fas fa-lock"></i> 256-bit SSL encrypted | PCI DSS compliant</div>
    </div>
  </div>
</div>
<script>
document.addEventListener('DOMContentLoaded',()=>{
  const mt = document.getElementById('modalTotal');
  if(mt) setInterval(()=>{ mt.textContent=document.getElementById('checkoutTotal')?.textContent||'₹0'; },500);
});
</script>
<?php include 'includes/footer.php'; ?>
