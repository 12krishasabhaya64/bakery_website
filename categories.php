<?php
$pageTitle = 'Menu';
require_once 'includes/functions.php';
$categories = getMockCategories();
$products = getMockProducts();
$activeCat = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$catEmojis = [1=>'🎂',2=>'🍞',3=>'🥐',4=>'🍪',5=>'🧁',6=>'🫓'];
$productEmojis = ['🎂','🍰','🥐','🍪','🧁','🍞','🫓','🥧','🥨','🥯'];

$filteredProducts = $products;
if ($activeCat > 0) {
  $filteredProducts = array_filter($products, fn($p) => $p['category_id'] == $activeCat);
}
if ($search) {
  $filteredProducts = array_filter($filteredProducts, fn($p) => stripos($p['name'], $search) !== false || stripos($p['category_name'], $search) !== false);
}
?>
<?php include 'includes/header.php'; ?>

<style>
.page-hero { padding: 50px 24px; }
.categories-layout {
  display: grid;
  grid-template-columns: 260px 1fr;
  gap: 32px;
  padding: 48px 0;
}

.sidebar {
  flex-shrink: 0;
}

.sidebar-card {
  background: white;
  border-radius: var(--radius);
  border: 1px solid var(--border);
  overflow: hidden;
  margin-bottom: 20px;
}

.sidebar-title {
  padding: 18px 20px 12px;
  font-family: 'Playfair Display', serif;
  font-size: 16px;
  font-weight: 700;
  border-bottom: 1px solid var(--border);
}

.cat-nav-list { list-style: none; padding: 12px; }
.cat-nav-item a {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 11px 12px;
  border-radius: 8px;
  font-size: 14px;
  font-weight: 500;
  transition: var(--transition);
  color: var(--secondary);
}

.cat-nav-item a:hover { background: var(--cream); }
.cat-nav-item a.active { background: var(--primary); color: white; }

.cat-nav-item .cat-emoji { font-size: 18px; }

.price-range { padding: 16px 20px; }
.range-slider { width: 100%; margin: 12px 0; accent-color: var(--primary); }

.sort-select {
  padding: 10px 14px;
  border: 2px solid var(--border);
  border-radius: 8px;
  width: 100%;
  font-family: 'DM Sans', sans-serif;
  font-size: 14px;
  cursor: pointer;
}

.products-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 28px;
}

.results-text { font-size: 14px; color: var(--gray); }
.results-text strong { color: var(--secondary); font-size: 16px; }

/* Category Cards */
.cat-cards-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 20px;
  margin-bottom: 40px;
}

.cat-hero-card {
  background: linear-gradient(135deg, var(--secondary), #4a2c1a);
  border-radius: var(--radius);
  padding: 28px 24px;
  cursor: pointer;
  transition: var(--transition);
  position: relative;
  overflow: hidden;
  text-decoration: none;
}

.cat-hero-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-lg); }

.cat-hero-card::before {
  content: attr(data-emoji);
  position: absolute;
  right: -10px;
  bottom: -10px;
  font-size: 80px;
  opacity: 0.15;
}

.cat-hero-card .cat-title { font-family: 'Playfair Display', serif; font-size: 18px; font-weight: 700; color: white; margin-bottom: 4px; }
.cat-hero-card .cat-count { font-size: 13px; color: rgba(255,255,255,0.6); }
.cat-hero-card .cat-icon { font-size: 36px; margin-bottom: 12px; }

.empty-state {
  text-align: center;
  padding: 80px 20px;
}
.empty-emoji { font-size: 64px; margin-bottom: 16px; }
</style>

<!-- Page Hero -->
<div class="page-hero" style="background:linear-gradient(135deg,#1a0d05,#3d1f0e);padding:50px 24px;text-align:center">
  <div style="max-width:1300px;margin:0 auto;position:relative;z-index:1">
    <div class="section-tag" style="color:var(--primary-light);background:rgba(200,96,10,0.2)">🍽️ Full Menu</div>
    <h1 style="font-family:'Playfair Display',serif;font-size:clamp(32px,5vw,52px);font-weight:800;color:white;margin:16px 0 12px">Our Bakery Menu</h1>
    <p style="color:rgba(255,255,255,0.7);font-size:16px">Fresh baked every morning — choose your favorites</p>

    <!-- Search in hero -->
    <div style="max-width:500px;margin:24px auto 0;position:relative">
      <i class="fas fa-search" style="position:absolute;left:18px;top:50%;transform:translateY(-50%);color:var(--gray)"></i>
      <form method="GET">
        <input name="search" type="text" value="<?= htmlspecialchars($search) ?>" placeholder="Search cakes, breads, pastries..." style="width:100%;padding:14px 16px 14px 48px;border:none;border-radius:50px;font-family:'DM Sans',sans-serif;font-size:15px;background:white;box-shadow:var(--shadow-lg)">
      </form>
    </div>
  </div>
</div>

