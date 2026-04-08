<?php
$pageTitle = 'My Dashboard';
require_once 'includes/functions.php';

// Mock user data for demo
if (!isLoggedIn()) {
  $_SESSION['user_id'] = 1;
  $_SESSION['user_name'] = 'Priya Sharma';
  $_SESSION['user_email'] = 'priya@example.com';
  $_SESSION['user_phone'] = '+91 98765 43210';
}

$activeTab = $_GET['tab'] ?? 'overview';

$mockOrders = [
  ['id'=>1,'number'=>'BB-A1B2C3D4','date'=>date('d M Y H:i', strtotime('-2 hours')),'status'=>'out_for_delivery','total'=>649,'items'=>3,'address'=>'123 MG Road, Rajkot','payment'=>'UPI','eta'=>12],
  ['id'=>2,'number'=>'BB-E5F6G7H8','date'=>date('d M Y H:i', strtotime('-2 days')),'status'=>'delivered','total'=>399,'items'=>2,'address'=>'123 MG Road, Rajkot','payment'=>'Card','eta'=>0],
  ['id'=>3,'number'=>'BB-I9J0K1L2','date'=>date('d M Y H:i', strtotime('-5 days')),'status'=>'delivered','total'=>849,'items'=>4,'address'=>'123 MG Road, Rajkot','payment'=>'COD','eta'=>0],
  ['id'=>4,'number'=>'BB-M3N4O5P6','date'=>date('d M Y H:i', strtotime('-8 days')),'status'=>'delivered','total'=>299,'items'=>1,'address'=>'123 MG Road, Rajkot','payment'=>'UPI','eta'=>0],
  ['id'=>5,'number'=>'BB-Q7R8S9T0','date'=>date('d M Y H:i', strtotime('-12 days')),'status'=>'cancelled','total'=>549,'items'=>2,'address'=>'123 MG Road, Rajkot','payment'=>'Card','eta'=>0],
];

$trackingOrder = $mockOrders[0]; // Always track the live order
?>
<?php include 'includes/header.php'; ?>

<style>
.dashboard-layout {
  display: grid;
  grid-template-columns: 260px 1fr;
  gap: 28px;
  padding: 40px 0;
}

.dash-sidebar {
  flex-shrink: 0;
}

.user-card {
  background: linear-gradient(135deg, var(--secondary), #4a2c1a);
  border-radius: var(--radius);
  padding: 28px 20px;
  text-align: center;
  margin-bottom: 16px;
  color: white;
}

.user-avatar {
  width: 72px;
  height: 72px;
  background: rgba(255,255,255,0.2);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 32px;
  margin: 0 auto 14px;
  border: 3px solid rgba(255,255,255,0.3);
}

.user-name { font-family: 'Playfair Display', serif; font-size: 18px; font-weight: 700; margin-bottom: 4px; }
.user-email { font-size: 12px; opacity: 0.7; }
.user-badge { background: var(--primary); padding: 3px 12px; border-radius: 12px; font-size: 11px; font-weight: 700; display: inline-block; margin-top: 10px; }

.dash-nav { background: white; border-radius: var(--radius); border: 1px solid var(--border); overflow: hidden; }
.dash-nav-item {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 14px 18px;
  font-size: 14px;
  font-weight: 500;
  cursor: pointer;
  transition: var(--transition);
  border-bottom: 1px solid var(--border);
  color: var(--secondary);
  text-decoration: none;
}

.dash-nav-item:last-child { border-bottom: none; }
.dash-nav-item:hover { background: var(--cream); }
.dash-nav-item.active { background: rgba(200,96,10,0.08); color: var(--primary); font-weight: 700; border-left: 3px solid var(--primary); }
.dash-nav-item .nav-icon { font-size: 18px; }
.dash-nav-item .nav-badge { margin-left: auto; background: var(--primary); color: white; border-radius: 10px; padding: 1px 8px; font-size: 11px; }

.dash-content { min-height: 500px; }

.dash-section { display: none; }
.dash-section.active { display: block; }

/* Stats Grid */
.stats-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 16px; margin-bottom: 28px; }
.stat-box { background: white; border-radius: var(--radius); padding: 20px; border: 1px solid var(--border); text-align: center; }
.stat-icon { font-size: 28px; margin-bottom: 8px; }
.stat-val { font-family: 'Playfair Display', serif; font-size: 26px; font-weight: 800; color: var(--secondary); }
.stat-label { font-size: 12px; color: var(--gray); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }

