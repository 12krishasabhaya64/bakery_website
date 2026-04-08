<?php
$pageTitle = 'Checkout';
require_once 'includes/db.php';

// Require login
if (!isLoggedIn()) {
    header('Location: user/login.php?redirect=checkout.php');
    exit;
}

// Debug logging
error_log("Checkout accessed by User ID: " . $_SESSION['user_id']);
error_log("User Email: " . ($_SESSION['user_email'] ?? 'NOT SET'));

$cart = getCartFromSession();
if (empty($cart)) { 
    header('Location: cart.php'); 
    exit(); 
}

$total = getCartTotal();
$delivery = $total >= 499 ? 0 : 49;
$tax = round($total * 0.05, 2);
$grandTotal = $total + $delivery + $tax;

// Get user data
$user = getUserById($_SESSION['user_id']);

// Handle order placement
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    error_log("Checkout form submitted");
    
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '') . ', ' . trim($_POST['city'] ?? '') . ' - ' . trim($_POST['pincode'] ?? '');
    $paymentMethod = $_POST['payment_method'] ?? 'online';
    $notes = trim($_POST['instructions'] ?? '');
    
    error_log("Form data - Name: $name, Phone: $phone, Email: $email");
    error_log("User ID from session: " . ($_SESSION['user_id'] ?? 'NOT SET'));
    error_log("Cart items: " . count($cart));
    
    if (empty($name) || empty($phone) || empty($email) || empty($address)) {
        $error = 'Please fill all required fields';
        error_log("Validation failed: missing fields");
    } elseif (empty($cart)) {
        $error = 'Your cart is empty!';
        error_log("Validation failed: cart is empty");
    } else {
        // Prepare cart items for order
        $orderItems = [];
        foreach ($cart as $item) {
            $orderItems[] = [
                'product_id' => $item['product_id'],
                'product_name' => $item['product_name'],
                'product_emoji' => $item['product_emoji'] ?? '',
                'quantity' => $item['quantity'],
                'price' => $item['price']
            ];
        }
        
        error_log("Creating order with " . count($orderItems) . " items");
        error_log("User ID from session: " . ($_SESSION['user_id'] ?? 'NOT SET'));
        
        // Create order in database
        $orderId = createOrder(
            $_SESSION['user_id'],
            $orderItems,
            $grandTotal,
            $delivery,
            $paymentMethod,
            $address,
            $notes
        );
        
        if ($orderId) {
            error_log("Order created successfully: $orderId for user " . $_SESSION['user_id']);
            
            // Verify the order was created with correct user_id
            $verifyOrder = getOrderById($orderId);
            if ($verifyOrder) {
                error_log("Order verification - ID: {$verifyOrder['id']}, User ID: {$verifyOrder['user_id']}");
            }
            
            // Clear cart
            clearCart();
            header('Location: order_success.php?order=' . $orderId);
            exit();
        } else {
            $error = 'Failed to create order. Please try again.';
            error_log("Order creation FAILED for user " . ($_SESSION['user_id'] ?? 'UNKNOWN'));
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<style>
.checkout-layout {
  display: grid;
  grid-template-columns: 1fr 380px;
  gap: 32px;
  padding: 48px 0;
}

.checkout-section {
  background: white;
  border-radius: var(--radius);
  border: 1px solid var(--border);
  margin-bottom: 20px;
  overflow: hidden;
}

.cs-header {
  padding: 18px 24px;
  border-bottom: 1px solid var(--border);
  display: flex;
  align-items: center;
  gap: 12px;
}

.step-num {
  width: 32px;
  height: 32px;
  background: var(--primary);
  color: white;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 14px;
  font-weight: 700;
  flex-shrink: 0;
}

.cs-header h3 {
  font-family: 'Playfair Display', serif;
  font-size: 18px;
  font-weight: 700;
}

.cs-body { padding: 24px; }

.form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

/* Payment Methods */
.payment-methods { display: flex; flex-direction: column; gap: 12px; }

.payment-option {
  border: 2px solid var(--border);
  border-radius: 12px;
  padding: 16px 20px;
  cursor: pointer;
  transition: var(--transition);
  display: flex;
  align-items: center;
  gap: 14px;
}

.payment-option:hover { border-color: var(--primary); }
.payment-option.selected { border-color: var(--primary); background: rgba(200,96,10,0.04); }

.payment-option input[type="radio"] { accent-color: var(--primary); }
.payment-icon { font-size: 26px; }
.payment-label { font-weight: 600; font-size: 15px; }
.payment-desc { font-size: 12px; color: var(--gray); }

/* Card Form */
#card-form {
  margin-top: 16px;
  background: var(--cream);
  border-radius: 12px;
  padding: 20px;
}

.card-input-wrap { position: relative; }
.card-input-wrap .card-icon {
  position: absolute;
  right: 14px;
  top: 50%;
  transform: translateY(-50%);
  font-size: 22px;
}

/* Order Items Summary */
.order-item-row {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px 0;
  border-bottom: 1px solid var(--border);
}

.order-item-row:last-child { border-bottom: none; }
.oi-emoji { font-size: 28px; }
.oi-name { flex: 1; font-size: 14px; font-weight: 500; }
.oi-qty { font-size: 13px; color: var(--gray); }
.oi-price { font-size: 15px; font-weight: 700; }

.map-preview {
  height: 200px;
  border-radius: 12px;
  overflow: hidden;
  margin-top: 16px;
  position: relative;
  background: linear-gradient(135deg, #e8f4fd, #d1ecf1);
  display: flex;
  align-items: center;
  justify-content: center;
  border: 2px solid var(--border);
}

.map-placeholder {
  text-align: center;
}
</style>

<div class="breadcrumb">
  <div class="breadcrumb-inner">
    <a href="index.php">Home</a> <span>›</span>
    <a href="cart.php">Cart</a> <span>›</span>
    <span>Checkout</span>
  </div>
</div>

<div class="container">
  <div style="margin:32px 0 24px">
    <h1 style="font-family:'Playfair Display',serif;font-size:32px;font-weight:800">🛍️ Checkout</h1>
  </div>

  <?php if (isset($error)): ?>
  <div style="background:#fee2e2;border:2px solid #ef4444;color:#991b1b;padding:14px 20px;border-radius:10px;margin-bottom:20px;display:flex;align-items:center;gap:10px">
    <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
  </div>
  <?php endif; ?>

  <form method="POST" id="checkoutForm">
  <div class="checkout-layout">
    <!-- LEFT: Checkout Steps -->
    <div>
      <!-- Step 1: Contact Info -->
      <div class="checkout-section">
        <div class="cs-header">
          <div class="step-num">1</div>
          <h3>Contact Information</h3>
        </div>
        <div class="cs-body">
          <div class="form-grid">
            <div class="form-group">
              <label class="form-label">Full Name *</label>
              <input class="form-control" name="name" type="text" value="<?=htmlspecialchars($user['name'] ?? '')?>" required placeholder="Your full name">
            </div>
            <div class="form-group">
              <label class="form-label">Phone Number *</label>
              <input class="form-control" name="phone" type="tel" value="<?=htmlspecialchars($user['phone'] ?? '')?>" required placeholder="+91 98765 43210">
            </div>
            <div class="form-group" style="grid-column:span 2">
              <label class="form-label">Email Address *</label>
              <input class="form-control" name="email" type="email" value="<?=htmlspecialchars($user['email'] ?? '')?>" required placeholder="your@email.com">
            </div>
          </div>
        </div>
      </div>

      <!-- Step 2: Delivery Address -->
      <div class="checkout-section">
        <div class="cs-header">
          <div class="step-num">2</div>
          <h3>Delivery Address</h3>
        </div>
        <div class="cs-body">
          <div class="form-group">
            <label class="form-label">Full Address *</label>
            <textarea class="form-control" name="address" required placeholder="House/Flat No., Building Name, Street..." id="addressInput" rows="2"></textarea>
          </div>
          <div class="form-grid">
            <div class="form-group">
              <label class="form-label">City *</label>
              <input class="form-control" name="city" type="text" value="Rajkot" required>
            </div>
            <div class="form-group">
              <label class="form-label">Pincode *</label>
              <input class="form-control" name="pincode" type="text" required placeholder="360001">
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Delivery Instructions (Optional)</label>
            <input class="form-control" name="instructions" placeholder="e.g. Ring doorbell, leave at door, call on arrival...">
          </div>
          <div class="map-preview" id="mapPreview">
            <div class="map-placeholder">
              <div style="font-size:36px;margin-bottom:8px">📍</div>
              <div style="font-size:14px;color:var(--gray)">Location will be detected automatically</div>
              <button type="button" onclick="detectLocation()" class="btn btn-outline btn-sm" style="margin-top:12px">🎯 Use My Location</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Step 3: Payment -->
      <div class="checkout-section">
        <div class="cs-header">
          <div class="step-num">3</div>
          <h3>Payment Method</h3>
        </div>
        <div class="cs-body">
          <div class="payment-methods">
            <label class="payment-option selected" onclick="selectPayment(this,'card')">
              <input type="radio" name="payment_method" value="card" checked>
              <span class="payment-icon">💳</span>
              <div>
                <div class="payment-label">Credit / Debit Card</div>
                <div class="payment-desc">Visa, Mastercard, RuPay accepted</div>
              </div>
              <span style="margin-left:auto;font-size:20px">💳🏦</span>
            </label>

            <label class="payment-option" onclick="selectPayment(this,'upi')">
              <input type="radio" name="payment_method" value="upi">
              <span class="payment-icon">📱</span>
              <div>
                <div class="payment-label">UPI Payment</div>
                <div class="payment-desc">PhonePe, GPay, Paytm, BHIM</div>
              </div>
              <span style="margin-left:auto;font-size:20px">📱</span>
            </label>

            <label class="payment-option" onclick="selectPayment(this,'netbanking')">
              <input type="radio" name="payment_method" value="netbanking">
              <span class="payment-icon">🏦</span>
              <div>
                <div class="payment-label">Net Banking</div>
                <div class="payment-desc">All major Indian banks supported</div>
              </div>
            </label>

            <label class="payment-option" onclick="selectPayment(this,'cod')">
              <input type="radio" name="payment_method" value="cod">
              <span class="payment-icon">💵</span>
              <div>
                <div class="payment-label">Cash on Delivery</div>
                <div class="payment-desc">Pay when your order arrives</div>
              </div>
            </label>
          </div>

          <!-- Card Form (shown by default) -->
          <div id="card-form">
            <div class="form-group">
              <label class="form-label">Card Number</label>
              <div class="card-input-wrap">
                <input class="form-control" id="cardNum" placeholder="1234 5678 9012 3456" maxlength="19" oninput="formatCard(this)">
                <span class="card-icon" id="cardBrand">💳</span>
              </div>
            </div>
            <div class="form-grid">
              <div class="form-group">
                <label class="form-label">Expiry Date</label>
                <input class="form-control" placeholder="MM / YY" maxlength="7" oninput="formatExpiry(this)">
              </div>
              <div class="form-group">
                <label class="form-label">CVV</label>
                <input class="form-control" placeholder="•••" maxlength="3" type="password">
              </div>
            </div>
            <div class="form-group">
              <label class="form-label">Cardholder Name</label>
              <input class="form-control" placeholder="Name on card">
            </div>
            <div style="background:white;border-radius:8px;padding:10px 14px;display:flex;align-items:center;gap:8px;font-size:13px;color:var(--gray)">
              🔒 Your card details are encrypted and secure. This is a demo payment gateway.
            </div>
          </div>

          <!-- UPI Form -->
          <div id="upi-form" style="display:none;margin-top:16px;background:var(--cream);border-radius:12px;padding:20px">
            <div class="form-group">
              <label class="form-label">UPI ID</label>
              <input class="form-control" placeholder="yourname@paytm / yourname@okaxis">
            </div>
            <div style="display:flex;gap:12px;justify-content:center;margin-top:12px">
              <?php foreach(['📱 GPay','📱 PhonePe','📱 Paytm','📱 BHIM'] as $app): ?>
              <div style="padding:10px 14px;background:white;border-radius:10px;font-size:13px;font-weight:600;cursor:pointer;border:2px solid var(--border)"><?= $app ?></div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- RIGHT: Order Summary -->
    <div>
      <div class="checkout-section" style="padding:24px;position:sticky;top:90px">
        <h3 style="font-family:'Playfair Display',serif;font-size:20px;font-weight:700;margin-bottom:20px">🛒 Order Summary</h3>

        <?php
        $i = 0;
        foreach ($cart as $item):
        $em = $item['product_emoji'] ?? '🎂'; $i++;
        ?>
        <div class="order-item-row">
          <span class="oi-emoji"><?= $em ?></span>
          <span class="oi-name"><?= htmlspecialchars($item['product_name']) ?></span>
          <span class="oi-qty">×<?= $item['quantity'] ?></span>
          <span class="oi-price">₹<?= number_format($item['price'] * $item['quantity'], 2) ?></span>
        </div>
        <?php endforeach; ?>

        <div style="margin-top:16px;padding-top:16px;border-top:2px dashed var(--border)">
          <div style="display:flex;justify-content:space-between;font-size:14px;color:var(--gray);margin-bottom:8px">
            <span>Subtotal</span><span>₹<?= number_format($total, 2) ?></span>
          </div>
          <div style="display:flex;justify-content:space-between;font-size:14px;color:var(--gray);margin-bottom:8px">
            <span>Delivery</span>
            <span><?= $delivery == 0 ? '<span style="color:var(--success);font-weight:600">FREE</span>' : '₹'.$delivery ?></span>
          </div>
          <div style="display:flex;justify-content:space-between;font-size:14px;color:var(--gray);margin-bottom:16px">
            <span>GST (5%)</span><span>₹<?= number_format($tax, 2) ?></span>
          </div>
          <div style="display:flex;justify-content:space-between;font-size:22px;font-weight:800;font-family:'Playfair Display',serif">
            <span>Total</span><span>₹<?= number_format($grandTotal, 2) ?></span>
          </div>
        </div>

        <!-- ETA -->
        <div style="background:var(--cream);border-radius:10px;padding:14px;margin:20px 0;display:flex;align-items:center;gap:10px">
          <span style="font-size:24px">🚴</span>
          <div>
            <div style="font-size:14px;font-weight:600">Estimated Delivery</div>
            <div style="font-size:18px;font-weight:800;color:var(--primary)">35–45 minutes</div>
          </div>
        </div>

        <button type="button" onclick="placeOrder()" id="placeBtn" class="btn btn-primary" style="width:100%;font-size:16px;padding:16px;justify-content:center">
          🎉 Place Order — ₹<?=number_format($grandTotal, 2)?>
        </button>
        
        <!-- Hidden submit for actual order placement -->
        <input type="hidden" name="place_order" value="1">

        <p style="text-align:center;font-size:12px;color:var(--gray);margin-top:12px">
          🔒 By placing order you agree to our <a href="#" style="color:var(--primary)">Terms</a> & <a href="#" style="color:var(--primary)">Privacy Policy</a>
        </p>
      </div>
    </div>
  </div>
  </form>
</div>

<!-- Payment Processing Modal -->
<div id="payModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.7);z-index:9999;display:none;align-items:center;justify-content:center">
  <div style="background:white;border-radius:24px;padding:48px;text-align:center;max-width:400px;width:90%;box-shadow:var(--shadow-lg)">
    <div id="payIcon" style="font-size:64px;margin-bottom:16px">💳</div>
    <h3 style="font-family:'Playfair Display',serif;font-size:24px;font-weight:700;margin-bottom:8px" id="payTitle">Processing Payment</h3>
    <p style="color:var(--gray);margin-bottom:24px" id="payMsg">Please wait while we securely process your payment...</p>
    <div id="payLoader" style="display:flex;justify-content:center;gap:8px">
      <div style="width:10px;height:10px;background:var(--primary);border-radius:50%;animation:bounce 0.6s infinite alternate"></div>
      <div style="width:10px;height:10px;background:var(--primary);border-radius:50%;animation:bounce 0.6s infinite alternate 0.2s"></div>
      <div style="width:10px;height:10px;background:var(--primary);border-radius:50%;animation:bounce 0.6s infinite alternate 0.4s"></div>
    </div>
    <style>
      @keyframes bounce { from { transform: translateY(0); } to { transform: translateY(-12px); } }
    </style>
  </div>
</div>

<script>
function selectPayment(el, type) {
  document.querySelectorAll('.payment-option').forEach(o => o.classList.remove('selected'));
  el.classList.add('selected');
  document.getElementById('card-form').style.display = type === 'card' ? 'block' : 'none';
  document.getElementById('upi-form').style.display = type === 'upi' ? 'block' : 'none';
}

function formatCard(input) {
  let val = input.value.replace(/\D/g, '').substring(0, 16);
  input.value = val.match(/.{1,4}/g)?.join(' ') || val;
  const brand = val.startsWith('4') ? '💳' : val.startsWith('5') ? '💳' : val.startsWith('6') ? '💳' : '💳';
  document.getElementById('cardBrand').textContent = brand;
}

function formatExpiry(input) {
  let val = input.value.replace(/\D/g, '').substring(0, 4);
  if (val.length >= 2) val = val.substring(0,2) + ' / ' + val.substring(2);
  input.value = val;
}

function detectLocation() {
  if (navigator.geolocation) {
    document.querySelector('#mapPreview .map-placeholder').innerHTML = `
      <div style="font-size:36px;margin-bottom:8px">📡</div>
      <div style="font-size:14px;color:var(--gray)">Detecting your location...</div>`;
    navigator.geolocation.getCurrentPosition(pos => {
      document.getElementById('mapPreview').innerHTML = `
        <div style="text-align:center">
          <div style="font-size:40px;margin-bottom:8px">📍</div>
          <div style="font-size:14px;font-weight:600">Location detected!</div>
          <div style="font-size:12px;color:var(--gray)">Lat: ${pos.coords.latitude.toFixed(4)}, Lng: ${pos.coords.longitude.toFixed(4)}</div>
        </div>`;
    }, () => {
      document.getElementById('mapPreview').innerHTML = `
        <div style="text-align:center">
          <div style="font-size:36px;margin-bottom:8px">📍</div>
          <div style="font-size:14px;color:var(--gray)">Using default location: Rajkot</div>
        </div>`;
    });
  }
}

function placeOrder() {
  console.log('Place Order clicked!');
  const form = document.getElementById('checkoutForm');
  const name = form.querySelector('[name="name"]').value;
  const address = form.querySelector('[name="address"]').value;
  const email = form.querySelector('[name="email"]').value;
  const phone = form.querySelector('[name="phone"]').value;

  console.log('Form values:', { name, address, email, phone });

  if (!name || !address || !email || !phone) {
    console.error('Validation failed - missing fields');
    alert('Please fill all required fields: Name, Phone, Email, and Address');
    return;
  }

  console.log('Validation passed, showing payment modal...');
  const modal = document.getElementById('payModal');
  modal.style.display = 'flex';

  // Simulate payment processing steps
  setTimeout(() => {
    document.getElementById('payIcon').textContent = '🔐';
    document.getElementById('payTitle').textContent = 'Verifying Details';
    document.getElementById('payMsg').textContent = 'Encrypting and verifying your payment details...';
  }, 1500);

  setTimeout(() => {
    document.getElementById('payIcon').textContent = '✅';
    document.getElementById('payTitle').textContent = 'Payment Successful!';
    document.getElementById('payMsg').textContent = 'Your payment has been processed. Placing your order now...';
    document.getElementById('payLoader').style.display = 'none';
  }, 3000);

  setTimeout(() => {
    console.log('Submitting form...');
    // Submit the form to create order in database
    form.submit();
  }, 4000);
}
</script>

<?php include 'includes/footer.php'; ?>