<div class="container">
  <div class="categories-layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">
      <div class="sidebar-card">
        <div class="sidebar-title">📁 Categories</div>
        <ul class="cat-nav-list">
          <li class="cat-nav-item">
            <a href="categories.php" class="<?= $activeCat === 0 ? 'active' : '' ?>">
              <span style="display:flex;align-items:center;gap:10px"><span class="cat-emoji">🍽️</span> All Items</span>
              <span><?= count($products) ?></span>
            </a>
          </li>
          <?php foreach ($categories as $cat): ?>
          <li class="cat-nav-item">
            <a href="categories.php?cat=<?= $cat['id'] ?>" class="<?= $activeCat === $cat['id'] ? 'active' : '' ?>">
              <span style="display:flex;align-items:center;gap:10px">
                <span class="cat-emoji"><?= $cat['emoji'] ?></span>
                <?= $cat['name'] ?>
              </span>
              <span><?= $cat['count'] ?></span>
            </a>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="sidebar-card">
        <div class="sidebar-title">💰 Price Range</div>
        <div class="price-range">
          <div style="display:flex;justify-content:space-between;font-size:13px;color:var(--gray);margin-bottom:8px">
            <span>₹0</span><span id="priceVal">₹500</span>
          </div>
          <input type="range" class="range-slider" min="0" max="1000" value="500" id="priceRange"
            oninput="document.getElementById('priceVal').textContent='₹'+this.value">
        </div>
      </div>

      <div class="sidebar-card">
        <div class="sidebar-title">⭐ Rating</div>
        <div style="padding:12px 16px;display:flex;flex-direction:column;gap:8px">
          <?php foreach ([5,4,3] as $r): ?>
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:14px">
            <input type="radio" name="rating" value="<?= $r ?>">
            <span style="color:var(--accent)">
              <?= str_repeat('★', $r) . str_repeat('☆', 5-$r) ?>
            </span>
            <span style="color:var(--gray)"><?= $r ?>+ only</span>
          </label>
          <?php endforeach; ?>
        </div>
      </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main>
      <!-- If no filter, show category cards first -->
      <?php if ($activeCat === 0 && !$search): ?>
      <div style="margin-bottom:40px">
        <h2 style="font-family:'Playfair Display',serif;font-size:24px;font-weight:700;margin-bottom:20px">Browse by Category</h2>
        <div class="cat-cards-grid">
          <?php foreach ($categories as $cat): ?>
          <a href="categories.php?cat=<?= $cat['id'] ?>" class="cat-hero-card" data-emoji="<?= $cat['emoji'] ?>">
            <div class="cat-icon"><?= $cat['emoji'] ?></div>
            <div class="cat-title"><?= $cat['name'] ?></div>
            <div class="cat-count"><?= $cat['count'] ?> items available</div>
          </a>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>

      <!-- Products -->
      <div class="products-header">
        <div>
          <div class="results-text">
            <strong><?= count($filteredProducts) ?> items</strong>
            <?php if ($activeCat > 0): ?>
             in <?php foreach($categories as $c) if($c['id']==$activeCat) echo $c['emoji'].' '.$c['name']; ?>
            <?php elseif ($search): ?>
             matching "<?= htmlspecialchars($search) ?>"
            <?php else: ?>
             available
            <?php endif; ?>
          </div>
        </div>
        <select class="sort-select" onchange="sortProducts(this.value)">
          <option value="default">Sort By: Default</option>
          <option value="price-asc">Price: Low to High</option>
          <option value="price-desc">Price: High to Low</option>
          <option value="rating">Top Rated</option>
          <option value="popular">Most Popular</option>
        </select>
      </div>

      <?php if (empty($filteredProducts)): ?>
      <div class="empty-state">
        <div class="empty-emoji">😕</div>
        <h3 style="font-family:'Playfair Display',serif;font-size:22px;margin-bottom:10px">No items found</h3>
        <p style="color:var(--gray)">Try a different search or browse all categories</p>
        <a href="categories.php" class="btn btn-primary" style="margin-top:20px">View All</a>
      </div>
      <?php else: ?>
      <div class="product-grid" id="productGrid">
        <?php
        $ei = 0;
        foreach ($filteredProducts as $p):
        $em = $productEmojis[$ei % count($productEmojis)]; $ei++;
        ?>
        <div class="product-card" onclick="window.location.href='product.php?id=<?= $p['id'] ?>'">
          <div class="product-img-wrap">
            <div class="product-emoji"><?= $em ?></div>
            <div class="product-badges">
              <?php if ($p['is_bestseller']): ?><span class="badge badge-bestseller">Bestseller</span><?php endif; ?>
              <?php if (!empty($p['discount_price'])): ?><span class="badge badge-offer">Sale</span><?php endif; ?>
            </div>
            <div class="product-wishlist">♡</div>
          </div>
          <div class="product-info">
            <div class="product-category"><?= $p['category_name'] ?></div>
            <div class="product-name"><?= htmlspecialchars($p['name']) ?></div>
            <div class="product-rating">
              <span class="stars">★★★★★</span>
              <span><?= $p['rating'] ?> (<?= $p['reviews'] ?>)</span>
            </div>
            <div class="product-price-row">
              <div class="price-group">
                <span class="price-current">₹<?= $p['discount_price'] ?? $p['price'] ?></span>
                <?php if (!empty($p['discount_price'])): ?>
                <span class="price-original">₹<?= $p['price'] ?></span>
                <?php endif; ?>
              </div>
              <button class="btn-add-cart" onclick="event.stopPropagation(); addToCart(<?= $p['id'] ?>, '<?= addslashes($p['name']) ?>', <?= $p['discount_price'] ?? $p['price'] ?>, '<?= $p['image'] ?>')">+</button>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </main>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
