<?php
$pageTitle = 'Order Placed!';
require_once 'includes/db.php';

// Require login
if (!isLoggedIn()) {
    header('Location: user/login.php');
    exit;
}

$orderNum = $_GET['order'] ?? '';
$order = null;

if ($orderNum) {
    $order = getOrderById($orderNum);
    if (!$order || $order['user_id'] != $_SESSION['user_id']) {
        header('Location: index.php');
        exit;
    }
    $orderItems = getOrderItems($orderNum);
}
?>
<?php include 'includes/header.php'; ?>

<style>
.success-page {
  min-height: 70vh;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 60px 24px;
}

.success-card {
  background: white;
  border-radius: 24px;
  padding: 48px;
  max-width: 600px;
  width: 100%;
  text-align: center;
  box-shadow: var(--shadow-lg);
  border: 1px solid var(--border);
}

.success-animation {
  width: 100px;
  height: 100px;
  background: linear-gradient(135deg, var(--success), #34d399);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 48px;
  margin: 0 auto 24px;
  animation: pop 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

@keyframes pop {
  from { transform: scale(0); opacity: 0; }
  to { transform: scale(1); opacity: 1; }
}

.order-steps {
  display: flex;
  justify-content: center;
  gap: 0;
  margin: 32px 0;
  position: relative;
}

.order-steps::before {
  content: '';
  position: absolute;
  top: 20px;
  left: 15%;
  right: 15%;
  height: 2px;
  background: var(--border);
  z-index: 0;
}

.step-item {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 8px;
  z-index: 1;
  flex: 1;
}

.step-circle {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background: var(--cream-dark);
  border: 2px solid var(--border);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
  transition: var(--transition);
}

.step-item.done .step-circle { background: var(--primary); border-color: var(--primary); }
.step-item.active .step-circle { background: var(--success); border-color: var(--success); animation: pulse 1.5s infinite; }

@keyframes pulse {
  0%, 100% { box-shadow: 0 0 0 0 rgba(16,185,129,0.4); }
  50% { box-shadow: 0 0 0 10px rgba(16,185,129,0); }
}

.step-label { font-size: 11px; font-weight: 600; text-align: center; color: var(--gray); }
.step-item.done .step-label, .step-item.active .step-label { color: var(--secondary); }
</style>

<div class="success-page">
  <div class="success-card">
    <div class="success-animation">🎉</div>

    <h1 style="font-family:'Playfair Display',serif;font-size:32px;font-weight:800;margin-bottom:8px">Order Placed!</h1>
    <p style="color:var(--gray);font-size:16px;margin-bottom:24px">Your delicious items are being freshly baked! 🍞</p>

    <div style="background:var(--cream);border-radius:14px;padding:20px;margin-bottom:28px">
      <div style="font-size:13px;color:var(--gray);margin-bottom:4px">Order Number</div>
      <div style="font-family:'Playfair Display',serif;font-size:28px;font-weight:800;color:var(--primary)"><?= htmlspecialchars($orderNum) ?></div>
      <?php if ($order): ?>
      <div style="font-size:14px;color:var(--gray);margin-top:8px">
        Total: <strong>₹<?= number_format($order['total'], 2) ?></strong> · 
        Payment: <strong><?= ucfirst($order['payment_method']) ?></strong>
      </div>
      <?php endif; ?>
    </div>

    <!-- Order Progress Steps -->
    <div class="order-steps">
      <div class="step-item done">
        <div class="step-circle">✅</div>
        <div class="step-label">Order<br>Confirmed</div>
      </div>
      <?php 
      $currentStep = match($order['status'] ?? 'pending') {
        'confirmed' => 1,
        'baking' => 2,
        'out_for_delivery' => 3,
        'delivered' => 4,
        default => 0
      };
      ?>
      <div class="step-item <?= $currentStep >= 1 ? 'done' : ($currentStep == 0 ? 'active' : '') ?>">
        <div class="step-circle">👨‍🍳</div>
        <div class="step-label">Baking<br>Your Order</div>
      </div>
      <div class="step-item <?= $currentStep >= 2 ? 'done' : '' ?>">
        <div class="step-circle">📦</div>
        <div class="step-label">Ready for<br>Pickup</div>
      </div>
      <div class="step-item <?= $currentStep >= 3 ? 'done' : '' ?>">
        <div class="step-circle">🚴</div>
        <div class="step-label">Out for<br>Delivery</div>
      </div>
      <div class="step-item <?= $currentStep >= 4 ? 'done' : '' ?>">
        <div class="step-circle">🏠</div>
        <div class="step-label">Delivered</div>
      </div>
    </div>

    <div style="background:rgba(200,96,10,0.08);border-radius:14px;padding:18px;margin-bottom:28px;display:flex;align-items:center;gap:14px">
      <span style="font-size:36px">⏰</span>
      <div style="text-align:left">
        <div style="font-weight:600;font-size:15px">Estimated Delivery Time</div>
        <div style="font-size:24px;font-weight:900;color:var(--primary);font-family:'Playfair Display',serif">35–45 Minutes</div>
        <div style="font-size:13px;color:var(--gray)">Track your order live on the map!</div>
      </div>
    </div>

    <div style="display:flex;gap:12px">
      <?php if ($order && in_array($order['status'], ['confirmed', 'baking', 'out_for_delivery'])): ?>
      <a href="user/dashboard.php?tab=tracking" class="btn btn-primary" style="flex:1;justify-content:center">
        📍 Track Order Live
      </a>
      <?php endif; ?>
      <a href="index.php" class="btn btn-outline" style="flex:1;justify-content:center">
        🏠 Back to Home
      </a>
    </div>

    <div style="margin-top:20px;padding-top:20px;border-top:1px solid var(--border);font-size:13px;color:var(--gray)">
      📧 A confirmation has been sent to your email address
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