/* Order Table */
.orders-table { width: 100%; border-collapse: collapse; }
.orders-table th { background: var(--cream); padding: 12px 16px; font-size: 13px; font-weight: 700; text-align: left; text-transform: uppercase; letter-spacing: 0.5px; color: var(--gray); }
.orders-table td { padding: 14px 16px; border-bottom: 1px solid var(--border); font-size: 14px; }
.orders-table tr:hover td { background: var(--cream); }
.orders-table tr:last-child td { border-bottom: none; }

/* Live Tracking */
.tracking-card { background: white; border-radius: var(--radius); border: 1px solid var(--border); overflow: hidden; margin-bottom: 20px; }
.tracking-header { padding: 20px 24px; background: linear-gradient(135deg, var(--secondary), #4a2c1a); color: white; }
.tracking-header h3 { font-family: 'Playfair Display', serif; font-size: 20px; font-weight: 700; margin-bottom: 4px; }
.tracking-header .order-num { font-size: 14px; opacity: 0.7; }

.map-container {
  height: 320px;
  position: relative;
  background: #e8f4fd;
  overflow: hidden;
}

.map-canvas {
  width: 100%;
  height: 100%;
  background: linear-gradient(135deg, #dbeafe, #eff6ff);
}

.map-overlay {
  position: absolute;
  inset: 0;
  display: flex;
  align-items: center;
  justify-content: center;
}

.map-street-h {
  position: absolute;
  background: white;
  opacity: 0.8;
}

.delivery-bike {
  position: absolute;
  font-size: 32px;
  transition: all 2s ease;
  filter: drop-shadow(0 4px 8px rgba(0,0,0,0.3));
  z-index: 10;
}

.home-pin {
  position: absolute;
  font-size: 36px;
  right: 80px;
  top: 40%;
  z-index: 10;
  filter: drop-shadow(0 4px 8px rgba(0,0,0,0.3));
  animation: bounce2 1s ease-in-out infinite;
}

.bakery-pin {
  position: absolute;
  font-size: 36px;
  left: 60px;
  top: 40%;
  z-index: 10;
}

@keyframes bounce2 { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-8px); } }

.tracking-info { padding: 20px 24px; }
.tracking-steps-bar { display: flex; align-items: center; margin-bottom: 20px; }
.tracking-step { flex: 1; text-align: center; }
.ts-icon { width: 44px; height: 44px; border-radius: 50%; border: 2px solid var(--border); background: white; display: flex; align-items: center; justify-content: center; font-size: 18px; margin: 0 auto 6px; }
.tracking-step.done .ts-icon { background: var(--primary); border-color: var(--primary); }
.tracking-step.current .ts-icon { background: var(--success); border-color: var(--success); animation: pulse 1.5s infinite; }
.ts-label { font-size: 11px; font-weight: 600; color: var(--gray); }
.tracking-step.done .ts-label, .tracking-step.current .ts-label { color: var(--secondary); }
.ts-line { height: 2px; background: var(--border); flex: 1; margin-top: -30px; }
.ts-line.done { background: var(--primary); }

.delivery-agent {
  display: flex;
  align-items: center;
  gap: 14px;
  background: var(--cream);
  border-radius: 12px;
  padding: 16px;
  margin-top: 16px;
}

.agent-avatar { width: 52px; height: 52px; background: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; color: white; }
.agent-info { flex: 1; }
.agent-name { font-weight: 700; font-size: 15px; }
.agent-vehicle { font-size: 13px; color: var(--gray); }

.eta-display {
  background: linear-gradient(135deg, var(--primary), #e85d04);
  border-radius: 12px;
  padding: 16px 20px;
  color: white;
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-top: 16px;
}

.eta-num { font-family: 'Playfair Display', serif; font-size: 40px; font-weight: 900; }
.eta-unit { font-size: 14px; opacity: 0.8; }
</style>

<div class="container">
  <div class="dashboard-layout">

    <!-- SIDEBAR -->
    <aside class="dash-sidebar">
      <div class="user-card">
        <div class="user-avatar">👩</div>
        <div class="user-name"><?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?></div>
        <div class="user-email"><?= htmlspecialchars($_SESSION['user_email'] ?? '') ?></div>
        <span class="user-badge">🥐 Gold Member</span>
      </div>

      <nav class="dash-nav">
        <a href="?tab=overview" class="dash-nav-item <?= $activeTab==='overview'?'active':'' ?>">
          <span class="nav-icon">🏠</span> Overview
        </a>
        <a href="?tab=orders" class="dash-nav-item <?= $activeTab==='orders'?'active':'' ?>">
          <span class="nav-icon">📋</span> Order History
          <span class="nav-badge">5</span>
        </a>
        <a href="?tab=tracking" class="dash-nav-item <?= $activeTab==='tracking'?'active':'' ?>">
          <span class="nav-icon">📍</span> Live Tracking
          <span class="nav-badge" style="background:var(--success)">Live</span>
        </a>
        <a href="?tab=profile" class="dash-nav-item <?= $activeTab==='profile'?'active':'' ?>">
          <span class="nav-icon">👤</span> Profile
        </a>
        <a href="?tab=addresses" class="dash-nav-item <?= $activeTab==='addresses'?'active':'' ?>">
          <span class="nav-icon">📍</span> Addresses
        </a>
        <a href="categories.php" class="dash-nav-item">
          <span class="nav-icon">🍰</span> Order Again
        </a>
        <a href="logout.php" class="dash-nav-item" style="color:var(--danger)">
          <span class="nav-icon">🚪</span> Logout
        </a>
      </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <div class="dash-content">

      <!-- OVERVIEW -->
      <div id="tab-overview" class="dash-section <?= $activeTab==='overview'?'active':'' ?>">
        <h2 style="font-family:'Playfair Display',serif;font-size:26px;font-weight:800;margin-bottom:24px">
          Good <?= date('H') < 12 ? 'Morning' : (date('H') < 17 ? 'Afternoon' : 'Evening') ?>, <?= explode(' ', $_SESSION['user_name'] ?? 'there')[0] ?>! 👋
        </h2>

        <!-- Stats -->
        <div class="stats-grid">
          <div class="stat-box">
            <div class="stat-icon">📦</div>
            <div class="stat-val">5</div>
            <div class="stat-label">Total Orders</div>
          </div>
          <div class="stat-box">
            <div class="stat-icon">✅</div>
            <div class="stat-val">3</div>
            <div class="stat-label">Delivered</div>
          </div>
          <div class="stat-box">
            <div class="stat-icon">💰</div>
            <div class="stat-val">₹2,745</div>
            <div class="stat-label">Total Spent</div>
          </div>
          <div class="stat-box">
            <div class="stat-icon">⭐</div>
            <div class="stat-val">Gold</div>
            <div class="stat-label">Member Level</div>
          </div>
        </div>

        <!-- Active Order Alert -->
        <div style="background:linear-gradient(135deg,rgba(200,96,10,0.08),rgba(200,96,10,0.04));border:2px solid rgba(200,96,10,0.2);border-radius:var(--radius);padding:20px;margin-bottom:24px;display:flex;align-items:center;justify-content:space-between;gap:16px">
          <div style="display:flex;align-items:center;gap:14px">
            <span style="font-size:36px">🚴</span>
            <div>
              <div style="font-weight:700;font-size:16px">Active Order: <?= $trackingOrder['number'] ?></div>
              <div style="font-size:14px;color:var(--gray)">Out for delivery · ETA: ~12 minutes</div>
            </div>
          </div>
          <a href="?tab=tracking" class="btn btn-primary btn-sm">Track Live 📍</a>
        </div>

        <!-- Recent Orders -->
        <div style="background:white;border-radius:var(--radius);border:1px solid var(--border);padding:24px">
          <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px">
            <h3 style="font-family:'Playfair Display',serif;font-size:18px;font-weight:700">Recent Orders</h3>
            <a href="?tab=orders" style="font-size:14px;color:var(--primary);font-weight:600">View All →</a>
          </div>
          <table class="orders-table">
            <thead><tr><th>Order</th><th>Date</th><th>Status</th><th>Total</th></tr></thead>
            <tbody>
              <?php foreach (array_slice($mockOrders, 0, 3) as $o): ?>
              <tr onclick="window.location.href='?tab=tracking'" style="cursor:pointer">
                <td><strong><?= $o['number'] ?></strong><br><small style="color:var(--gray)"><?= $o['items'] ?> items</small></td>
                <td style="color:var(--gray);font-size:13px"><?= $o['date'] ?></td>
                <td><span class="status-badge status-<?= $o['status'] ?>"><?= ucwords(str_replace('_',' ',$o['status'])) ?></span></td>
                <td><strong>₹<?= $o['total'] ?></strong></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- ORDER HISTORY -->
      <div id="tab-orders" class="dash-section <?= $activeTab==='orders'?'active':'' ?>">
        <h2 style="font-family:'Playfair Display',serif;font-size:26px;font-weight:800;margin-bottom:24px">📋 Order History</h2>

        <div style="background:white;border-radius:var(--radius);border:1px solid var(--border);overflow:hidden">
          <table class="orders-table">
            <thead>
              <tr>
                <th>Order Number</th>
                <th>Date & Time</th>
                <th>Items</th>
                <th>Status</th>
                <th>Payment</th>
                <th>Total</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($mockOrders as $o): ?>
              <tr>
                <td><strong style="color:var(--primary)"><?= $o['number'] ?></strong></td>
                <td style="color:var(--gray);font-size:13px"><?= $o['date'] ?></td>
                <td><?= $o['items'] ?> items</td>
                <td><span class="status-badge status-<?= $o['status'] ?>"><?= ucwords(str_replace('_',' ',$o['status'])) ?></span></td>
                <td><?= $o['payment'] ?></td>
                <td><strong>₹<?= $o['total'] ?></strong></td>
                <td>
                  <?php if ($o['status'] === 'out_for_delivery'): ?>
                  <a href="?tab=tracking" class="btn btn-primary btn-sm">Track</a>
                  <?php elseif ($o['status'] === 'delivered'): ?>
                  <button class="btn btn-outline btn-sm" onclick="reorder()">Reorder</button>
                  <?php else: ?>
                  <button class="btn btn-sm" style="background:var(--cream);border:1px solid var(--border)">View</button>
                  <?php endif; ?>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- LIVE TRACKING -->
      <div id="tab-tracking" class="dash-section <?= $activeTab==='tracking'?'active':'' ?>">
        <h2 style="font-family:'Playfair Display',serif;font-size:26px;font-weight:800;margin-bottom:24px">📍 Live Order Tracking</h2>

        <div class="tracking-card">
          <div class="tracking-header">
            <h3>Order #<?= $trackingOrder['number'] ?></h3>
            <div class="order-num">Placed <?= $trackingOrder['date'] ?> · <?= $trackingOrder['items'] ?> items</div>
          </div>

          <!-- GPS Map -->
          <div class="map-container" id="gpsMap">
            <!-- Fake street grid -->
            <div style="position:absolute;inset:0;background:linear-gradient(135deg,#dbeafe 0%,#bfdbfe 100%)">
              <!-- Streets horizontal -->
              <div style="position:absolute;background:white;height:3px;top:30%;left:0;right:0;opacity:0.7"></div>
              <div style="position:absolute;background:white;height:3px;top:50%;left:0;right:0;opacity:0.7"></div>
              <div style="position:absolute;background:white;height:3px;top:70%;left:0;right:0;opacity:0.7"></div>
              <!-- Streets vertical -->
              <div style="position:absolute;background:white;width:3px;top:0;bottom:0;left:25%;opacity:0.7"></div>
              <div style="position:absolute;background:white;width:3px;top:0;bottom:0;left:50%;opacity:0.7"></div>
              <div style="position:absolute;background:white;width:3px;top:0;bottom:0;left:75%;opacity:0.7"></div>
              <!-- Blocks -->
              <?php for ($r = 0; $r < 3; $r++): ?>
              <?php for ($c = 0; $c < 4; $c++): ?>
              <div style="position:absolute;background:rgba(200,96,10,0.06);border-radius:4px;
                top:<?= 33 + $r*20 ?>%;left:<?= 2 + $c*25 ?>%;width:22%;height:15%"></div>
              <?php endfor; ?>
              <?php endfor; ?>

              <!-- Route line -->
              <svg style="position:absolute;inset:0;width:100%;height:100%" viewBox="0 0 100 100" preserveAspectRatio="none">
                <polyline points="12,48 25,48 25,30 50,30 50,50 75,50 85,48" fill="none" stroke="#c8600a" stroke-width="0.8" stroke-dasharray="3,2" opacity="0.8"/>
              </svg>
            </div>

            <!-- Bakery location -->
            <div style="position:absolute;left:8%;top:40%;transform:translateY(-50%);z-index:10;text-align:center">
              <div style="font-size:30px;filter:drop-shadow(0 4px 8px rgba(0,0,0,0.3))">🏪</div>
              <div style="background:var(--secondary);color:white;font-size:9px;padding:2px 6px;border-radius:4px;font-weight:700;margin-top:2px;white-space:nowrap">BreadBliss</div>
            </div>

            <!-- Delivery bike (animated) -->
            <div class="delivery-bike" id="deliveryBike" style="left:35%;top:42%;transform:translateY(-50%)">🛵</div>

            <!-- Home pin -->
            <div style="position:absolute;right:8%;top:40%;transform:translateY(-50%);z-index:10;text-align:center">
              <div style="font-size:34px;filter:drop-shadow(0 4px 8px rgba(0,0,0,0.3));animation:bounce2 1s ease-in-out infinite">🏠</div>
              <div style="background:var(--success);color:white;font-size:9px;padding:2px 6px;border-radius:4px;font-weight:700;margin-top:2px">Your Home</div>
            </div>

            <!-- GPS Overlay Info -->
            <div style="position:absolute;top:12px;left:12px;background:rgba(255,255,255,0.95);border-radius:10px;padding:10px 14px;font-size:12px;box-shadow:var(--shadow)">
              <div style="font-weight:700;margin-bottom:2px">📡 Live GPS Tracking</div>
              <div style="color:var(--gray)">Rajkot, Gujarat</div>
            </div>

            <div style="position:absolute;top:12px;right:12px;background:rgba(16,185,129,0.9);color:white;border-radius:10px;padding:8px 14px;font-size:12px;font-weight:700;animation:pulse 2s infinite">
              🟢 LIVE
            </div>
          </div>

          <!-- Tracking Info -->
          <div class="tracking-info">
            <!-- Progress Bar -->
            <div style="display:flex;align-items:center;gap:0;margin-bottom:24px;overflow-x:auto;padding-bottom:4px">
              <div class="tracking-step done" style="min-width:80px">
                <div class="ts-icon">✅</div>
                <div class="ts-label">Confirmed</div>
              </div>
              <div class="ts-line done"></div>
              <div class="tracking-step done" style="min-width:80px">
                <div class="ts-icon">👨‍🍳</div>
                <div class="ts-label">Baking</div>
              </div>
              <div class="ts-line done"></div>
              <div class="tracking-step done" style="min-width:80px">
                <div class="ts-icon">📦</div>
                <div class="ts-label">Packed</div>
              </div>
              <div class="ts-line done"></div>
              <div class="tracking-step current" style="min-width:80px">
                <div class="ts-icon">🚴</div>
                <div class="ts-label">On the Way</div>
              </div>
              <div class="ts-line"></div>
              <div class="tracking-step" style="min-width:80px">
                <div class="ts-icon">🏠</div>
                <div class="ts-label">Delivered</div>
              </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
              <!-- Delivery Agent -->
              <div class="delivery-agent">
                <div class="agent-avatar">🧑</div>
                <div class="agent-info">
                  <div class="agent-name">Ravi Kumar</div>
                  <div class="agent-vehicle">🛵 GJ-03 AB 1234</div>
                  <a href="tel:+919876543210" style="font-size:13px;color:var(--primary);font-weight:600">📞 Call Driver</a>
                </div>
              </div>

              <!-- ETA -->
              <div class="eta-display">
                <div>
                  <div style="font-size:13px;opacity:0.8;margin-bottom:4px">⏰ Arriving in</div>
                  <div><span class="eta-num" id="etaNum">12</span> <span class="eta-unit">minutes</span></div>
                  <div style="font-size:12px;opacity:0.7;margin-top:4px">~1.8 km away</div>
                </div>
                <div style="font-size:48px;opacity:0.3">🛵</div>
              </div>
            </div>

            <div style="margin-top:16px;padding:14px 16px;background:var(--cream);border-radius:10px;display:flex;align-items:center;justify-content:space-between">
              <div style="font-size:14px">
                <strong>Delivering to:</strong> <?= $trackingOrder['address'] ?>
              </div>
              <button class="btn btn-outline btn-sm">Change</button>
            </div>
          </div>
        </div>
      </div>

      <!-- PROFILE -->
      <div id="tab-profile" class="dash-section <?= $activeTab==='profile'?'active':'' ?>">
        <h2 style="font-family:'Playfair Display',serif;font-size:26px;font-weight:800;margin-bottom:24px">👤 My Profile</h2>
        <div style="background:white;border-radius:var(--radius);border:1px solid var(--border);padding:28px">
          <form>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
              <div class="form-group">
                <label class="form-label">Full Name</label>
                <input class="form-control" value="<?= htmlspecialchars($_SESSION['user_name'] ?? '') ?>">
              </div>
              <div class="form-group">
                <label class="form-label">Email</label>
                <input class="form-control" type="email" value="<?= htmlspecialchars($_SESSION['user_email'] ?? '') ?>">
              </div>
              <div class="form-group">
                <label class="form-label">Phone</label>
                <input class="form-control" type="tel" value="+91 98765 43210">
              </div>
              <div class="form-group">
                <label class="form-label">Date of Birth</label>
                <input class="form-control" type="date" value="1995-05-15">
              </div>
              <div class="form-group" style="grid-column:span 2">
                <label class="form-label">New Password (leave blank to keep current)</label>
                <input class="form-control" type="password" placeholder="••••••••">
              </div>
            </div>
            <button type="button" onclick="showToast('Profile updated! ✅')" class="btn btn-primary">Save Changes</button>
          </form>
        </div>
      </div>

      <!-- ADDRESSES -->
      <div id="tab-addresses" class="dash-section <?= $activeTab==='addresses'?'active':'' ?>">
        <h2 style="font-family:'Playfair Display',serif;font-size:26px;font-weight:800;margin-bottom:24px">📍 Saved Addresses</h2>
        <div style="display:flex;flex-direction:column;gap:14px">
          <?php
          $addresses = [
            ['type'=>'Home','icon'=>'🏠','address'=>'123 MG Road, Near City Mall, Rajkot - 360001','default'=>true],
            ['type'=>'Office','icon'=>'🏢','address'=>'45 Race Course Road, Rajkot - 360001','default'=>false],
          ];
          foreach ($addresses as $addr):
          ?>
          <div style="background:white;border-radius:var(--radius);border:<?= $addr['default'] ? '2px solid var(--primary)' : '1px solid var(--border)' ?>;padding:20px;display:flex;align-items:center;gap:14px">
            <span style="font-size:28px"><?= $addr['icon'] ?></span>
            <div style="flex:1">
              <div style="font-weight:700;font-size:15px;margin-bottom:4px"><?= $addr['type'] ?>
                <?php if ($addr['default']): ?><span style="font-size:11px;background:var(--primary);color:white;padding:2px 8px;border-radius:10px;margin-left:8px">Default</span><?php endif; ?>
              </div>
              <div style="font-size:14px;color:var(--gray)"><?= $addr['address'] ?></div>
            </div>
            <button class="btn btn-outline btn-sm">Edit</button>
          </div>
          <?php endforeach; ?>

          <button onclick="showToast('Address feature — connect to DB to save! 📍')" class="btn btn-outline" style="justify-content:center;border-style:dashed">
            + Add New Address
          </button>
        </div>
      </div>

    </div>
  </div>
</div>

<script>
// Animate delivery bike
let bikePos = 35;
let etaMin = 12;

function animateBike() {
  bikePos = Math.min(83, bikePos + Math.random() * 1.5);
  document.getElementById('deliveryBike').style.left = bikePos + '%';

  if (etaMin > 0 && Math.random() > 0.7) {
    etaMin = Math.max(0, etaMin - 1);
    document.getElementById('etaNum').textContent = etaMin;
  }

  if (bikePos < 83) {
    setTimeout(animateBike, 2000 + Math.random() * 1500);
  } else {
    document.getElementById('etaNum').textContent = '0';
    showToast('🎉 Your order has been delivered!');
  }
}

setTimeout(animateBike, 3000);

function reorder() {
  showToast('Items added to cart! 🛒');
}
</script>

<?php include 'includes/footer.php'; ?>
